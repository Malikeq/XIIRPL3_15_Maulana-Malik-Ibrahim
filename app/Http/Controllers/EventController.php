<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class EventController extends Controller
{
    /**
     * Display a listing of events (for match management)
     */
    public function index()
    {
        $events = Event::with(['ticketCategories', 'creator'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        // Calculate statistics
        $totalEvents = Event::count();
        $activeEvents = Event::where('status', 'aktif')->count();
        $upcomingEvents = Event::where('date', '>=', now()->toDateString())
            ->where('status', '!=', 'dibatalkan')
            ->count();

        // Calculate tickets sold from tickets table
        $ticketsSold = \DB::table('tickets')
            ->join('ticket_categories', 'tickets.ticket_category_id', '=', 'ticket_categories.id')
            ->join('events', 'ticket_categories.event_id', '=', 'events.id')
            ->whereIn('tickets.status', ['sold', 'used'])
            ->count();
        
        $totalCapacity = $events->sum(function ($event) {
            return $event->ticketCategories->sum('capacity');
        });

        return view('admin.events', compact('events', 'totalEvents', 'activeEvents', 'upcomingEvents', 'ticketsSold', 'totalCapacity'));
    }

    /**
     * Display events calendar view
     */
    public function calendar()
    {
        $events = Event::with(['ticketCategories', 'matches', 'creator', 'staff'])
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        // Calculate statistics
        $totalEvents = Event::count();
        $activeEvents = Event::where('status', 'aktif')->count();
        $upcomingEvents = Event::where('date', '>=', now()->toDateString())
            ->where('status', '!=', 'dibatalkan')
            ->count();

        // Calculate tickets sold from tickets table
        $ticketsSold = \DB::table('tickets')
            ->join('ticket_categories', 'tickets.ticket_category_id', '=', 'ticket_categories.id')
            ->join('events', 'ticket_categories.event_id', '=', 'events.id')
            ->whereIn('tickets.status', ['sold', 'used'])
            ->count();
        
        $totalCapacity = $events->sum(function ($event) {
            return $event->ticketCategories->sum('capacity');
        });

        return view('admin.event-calendar', compact('events', 'totalEvents', 'activeEvents', 'upcomingEvents', 'ticketsSold', 'totalCapacity'));
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
            'format' => 'required|in:League,Cup,Friendly Match,Tournament,Exhibition',
            'status' => 'required|in:draft,aktif,selesai,dibatalkan',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        unset($validated['image']);

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil ditambahkan',
            'event' => $event->load('ticketCategories', 'matches'),
        ]);
    }

    /**
     * Update the specified event
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
            'format' => 'required|in:League,Cup,Friendly Match,Tournament,Exhibition',
            'status' => 'required|in:draft,aktif,selesai,dibatalkan',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        unset($validated['image']);

        $event->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil diperbarui',
            'event' => $event->load('ticketCategories', 'matches'),
        ]);
    }

    /**
     * Remove the specified event
     */
    public function destroy(Event $event)
    {
        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);
        }

        foreach ($event->matches as $match) {
            if ($match->home_team_image_path) {
                Storage::disk('public')->delete($match->home_team_image_path);
            }
            if ($match->away_team_image_path) {
                Storage::disk('public')->delete($match->away_team_image_path);
            }
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus',
        ]);
    }

    /**
     * Store a ticket category for an event
     */
    public function storeCategory(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'max_purchase_per_user' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string',
        ]);

        $category = $event->ticketCategories()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil ditambahkan',
            'category' => $category,
        ]);
    }

    /**
     * Update a ticket category
     */
    public function updateCategory(Request $request, Event $event, TicketCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'max_purchase_per_user' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil diperbarui',
            'category' => $category,
        ]);
    }

    /**
     * Remove a ticket category
     */
    public function destroyCategory(Event $event, TicketCategory $category)
    {
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil dihapus',
        ]);
    }

    /**
     * Store a match for an event
     */
    public function storeMatch(Request $request, Event $event)
    {
        $validated = $request->validate([
            'home_team' => 'required|string|max:255',
            'away_team' => 'required|string|max:255',
            'match_date' => 'required|date',
            'sales_start_date' => 'nullable|date',
            'sales_end_date' => 'nullable|date|after_or_equal:sales_start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'home_team_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'away_team_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,live,finished,postponed,cancelled',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        // Set default order if not provided
        if (!isset($validated['order'])) {
            $maxOrder = $event->matches()->max('order') ?? -1;
            $validated['order'] = $maxOrder + 1;
        }

        if ($request->hasFile('home_team_logo')) {
            $validated['home_team_image_path'] = $request->file('home_team_logo')->store('team-logos', 'public');
        }

        if ($request->hasFile('away_team_logo')) {
            $validated['away_team_image_path'] = $request->file('away_team_logo')->store('team-logos', 'public');
        }

        unset($validated['home_team_logo'], $validated['away_team_logo']);

        $match = $event->matches()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pertandingan berhasil ditambahkan',
            'match' => $match,
        ]);
    }

    /**
     * Update a match
     */
    public function updateMatch(Request $request, Event $event, EventMatch $match)
    {
        $validated = $request->validate([
            'home_team' => 'required|string|max:255',
            'away_team' => 'required|string|max:255',
            'match_date' => 'required|date',
            'sales_start_date' => 'nullable|date',
            'sales_end_date' => 'nullable|date|after_or_equal:sales_start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'home_team_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'away_team_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,live,finished,postponed,cancelled',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('home_team_logo')) {
            if ($match->home_team_image_path) {
                Storage::disk('public')->delete($match->home_team_image_path);
            }
            $validated['home_team_image_path'] = $request->file('home_team_logo')->store('team-logos', 'public');
        }

        if ($request->hasFile('away_team_logo')) {
            if ($match->away_team_image_path) {
                Storage::disk('public')->delete($match->away_team_image_path);
            }
            $validated['away_team_image_path'] = $request->file('away_team_logo')->store('team-logos', 'public');
        }

        unset($validated['home_team_logo'], $validated['away_team_logo']);

        $match->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pertandingan berhasil diperbarui',
            'match' => $match,
        ]);
    }

    /**
     * Remove a match
     */
    public function destroyMatch(Event $event, EventMatch $match)
    {
        if ($match->home_team_image_path) {
            Storage::disk('public')->delete($match->home_team_image_path);
        }

        if ($match->away_team_image_path) {
            Storage::disk('public')->delete($match->away_team_image_path);
        }

        $match->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pertandingan berhasil dihapus',
        ]);
    }

    /**
     * Create staff account (user) and assign to event.
     */
    public function storeStaff(Request $request, Event $event)
    {
        // Business rule: one staff per event
        if ($event->staff()->count() >= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Event ini sudah memiliki petugas. Hapus petugas yang ada terlebih dahulu untuk mengganti.',
            ], 422);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Create user with role petugas
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        // Attach to event (ensure pivot created)
        try {
            // Preferred: via relation with extra column
            $event->staff()->syncWithoutDetaching([$user->id => ['assigned_at' => now()]]);
        } catch (\Throwable $e) {
            // Fallback: raw upsert to be extra safe
            \DB::table('event_staff')->updateOrInsert(
                ['event_id' => $event->id, 'user_id' => $user->id],
                ['assigned_at' => now(), 'updated_at' => now(), 'created_at' => now()]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Petugas berhasil ditambahkan dan akun dibuat.',
            'staff' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }
}


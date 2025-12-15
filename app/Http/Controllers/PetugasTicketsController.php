<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use Carbon\Carbon;

class PetugasTicketsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);

        // Get assigned events for this petugas
        $assignedEventIds = $user->assignedEvents()->get()->pluck('id')->toArray();
        
        if (empty($assignedEventIds)) {
            // If no events assigned, show empty data
            $emptyPaginator = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                10,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            
            return view('petugas.tickets', [
                'totalTicketsSold' => 0,
                'totalValidated' => 0,
                'totalPending' => 0,
                'totalInvalid' => 0,
                'validationRate' => 0,
                'pendingRate' => 0,
                'invalidRate' => 0,
                'tickets' => $emptyPaginator,
                'eventSummaries' => collect(),
            ]);
        }

        // Get ticket category IDs from assigned events
        $ticketCategoryIds = TicketCategory::whereIn('event_id', $assignedEventIds)->pluck('id')->toArray();

        // Statistics
        $totalTicketsSold = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) {
                $q->where('status', 'success');
            })
            ->count();

        $totalValidated = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'used')
            ->whereNotNull('scanned_at')
            ->count();

        $totalPending = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'sold')
            ->whereNull('scanned_at')
            ->count();

        $totalInvalid = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'cancelled')
            ->count();

        $validationRate = $totalTicketsSold > 0 ? round(($totalValidated / $totalTicketsSold) * 100, 0) : 0;
        $pendingRate = $totalTicketsSold > 0 ? round(($totalPending / $totalTicketsSold) * 100, 0) : 0;
        $invalidRate = $totalTicketsSold > 0 ? round(($totalInvalid / $totalTicketsSold) * 100, 0) : 0;

        // Get tickets with pagination
        $query = Ticket::with(['transaction.user', 'ticketCategory.event', 'transaction.match', 'scanner'])
            ->whereIn('ticket_category_id', $ticketCategoryIds)
            ->whereHas('transaction', function ($q) {
                $q->where('status', 'success');
            })
            ->whereIn('status', ['sold', 'used', 'cancelled']);

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhereHas('transaction', function ($tq) use ($search) {
                      $tq->where('transaction_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                        });
                  })
                  ->orWhereHas('ticketCategory', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            if ($request->status === 'validated') {
                $query->where('status', 'used')->whereNotNull('scanned_at');
            } elseif ($request->status === 'pending') {
                $query->where('status', 'sold')->whereNull('scanned_at');
            } elseif ($request->status === 'invalid') {
                $query->where('status', 'cancelled');
            }
        }

        $tickets = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Format tickets for view
        $tickets->getCollection()->transform(function ($ticket) use ($timezone) {
            $match = $ticket->transaction->match;
            $matchName = $match 
                ? ($match->home_team . ' vs ' . $match->away_team)
                : ($ticket->ticketCategory->event->name ?? 'N/A');
            
            $venue = $match 
                ? ($match->venue ?? $ticket->ticketCategory->event->location)
                : ($ticket->ticketCategory->event->location ?? 'N/A');
            
            $statusClass = match ($ticket->status) {
                'used' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/30',
                'sold' => 'bg-amber-500/15 text-amber-200 border-amber-400/30',
                'cancelled' => 'bg-rose-500/15 text-rose-200 border-rose-400/30',
                default => 'bg-gray-500/15 text-gray-200 border-gray-400/30',
            };
            
            $statusText = match ($ticket->status) {
                'used' => 'Valid',
                'sold' => 'Pending',
                'cancelled' => 'Invalid',
                default => $ticket->status,
            };
            
            $categoryClass = match (strtolower($ticket->ticketCategory->name ?? '')) {
                'vip' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/30',
                'premium' => 'bg-cyan-500/15 text-cyan-200 border-cyan-400/30',
                'reguler' => 'bg-amber-500/15 text-amber-200 border-amber-400/30',
                'standing' => 'bg-rose-500/15 text-rose-200 border-rose-400/30',
                default => 'bg-gray-500/15 text-gray-200 border-gray-400/30',
            };
            
            return [
                'ticket_code' => $ticket->ticket_code,
                'user_name' => $ticket->transaction->user->name ?? 'N/A',
                'user_email' => $ticket->transaction->user->email ?? 'N/A',
                'match' => $matchName,
                'venue' => $venue,
                'category' => $ticket->ticketCategory->name ?? 'N/A',
                'category_class' => $categoryClass,
                'purchase_date' => $ticket->created_at->setTimezone($timezone)->format('d M Y'),
                'purchase_time' => $ticket->created_at->setTimezone($timezone)->format('H:i'),
                'status' => $statusText,
                'status_class' => $statusClass,
                'scanner' => $ticket->scanner->name ?? '-',
            ];
        });

        // Event Summaries (validation summary by event)
        $eventSummaries = EventMatch::with(['event'])
            ->whereIn('event_id', $assignedEventIds)
            ->get()
            ->map(function ($match) {
                $eventCategoryIds = TicketCategory::where('event_id', $match->event_id)
                    ->pluck('id')
                    ->toArray();
                
                $totalTickets = Ticket::whereIn('ticket_category_id', $eventCategoryIds)
                    ->whereHas('transaction', function ($q) {
                        $q->where('status', 'success');
                    })
                    ->whereIn('status', ['sold', 'used'])
                    ->count();
                
                $validatedTickets = Ticket::whereIn('ticket_category_id', $eventCategoryIds)
                    ->where('status', 'used')
                    ->whereNotNull('scanned_at')
                    ->count();
                
                $validationPercentage = $totalTickets > 0 ? round(($validatedTickets / $totalTickets) * 100, 0) : 0;
                
                return [
                    'match' => $match->home_team . ' vs ' . $match->away_team,
                    'venue' => $match->venue ?? $match->event->location,
                    'date' => $match->match_date->format('d M Y'),
                    'total_tickets' => $totalTickets,
                    'validated_tickets' => $validatedTickets,
                    'validation_percentage' => $validationPercentage,
                ];
            })
            ->filter(function ($summary) {
                return $summary['total_tickets'] > 0;
            })
            ->sortByDesc('total_tickets')
            ->take(2)
            ->values();

        return view('petugas.tickets', compact(
            'totalTicketsSold',
            'totalValidated',
            'totalPending',
            'totalInvalid',
            'validationRate',
            'pendingRate',
            'invalidRate',
            'tickets',
            'eventSummaries'
        ));
    }
}


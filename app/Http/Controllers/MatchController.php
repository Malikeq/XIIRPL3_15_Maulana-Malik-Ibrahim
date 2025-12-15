<?php

namespace App\Http\Controllers;

use App\Models\EventMatch;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    /**
     * Display matches page
     */
    public function index(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $query = EventMatch::with(['event.ticketCategories'])
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->whereDate('match_date', '>=', $today) // Only show upcoming/current matches (exclude expired)
            ->where(function ($q) use ($today) {
                // Only show matches where sales have started (sales_start_date is null or <= today)
                $q->whereNull('sales_start_date')
                  ->orWhereDate('sales_start_date', '<=', $today);
            });

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('home_team', 'like', "%{$search}%")
                  ->orWhere('away_team', 'like', "%{$search}%")
                  ->orWhereHas('event', function ($eventQuery) use ($search) {
                      $eventQuery->where('name', 'like', "%{$search}%")
                                 ->orWhere('format', 'like', "%{$search}%")
                                 ->orWhere('location', 'like', "%{$search}%");
                  })
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Liga/Format filter
        if ($request->has('liga') && $request->liga) {
            $query->whereHas('event', function ($q) use ($request) {
                $q->where('format', $request->liga);
            });
        }

        // Date filter
        if ($request->has('tanggal') && $request->tanggal) {
            $now = Carbon::now('Asia/Jakarta');
            switch ($request->tanggal) {
                case 'this-week':
                    $query->whereBetween('match_date', [
                        $now->copy()->startOfWeek()->format('Y-m-d'),
                        $now->copy()->endOfWeek()->format('Y-m-d')
                    ]);
                    break;
                case 'next-week':
                    $nextWeek = $now->copy()->addWeek();
                    $query->whereBetween('match_date', [
                        $nextWeek->copy()->startOfWeek()->format('Y-m-d'),
                        $nextWeek->copy()->endOfWeek()->format('Y-m-d')
                    ]);
                    break;
                case 'this-month':
                    $query->whereMonth('match_date', $now->month)
                          ->whereYear('match_date', $now->year);
                    break;
            }
        }

        $matches = $query->orderBy('match_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get()
            ->map(function ($match) {
                $match->formatted_date_display = $match->formatted_date;
                $match->venue_display = $match->venue ?? $match->event->location;
                // Calculate min price for sorting
                $match->min_price = $match->event->ticketCategories->min('price') ?? 0;
                // Add sales status
                $match->is_sales_active = $match->isSalesActive();
                $match->sales_status_message = $match->getSalesStatusMessage();
                return $match;
            });

        // Price filter - sort after getting results
        if ($request->has('harga') && $request->harga) {
            if ($request->harga === 'low') {
                $matches = $matches->sortBy('min_price')->values();
            } elseif ($request->harga === 'high') {
                $matches = $matches->sortByDesc('min_price')->values();
            }
        }

        // Get unique formats for filter dropdown (only from matches that are visible)
        $formats = EventMatch::with('event')
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->whereDate('match_date', '>=', $today) // Only show upcoming/current matches (exclude expired)
            ->where(function ($q) use ($today) {
                // Only show matches where sales have started (sales_start_date is null or <= today)
                $q->whereNull('sales_start_date')
                  ->orWhereDate('sales_start_date', '<=', $today);
            })
            ->get()
            ->pluck('event.format')
            ->unique()
            ->filter()
            ->values();

        return view('matches', compact('matches', 'formats'));
    }
}


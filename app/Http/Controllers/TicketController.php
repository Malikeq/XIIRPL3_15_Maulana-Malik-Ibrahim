<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /**
     * Validate/Check-in ticket by QR code or ticket code
     */
    public function validateTicket(Request $request)
    {
        $validated = $request->validate([
            'ticket_code' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $ticket = Ticket::with([
                'transaction.user',
                'ticketCategory.event.matches',
            ])->where('ticket_code', $validated['ticket_code'])->first();
            
            // Ensure event is loaded
            if ($ticket && $ticket->ticketCategory) {
                $ticket->ticketCategory->load('event');
            }

            if (!$ticket) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tiket tidak ditemukan',
                ], 404);
            }

            if ($ticket->transaction->status !== 'success') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tiket belum dibayar atau transaksi tidak valid.',
                ], 400);
            }

            // Check if ticket already used
            if ($ticket->status === 'used') {
                $match = $ticket->ticketCategory->event->matches->first();
                $matchName = $match ? ($match->home_team . ' vs ' . $match->away_team) : 'N/A';
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tiket sudah digunakan',
                    'data' => [
                        'ticket_owner' => $ticket->transaction->user->name,
                        'event' => $ticket->ticketCategory->event->name,
                        'match' => $matchName,
                        'gate' => $ticket->gate ?? 'North Gate A',
                        'scanned_at' => $ticket->scanned_at,
                    ],
                ], 400);
            }

            // Check if ticket is sold (or reserved but paid)
            if (!in_array($ticket->status, ['sold', 'reserved'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tiket tidak valid. Status: ' . $ticket->status,
                ], 400);
            }

            // Authorization check: If user is petugas, verify they are assigned to this event
            $user = Auth::user();
            if ($user->role === 'petugas') {
                // Get event from ticket - use event_id directly from ticket_category for consistency
                $ticketCategory = $ticket->ticketCategory;
                if (!$ticketCategory || !$ticketCategory->event_id) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data kategori tiket tidak valid.',
                    ], 400);
                }
                
                $ticketEventId = $ticketCategory->event_id;
                $ticketEvent = $ticketCategory->event;
                
                // Debug logging
                Log::info('Ticket validation - Petugas check', [
                    'user_email' => $user->email,
                    'user_id' => $user->id,
                    'user_role' => $user->role,
                    'ticket_category_id' => $ticketCategory->id,
                    'ticket_event_id' => $ticketEventId,
                    'ticket_event_id_from_relation' => $ticketEvent ? $ticketEvent->id : null,
                    'ticket_event_name' => $ticketEvent ? $ticketEvent->name : 'N/A',
                ]);

                // Get all assigned events for this user (staff) - use direct query to event_staff table
                $assignedEventIds = DB::table('event_staff')
                    ->where('user_id', $user->id)
                    ->pluck('event_id')
                    ->toArray();
                
                // Also get event names for better error message using User model relation
                $assignedEventsCollection = $user->assignedEvents()->get();
                $assignedEventNames = $assignedEventsCollection->pluck('name')->toArray();
                
                // Debug logging
                Log::info('Ticket validation - Staff events check', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'assigned_event_ids_from_pivot' => $assignedEventIds,
                    'assigned_event_names' => $assignedEventNames,
                    'ticket_event_id' => $ticketEventId,
                    'ticket_event_name' => $ticketEvent ? $ticketEvent->name : 'N/A',
                    'is_assigned' => in_array($ticketEventId, $assignedEventIds),
                ]);
                
                // Check if staff is assigned to this event using direct event_id comparison
                $isAssigned = in_array($ticketEventId, $assignedEventIds);
                
                if (!$isAssigned) {
                    // If staff has no assigned events, provide helpful message
                    if (empty($assignedEventIds)) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Anda belum ditugaskan ke event manapun. Silakan hubungi administrator untuk menugaskan Anda ke event "' . ($ticketEvent ? $ticketEvent->name : 'N/A') . '".',
                        ], 403);
                    }
                    
                    $assignedEventsText = 'Event yang ditugaskan kepada Anda: ' . implode(', ', $assignedEventNames);
                    
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Event tidak sesuai dengan penugasan Anda. Tiket ini berasal dari event "' . ($ticketEvent ? $ticketEvent->name : 'N/A') . '" yang tidak ditugaskan kepada Anda. ' . $assignedEventsText,
                    ], 403);
                }
            }

            // Get match info
            $match = $ticket->ticketCategory->event->matches->first();
            $matchName = $match ? ($match->home_team . ' vs ' . $match->away_team) : 'N/A';

            // Update ticket status
            $ticket->update([
                'status' => 'used',
                'scanned_at' => now(),
                'scanned_by' => Auth::id(),
                'used_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'ticket_code' => $ticket->ticket_code,
                'ticket_owner' => $ticket->transaction->user->name,
                'event' => $ticket->ticketCategory->event->name,
                'match' => $matchName,
                'gate' => $ticket->gate ?? 'North Gate A',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat validasi tiket',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get ticket details by code
     */
    public function show($ticketCode)
    {
        $ticket = Ticket::with([
            'transaction.user',
            'ticketCategory.event.matches',
        ])->where('ticket_code', $ticketCode)->firstOrFail();

        $match = $ticket->ticketCategory->event->matches->first();
        $matchName = $match ? ($match->home_team . ' vs ' . $match->away_team) : 'N/A';

        return response()->json([
            'status' => 'success',
            'data' => [
                'ticket_code' => $ticket->ticket_code,
                'ticket_owner' => $ticket->transaction->user->name,
                'event' => $ticket->ticketCategory->event->name,
                'match' => $matchName,
                'gate' => $ticket->gate ?? 'North Gate A',
                'status' => $ticket->status,
                'qr_code_url' => $ticket->qr_code_url,
            ],
        ]);
    }

    /**
     * Download ticket QR code for the authenticated user
     */
    public function downloadQr(Ticket $ticket)
    {
        $ticket->load('transaction');

        if ($ticket->transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tiket ini.');
        }

        if (!$ticket->qr_code) {
            $ticket->generateQrCode();
        }

        if (!Storage::disk('public')->exists($ticket->qr_code)) {
            $ticket->generateQrCode();
        }

        if (!Storage::disk('public')->exists($ticket->qr_code)) {
            abort(404, 'QR code tidak tersedia.');
        }

        $filename = $ticket->ticket_code . '.svg';

        return Storage::disk('public')->download($ticket->qr_code, $filename);
    }
}


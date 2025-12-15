<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class PetugasReportsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get staff member's assigned events
        $assignedEvents = $user->assignedEvents()->with('matches')->get();
        $eventIds = $assignedEvents->pluck('id');

        // Get all tickets from assigned events
        $allTickets = Ticket::whereHas('ticketCategory', function ($query) use ($eventIds) {
            $query->whereIn('event_id', $eventIds);
        })
            ->with(['ticketCategory', 'transaction.user', 'transaction.match'])
            ->get();

        // Separate scanned and unscanned tickets
        $scannedTickets = $allTickets->whereNotNull('scanned_at');
        $unscannedTickets = $allTickets->whereNull('scanned_at');

        // Calculate statistics
        $totalScanned = $scannedTickets->count();
        $totalUnscanned = $unscannedTickets->count();
        $totalTickets = $allTickets->count();
        $scanPercentage = $totalTickets > 0 ? round(($totalScanned / $totalTickets) * 100, 1) : 0;

        return view('petugas.reports', compact(
            'assignedEvents',
            'scannedTickets',
            'unscannedTickets',
            'totalScanned',
            'totalUnscanned',
            'totalTickets',
            'scanPercentage'
        ));
    }

    public function exportPdf()
    {
        $user = Auth::user();

        // Get staff member's assigned events
        $assignedEvents = $user->assignedEvents()->with('matches')->get();
        $eventIds = $assignedEvents->pluck('id');

        // Get all tickets from assigned events
        $allTickets = Ticket::whereHas('ticketCategory', function ($query) use ($eventIds) {
            $query->whereIn('event_id', $eventIds);
        })
            ->with(['ticketCategory', 'transaction.user', 'transaction.match', 'scanner'])
            ->get();

        // Separate scanned and unscanned tickets  
        $scannedTickets = $allTickets->whereNotNull('scanned_at')->sortByDesc('scanned_at');
        $unscannedTickets = $allTickets->whereNull('scanned_at')->sortBy('ticket_code');

        // Calculate statistics
        $totalScanned = $scannedTickets->count();
        $totalUnscanned = $unscannedTickets->count();
        $totalTickets = $allTickets->count();
        $scanPercentage = $totalTickets > 0 ? round(($totalScanned / $totalTickets) * 100, 1) : 0;

        // Generate PDF
        $pdf = PDF::loadView('petugas.petugas-report-pdf', compact(
            'user',
            'assignedEvents',
            'scannedTickets',
            'unscannedTickets',
            'totalScanned',
            'totalUnscanned',
            'totalTickets',
            'scanPercentage'
        ));

        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Generate filename
        $filename = 'petugas-report-' . $user->id . '-' . now()->format('Ymd-His') . '.pdf';

        // Download PDF
        return $pdf->download($filename);
    }
}

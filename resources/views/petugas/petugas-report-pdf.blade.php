<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Petugas - FootTicket</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            margin: 1.8cm 3cm 2.2cm 3cm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            font-size: 10px;
            color: #1f2937;
            line-height: 1.6;
            background: #ffffff;
            margin: 0;
            padding: 0 8mm;
        }

        /* Header Styles */
        .header {
            background: #ffffff;
            padding-bottom: 15px;
            margin-bottom: 30px;
            border-bottom: 4px solid #000000;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-left {
            width: 35%;
            verticalalign: middle;
        }

        .header-right {
            width: 65%;
            text-align: center;
            vertical-align: middle;
        }

        .logo-box {
            background-color: #1f4d3e;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            display: inline-block;
            white-space: nowrap;
        }

        .logo-plus {
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            margin-right: 8px;
            vertical-align: middle;
            line-height: 1;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 800;
            vertical-align: middle;
            line-height: 1;
        }

        .company-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #000000;
            margin-bottom: 5px;
        }

        .company-address {
            font-size: 11px;
            line-height: 1.4;
            color: #000000;
        }

        .report-info {
            margin-top: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .report-title {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .staff-info-box {
            background: #ffffff;
            border: 2px solid #1f4d3e;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .staff-name {
            font-size: 16px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 10px;
            color: #1f4d3e;
            text-transform: uppercase;
        }

        .staff-details {
            display: table;
            width: 100%;
        }

        .staff-detail-item {
            display: table-cell;
            width: 50%;
            text-align: center;
            font-size: 9px;
            padding: 5px;
            border-right: 1px solid #e2e8f0;
        }

        .staff-detail-item:last-child {
            border-right: none;
        }

        .staff-detail-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 2px;
            text-transform: uppercase;
            font-size: 8px;
        }

        .staff-detail-value {
            font-weight: 700;
            color: #1f2937;
        }

        /* Summary Cards */
        .summary-cards {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-collapse: separate;
            border-spacing: 14px;
        }

        .summary-card {
            display: table-cell;
            width: 33.33%;
            background: #ffffff;
            border: 2px solid #1f4d3e;
            border-radius: 8px;
            padding: 18px 16px;
            text-align: center;
            vertical-align: top;
        }

        .summary-label {
            font-size: 9px;
            color: #1f2937;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .summary-value {
            font-size: 20px;
            font-weight: 900;
            color: #1f4d3e;
            line-height: 1.1;
        }

        /* Section Styles */
        .section {
            margin-bottom: 35px;
        }

        /* Force new page for unscanned tickets section */
        .section-new-page {
            page-break-before: always;
            margin-top: 60px;
            padding-top: 0;
        }

        .section-header {
            background: #1f4d3e;
            color: white;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 0;
        }

        .section-content {
            padding: 20px 0 0 0;
            background: #ffffff;
        }

        /* Table Page - Manual pagination container */
        .table-page {
            margin-top: 60px;
            padding-top: 40px;
            page-break-before: always;
        }

        .table-page:first-child {
            margin-top: 0;
            padding-top: 0;
            page-break-before: auto;
        }

        /* Clean Modern Table Styles - No Outer Borders */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            border: none !important;
        }

        .report-table th,
        .report-table td {
            padding: 10px 8px;
            border: none !important;
            border-bottom: 1px solid #e0e0e0;
            font-size: 9px;
        }

        .report-table thead th {
            border-bottom: 2px solid #1f4d3e !important;
            background: #f9f9f9;
            font-weight: 700;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 8px;
        }

        thead {
            display: table-header-group;
        }

        tbody {
            display: table-row-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .report-table tbody tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: 700;
        }

        .text-primary {
            color: #1f4d3e;
            font-weight: 700;
        }

        /* Summary Row */
        .summary-row {
            background: #f9f9f9 !important;
            font-weight: 700;
            border-top: 2px solid #1f4d3e !important;
            page-break-inside: avoid;
        }

        .summary-row td {
            padding: 15px 8px !important;
            font-size: 10px;
            border-bottom: none !important;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-scanned {
            background: #1f4d3e;
            color: #ffffff;
        }

        .badge-unscanned {
            background: #e5e7eb;
            color: #1f2937;
        }

        /* Number Formatting */
        .number {
            font-weight: 600;
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
            font-style: italic;
            font-size: 10px;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 60px;
            page-break-inside: avoid;
            page-break-before: auto;
            padding: 25px 0;
            text-align: right;
        }

        .signature-inner {
            display: inline-block;
            vertical-align: middle;
            text-align: left;
            font-size: 10px;
        }

        .signature-location-date {
            font-weight: 400;
            color: #1f2937;
            margin-bottom: 2px;
        }

        .signature-role {
            font-weight: 400;
            color: #1f2937;
            margin-bottom: 40px;
        }

        .signature-line {
            border-top: 2px solid #1f2937;
            width: 200px;
            margin-top: 40px;
        }
    </style>
</head>

<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="logo-box">
                        <span class="logo-plus">+</span>
                        <span class="logo-text">FootTicket</span>
                    </div>
                </td>
                <td class="header-right">
                    <div class="company-name">FootTicket</div>
                    <div class="company-address">
                        Alamanda Bali 5th Floor, Jl. Bypass Ngurah Rai No. 67<br>
                        Br. Kerthayasa, Kedonganan, Kuta, Badung, Bali 80361<br>
                        Indonesia
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <h2 class="report-title">Laporan Petugas</h2>
    </div>

    <div class="staff-info-box">
        <div class="staff-name">{{ $user->name }}</div>
        <div class="staff-details">
            <div class="staff-detail-item">
                <div class="staff-detail-label">Email</div>
                <div class="staff-detail-value">{{ $user->email }}</div>
            </div>
            <div class="staff-detail-item">
                <div class="staff-detail-label">Tanggal Laporan</div>
                <div class="staff-detail-value">{{ now()->format('d M Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-label">Tiket Tervalidasi</div>
            <div class="summary-value number">{{ number_format($totalScanned, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Tiket Belum Tervalidasi</div>
            <div class="summary-value number">{{ number_format($totalUnscanned, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Persentase Validasi</div>
            <div class="summary-value number">{{ number_format($scanPercentage, 1) }}%</div>
        </div>
    </div>

    <!-- Scanned Tickets Table with Pagination -->
    @if(count($scannedTickets) > 0)
        <div class="section">
            <div class="section-header">Tiket Tervalidasi ({{ number_format($totalScanned, 0, ',', '.') }})</div>
            <div class="section-content">
                @php
                    $rowsPerPage = 6;
                    $scannedChunks = $scannedTickets->chunk($rowsPerPage);
                    $totalScannedChunks = $scannedChunks->count();
                    $globalIndex = 0;
                @endphp

                @foreach($scannedChunks as $chunkIndex => $chunk)
                    <div class="table-page">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th style="width: 4%;" class="text-center">No</th>
                                    <th style="width: 15%;">Kode Tiket</th>
                                    <th style="width: 18%;">Pemilik</th>
                                    <th style="width: 20%;">Event/Match</th>
                                    <th style="width: 15%;">Kategori</th>
                                    <th style="width: 18%;" class="text-center">Waktu Validasi</th>
                                    <th style="width: 10%;" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chunk as $ticket)
                                    @php $globalIndex++; @endphp
                                    <tr>
                                        <td class="text-center text-bold">{{ $globalIndex }}</td>
                                        <td class="number">{{ $ticket->ticket_code }}</td>
                                        <td>{{ $ticket->transaction->user->name ?? '-' }}</td>
                                        <td>
                                            @if($ticket->transaction->match)
                                                {{ $ticket->transaction->match->home_team }} vs
                                                {{ $ticket->transaction->match->away_team }}
                                            @else
                                                {{ $ticket->ticketCategory->event->name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $ticket->ticketCategory->name ?? '-' }}</td>
                                        <td class="text-center">
                                            {{ $ticket->scanned_at ? $ticket->scanned_at->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-scanned">Scanned</span>
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Show total only in the last table --}}
                                @if($chunkIndex === $totalScannedChunks - 1)
                                    <tr class="summary-row">
                                        <td colspan="6" class="text-right text-bold">TOTAL TERVALIDASI:</td>
                                        <td class="text-center number text-primary">{{ number_format($totalScanned, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Unscanned Tickets Table with Pagination (NEW PAGE) -->
    @if(count($unscannedTickets) > 0)
        <div class="section section-new-page">
            <div class="section-header">Tiket Belum Tervalidasi ({{ number_format($totalUnscanned, 0, ',', '.') }})</div>
            <div class="section-content">
                @php
                    $rowsPerPage = 13;
                    $unscannedChunks = $unscannedTickets->chunk($rowsPerPage);
                    $totalUnscannedChunks = $unscannedChunks->count();
                    $globalIndex = 0;
                @endphp

                @foreach($unscannedChunks as $chunkIndex => $chunk)
                    <div class="table-page">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th style="width: 4%;" class="text-center">No</th>
                                    <th style="width: 15%;">Kode Tiket</th>
                                    <th style="width: 18%;">Pemilik</th>
                                    <th style="width: 20%;">Event/Match</th>
                                    <th style="width: 18%;">Kategori</th>
                                    <th style="width: 15%;" class="text-center">Tanggal Pembelian</th>
                                    <th style="width: 10%;" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chunk as $ticket)
                                    @php $globalIndex++; @endphp
                                    <tr>
                                        <td class="text-center text-bold">{{ $globalIndex }}</td>
                                        <td class="number">{{ $ticket->ticket_code }}</td>
                                        <td>{{ $ticket->transaction->user->name ?? '-' }}</td>
                                        <td>
                                            @if($ticket->transaction->match)
                                                {{ $ticket->transaction->match->home_team }} vs
                                                {{ $ticket->transaction->match->away_team }}
                                            @else
                                                {{ $ticket->ticketCategory->event->name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $ticket->ticketCategory->name ?? '-' }}</td>
                                        <td class="text-center">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-unscanned">Belum Scan</span>
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Show total only in the last table --}}
                                @if($chunkIndex === $totalUnscannedChunks - 1)
                                    <tr class="summary-row">
                                        <td colspan="6" class="text-right text-bold">TOTAL BELUM TERVALIDASI:</td>
                                        <td class="text-center number text-primary">
                                            {{ number_format($totalUnscanned, 0, ',', '.') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        @php
            $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $tanggal = now()->format('j');
            $bulan = $bulanIndo[now()->format('n') - 1];
            $tahun = now()->format('Y');
        @endphp
        <div class="signature-inner">
            <div class="signature-location-date">Bali, {{ $tanggal }} {{ $bulan }} {{ $tahun }}</div>
            <div class="signature-role">Petugas</div>
            <div class="signature-line"></div>
        </div>
    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Pertandingan - FootTicket</title>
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
            vertical-align: middle;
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
            margin: 20px 0;
            text-align: center;
        }

        .report-title {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .match-info-box {
            background: #ffffff;
            border: 2px solid #1f4d3e;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .match-teams {
            font-size: 16px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 10px;
            color: #1f4d3e;
            text-transform: uppercase;
        }

        .match-details {
            display: table;
            width: 100%;
        }

        .match-detail-item {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            font-size: 9px;
            padding: 5px;
            border-right: 1px solid #e2e8f0;
        }

        .match-detail-item:last-child {
            border-right: none;
        }

        .match-detail-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 2px;
            text-transform: uppercase;
            font-size: 8px;
        }

        .match-detail-value {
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
            padding: 20px 0 0;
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

        /* Table Styles */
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

        .badge-success {
            background: #1f4d3e;
            color: #ffffff;
        }

        .badge-pending {
            background: #e5e7eb;
            color: #1f2937;
        }

        .badge-failed {
            background: #000000;
            color: #ffffff;
        }

        /* Number Formatting */
        .number {
            font-weight: 600;
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 35px;
            color: #6b7280;
            font-style: italic;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 60px;
            text-align: right;
        }

        .signature-inner {
            display: inline-block;
            text-align: left;
        }

        .signature-location-date {
            font-size: 10px;
            font-weight: 400;
            color: #1f2937;
            margin-bottom: 2px;
        }

        .signature-role {
            font-size: 10px;
            font-weight: 400;
            color: #1f2937;
            margin-bottom: 60px;
        }

        .signature-line {
            width: 200px;
            border-top: 2px solid #1f2937;
        }
    </style>
</head>

<body>
    <!-- Header -->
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
                        Br. Kerthayasa, Kedonganan, Kuta, Badung, Bali 80361
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <h2 class="report-title">Laporan Penjualan Pertandingan</h2>
    </div>

    <!-- Match Info -->
    <div class="match-info-box">
        <div class="match-teams">
            {{ $match->home_team }} vs {{ $match->away_team }}
        </div>
        <div class="match-details">
            <div class="match-detail-item">
                <div class="match-detail-label">Event</div>
                <div class="match-detail-value">{{ $match->event->name }}</div>
            </div>
            <div class="match-detail-item">
                <div class="match-detail-label">Venue</div>
                <div class="match-detail-value">{{ $match->venue ?? $match->event->location }}</div>
            </div>
            <div class="match-detail-item">
                <div class="match-detail-label">Date</div>
                <div class="match-detail-value">{{ $match->match_date->format('d M Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-label">Total Tiket Terjual</div>
            <div class="summary-value number">{{ number_format($totalTicketsSold, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Pendapatan</div>
            <div class="summary-value number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Transaksi</div>
            <div class="summary-value number">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Transaction Details -->
    <div class="section">
        <div class="section-header">Detail Transaksi</div>
        <div class="section-content">
            @php
                // Manual pagination settings
                $rowsPerPage = 6; // Safe number for PDF rendering
                $transactionChunks = $transactions->chunk($rowsPerPage);
                $totalChunks = $transactionChunks->count();
                $globalIndex = 0;
            @endphp

            @if(count($transactions) > 0)
                @foreach($transactionChunks as $chunkIndex => $chunk)
                    <div class="table-page">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th style="width: 3%;" class="text-center">No</th>
                                    <th style="width: 11%;">ID Transaksi</th>
                                    <th style="width: 10%;">Tanggal</th>
                                    <th style="width: 15%;">Nama Pembeli</th>
                                    <th style="width: 13%;">Kategori Tiket</th>
                                    <th style="width: 7%;" class="text-center">Qty</th>
                                    <th style="width: 13%;" class="text-right">Harga Satuan</th>
                                    <th style="width: 15%;" class="text-right">Total</th>
                                    <th style="width: 13%;" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chunk as $transaction)
                                    @php $globalIndex++; @endphp
                                    <tr>
                                        <td class="text-center text-bold">{{ $globalIndex }}</td>
                                        <td class="number">{{ $transaction->transaction_code }}</td>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $transaction->user->name }}</td>
                                        <td>{{ $transaction->tickets->first()->ticketCategory->name ?? '-' }}</td>
                                        <td class="text-center number">{{ $transaction->tickets->count() }}</td>
                                        <td class="text-right number">Rp {{ number_format($transaction->tickets->first()->price ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-right number text-primary">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if($transaction->status === 'success')
                                                <span class="badge badge-success">Success</span>
                                            @elseif($transaction->status === 'pending')
                                                <span class="badge badge-pending">Pending</span>
                                            @else
                                                <span class="badge badge-failed">{{ ucfirst($transaction->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                                @if($chunkIndex === $totalChunks - 1)
                                    <tr class="summary-row">
                                        <td colspan="5" class="text-right text-bold">TOTAL:</td>
                                        <td class="text-center number">{{ number_format($transactions->sum(function ($t) { return $t->tickets->count(); }), 0, ',', '.') }}</td>
                                        <td></td>
                                        <td class="text-right number text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @else
                <div class="table-page">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th style="width: 3%;" class="text-center">No</th>
                                <th style="width: 11%;">ID Transaksi</th>
                                <th style="width: 10%;">Tanggal</th>
                                <th style="width: 15%;">Nama Pembeli</th>
                                <th style="width: 13%;">Kategori Tiket</th>
                                <th style="width: 7%;" class="text-center">Qty</th>
                                <th style="width: 13%;" class="text-right">Harga Satuan</th>
                                <th style="width: 15%;" class="text-right">Total</th>
                                <th style="width: 13%;" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="9" class="no-data">Tidak ada data transaksi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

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
            <div class="signature-role">Administrator</div>
            <div class="signature-line"></div>
        </div>
    </div>
</body>
</html>
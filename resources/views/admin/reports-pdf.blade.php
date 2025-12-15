<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - FootTicket</title>
    <style>
        @page {
            margin: 18mm 30mm 22mm 30mm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1f2937;
            line-height: 1.6;
            background: #ffffff;
            margin: 0;
            padding: 0 8mm;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 28px 35px;
            margin: -18mm -30mm 30px -30mm;
            border-bottom: 6px solid #047857;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .header-top {
            text-align: center;
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.25);
            position: relative;
            z-index: 1;
        }

        .logo-section {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }

        .logo {
            font-size: 30px;
            font-weight: 900;
            color: white;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
            letter-spacing: 1.2px;
        }

        .logo .plus {
            display: inline-block;
            width: 42px;
            height: 42px;
            background: #ffffff !important;
            border: 3px solid #ffffff !important;
            border-radius: 10px;
            text-align: center;
            line-height: 36px;
            font-size: 30px;
            font-weight: 900;
            margin-right: 12px;
            vertical-align: middle;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            color: #10b981 !important;
        }

        .logo .footticket {
            font-size: 28px;
            vertical-align: middle;
            color: white;
            font-weight: 800;
        }

        .title-section {
            display: block;
            width: 100%;
            text-align: center;
            margin-bottom: 15px;
        }

        .report-title {
            font-size: 24px;
            font-weight: 900;
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header-info {
            display: block;
            width: 100%;
            text-align: center;
        }

        .header-info-item {
            font-size: 9.5px;
            opacity: 0.98;
            margin: 0 5px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        .header-info-item strong {
            font-weight: 800;
            opacity: 1;
            margin-right: 5px;
        }

        .header-bottom {
            display: table;
            width: 100%;
            margin-top: 12px;
            position: relative;
            z-index: 1;
        }

        .header-bottom-left {
            display: table-cell;
            vertical-align: middle;
            width: 50%;
        }

        .header-bottom-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 50%;
        }

        .subtitle {
            font-size: 11px;
            opacity: 0.98;
            font-weight: 600;
            margin: 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .period-info {
            font-size: 9.5px;
            opacity: 0.95;
            margin: 0;
            font-weight: 500;
            line-height: 1.8;
        }

        .period-info strong {
            font-weight: 700;
            opacity: 1;
        }

        /* Executive Summary */
        .executive-summary {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px 22px;
            margin-bottom: 25px;
            margin-top: 5px;
        }

        .executive-summary-title {
            font-size: 13px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 8px;
        }

        .executive-summary-content {
            font-size: 10px;
            color: #475569;
            line-height: 1.7;
            text-align: justify;
        }

        /* Stats Grid */
        .stats-container {
            margin-bottom: 32px;
            margin-top: 8px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 14px;
            margin-bottom: 0;
        }

        .stat-card {
            display: table-cell;
            width: 25%;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2.5px solid #10b981;
            border-radius: 10px;
            padding: 20px 16px;
            text-align: center;
            vertical-align: top;
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.15);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 60px;
            height: 60px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 50%;
        }

        .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-color: #3b82f6;
        }

        .stat-card:nth-child(2)::before {
            background: rgba(59, 130, 246, 0.1);
        }

        .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-color: #f59e0b;
        }

        .stat-card:nth-child(3)::before {
            background: rgba(245, 158, 11, 0.1);
        }

        .stat-card:nth-child(4) {
            background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
            border-color: #ec4899;
        }

        .stat-card:nth-child(4)::before {
            background: rgba(236, 72, 153, 0.1);
        }

        .stat-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.1;
            position: relative;
            z-index: 1;
        }

        .stat-change {
            font-size: 9px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 14px;
            display: inline-block;
            background: rgba(16, 185, 129, 0.2);
            color: #047857;
            position: relative;
            z-index: 1;
        }

        /* Section Styles */
        .section {
            margin-bottom: 38px;
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .section-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 14px 20px;
            border-radius: 8px 8px 0 0;
            font-size: 12.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .section-content {
            border: 2.5px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
            padding: 0;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }

        table thead {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        table th {
            padding: 13px 12px;
            text-align: left;
            font-weight: 800;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 1px solid rgba(255, 255, 255, 0.15);
        }

        table th:last-child {
            border-right: none;
        }

        table th.text-right {
            text-align: right;
        }

        table th.text-center {
            text-align: center;
        }

        table td {
            padding: 11px 12px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        table td:last-child {
            border-right: none;
        }

        table tbody tr {
            transition: background-color 0.2s;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        table tbody tr:hover {
            background-color: #f0fdf4;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: 800;
        }

        .text-emerald {
            color: #047857;
            font-weight: 700;
        }

        /* Summary Row */
        .summary-row {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) !important;
            font-weight: 800;
            border-top: 3px solid #10b981;
        }

        .summary-row td {
            padding: 14px 12px;
            font-size: 10.5px;
            border-top: 2px solid #10b981;
        }

        /* Footer */
        .footer {
            margin-top: 55px;
            padding-top: 28px;
            border-top: 4px solid #e5e7eb;
            text-align: center;
            color: #64748b;
            font-size: 9px;
            page-break-inside: avoid;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 28px 20px;
            border-radius: 8px;
        }

        .footer p {
            margin-bottom: 6px;
        }

        .footer .copyright {
            font-weight: 700;
            color: #334155;
            font-size: 10px;
        }

        .footer .disclaimer {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #cbd5e1;
            font-size: 8px;
            color: #94a3b8;
            font-style: italic;
        }

        /* Page Break */
        .page-break {
            page-break-after: always;
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
            font-style: italic;
            font-size: 10px;
        }

        /* Number Formatting */
        .number {
            font-family: 'DejaVu Sans Mono', monospace;
            font-weight: 700;
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 14px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-success {
            background: #dcfce7;
            color: #047857;
            border: 1px solid #86efac;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        /* Rank Badge */
        .rank-badge {
            display: inline-block;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            font-size: 10px;
            font-weight: 800;
        }

        /* Divider */
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #e5e7eb 20%, #e5e7eb 80%, transparent 100%);
            margin: 25px 0;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="header-top">
            <div class="logo-section">
                <div class="logo">
                    <span class="plus">+</span>
                    <span class="footticket">FootTicket</span>
                </div>
            </div>
            <div class="title-section">
                <h1 class="report-title">Total Ticket Sales Report</h1>
                <p class="subtitle">Sistem Manajemen Tiket Sepak Bola</p>
            </div>
            <div class="header-bottom-right">
                <p class="period-info"><strong>Periode:</strong> {{ $period }}</p>
                <p class="period-info"><strong>Tanggal Laporan:</strong> {{ $report_date }}</p>
            </div>
        </div>
    </div>

    <!-- Ringkasan Total -->
    <div class="section">
        <div class="section-header">Ringkasan Total</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;">Metrik</th>
                        <th style="width: 50%;" class="text-right">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-bold">Total Pendapatan</td>
                        <td class="text-right number text-emerald">Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Total Tiket Terjual</td>
                        <td class="text-right number">{{ number_format($totalTicketsSold, 0, ',', '.') }} tiket</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tiket Terjual per Minggu -->
    <div class="section">
        <div class="section-header">Tiket Terjual per Minggu (4 Minggu Terakhir)</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40%;">Minggu</th>
                        <th style="width: 30%;" class="text-right">Tiket Terjual</th>
                        <th style="width: 30%;" class="text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ticketsPerWeek as $week)
                        <tr>
                            <td>{{ $week['week'] }}</td>
                            <td class="text-right number">{{ number_format($week['tickets'], 0, ',', '.') }}</td>
                            <td class="text-right number text-emerald">Rp {{ number_format($week['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="no-data">Tidak ada data</td>
                        </tr>
                    @endforelse
                    @if(count($ticketsPerWeek) > 0)
                        <tr class="summary-row">
                            <td class="text-right text-bold">TOTAL:</td>
                            <td class="text-right number">
                                {{ number_format(collect($ticketsPerWeek)->sum('tickets'), 0, ',', '.') }}
                            </td>
                            <td class="text-right number text-emerald">Rp
                                {{ number_format(collect($ticketsPerWeek)->sum('revenue'), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pendapatan per Event/Match -->
    <div class="section">
        <div class="section-header">Pendapatan per Event/Match</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;" class="text-center">No</th>
                        <th style="width: 25%;">Pertandingan</th>
                        <th style="width: 20%;">Event</th>
                        <th style="width: 15%;">Lokasi</th>
                        <th style="width: 10%;" class="text-center">Tanggal</th>
                        <th style="width: 12%;" class="text-right">Tiket Terjual</th>
                        <th style="width: 13%;" class="text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($revenuePerMatch as $index => $match)
                        <tr>
                            <td class="text-center text-bold">{{ $index + 1 }}</td>
                            <td class="text-bold">{{ $match['match'] }}</td>
                            <td>{{ $match['event'] }}</td>
                            <td>{{ $match['venue'] }}</td>
                            <td class="text-center">{{ $match['date'] }}</td>
                            <td class="text-right number">{{ number_format($match['tickets_sold'], 0, ',', '.') }}</td>
                            <td class="text-right number text-emerald">Rp
                                {{ number_format($match['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data">Tidak ada data pertandingan</td>
                        </tr>
                    @endforelse
                    @if(count($revenuePerMatch) > 0)
                        <tr class="summary-row">
                            <td colspan="5" class="text-right text-bold">TOTAL:</td>
                            <td class="text-right number">
                                {{ number_format(collect($revenuePerMatch)->sum('tickets_sold'), 0, ',', '.') }}
                            </td>
                            <td class="text-right number text-emerald">Rp
                                {{ number_format(collect($revenuePerMatch)->sum('revenue'), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Konversi Transaksi -->
    <div class="section">
        <div class="section-header">Konversi Transaksi (Success vs Failed)</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40%;">Status Transaksi</th>
                        <th style="width: 30%;" class="text-right">Jumlah</th>
                        <th style="width: 30%;" class="text-right">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-bold text-emerald">Success</td>
                        <td class="text-right number">{{ number_format($conversionData['success'], 0, ',', '.') }}</td>
                        <td class="text-right number text-emerald">
                            {{ number_format(($conversionData['success'] / $conversionData['total']) * 100, 1) }}%
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Pending</td>
                        <td class="text-right number">{{ number_format($conversionData['pending'], 0, ',', '.') }}</td>
                        <td class="text-right number">
                            {{ number_format(($conversionData['pending'] / $conversionData['total']) * 100, 1) }}%
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold" style="color: #dc2626;">Failed/Expired/Cancelled</td>
                        <td class="text-right number">{{ number_format($conversionData['failed'], 0, ',', '.') }}</td>
                        <td class="text-right number" style="color: #dc2626;">
                            {{ number_format(($conversionData['failed'] / $conversionData['total']) * 100, 1) }}%
                        </td>
                    </tr>
                    <tr class="summary-row">
                        <td class="text-right text-bold">TOTAL:</td>
                        <td class="text-right number">{{ number_format($conversionData['total'], 0, ',', '.') }}</td>
                        <td class="text-right number">100%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Metode Pembayaran -->
    <div class="section">
        <div class="section-header">Metode Pembayaran</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40%;">Metode Pembayaran</th>
                        <th style="width: 30%;" class="text-right">Jumlah Transaksi</th>
                        <th style="width: 30%;" class="text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paymentMethods as $method)
                        <tr>
                            <td class="text-bold">{{ $method['method'] }}</td>
                            <td class="text-right number">{{ number_format($method['count'], 0, ',', '.') }}</td>
                            <td class="text-right number text-emerald">Rp {{ number_format($method['total'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="no-data">Tidak ada data metode pembayaran</td>
                        </tr>
                    @endforelse
                    @if(count($paymentMethods) > 0)
                        <tr class="summary-row">
                            <td class="text-right text-bold">TOTAL:</td>
                            <td class="text-right number">
                                {{ number_format(collect($paymentMethods)->sum('count'), 0, ',', '.') }}
                            </td>
                            <td class="text-right number text-emerald">Rp
                                {{ number_format(collect($paymentMethods)->sum('total'), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Insight -->
    <div class="section">
        <div class="section-header">Insight & Analisis</div>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">Kategori Insight</th>
                        <th style="width: 70%;">Informasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-bold">Match Paling Laris</td>
                        <td>
                            @if($bestSellingMatch)
                                <strong>{{ $bestSellingMatch['match'] }}</strong> -
                                {{ number_format($bestSellingMatch['tickets_sold'], 0, ',', '.') }} tiket terjual -
                                Rp {{ number_format($bestSellingMatch['revenue'], 0, ',', '.') }}
                            @else
                                Tidak ada data
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Jam Transaksi Paling Ramai</td>
                        <td>
                            @if(count($peakHours) > 0)
                                @foreach($peakHours->take(3) as $hour)
                                    <strong>{{ $hour['hour'] }}</strong> ({{ $hour['count'] }} transaksi, Rp
                                    {{ number_format($hour['revenue'], 0, ',', '.') }})@if(!$loop->last), @endif
                                @endforeach
                            @else
                                Tidak ada data
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Metode Bayar Paling Sering</td>
                        <td>
                            @if(count($paymentMethods) > 0)
                                <strong>{{ $paymentMethods->first()['method'] }}</strong> -
                                {{ number_format($paymentMethods->first()['count'], 0, ',', '.') }} transaksi -
                                Rp {{ number_format($paymentMethods->first()['total'], 0, ',', '.') }}
                            @else
                                Tidak ada data
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Tingkat Konversi</td>
                        <td>
                            <strong>{{ number_format($conversionData['success_rate'], 1) }}%</strong>
                            ({{ number_format($conversionData['success'], 0, ',', '.') }} dari
                            {{ number_format($conversionData['total'], 0, ',', '.') }} transaksi berhasil)
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Laporan ini dihasilkan secara otomatis oleh sistem FootTicket</strong></p>
        <p class="copyright">© {{ date('Y') }} FootTicket. Hak cipta dilindungi.</p>
        <div class="disclaimer">
            Dokumen ini bersifat rahasia dan hanya untuk penggunaan internal.
            Informasi yang terkandung dalam laporan ini tidak boleh disebarluaskan tanpa izin resmi.
        </div>
    </div>
</body>

</html>
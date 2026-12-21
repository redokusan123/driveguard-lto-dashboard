<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DriveGuard LTO Violation Report</title>
    <style>
        @page {
            margin: 28px 30px 45px 30px;
        }

        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1E293B;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        /* Header Banner */
        .header-banner {
            background-color: #1C2434;
            color: #FFFFFF;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            border: 2px solid #465FFF;
            object-fit: cover;
        }

        .brand-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.3px;
            color: #FFFFFF;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #94A3B8;
            margin: 2px 0 0 0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .report-meta {
            text-align: right;
            font-size: 10px;
            color: #CBD5E1;
        }

        .report-badge {
            display: inline-block;
            background-color: #465FFF;
            color: #FFFFFF;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .filter-badge {
            display: inline-block;
            background-color: #F59E0B;
            color: #FFFFFF;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        /* KPI Summary Cards */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 -10px 18px -10px;
        }

        .kpi-card {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-top: 3px solid #465FFF;
            border-radius: 6px;
            padding: 10px 14px;
            width: 33.33%;
        }

        .kpi-card.red {
            border-top-color: #EF4444;
        }

        .kpi-card.amber {
            border-top-color: #F59E0B;
        }

        .kpi-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748B;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kpi-value {
            font-size: 18px;
            font-weight: bold;
            color: #0F172A;
            margin-top: 4px;
        }

        /* Section Title */
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0F172A;
            margin: 0 0 8px 0;
            padding-bottom: 4px;
            border-bottom: 1.5px solid #E2E8F0;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .data-table thead th {
            background-color: #F1F5F9;
            color: #475569;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            padding: 9px 10px;
            border-top: 1px solid #CBD5E1;
            border-bottom: 1.5px solid #CBD5E1;
        }

        .data-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #E2E8F0;
            vertical-align: middle;
            font-size: 10px;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .driver-name {
            font-weight: bold;
            color: #0F172A;
        }

        .driver-sub {
            font-size: 8.5px;
            color: #64748B;
            margin-top: 2px;
        }

        .badge-violation {
            display: inline-block;
            font-size: 8.5px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 10px;
        }

        .gps-muted {
            color: #94A3B8;
            font-style: italic;
            font-size: 9px;
        }

        /* Signatory Section */
        .signatory-table {
            width: 100%;
            margin-top: 28px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signatory-box {
            width: 45%;
            vertical-align: top;
        }

        .sig-line {
            border-bottom: 1px solid #334155;
            margin-top: 32px;
            margin-bottom: 5px;
            width: 85%;
        }

        .sig-name {
            font-weight: bold;
            font-size: 10px;
            color: #0F172A;
        }

        .sig-role {
            font-size: 9px;
            color: #64748B;
        }

        /* Fixed Footer */
        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            height: 20px;
            font-size: 8.5px;
            color: #94A3B8;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/logo.jpg');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $totalLogs = $logs->count();
        $uniqueDrivers = $logs->pluck('driver_id')->unique()->count();
        $avgSpeed = $totalLogs > 0 ? number_format($logs->avg('speed'), 1) : '0.0';
    @endphp

    <!-- Top Dark Header Banner -->
    <div class="header-banner">
        <table class="header-table">
            <tr>
                <td style="width: 58px; vertical-align: middle;">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo">
                    @endif
                </td>
                <td style="vertical-align: middle;">
                    <p class="brand-title">DriveGuard Telemetry Violation Report</p>
                    <p class="brand-subtitle">Land Transportation Office • Mati District Office (Region XI)</p>
                </td>
                <td class="report-meta" style="vertical-align: middle;">
                    <span class="report-badge">{{ $rangeLabel ?? 'All Time' }}</span><br>
                    @if(!empty($search))
                        <span class="filter-badge">Filtered by: "{{ $search }}"</span><br>
                    @endif
                    <strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}<br>
                    <strong>Prepared By:</strong> {{ Auth::user()->name ?? 'LTO Admin' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- KPI Summary Strip -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card red">
                <div class="kpi-label">Total Logged Violations</div>
                <div class="kpi-value">{{ number_format($totalLogs) }}</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Flagged PUV Drivers</div>
                <div class="kpi-value">{{ number_format($uniqueDrivers) }}</div>
            </td>
            <td class="kpi-card amber">
                <div class="kpi-label">Average Recorded Speed</div>
                <div class="kpi-value">{{ $avgSpeed }} <span style="font-size: 11px; font-weight: normal; color: #64748B;">km/h</span></div>
            </td>
        </tr>
    </table>

    <!-- Violation Logs Table -->
    <p class="section-title">Detailed Telemetry Incident Logs</p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 19%;">Timestamp</th>
                <th style="width: 26%;">Driver & Vehicle</th>
                <th style="width: 21%;">Violation Type</th>
                <th style="width: 12%;">Speed</th>
                <th style="width: 22%;">GPS Coordinates</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                @php
                    $type = $log->violation_type ?? '';
                    $pdfBadgeStyle = match(true) {
                        str_starts_with($type, 'Unmonitored Driving Attempt') => 'background-color:#FEF3C7;color:#92400E;border:1px solid #FCD34D;',
                        str_starts_with($type, 'Shift Ended / Driver Logged Out') => 'background-color:#DBEAFE;color:#1E40AF;border:1px solid #93C5FD;',
                        str_starts_with($type, 'Monitoring Interrupted') => 'background-color:#FFE4E6;color:#9F1239;border:1px solid #FDA4AF;',
                        default => 'background-color:#FEE2E2;color:#B91C1C;border:1px solid #FECACA;',
                    };
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($log->recorded_at)->format('M d, Y h:i A') }}</td>
                    <td>
                        <div class="driver-name">{{ $log->driver->name ?? 'Unknown Driver' }}</div>
                        <div class="driver-sub">
                            {{ $log->driver->license_number ?? 'No License' }}
                            @if(!empty($log->driver->plate_number))
                                • {{ $log->driver->plate_number }}
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge-violation" style="{{ $pdfBadgeStyle }}">{{ $log->violation_type }}</span>
                    </td>
                    <td><strong>{{ number_format($log->speed, 1) }}</strong> km/h</td>
                    <td>
                        @if($log->gps_latitude != 0 && $log->gps_longitude != 0)
                            {{ number_format($log->gps_latitude, 5) }}, {{ number_format($log->gps_longitude, 5) }}
                        @else
                            <span class="gps-muted">No GPS Lock</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #64748B;">
                        No violation logs recorded for the selected period{{ !empty($search) ? ' and search filter' : '' }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Official Signatory Block -->
    <table class="signatory-table">
        <tr>
            <td class="signatory-box">
                <div style="font-size: 9px; color: #64748B; text-transform: uppercase;">Prepared & Verified By:</div>
                <div class="sig-line"></div>
                <div class="sig-name">{{ Auth::user()->name ?? 'LTO Telemetry Administrator' }}</div>
                <div class="sig-role">DriveGuard System Operator, LTO Mati</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signatory-box">
                <div style="font-size: 9px; color: #64748B; text-transform: uppercase;">Noted & Approved By:</div>
                <div class="sig-line"></div>
                <div class="sig-name">District Office Head</div>
                <div class="sig-role">Land Transportation Office - Mati City</div>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>DriveGuard Edge-IoT Drowsiness Monitoring & Enforcement System</td>
                <td style="text-align: right;">Official System-Generated Report • Confidential</td>
            </tr>
        </table>
    </div>

</body>
</html>
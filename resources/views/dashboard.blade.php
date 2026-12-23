<!DOCTYPE html>
<html lang="en">
    @include('partials.theme-head')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveGuard - LTO Telemetry Dashboard</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Leaflet.js (Cloudflare CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    <!-- Chart.js for Donut Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-slate-800 antialiased">

    <div class="flex min-h-screen">

        <!-- Left White Sidebar (TailAdmin Style) -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden lg:flex flex-col justify-between fixed inset-y-0 left-0 z-30">
            <div>
                <!-- Brand Logo -->
                <div class="h-16 flex items-center px-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-10 h-10 rounded-xl object-cover shadow-sm border border-slate-200">
                        <span class="text-xl font-bold text-slate-900 tracking-tight">DriveGuard</span>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <div class="px-4 py-6 space-y-6">
                    <div>
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Menu</p>
                        <nav class="space-y-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-[#ECF3FF] text-[#465FFF] font-medium text-sm">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                    </svg>
                                    Telemetry Dashboard
                                </span>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">LIVE</span>
                            </a>

                            <a href="{{ route('drivers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                                Manage Drivers
                            </a>

                            <a href="{{ route('security.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                    Security & Access
                                </span>
                                @if(($pendingAdminCount ?? 0) > 0)
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ $pendingAdminCount }}</span>
                                @endif
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Reports</p>
                        <nav class="space-y-1">
                            <form method="GET" action="{{ route('dashboard.export-pdf') }}" class="flex items-center gap-2">
                                <select name="range" class="px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                    <option value="all">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                </select>
                                <button type="submit" class="px-3.5 py-2 text-sm font-medium text-white bg-[#465FFF] hover:bg-blue-700 rounded-lg transition">
                                    Export PDF
                                </button>
                            </form>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Bottom Promo/Info Card (TailAdmin Style) -->
            <div class="p-4">
                <div class="bg-[#F9FAFB] border border-slate-200 rounded-xl p-4 text-center">
                    <p class="text-sm font-semibold text-slate-900">LTO Mati District Office</p>
                    <p class="text-xs text-slate-500 mt-1">Edge-IoT Driver Drowsiness Enforcement System</p>
                    <a href="{{ route('dashboard.export-pdf') }}" class="mt-3 block w-full bg-[#465FFF] hover:bg-blue-700 text-white text-xs font-medium py-2 rounded-lg shadow-sm transition">
                        Download Official Report
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">

            <!-- Top Header Bar -->
            <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Search Input with Auto-Suggest -->
                <form method="GET" action="{{ route('dashboard') }}" class="relative w-full max-w-md hidden sm:block">
                    @if(!empty($heatmapRange))
                        <input type="hidden" name="heatmap_range" value="{{ $heatmapRange }}">
                    @endif
                    @if(!empty($heatmapDate))
                        <input type="hidden" name="heatmap_date" value="{{ $heatmapDate }}">
                    @endif
                    @if(!empty($heatmapType) && $heatmapType !== 'all')
                        <input type="hidden" name="heatmap_type" value="{{ $heatmapType }}">
                    @endif
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" autocomplete="off"
                        data-autosuggest="dashboard"
                        placeholder="Search driver, license, or violation..."
                        class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    <div class="autosuggest-menu hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden"></div>
                </form>

                <!-- Right Profile & Actions -->
                <div class="flex items-center gap-3 ml-auto">
                    <a href="{{ route('drivers.index') }}" class="lg:hidden text-xs font-medium text-[#465FFF] bg-[#ECF3FF] px-3 py-1.5 rounded-lg">
                        Drivers
                    </a>
                    <a href="{{ route('security.index') }}" class="lg:hidden text-xs font-medium text-slate-700 bg-slate-100 px-3 py-1.5 rounded-lg">
                        Security
                    </a>

                    <!-- Auto-Refresh Toggle -->
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
                        <input type="checkbox" id="autoRefreshToggle" class="sr-only peer">
                        <div class="w-8 h-4 bg-slate-300 rounded-full peer peer-checked:bg-emerald-500 relative transition after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-4"></div>
                        <span class="text-xs font-semibold text-slate-600">Live (15s)</span>
                    </label>

                    @include('partials.profile-dropdown')
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-4 sm:p-6 lg:p-8 space-y-6">

                <!-- Flash Message -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- 4 KPI Stat Cards (TailAdmin Style) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Violations</p>
                            <span class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($totalViolations) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">All-time logged</p>
                            </div>
                            <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Active</span>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Registered Drivers</p>
                            <span class="w-9 h-9 rounded-lg bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($totalDrivers) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">Admin-provisioned</p>
                            </div>
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Verified</span>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Alerts Today</p>
                            <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($todayViolations) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">{{ now()->format('M d, Y') }}</p>
                            </div>
                            <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">24h</span>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Avg. Speed</p>
                            <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-slate-900">{{ $avgSpeed }} <span class="text-base font-medium text-slate-400">km/h</span></h3>
                                <p class="text-xs text-slate-400 mt-1">At time of violation</p>
                            </div>
                            <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">GPS</span>
                        </div>
                    </div>
                </div>

                <!-- Middle 2-Column Section: Spatial Heatmap (Left) + Donut Chart (Right) -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">




<!-- Spatial Heatmap Card -->
                    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col">
                        <!-- Header Row (Clean & Single-Line Aligned) -->
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-lg font-bold text-slate-900 leading-tight">High-Risk Route Spatial Heatmap</h2>
                                    <span class="heatmap-risk-pill inline-flex items-center px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide rounded-full bg-red-50 text-red-700 border border-red-200 whitespace-nowrap">
                                        Risk Zones
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">Flagged drowsiness locations & high-risk corridors based on synced telemetry.</p>
                            </div>

                            <button type="button" onclick="openFlaggedPointsModal()"
                                class="heatmap-points-btn shrink-0 inline-flex items-center gap-2 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 px-3.5 py-2 rounded-xl transition cursor-pointer whitespace-nowrap"
                                title="Click to view full list of flagged GPS violation points">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-500 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                                </span>
                                <span>{{ count($heatmapData) }} Flagged Points</span>
                                <span class="text-red-500/60">|</span>
                                <span class="underline font-bold">View List</span>
                            </button>
                        </div>

                        <!-- Heatmap Filter Bar (Maximized Full-Width Spacing) -->
                        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row items-stretch gap-2.5 mb-4 p-2.5 bg-[#F9FAFB] border border-slate-200 rounded-xl">
                            @if(!empty($search))
                                <input type="hidden" name="search" value="{{ $search }}">
                            @endif

                            <select name="heatmap_range"
                                onchange="document.getElementById('heatmapDateInput').value=''; this.form.submit();"
                                class="sm:flex-1 w-full px-3 py-2 text-xs font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                <option value="today" {{ ($heatmapRange ?? 'week') === 'today' ? 'selected' : '' }}>Today</option>
                                <option value="yesterday" {{ ($heatmapRange ?? 'week') === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                                <option value="week" {{ ($heatmapRange ?? 'week') === 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ ($heatmapRange ?? 'week') === 'month' ? 'selected' : '' }}>This Month</option>
                                <option value="all" {{ ($heatmapRange ?? 'week') === 'all' ? 'selected' : '' }}>All Time</option>
                                @if(($heatmapRange ?? '') === 'custom')
                                    <option value="custom" selected>Specific Date</option>
                                @endif
                            </select>

                            <input type="date" id="heatmapDateInput" name="heatmap_date" value="{{ $heatmapDate ?? '' }}"
                                onchange="this.form.submit();"
                                title="Filter by specific date"
                                class="sm:flex-1 w-full px-3 py-2 text-xs font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">

                            <select name="heatmap_type" onchange="this.form.submit();"
                                class="sm:flex-[1.6] w-full px-3 py-2 text-xs font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                <option value="all" {{ ($heatmapType ?? 'all') === 'all' ? 'selected' : '' }}>All Violation Types</option>
                                <option value="Microsleep" {{ ($heatmapType ?? '') === 'Microsleep' ? 'selected' : '' }}>Microsleep</option>
                                <option value="Unresponsive/Nodding" {{ ($heatmapType ?? '') === 'Unresponsive/Nodding' ? 'selected' : '' }}>Unresponsive/Nodding</option>
                                <option value="Monitoring Interrupted" {{ ($heatmapType ?? '') === 'Monitoring Interrupted' ? 'selected' : '' }}>Monitoring Interrupted (Tamper)</option>
                                <option value="Unmonitored Driving Attempt" {{ ($heatmapType ?? '') === 'Unmonitored Driving Attempt' ? 'selected' : '' }}>Unmonitored Driving Attempt</option>
                                <option value="Shift Ended / Driver Logged Out" {{ ($heatmapType ?? '') === 'Shift Ended / Driver Logged Out' ? 'selected' : '' }}>Shift Ended / Driver Logged Out</option>
                            </select>

                            @if(($heatmapRange ?? 'week') !== 'week' || !empty($heatmapDate) || ($heatmapType ?? 'all') !== 'all')
                                <a href="{{ route('dashboard', !empty($search) ? ['search' => $search] : []) }}"
                                    class="shrink-0 inline-flex items-center justify-center px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition whitespace-nowrap">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <!-- Legend Row -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mb-3 text-[11px] text-slate-600">
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-600 ring-2 ring-red-500/30"></span>
                                High-Risk / Tamper
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-2 ring-amber-500/30"></span>
                                Warning / Unmonitored
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 ring-2 ring-blue-500/30"></span>
                                Shift Ended / Logout
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500/25 border border-red-500"></span>
                                Danger Radius
                            </span>
                        </div>

                        <!-- Quick-Jump Hotspot Cards (3-Column Full Width) -->
                        <div id="hotspotJumpButtons" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mb-3"></div>
                        </div>

                        <div id="map" class="w-full rounded-xl border border-slate-200" style="height: 400px; z-index: 1;"></div>
                    </div>

                    <!-- Violation Breakdown Donut Chart Card (Consistent Color Coding) -->
                    @php
                        $violationColorMap = [
                            'Microsleep' => '#DC2626',
                            'Unresponsive/Nodding' => '#EA580C',
                            'Monitoring Interrupted (App Force-Closed)' => '#E11D48',
                            'Monitoring Interrupted (Warnings: 1/3)' => '#A855F7',
                            'Monitoring Interrupted (Warnings: 2/3)' => '#9333EA',
                            'Monitoring Interrupted (Warnings: 3/3)' => '#7E22CE',
                            'Unmonitored Driving Attempt' => '#F59E0B',
                            'Shift Ended / Driver Logged Out' => '#2563EB',
                        ];

                        $breakdownChartColors = $violationBreakdown->map(function ($item) use ($violationColorMap) {
                            return $violationColorMap[$item->violation_type] ?? '#64748B';
                        })->values();
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Violation Breakdown</h2>
                            <p class="text-xs text-slate-500 mb-6">Distribution by detected driver state</p>
                        </div>

                        <div class="relative w-52 h-52 mx-auto my-2">
                            <canvas id="violationDonut"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-2xl font-bold text-slate-900">{{ $totalViolations }}</span>
                                <span class="text-[11px] text-slate-400">Total Logs</span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3 border-t border-slate-100 pt-4">
                            @forelse($violationBreakdown as $item)
                                @php
                                    $dotHex = $violationColorMap[$item->violation_type] ?? '#64748B';
                                @endphp
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $dotHex }};"></span>
                                        <span class="font-medium text-slate-700">{{ $item->violation_type }}</span>
                                    </div>
                                    <span class="font-semibold text-slate-900">{{ $item->total }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-center text-slate-400">No violation data yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Bottom Table: Recent Violations (TailAdmin Style) -->
               
                <div id="recentViolationsCard" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden transition-opacity duration-200">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Recent Violation Logs</h2>
                            <p class="text-xs text-slate-500">Synced telemetry events from active DriveGuard units</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 relative">
                                @if(!empty($heatmapRange))
                                    <input type="hidden" name="heatmap_range" value="{{ $heatmapRange }}">
                                @endif
                                @if(!empty($heatmapDate))
                                    <input type="hidden" name="heatmap_date" value="{{ $heatmapDate }}">
                                @endif
                                @if(!empty($heatmapType) && $heatmapType !== 'all')
                                    <input type="hidden" name="heatmap_type" value="{{ $heatmapType }}">
                                @endif
                                <div class="relative">
                                    <input type="text" name="search" value="{{ $search ?? '' }}" autocomplete="off"
                                        data-autosuggest="dashboard"
                                        placeholder="Filter logs..."
                                        class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                    <div class="autosuggest-menu hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden min-w-[240px]"></div>
                                </div>
                                <button type="submit" class="px-3.5 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">
                                    Filter
                                </button>
                                @if(!empty($search))
                                    <a href="{{ route('dashboard', array_filter(['heatmap_range' => $heatmapRange ?? null, 'heatmap_date' => $heatmapDate ?? null, 'heatmap_type' => $heatmapType ?? null])) }}"
                                        class="text-xs font-medium text-slate-500 hover:text-slate-800 px-1.5">Clear</a>
                                @endif
                            </form>
                            <a href="{{ route('dashboard.export-pdf', array_filter(['search' => $search ?? null])) }}"
                                class="px-3.5 py-2 text-sm font-medium text-white bg-[#465FFF] hover:bg-blue-700 rounded-lg transition whitespace-nowrap">
                                {{ !empty($search) ? 'Export Filtered PDF' : 'Export PDF' }}
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-[#F9FAFB]">
                                <tr>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Driver</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Violation Type</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Speed</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Timestamp</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">GPS Location</th>
                                    <th class="px-4 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($logs as $log)
                                    @php
                                        $type = $log->violation_type ?? '';
                                        $badgeStyle = match(true) {
                                            str_starts_with($type, 'Unmonitored Driving Attempt') => 'bg-amber-100 text-amber-800 border border-amber-300',
                                            str_starts_with($type, 'Shift Ended / Driver Logged Out') => 'bg-blue-100 text-blue-800 border border-blue-300',
                                            str_starts_with($type, 'Monitoring Interrupted') => 'bg-rose-100 text-rose-800 border border-rose-300',
                                            default => 'bg-red-50 text-red-700 border border-red-200',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-slate-900">{{ $log->driver->name ?? 'Unknown Driver' }}</div>
                                            <div class="text-xs text-slate-400">{{ $log->driver->license_number ?? 'ID #' . $log->driver_id }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full {{ $badgeStyle }}">
                                                {{ $log->violation_type }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm font-medium text-slate-700">
                                            {{ number_format($log->speed, 1) }} km/h
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm text-slate-500">
                                            {{ \Carbon\Carbon::parse($log->recorded_at)->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-sm">
                                            @if($log->gps_latitude != 0 && $log->gps_longitude != 0)
                                                <a href="https://maps.google.com/?q={{ $log->gps_latitude }},{{ $log->gps_longitude }}" target="_blank"
                                                    class="text-[#465FFF] hover:underline font-medium">
                                                    {{ number_format($log->gps_latitude, 5) }}, {{ number_format($log->gps_longitude, 5) }}
                                                </a>
                                            @else
                                                <span class="text-xs text-slate-400">No GPS Lock</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                            <button type="button" title="Delete log"
                                                onclick="openDeleteViolationModal('{{ route('violations.destroy', $log->id) }}', '{{ addslashes($log->driver->name ?? 'Unknown Driver') }}', '{{ addslashes($log->violation_type) }}', '{{ \Carbon\Carbon::parse($log->recorded_at)->format('M d, Y h:i A') }}')"
                                                class="text-slate-400 hover:text-red-600 transition p-1 rounded-lg hover:bg-red-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                            No telemetry logs found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($logs->hasPages())
                        <div class="px-6 py-4 border-t border-slate-100">
                            {{ $logs->links() }}
                        </div>
                    @endif
                </div>

                <!-- Flagged GPS Points List Modal -->
                <div id="flaggedPointsModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50"
                    onclick="if(event.target === this) closeFlaggedPointsModal()">
                    <div class="bg-white rounded-2xl shadow-xl max-w-3xl w-full p-6 border border-slate-200 max-h-[85vh] flex flex-col">
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <h2 id="flaggedPointsModalTitle" class="text-lg font-bold text-slate-900">Flagged GPS Violation Points</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Select any point to locate it on the High-Risk Route Heatmap or open in Google Maps.</p>
                            </div>
                            <button type="button" onclick="closeFlaggedPointsModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="overflow-y-auto mt-4 flex-1">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-[#F9FAFB] sticky top-0">
                                    <tr>
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">#</th>
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Driver & Violation</th>
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Speed & Time</th>
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Coordinates</th>
                                        <th class="px-4 py-2.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="flaggedPointsModalBody" class="divide-y divide-slate-100 bg-white text-xs"></tbody>
                            </table>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
                            <button type="button" onclick="closeFlaggedPointsModal()" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                                Close
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Custom Delete Violation Confirmation Modal -->
                <div id="deleteViolationModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50"
                    onclick="if(event.target === this) closeDeleteViolationModal()">
                    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-lg font-bold text-slate-900">Delete Violation Log</h2>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Are you sure you want to delete the <span id="deleteViolationType" class="font-semibold text-red-600">violation</span> record for <span id="deleteViolationDriver" class="font-semibold text-slate-800">this driver</span> (<span id="deleteViolationTime" class="text-slate-600"></span>)? This action cannot be undone.
                                </p>
                            </div>
                        </div>

                        <form id="deleteViolationForm" method="POST" class="mt-6 flex justify-end gap-2">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="closeDeleteViolationModal()"
                                class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">
                                Cancel
                            </button>
                            <button type="submit" id="deleteViolationSubmitBtn"
                                class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition inline-flex items-center gap-1.5">
                                Yes, Delete Log
                            </button>
                        </form>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Leaflet Heatmap & Risk Markers Script -->
    <script>
        (function () {
            const defaultCenter = [6.9534, 126.2167];
            let map = null;
            const leafletMarkers = [];

            function escapeHtml(str) {
                const map = {
                    '&': '&' + 'amp;',
                    '<': '&' + 'lt;',
                    '>': '&' + 'gt;',
                    '"': '&' + 'quot;',
                    "'": '&' + '#039;'
                };
                return String(str ?? '').replace(/[&<>"']/g, function (m) {
                    return map[m];
                });
            }

            function getViolationStyle(type, severity) {
                const normalizedType = String(type || '');

                if (normalizedType.startsWith('Unmonitored Driving Attempt')) {
                    return {
                        modalBadge: 'bg-amber-100 text-amber-800 border border-amber-300',
                        popupBadge: 'background:#FEF3C7;color:#92400E;border:1px solid #FCD34D;',
                        popupLabel: 'WARNING',
                        mainColor: '#D97706',
                        fillColor: '#F59E0B',
                        isHigh: false
                    };
                }
                if (normalizedType.startsWith('Shift Ended / Driver Logged Out')) {
                    return {
                        modalBadge: 'bg-blue-100 text-blue-800 border border-blue-300',
                        popupBadge: 'background:#DBEAFE;color:#1E40AF;border:1px solid #93C5FD;',
                        popupLabel: 'INFO',
                        mainColor: '#2563EB',
                        fillColor: '#3B82F6',
                        isHigh: false
                    };
                }
                if (normalizedType.startsWith('Monitoring Interrupted')) {
                    return {
                        modalBadge: 'bg-rose-100 text-rose-800 border border-rose-300',
                        popupBadge: 'background:#FFE4E6;color:#9F1239;border:1px solid #FDA4AF;',
                        popupLabel: 'TAMPER ALERT',
                        mainColor: '#E11D48',
                        fillColor: '#F43F5E',
                        isHigh: true
                    };
                }

                const isHigh = severity === 'high';
                return {
                    modalBadge: isHigh
                        ? 'bg-red-50 text-red-700 border border-red-200'
                        : 'bg-amber-50 text-amber-700 border border-amber-200',
                    popupBadge: isHigh
                        ? 'background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;'
                        : 'background:#FFFBEB;color:#B45309;border:1px solid #FDE68A;',
                    popupLabel: isHigh ? 'HIGH RISK' : 'ALERT',
                    mainColor: isHigh ? '#DC2626' : '#D97706',
                    fillColor: isHigh ? '#EF4444' : '#F59E0B',
                    isHigh: isHigh
                };
            }

            window.closeFlaggedPointsModal = function () {
                const modal = document.getElementById('flaggedPointsModal');
                if (modal) modal.classList.add('hidden');
            };

            window.focusFlaggedPoint = function (index) {
                const entry = leafletMarkers[index];
                if (!entry) return;
                window.closeFlaggedPointsModal();
                const mapEl = document.getElementById('map');
                if (mapEl) mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (map) {
                    map.setView([entry.lat, entry.lng], 15, { animate: true });
                    setTimeout(() => {
                        if (entry.marker) entry.marker.openPopup();
                    }, 300);
                }
            };

            window.openFlaggedPointsModal = function () {
                const modal = document.getElementById('flaggedPointsModal');
                const title = document.getElementById('flaggedPointsModalTitle');
                const tbody = document.getElementById('flaggedPointsModalBody');
                if (!modal || !tbody) return;

                if (title) title.textContent = `Flagged GPS Violation Points (${leafletMarkers.length})`;

                if (!leafletMarkers.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No valid GPS violation points found for the selected filter.</td></tr>';
                } else {
                    tbody.innerHTML = leafletMarkers.map((entry, idx) => {
                        const item = entry.item || {};
                        const style = getViolationStyle(item.violation_type, item.severity);
                        const mapsUrl = `https://maps.google.com/?q=${encodeURIComponent(entry.lat)},${encodeURIComponent(entry.lng)}`;

                        return `
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-semibold text-slate-500">#${idx + 1}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">${escapeHtml(item.driver || 'Flagged Driver')}</div>
                                    <div class="mt-0.5"><span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ${style.modalBadge}">${escapeHtml(item.violation_type || 'Drowsiness Alert')}</span></div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    <div class="font-medium text-slate-800">${escapeHtml(item.speed ?? '0.0')} km/h</div>
                                    <div class="text-[11px] text-slate-400">${escapeHtml(item.recorded_at || 'Synced Telemetry')}</div>
                                </td>
                                <td class="px-4 py-3 font-mono text-[11px]">
                                    <a href="${mapsUrl}" target="_blank" class="text-[#465FFF] hover:underline">
                                        ${entry.lat.toFixed(5)}, ${entry.lng.toFixed(5)}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.focusFlaggedPoint(${idx})"
                                        class="px-3 py-1.5 rounded-lg bg-[#ECF3FF] hover:bg-blue-100 text-[#465FFF] font-semibold transition">
                                        Locate on Map
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                modal.classList.remove('hidden');
            };

            window.openDeleteViolationModal = function (actionUrl, driverName, violationType, recordedAt) {
                const form = document.getElementById('deleteViolationForm');
                const driverEl = document.getElementById('deleteViolationDriver');
                const typeEl = document.getElementById('deleteViolationType');
                const timeEl = document.getElementById('deleteViolationTime');
                const btn = document.getElementById('deleteViolationSubmitBtn');
                const modal = document.getElementById('deleteViolationModal');

                if (form) form.action = actionUrl;
                if (driverEl) driverEl.textContent = driverName || 'this driver';
                if (typeEl) typeEl.textContent = violationType || 'Drowsiness Alert';
                if (timeEl) timeEl.textContent = recordedAt || '';
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Yes, Delete Log';
                }
                if (modal) modal.classList.remove('hidden');
            };

            window.closeDeleteViolationModal = function () {
                document.getElementById('deleteViolationModal')?.classList.add('hidden');
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    window.closeFlaggedPointsModal();
                    window.closeDeleteViolationModal();
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                const delForm = document.getElementById('deleteViolationForm');
                if (delForm) {
                    delForm.addEventListener('submit', function () {
                        const btn = document.getElementById('deleteViolationSubmitBtn');
                        if (btn) {
                            btn.disabled = true;
                            btn.textContent = 'Deleting...';
                        }
                    });
                }

                try {
                    if (typeof L === 'undefined' || !document.getElementById('map')) return;

                    map = L.map('map').setView(defaultCenter, 10);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors',
                        maxZoom: 18,
                    }).addTo(map);

                    let markersData = @json($heatmapMarkers ?? []);
                    const rawHeatData = @json($heatmapData ?? []);

                    if ((!Array.isArray(markersData) || markersData.length === 0) && Array.isArray(rawHeatData) && rawHeatData.length > 0) {
                        markersData = rawHeatData
                            .filter(pt => Array.isArray(pt) && pt.length >= 2)
                            .map((pt, i) => ({
                                id: i + 1,
                                lat: Number(pt[0]),
                                lng: Number(pt[1]),
                                driver: 'Synced PUV Log',
                                license: 'N/A',
                                plate: 'N/A',
                                violation_type: 'Drowsiness Alert',
                                speed: '0.0',
                                recorded_at: 'Synced Log',
                                severity: 'high',
                            }));
                    }

                    const bounds = [];
                    const zoneCircles = [];

                    if (Array.isArray(markersData) && markersData.length > 0) {
                        markersData.forEach((item) => {
                            const lat = Number(item.lat);
                            const lng = Number(item.lng);
                            if (Number.isNaN(lat) || Number.isNaN(lng)) return;

                            bounds.push([lat, lng]);

                            const style = getViolationStyle(item.violation_type, item.severity);
                            const isHigh = style.isHigh;
                            const mainColor = style.mainColor;
                            const fillColor = style.fillColor;

                            const outerZone = L.circleMarker([lat, lng], {
                                radius: isHigh ? 22 : 16,
                                stroke: false,
                                fillColor: fillColor,
                                fillOpacity: 0.08,
                                interactive: false,
                            }).addTo(map);

                            const innerZone = L.circleMarker([lat, lng], {
                                radius: isHigh ? 13 : 10,
                                color: mainColor,
                                weight: 1,
                                opacity: 0.35,
                                fillColor: fillColor,
                                fillOpacity: 0.12,
                                interactive: false,
                            }).addTo(map);

                            zoneCircles.push({ outer: outerZone, inner: innerZone, isHigh });

                            const marker = L.circleMarker([lat, lng], {
                                radius: isHigh ? 9 : 7,
                                color: '#FFFFFF',
                                weight: 2.5,
                                opacity: 1,
                                fillColor: mainColor,
                                fillOpacity: 0.95,
                            }).addTo(map);

                            const mapsUrl = `https://maps.google.com/?q=${encodeURIComponent(lat)},${encodeURIComponent(lng)}`;

                            marker.bindPopup(`
                                <div style="min-width:210px;font-family:Inter,sans-serif;font-size:12px;line-height:1.45;">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;">
                                        <strong style="color:#0F172A;font-size:13px;">${escapeHtml(item.violation_type)}</strong>
                                        <span style="padding:2px 7px;border-radius:999px;font-size:10px;font-weight:700;${style.popupBadge}">
                                            ${style.popupLabel}
                                        </span>
                                    </div>
                                    <div style="color:#334155;"><strong>Driver:</strong> ${escapeHtml(item.driver)}</div>
                                    <div style="color:#475569;"><strong>License:</strong> ${escapeHtml(item.license)} • <strong>Plate:</strong> ${escapeHtml(item.plate)}</div>
                                    <div style="color:#475569;"><strong>Speed:</strong> ${escapeHtml(item.speed)} km/h</div>
                                    <div style="color:#64748B;font-size:11px;margin-top:4px;">${escapeHtml(item.recorded_at)}</div>
                                    <div style="margin-top:8px;padding-top:6px;border-top:1px solid #E2E8F0;">
                                        <a href="${mapsUrl}" target="_blank" style="color:#465FFF;font-weight:600;text-decoration:none;">
                                            Open in Google Maps (${lat.toFixed(4)}, ${lng.toFixed(4)}) →
                                        </a>
                                    </div>
                                </div>
                            `);

                            leafletMarkers.push({ marker, lat, lng, item });
                        });

                        if (bounds.length === 1) {
                            map.setView(bounds[0], 13);
                        } else if (bounds.length > 1) {
                            map.fitBounds(bounds, { padding: [35, 35], maxZoom: 13 });
                        }

                       const jumpContainer = document.getElementById('hotspotJumpButtons');
                        if (jumpContainer) {
                            jumpContainer.innerHTML = '';
                            if (leafletMarkers.length > 0) {
                                leafletMarkers.slice(0, 3).forEach((entry, i) => {
                                    const style = getViolationStyle(entry.item.violation_type, entry.item.severity);
                                    const btn = document.createElement('button');
                                    btn.type = 'button';
                                    btn.className = 'hotspot-jump-btn group flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl bg-[#F9FAFB] hover:bg-[#ECF3FF] border border-slate-200 hover:border-[#465FFF]/40 text-left transition cursor-pointer';
                                    btn.innerHTML = `
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 text-[11px] font-bold text-white shadow-2xs" style="background-color: ${style.mainColor};">
                                                #${i + 1}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="text-xs font-semibold text-slate-800 truncate">${escapeHtml(entry.item.violation_type)}</div>
                                                <div class="text-[10px] text-slate-500 truncate">${escapeHtml(entry.item.driver)} • ${escapeHtml(entry.item.speed)} km/h</div>
                                            </div>
                                        </div>
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#465FFF] group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    `;
                                    btn.title = `Locate Spot #${i + 1}: ${entry.item.violation_type} — ${entry.item.driver} (${entry.item.recorded_at})`;
                                    btn.addEventListener('click', () => {
                                        jumpContainer.querySelectorAll('.hotspot-jump-btn').forEach(b => b.classList.remove('is-active', 'ring-1', 'ring-[#465FFF]'));
                                        btn.classList.add('is-active', 'ring-1', 'ring-[#465FFF]');
                                        map.setView([entry.lat, entry.lng], 15, { animate: true });
                                        entry.marker.openPopup();
                                    });
                                    jumpContainer.appendChild(btn);
                                });
                            }
                        }

                    function updateZoneSizes() {
                        const zoom = map.getZoom();
                        const scale = zoom >= 15 ? 0.45 : zoom >= 13 ? 0.65 : zoom >= 11 ? 0.85 : 1;
                        const opacityScale = zoom >= 15 ? 0.5 : 1;

                        zoneCircles.forEach((z) => {
                            z.outer.setRadius((z.isHigh ? 22 : 16) * scale);
                            z.outer.setStyle({ fillOpacity: 0.08 * opacityScale });
                            z.inner.setRadius((z.isHigh ? 13 : 10) * scale);
                            z.inner.setStyle({ fillOpacity: 0.12 * opacityScale, opacity: 0.35 * opacityScale });
                        });
                    }

                    map.on('zoomend', updateZoneSizes);
                    updateZoneSizes();

                    setTimeout(() => {
                        if (map) map.invalidateSize();
                    }, 300);
                } catch (err) {
                    console.error('Leaflet map error:', err);
                }
            });
        })();
    </script>

    <!-- Chart.js Donut Script (Consistent Color Coding) -->
    <script>
        const breakdownLabels = @json($violationBreakdown->pluck('violation_type'));
        const breakdownCounts = @json($violationBreakdown->pluck('total'));
        const breakdownColors = @json($breakdownChartColors);

        if (breakdownLabels.length > 0) {
            new Chart(document.getElementById('violationDonut'), {
                type: 'doughnut',
                data: {
                    labels: breakdownLabels,
                    datasets: [{
                        data: breakdownCounts,
                        backgroundColor: breakdownColors,
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    cutout: '72%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    </script>

    <!-- Live Auto-Suggest Search Script -->
    <script>
        (function () {
            const suggestUrl = "{{ route('dashboard.suggestions') }}";

            function esc(str) {
                const m = { '&': '&' + 'amp;', '<': '&' + 'lt;', '>': '&' + 'gt;', '"': '&' + 'quot;', "'": '&' + '#039;' };
                return String(str ?? '').replace(/[&<>"']/g, c => m[c]);
            }

            document.querySelectorAll('input[data-autosuggest]').forEach((input) => {
                const scope = input.dataset.autosuggest || 'dashboard';
                const menu = input.parentElement.querySelector('.autosuggest-menu');
                if (!menu) return;

                let debounceTimer = null;

                input.addEventListener('input', function () {
                    const q = this.value.trim();
                    clearTimeout(debounceTimer);

                    if (q.length < 1) {
                        menu.classList.add('hidden');
                        menu.innerHTML = '';
                        return;
                    }

                    debounceTimer = setTimeout(async () => {
                        try {
                            const res = await fetch(`${suggestUrl}?scope=${encodeURIComponent(scope)}&q=${encodeURIComponent(q)}`, {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            const items = await res.json();

                            if (!Array.isArray(items) || items.length === 0) {
                                menu.classList.add('hidden');
                                menu.innerHTML = '';
                                return;
                            }

                            menu.innerHTML = items.map((item) => `
                                <button type="button" data-val="${esc(item.value)}"
                                    class="w-full text-left px-3.5 py-2.5 hover:bg-slate-50 flex items-center justify-between gap-2 border-b border-slate-100 last:border-b-0 transition">
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-slate-800 truncate">${esc(item.label)}</div>
                                        <div class="text-[11px] text-slate-400 truncate">${esc(item.sub)}</div>
                                    </div>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 shrink-0">${esc(item.type)}</span>
                                </button>
                            `).join('');

                            menu.querySelectorAll('button[data-val]').forEach((btn) => {
                                btn.addEventListener('click', () => {
                                    input.value = btn.dataset.val;
                                    menu.classList.add('hidden');
                                    input.closest('form')?.submit();
                                });
                            });

                            menu.classList.remove('hidden');
                        } catch (e) {
                            menu.classList.add('hidden');
                        }
                    }, 180);
                });

                document.addEventListener('click', (e) => {
                    if (!input.parentElement.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });
            });
        })();
    </script>

    <!-- Auto-Refresh Script -->
    <script>
        const toggle = document.getElementById('autoRefreshToggle');
        let refreshTimer = null;

        if (localStorage.getItem('driveguard_live') === 'true') {
            toggle.checked = true;
            refreshTimer = setInterval(() => window.location.reload(), 15000);
        }

        toggle.addEventListener('change', function () {
            if (this.checked) {
                localStorage.setItem('driveguard_live', 'true');
                refreshTimer = setInterval(() => window.location.reload(), 15000);
            } else {
                localStorage.setItem('driveguard_live', 'false');
                clearInterval(refreshTimer);
            }
        });
    </script>

    <!-- Preserve Scroll Position After Refresh / Form Submit -->
    <script>
        (function () {
            const scrollKey = 'driveguard_scroll_' + window.location.pathname;
            window.addEventListener('beforeunload', function () {
                sessionStorage.setItem(scrollKey, String(window.scrollY));
            });
            const savedScroll = sessionStorage.getItem(scrollKey);
            if (savedScroll !== null) {
                if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
                window.addEventListener('load', function () {
                    window.scrollTo(0, parseInt(savedScroll, 10) || 0);
                    sessionStorage.removeItem(scrollKey);
                });
            }
        })();
    </script>

    <!-- Idle Auto-Logout Security (15 Minutes of Inactivity) -->
    <script>
        (function () {
            const IDLE_LIMIT_MS = 15 * 60 * 1000;
            let idleTimer = null;
            function resetIdleTimer() {
                clearTimeout(idleTimer);
                idleTimer = setTimeout(() => {
                    document.getElementById('logoutForm')?.submit();
                }, IDLE_LIMIT_MS);
            }
            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach((evt) => {
                document.addEventListener(evt, resetIdleTimer, { passive: true });
            });
            resetIdleTimer();
        })();
    </script>
    <!-- Smooth AJAX Pagination for Recent Violation Logs -->
    <script>
        (function () {
            document.addEventListener('click', async function (e) {
                const link = e.target.closest('#recentViolationsCard nav a[href]');
                if (!link) return;

                e.preventDefault();
                const card = document.getElementById('recentViolationsCard');
                if (!card) return;

                card.classList.add('opacity-50', 'pointer-events-none');

                try {
                    const res = await fetch(link.href, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newCard = doc.getElementById('recentViolationsCard');

                    if (newCard) {
                        card.innerHTML = newCard.innerHTML;
                        window.history.pushState({}, '', link.href);
                    } else {
                        window.location.href = link.href;
                    }
                } catch (err) {
                    window.location.href = link.href;
                } finally {
                    card.classList.remove('opacity-50', 'pointer-events-none');
                }
            });
        })();
    </script>
</body>
</html>
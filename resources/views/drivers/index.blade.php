<!DOCTYPE html>
<html lang="en">
    @include('partials.theme-head')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveGuard - LTO Driver Management</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-slate-800 antialiased">

    @php
        $primaryAdminId = \App\Models\User::orderBy('id', 'asc')->value('id');
        $pendingAdminCount = (Auth::id() === (int) $primaryAdminId)
            ? \App\Models\User::where('approval_status', 'pending')->count()
            : 0;
    @endphp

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
                            <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                    </svg>
                                    Telemetry Dashboard
                                </span>
                            </a>

                            <a href="{{ route('drivers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#ECF3FF] text-[#465FFF] font-medium text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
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
                                @if($pendingAdminCount > 0)
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ $pendingAdminCount }}</span>
                                @endif
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Reports</p>
                        <nav class="space-y-1">
                            <a href="{{ route('dashboard.export-pdf') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                Export PDF Summary
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Bottom Info Card -->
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
                <form method="GET" action="{{ route('drivers.index') }}" class="relative w-full max-w-md hidden sm:block">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" autocomplete="off"
                        data-autosuggest="drivers"
                        placeholder="Search driver name, license, or plate..."
                        class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    <div class="autosuggest-menu hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden"></div>
                </form>

                <div class="flex items-center gap-3 ml-auto">
                    <a href="{{ route('dashboard') }}" class="lg:hidden text-xs font-medium text-[#465FFF] bg-[#ECF3FF] px-3 py-1.5 rounded-lg">
                        Dashboard
                    </a>
                    <a href="{{ route('security.index') }}" class="lg:hidden text-xs font-medium text-slate-700 bg-slate-100 px-3 py-1.5 rounded-lg">
                        Security
                    </a>
                    <div class="flex items-center gap-3 pl-2">
                        <div class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">
                            LTO
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'LTO Admin' }}</p>
                            <p class="text-xs text-slate-500">Region XI Telemetry</p>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Logout"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Content -->
            <main class="p-4 sm:p-6 lg:p-8 space-y-6">

                <!-- Page Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Registered PUV Drivers</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Admin-provisioned accounts authorized to log in to the DriveGuard mobile app.</p>
                    </div>
                    <button onclick="openAddModal()" class="bg-[#465FFF] hover:bg-blue-700 text-white font-medium px-4 py-2.5 rounded-xl shadow-xs transition inline-flex items-center justify-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Register New Driver
                    </button>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- KPI Summary Cards (TailAdmin Style) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Provisioned Drivers</p>
                            <span class="w-9 h-9 rounded-lg bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($totalDrivers) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">Verified LTO accounts</p>
                            </div>
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Active</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Drivers with Violations</p>
                            <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-amber-600">{{ number_format($driversWithViolations) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">Flagged in telemetry</p>
                            </div>
                            <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Monitored</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Telemetry Violations</p>
                            <span class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <h3 class="text-3xl font-bold text-red-600">{{ number_format($totalViolations) }}</h3>
                                <p class="text-xs text-slate-400 mt-1">All-time synced logs</p>
                            </div>
                            <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Logged</span>
                        </div>
                    </div>
                </div>

                <!-- Drivers Table Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Driver Directory</h2>
                            <p class="text-xs text-slate-500">Manage LTO license credentials, assigned vehicles, and mobile app passwords</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="GET" action="{{ route('drivers.index') }}" class="flex items-center gap-2 relative">
                                <div class="relative">
                                    <input type="text" name="search" value="{{ $search ?? '' }}" autocomplete="off"
                                        data-autosuggest="drivers"
                                        placeholder="Search name, license, plate..."
                                        class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                    <div class="autosuggest-menu hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden min-w-[240px]"></div>
                                </div>
                                <button type="submit" class="px-3.5 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg transition">
                                    Search
                                </button>
                            </form>
                            @if(!empty($search))
                                <a href="{{ route('drivers.index') }}" class="text-xs font-medium text-[#465FFF] hover:underline px-2">Clear</a>
                            @endif
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-[#F9FAFB]">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Full Name</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">License Number</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Vehicle / Plate</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Contact</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Violations</th>
                                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($drivers as $driver)
                                    @php
                                        $driverLogsPayload = $driver->violationLogs->map(function ($log) {
                                            return [
                                                'violation_type' => $log->violation_type ?? 'Drowsiness Alert',
                                                'speed'          => number_format((float) ($log->speed ?? 0), 1),
                                                'recorded_at'    => $log->recorded_at ? \Carbon\Carbon::parse($log->recorded_at)->format('M d, Y h:i A') : 'N/A',
                                                'lat'            => (float) ($log->gps_latitude ?? 0),
                                                'lng'            => (float) ($log->gps_longitude ?? 0),
                                            ];
                                        })->values();
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center text-xs font-bold uppercase">
                                                    {{ substr($driver->name, 0, 2) }}
                                                </div>
                                                <span class="text-sm font-semibold text-slate-900">{{ $driver->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-lg bg-[#ECF3FF] text-[#465FFF] font-mono text-xs font-semibold">
                                                {{ $driver->license_number }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-slate-800">{{ $driver->plate_number ?? 'Unassigned' }}</div>
                                            <div class="text-xs text-slate-400">{{ $driver->vehicle_type ?? 'PUV' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                            {{ $driver->contact_number ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($driver->violation_logs_count > 0)
                                                <span class="px-2.5 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">
                                                    {{ $driver->violation_logs_count }} logged
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold">
                                                    Clean Record
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                            <button type="button"
                                                data-driver-name="{{ $driver->name }}"
                                                data-driver-license="{{ $driver->license_number }}"
                                                data-driver-plate="{{ $driver->plate_number ?? 'Unassigned' }}"
                                                data-logs='@json($driverLogsPayload)'
                                                onclick="openLogsModalFromBtn(this)"
                                                class="text-slate-600 hover:text-slate-900 font-medium">Logs</button>
                                            <button type="button"
                                                onclick="openEditModal({{ $driver->id }}, '{{ addslashes($driver->name) }}', '{{ $driver->license_number }}', '{{ $driver->plate_number }}', '{{ $driver->vehicle_type }}', '{{ $driver->contact_number }}')"
                                                class="text-[#465FFF] hover:text-blue-800 font-medium">Edit</button>
                                            <button type="button"
                                                onclick="openDeleteModal('{{ route('drivers.destroy', $driver->id) }}', '{{ addslashes($driver->name) }}', '{{ $driver->license_number }}', {{ (int) $driver->violation_logs_count }})"
                                                class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                            No drivers found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Driver Violation History Modal -->
    <div id="logsModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50" onclick="if(event.target === this) closeModals()">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full p-6 border border-slate-200 max-h-[85vh] flex flex-col">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h2 id="logsModalTitle" class="text-lg font-bold text-slate-900">Driver Violation History</h2>
                    <p id="logsModalSubtitle" class="text-xs text-slate-500 mt-0.5"></p>
                </div>
                <button type="button" onclick="closeModals()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="overflow-y-auto mt-4 flex-1">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-[#F9FAFB] sticky top-0">
                        <tr>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Violation</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Speed</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">GPS</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody id="logsModalBody" class="divide-y divide-slate-100 bg-white text-xs"></tbody>
                </table>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Custom Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50" onclick="if(event.target === this) closeModals()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-lg font-bold text-slate-900">Remove Driver Account</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Are you sure you want to delete <span id="deleteDriverName" class="font-semibold text-slate-800">this driver</span> (<span id="deleteDriverLicense" class="font-mono text-slate-700"></span>)? This action cannot be undone.
                    </p>
                    <p id="deleteViolationsWarning" class="hidden mt-2.5 text-xs font-medium text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                        This driver has <span id="deleteViolationsCount" class="font-bold">0</span> synced violation log(s) that will also be removed.
                    </p>
                </div>
            </div>

            <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Cancel
                </button>
                <button type="submit" id="deleteSubmitBtn" class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition inline-flex items-center gap-1.5">
                    Yes, Delete Driver
                </button>
            </form>
        </div>
    </div>

    <!-- Add Driver Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50" onclick="if(event.target === this) closeModals()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Register New Driver</h2>
            <p class="text-xs text-slate-500 mb-5">Create an authorized LTO account for the DriveGuard app.</p>
            <form action="{{ route('drivers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name (ALL CAPS, no . or ,)</label>
                    <input type="text" name="name" required placeholder="e.g., JUAN DELA CRUZ"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">LTO License Number (A00-00-000000)</label>
                    <input type="text" name="license_number" maxlength="13" required placeholder="e.g., K01-23-456789"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Plate Number (U-Z + 2 letters + 4 digits)</label>
                        <input type="text" name="plate_number" maxlength="7" required placeholder="e.g., UAA1234"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Vehicle Type</label>
                        <select name="vehicle_type" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                            <option value="UV Express / PUV Van">UV Express / PUV Van</option>
                            <option value="Public Utility Bus (PUB)">Public Utility Bus (PUB)</option>
                            <option value="Public Utility Jeepney (PUJ)">Public Utility Jeepney (PUJ)</option>
                            <option value="Multicab / Filcab">Multicab / Filcab</option>
                            <option value="Taxi / 4-Wheel Sedan">Taxi / 4-Wheel Sedan</option>
                            <option value="Cargo / Delivery Truck">Cargo / Delivery Truck</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Number (11 digits starting with 09)</label>
                    <input type="text" name="contact_number" maxlength="13" value="09" required placeholder="e.g., 0912-345-6789"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">App Login Password (8–16 characters)</label>
                    <input type="text" name="password" required minlength="8" maxlength="16" placeholder="8 to 16 characters"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-[#465FFF] hover:bg-blue-700 text-white rounded-xl font-medium transition">Create Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Driver Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50" onclick="if(event.target === this) closeModals()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Edit Driver / Reset Password</h2>
            <p class="text-xs text-slate-500 mb-5">Update driver profile, assigned vehicle, or mobile login password.</p>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name (ALL CAPS, no . or ,)</label>
                    <input type="text" id="edit_name" name="name" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">LTO License Number (A00-00-000000)</label>
                    <input type="text" id="edit_license" name="license_number" maxlength="13" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Plate Number (U-Z + 2 letters + 4 digits)</label>
                        <input type="text" id="edit_plate" name="plate_number" maxlength="7" required placeholder="e.g., UAA1234"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Vehicle Type</label>
                        <select id="edit_vehicle" name="vehicle_type" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                            <option value="UV Express / PUV Van">UV Express / PUV Van</option>
                            <option value="Public Utility Bus (PUB)">Public Utility Bus (PUB)</option>
                            <option value="Public Utility Jeepney (PUJ)">Public Utility Jeepney (PUJ)</option>
                            <option value="Multicab / Filcab">Multicab / Filcab</option>
                            <option value="Taxi / 4-Wheel Sedan">Taxi / 4-Wheel Sedan</option>
                            <option value="Cargo / Delivery Truck">Cargo / Delivery Truck</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Number (11 digits starting with 09)</label>
                    <input type="text" id="edit_contact" name="contact_number" maxlength="13" value="09" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">New Password (optional, 8–16 characters)</label>
                    <input type="text" name="password" minlength="8" maxlength="16" placeholder="Leave blank to keep current password"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-[#465FFF] hover:bg-blue-700 text-white rounded-xl font-medium transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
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

        function formatName(val) {
            return (val || '').replace(/[.,]/g, '').toUpperCase();
        }

        function formatLicense(val) {
            const clean = (val || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const letter = clean.slice(0, 1).replace(/[^A-Z]/g, '');
            const digits = clean.slice(letter.length).replace(/\D/g, '').slice(0, 10);
            const combined = letter + digits;

            let out = combined.slice(0, 3);
            if (combined.length > 3) out += '-' + combined.slice(3, 5);
            if (combined.length > 5) out += '-' + combined.slice(5, 11);
            return out;
        }

        function formatPlate(val) {
            const clean = (val || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            let letters = clean.replace(/[^A-Z]/g, '').slice(0, 3);
            if (letters.length > 0 && !/^[U-Z]$/.test(letters[0])) {
                letters = '';
            }
            const digits = clean.replace(/\D/g, '').slice(0, 4);
            return letters + digits;
        }

        function formatContact(val) {
            let digits = (val || '').replace(/\D/g, '');
            if (!digits.startsWith('09')) {
                digits = '09' + digits.replace(/^0+/, '');
            }
            digits = digits.slice(0, 11);

            let out = digits.slice(0, 4);
            if (digits.length > 4) out += '-' + digits.slice(4, 7);
            if (digits.length > 7) out += '-' + digits.slice(7, 11);
            return out;
        }

        function openLogsModalFromBtn(btn) {
            const name = btn.dataset.driverName || 'Driver';
            const license = btn.dataset.driverLicense || 'N/A';
            const plate = btn.dataset.driverPlate || 'Unassigned';
            let logs = [];
            try {
                logs = JSON.parse(btn.dataset.logs || '[]');
            } catch (e) {
                logs = [];
            }

            document.getElementById('logsModalTitle').textContent = name + ' — Violation History';
            document.getElementById('logsModalSubtitle').textContent = 'License: ' + license + ' • Plate: ' + plate + ' (Showing latest ' + logs.length + ')';

            const tbody = document.getElementById('logsModalBody');
            if (!logs.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No violation logs recorded for this driver.</td></tr>';
            } else {
                tbody.innerHTML = logs.map(item => {
                    const hasGps = Number(item.lat) !== 0 && Number(item.lng) !== 0;
                    const gpsCell = hasGps
                        ? `<a href="https://maps.google.com/?q=${encodeURIComponent(item.lat)},${encodeURIComponent(item.lng)}" target="_blank" class="text-[#465FFF] hover:underline font-mono">${Number(item.lat).toFixed(4)}, ${Number(item.lng).toFixed(4)}</a>`
                        : '<span class="text-slate-400">No GPS</span>';

                    return `
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap"><span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 font-semibold">${escapeHtml(item.violation_type)}</span></td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-700">${escapeHtml(item.speed)} km/h</td>
                            <td class="px-4 py-3 whitespace-nowrap">${gpsCell}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-500">${escapeHtml(item.recorded_at)}</td>
                        </tr>
                    `;
                }).join('');
            }

            document.getElementById('logsModal').classList.remove('hidden');
        }

        function openAddModal() {
            const addContact = document.querySelector('#addModal input[name="contact_number"]');
            if (addContact && !addContact.value) {
                addContact.value = '09';
            }
            document.getElementById('addModal').classList.remove('hidden');
        }

        function openEditModal(id, name, license, plate, vehicle, contact) {
            document.getElementById('editForm').action = '/drivers/' + id;
            document.getElementById('edit_name').value = formatName(name);
            document.getElementById('edit_license').value = formatLicense(license);
            document.getElementById('edit_plate').value = formatPlate(plate || '');
            document.getElementById('edit_vehicle').value = vehicle || 'UV Express / PUV Van';
            document.getElementById('edit_contact').value = contact ? formatContact(contact) : '09';
            document.getElementById('editModal').classList.remove('hidden');
        }

        function openDeleteModal(actionUrl, name, license, violationsCount) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('deleteDriverName').textContent = name || 'this driver';
            document.getElementById('deleteDriverLicense').textContent = license || 'N/A';

            const warningBox = document.getElementById('deleteViolationsWarning');
            const countEl = document.getElementById('deleteViolationsCount');
            if (Number(violationsCount) > 0) {
                countEl.textContent = violationsCount;
                warningBox.classList.remove('hidden');
            } else {
                warningBox.classList.add('hidden');
            }

            const btn = document.getElementById('deleteSubmitBtn');
            btn.disabled = false;
            btn.textContent = 'Yes, Delete Driver';

            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModals() {
            document.getElementById('logsModal').classList.add('hidden');
            document.getElementById('addModal').classList.add('hidden');
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModals();
            });

            const deleteForm = document.getElementById('deleteForm');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function () {
                    const btn = document.getElementById('deleteSubmitBtn');
                    if (btn) {
                        btn.disabled = true;
                        btn.textContent = 'Deleting...';
                    }
                });
            }

            document.querySelectorAll('#addModal input[name="name"], #editModal input[name="name"]').forEach(el => {
                el.addEventListener('input', () => { el.value = formatName(el.value); });
            });
            document.querySelectorAll('#addModal input[name="license_number"], #editModal input[name="license_number"]').forEach(el => {
                el.addEventListener('input', () => { el.value = formatLicense(el.value); });
            });
            document.querySelectorAll('#addModal input[name="plate_number"], #editModal input[name="plate_number"]').forEach(el => {
                el.addEventListener('input', () => { el.value = formatPlate(el.value); });
            });
            document.querySelectorAll('#addModal input[name="contact_number"], #editModal input[name="contact_number"]').forEach(el => {
                el.addEventListener('focus', () => {
                    if (!el.value || el.value.length < 2) el.value = '09';
                });
                el.addEventListener('input', () => { el.value = formatContact(el.value); });
            });
        });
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
                const scope = input.dataset.autosuggest || 'drivers';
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

    <!-- Idle Auto-Logout Security (15 Minutes) -->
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
</body>
</html>
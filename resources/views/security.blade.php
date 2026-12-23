<!DOCTYPE html>
<html lang="en">
    @include('partials.theme-head')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveGuard - Security & Access Control</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                            <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                    </svg>
                                    Telemetry Dashboard
                                </span>
                            </a>

                            <a href="{{ route('drivers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                                Manage Drivers
                            </a>

                            <a href="{{ route('security.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-[#ECF3FF] text-[#465FFF] font-medium text-sm">
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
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
                <div class="flex items-center gap-2 lg:hidden">
                    <a href="{{ route('dashboard') }}" class="text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">Dashboard</a>
                    <a href="{{ route('drivers.index') }}" class="text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">Drivers</a>
                </div>

                <div class="hidden lg:block">
                    <p class="text-sm font-semibold text-slate-800">Admin Security & Access Governance</p>
                    <p class="text-xs text-slate-500">Audit logs, pending admin approvals, and active device sessions</p>
                </div>

                <div class="flex items-center gap-3 ml-auto">
                    <div class="flex items-center gap-3 pl-2">
                        <div class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">
                            LTO
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'LTO Admin' }}</p>
                            <p class="text-xs text-slate-500">Region XI Telemetry</p>
                        </div>
                    </div>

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

                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Security & Access Control</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Monitor LTO portal login attempts, approve new administrators, and manage active sessions.</p>
                </div>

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

                <!-- Pending Admin Account Approvals (Primary Admin Only) -->
                @if($canManageSessions ?? false)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Pending Admin Account Approvals</h2>
                                <p class="text-xs text-slate-500">Review new LTO admin registration requests before enabling email verification, OTP, and portal access.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg {{ ($pendingAdminUsers ?? collect())->count() > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ ($pendingAdminUsers ?? collect())->count() }} Pending Requests
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-[#F9FAFB]">
                                    <tr>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Applicant Name</th>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email Address</th>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Requested At</th>
                                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Approval Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse(($pendingAdminUsers ?? []) as $pendingUser)
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="px-6 py-3.5 whitespace-nowrap text-sm font-semibold text-slate-900">
                                                {{ $pendingUser->name }}
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-sm text-slate-600">
                                                {{ $pendingUser->email }}
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-sm text-slate-500">
                                                {{ $pendingUser->created_at ? $pendingUser->created_at->format('M d, Y h:i A') : 'N/A' }}
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-right text-xs space-x-2">
                                                <form method="POST" action="{{ route('admin-approvals.approve', $pendingUser->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3.5 py-1.5 font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin-approvals.reject', $pendingUser->id) }}" class="inline"
                                                    onsubmit="return confirm('Reject and remove this pending admin account request?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3.5 py-1.5 font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                                        Reject
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400">
                                                No pending admin account requests at the moment.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Active Sessions & Device Management (Primary Admin Only) -->
                @if($canManageSessions ?? false)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Active Sessions & Logged-In Devices</h2>
                                <p class="text-xs text-slate-500">Monitor active admin sessions and remotely terminate unfamiliar devices.</p>
                            </div>

                            <form method="POST" action="{{ route('sessions.logout-others') }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <input type="password" name="password" required placeholder="Confirm admin password"
                                    class="px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                <button type="submit"
                                    class="px-3.5 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition">
                                    Log Out Other Devices
                                </button>
                            </form>
                        </div>

                        @if($errors->has('password'))
                            <div class="px-6 py-3 bg-red-50 border-b border-red-100 text-xs font-medium text-red-700">
                                {{ $errors->first('password') }}
                            </div>
                        @endif

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100">
                                <thead class="bg-[#F9FAFB]">
                                    <tr>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Device & Browser</th>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">IP Address</th>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Last Active</th>
                                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Session Control</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse(($activeSessions ?? []) as $session)
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="px-6 py-3.5 whitespace-nowrap">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="text-sm font-semibold text-slate-800">{{ $session->device_label }}</span>
                                                    @if($session->is_current)
                                                        <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700">
                                                            This Device
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-slate-400 max-w-md truncate" title="{{ $session->user_agent }}">
                                                    {{ $session->user_agent }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-sm font-mono text-slate-600">
                                                {{ $session->ip_address }}
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-sm text-slate-500">
                                                {{ $session->last_activity->diffForHumans() }} ({{ $session->last_activity->format('M d, h:i A') }})
                                            </td>
                                            <td class="px-6 py-3.5 whitespace-nowrap text-right">
                                                @if($session->is_current)
                                                    <span class="text-xs text-slate-400 font-medium">Current Session</span>
                                                @else
                                                    <form method="POST" action="{{ route('sessions.destroy', $session->id) }}" class="inline"
                                                        onsubmit="return confirm('Terminate this device session?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                                            Terminate
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400">
                                                No active database sessions found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Security Audit Table: Recent Admin Login Activities (With Date/Status Filter + Pagination + 30-Day Prune) -->
                <div id="securityAuditCard" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden transition-opacity duration-200"></div>
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Admin Login Security Audit</h2>
                                <p class="text-xs text-slate-500">Recent sign-in attempts, IP addresses, and brute-force lockout monitoring (max 5 failed attempts)</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg {{ ($failedLoginCount ?? 0) > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                {{ $failedLoginCount ?? 0 }} Failed Attempts Logged
                            </span>
                        </div>

                        <!-- Filter Bar + Prune Button -->
                        <div class="flex flex-wrap items-center justify-between gap-2 p-2.5 bg-[#F9FAFB] border border-slate-200 rounded-xl">
                            <form method="GET" action="{{ route('security.index') }}" class="flex flex-wrap items-center gap-2">
                                <select name="audit_range" onchange="this.form.submit()"
                                    class="px-2.5 py-1.5 text-xs font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                    <option value="all" {{ ($auditRange ?? 'all') === 'all' ? 'selected' : '' }}>All Time</option>
                                    <option value="today" {{ ($auditRange ?? '') === 'today' ? 'selected' : '' }}>Today</option>
                                    <option value="yesterday" {{ ($auditRange ?? '') === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                                    <option value="week" {{ ($auditRange ?? '') === 'week' ? 'selected' : '' }}>This Week</option>
                                    <option value="month" {{ ($auditRange ?? '') === 'month' ? 'selected' : '' }}>This Month</option>
                                </select>

                                <select name="audit_status" onchange="this.form.submit()"
                                    class="px-2.5 py-1.5 text-xs font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                                    <option value="all" {{ ($auditStatus ?? 'all') === 'all' ? 'selected' : '' }}>All Statuses</option>
                                    <option value="failed" {{ ($auditStatus ?? '') === 'failed' ? 'selected' : '' }}>Failed Attempts Only</option>
                                    <option value="success" {{ ($auditStatus ?? '') === 'success' ? 'selected' : '' }}>Successful Logins Only</option>
                                </select>

                                @if(($auditRange ?? 'all') !== 'all' || ($auditStatus ?? 'all') !== 'all')
                                    <a href="{{ route('security.index') }}"
                                        class="px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 hover:bg-slate-100 rounded-lg transition">
                                        Reset
                                    </a>
                                @endif
                            </form>

                            @if($canManageSessions ?? false)
                                <form method="POST" action="{{ route('security.prune-logs') }}"
                                    onsubmit="return confirm('Delete all login audit records older than 30 days?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 bg-white border border-slate-200 hover:border-red-200 hover:bg-red-50 rounded-lg transition">
                                        Clear Logs Older than 30 Days
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-[#F9FAFB]">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">IP Address</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Device / User Agent</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse(($recentLoginActivities ?? []) as $activity)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-3.5 whitespace-nowrap text-sm font-medium text-slate-800">
                                            {{ $activity->email }}
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap">
                                            @if($activity->status === 'success')
                                                <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Success
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-red-50 text-red-600 border border-red-200">
                                                    Failed
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap text-sm font-mono text-slate-600">
                                            {{ $activity->ip_address ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-3.5 text-xs text-slate-500 max-w-xs truncate" title="{{ $activity->user_agent }}">
                                            {{ $activity->user_agent ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap text-sm text-slate-500">
                                            {{ $activity->created_at ? $activity->created_at->format('M d, Y h:i:s A') : 'N/A' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400">
                                            No login activity found for the selected filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($recentLoginActivities->hasPages())
                        <div class="px-6 py-4 border-t border-slate-100">
                            {{ $recentLoginActivities->links() }}
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>

    <!-- Preserve Scroll Position -->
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
    <!-- Smooth AJAX Pagination for Admin Login Security Audit -->
    <script>
        (function () {
            document.addEventListener('click', async function (e) {
                const link = e.target.closest('#securityAuditCard nav a[href]');
                if (!link) return;

                e.preventDefault();
                const card = document.getElementById('securityAuditCard');
                if (!card) return;

                card.classList.add('opacity-50', 'pointer-events-none');

                try {
                    const res = await fetch(link.href, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newCard = doc.getElementById('securityAuditCard');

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
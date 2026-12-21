<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\LoginActivity;
use App\Models\User;
use App\Models\ViolationLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $heatmapRange = $request->input('heatmap_range', 'week');
        $heatmapDate = $request->input('heatmap_date');
        $heatmapType = $request->input('heatmap_type', 'all');

        // 1. KPI Summary Stats
        $totalViolations = ViolationLog::count();
        $totalDrivers = Driver::count();
        $todayViolations = ViolationLog::whereDate('recorded_at', today())->count();
        $avgSpeed = round(ViolationLog::avg('speed') ?? 0, 1);

        // 2. Heatmap Data & Hotspot Markers (Backend Filtered + exclude 0.0, 0.0 invalid GPS locks)
        $heatmapQuery = ViolationLog::with('driver')
            ->whereNotNull('gps_latitude')
            ->whereNotNull('gps_longitude')
            ->where('gps_latitude', '!=', 0)
            ->where('gps_longitude', '!=', 0);

        if (! empty($heatmapDate)) {
            $heatmapQuery->whereDate('recorded_at', $heatmapDate);
            $heatmapRange = 'custom';
        } else {
            if ($heatmapRange === 'today') {
                $heatmapQuery->whereDate('recorded_at', today());
            } elseif ($heatmapRange === 'yesterday') {
                $heatmapQuery->whereDate('recorded_at', today()->subDay());
            } elseif ($heatmapRange === 'week') {
                $heatmapQuery->whereBetween('recorded_at', [
                    now()->startOfWeek()->toDateTimeString(),
                    now()->endOfWeek()->toDateTimeString(),
                ]);
            } elseif ($heatmapRange === 'month') {
                $heatmapQuery->whereMonth('recorded_at', now()->month)
                    ->whereYear('recorded_at', now()->year);
            }
        }

        if (! empty($heatmapType) && $heatmapType !== 'all') {
            $heatmapQuery->where('violation_type', 'like', $heatmapType . '%');
        }

        $heatmapLogs = $heatmapQuery
            ->orderByDesc('recorded_at')
            ->get([
                'id',
                'driver_id',
                'violation_type',
                'speed',
                'gps_latitude',
                'gps_longitude',
                'recorded_at',
            ]);

        $heatmapData = $heatmapLogs->map(function ($log) {
            return [(float) $log->gps_latitude, (float) $log->gps_longitude, 1.0];
        })->values()->toArray();

        $heatmapMarkers = $heatmapLogs->map(function ($log) {
            $lat = (float) $log->gps_latitude;
            $lng = (float) $log->gps_longitude;
            $typeLower = strtolower((string) $log->violation_type);
            $isCritical = str_contains($typeLower, 'microsleep')
                || str_contains($typeLower, 'unresponsive')
                || str_contains($typeLower, 'warnings: 3/3');

            return [
                'id'             => $log->id,
                'lat'            => $lat,
                'lng'            => $lng,
                'driver'         => $log->driver->name ?? 'Unknown Driver',
                'license'        => $log->driver->license_number ?? 'N/A',
                'plate'          => $log->driver->plate_number ?? 'N/A',
                'violation_type' => $log->violation_type ?? 'Drowsiness Alert',
                'speed'          => number_format((float) ($log->speed ?? 0), 1),
                'recorded_at'    => $log->recorded_at
                    ? Carbon::parse($log->recorded_at)->format('M d, Y h:i A')
                    : 'N/A',
                'severity'       => $isCritical ? 'high' : 'moderate',
            ];
        })->values()->toArray();

        // 3. Violation Breakdown for Donut Chart (Fixed Legend Order)
        $violationBreakdown = ViolationLog::select('violation_type', DB::raw('count(*) as total'))
            ->where('violation_type', '!=', 'Monitoring Interrupted (Warnings: 5/3)')
            ->groupBy('violation_type')
            ->orderByRaw("CASE violation_type
                WHEN 'Microsleep' THEN 1
                WHEN 'Unresponsive/Nodding' THEN 2
                WHEN 'Monitoring Interrupted (App Force-Closed)' THEN 3
                WHEN 'Monitoring Interrupted (Warnings: 1/3)' THEN 4
                WHEN 'Monitoring Interrupted (Warnings: 2/3)' THEN 5
                WHEN 'Monitoring Interrupted (Warnings: 3/3)' THEN 6
                WHEN 'Unmonitored Driving Attempt' THEN 7
                WHEN 'Shift Ended / Driver Logged Out' THEN 8
                ELSE 9
            END ASC")
            ->get();

        // 4. Paginated & Searchable Table Logs
        $logs = ViolationLog::with('driver')
            ->when($search, function ($query, $search) {
                $query->where('violation_type', 'like', "%{$search}%")
                    ->orWhereHas('driver', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('license_number', 'like', "%{$search}%");
                    });
            })
            ->orderBy('recorded_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        // Sidebar Pending Approvals Badge Count (Primary Admin Only)
        $canManageSessions = $this->isPrimaryAdmin($request->user());
        $pendingAdminCount = $canManageSessions
            ? User::where('approval_status', 'pending')->count()
            : 0;

        return view('dashboard', compact(
            'logs',
            'heatmapData',
            'heatmapMarkers',
            'heatmapRange',
            'heatmapDate',
            'heatmapType',
            'totalViolations',
            'totalDrivers',
            'todayViolations',
            'avgSpeed',
            'violationBreakdown',
            'search',
            'canManageSessions',
            'pendingAdminCount'
        ));
    }

    public function security(Request $request)
    {
        $auditRange = $request->input('audit_range', 'all');
        $auditStatus = $request->input('audit_status', 'all');

        $auditQuery = LoginActivity::query();

        if ($auditRange === 'today') {
            $auditQuery->whereDate('created_at', today());
        } elseif ($auditRange === 'yesterday') {
            $auditQuery->whereDate('created_at', today()->subDay());
        } elseif ($auditRange === 'week') {
            $auditQuery->whereBetween('created_at', [
                now()->startOfWeek()->toDateTimeString(),
                now()->endOfWeek()->toDateTimeString(),
            ]);
        } elseif ($auditRange === 'month') {
            $auditQuery->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);
        }

        if (in_array($auditStatus, ['success', 'failed'], true)) {
            $auditQuery->where('status', $auditStatus);
        }

        $recentLoginActivities = $auditQuery->latest()->paginate(10)->withQueryString();
        $failedLoginCount = LoginActivity::where('status', 'failed')->count();

        $canManageSessions = $this->isPrimaryAdmin($request->user());
        $currentSessionId = $request->session()->getId();
        $activeSessions = collect();
        $pendingAdminUsers = collect();

        if ($canManageSessions) {
            $pendingAdminUsers = User::where('approval_status', 'pending')
                ->orderBy('created_at', 'desc')
                ->get();

            if (config('session.driver') === 'database') {
                $activeSessions = DB::table('sessions')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('last_activity')
                    ->get()
                    ->map(function ($session) use ($currentSessionId) {
                        $ua = (string) ($session->user_agent ?? '');
                        return (object) [
                            'id'            => $session->id,
                            'ip_address'    => $session->ip_address ?? 'Unknown',
                            'user_agent'    => $ua,
                            'device_label'  => $this->parseDeviceLabel($ua),
                            'last_activity' => Carbon::createFromTimestamp($session->last_activity),
                            'is_current'    => $session->id === $currentSessionId,
                        ];
                    });
            }
        }

        $pendingAdminCount = $pendingAdminUsers->count();

        return view('security', compact(
            'recentLoginActivities',
            'failedLoginCount',
            'auditRange',
            'auditStatus',
            'activeSessions',
            'canManageSessions',
            'pendingAdminUsers',
            'pendingAdminCount'
        ));
    }

    public function pruneLoginActivities(Request $request)
    {
        if (! $this->isPrimaryAdmin($request->user())) {
            abort(403, 'Only the primary LTO administrator can prune login audit logs.');
        }

        $deleted = LoginActivity::where('created_at', '<', now()->subDays(30))->delete();

        return back()->with('success', $deleted > 0
            ? "Cleared {$deleted} login audit record(s) older than 30 days."
            : 'No login audit records older than 30 days were found.');
    }

    public function suggestions(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $scope = $request->input('scope', 'dashboard');

        if (strlen($q) < 1) {
            return response()->json([]);
        }

        $results = [];

        // Matching Drivers (Name, License, Plate)
        $drivers = Driver::where('name', 'like', "%{$q}%")
            ->orWhere('license_number', 'like', "%{$q}%")
            ->orWhere('plate_number', 'like', "%{$q}%")
            ->limit(6)
            ->get(['name', 'license_number', 'plate_number']);

        foreach ($drivers as $driver) {
            if (stripos((string) $driver->name, $q) !== false) {
                $results[] = [
                    'value' => $driver->name,
                    'label' => $driver->name,
                    'sub'   => 'Driver • ' . ($driver->license_number ?? 'No License'),
                    'type'  => 'Driver',
                ];
            } elseif (stripos((string) $driver->license_number, $q) !== false) {
                $results[] = [
                    'value' => $driver->license_number,
                    'label' => $driver->license_number,
                    'sub'   => 'License • ' . $driver->name,
                    'type'  => 'License',
                ];
            } elseif ($scope === 'drivers' && stripos((string) $driver->plate_number, $q) !== false) {
                $results[] = [
                    'value' => $driver->plate_number,
                    'label' => $driver->plate_number,
                    'sub'   => 'Plate • ' . $driver->name,
                    'type'  => 'Plate',
                ];
            }
        }

        // Matching Violation Types (for Dashboard search)
        if ($scope === 'dashboard') {
            $violationTypes = ViolationLog::where('violation_type', 'like', "%{$q}%")
                ->distinct()
                ->limit(5)
                ->pluck('violation_type');

            foreach ($violationTypes as $type) {
                $results[] = [
                    'value' => $type,
                    'label' => $type,
                    'sub'   => 'Violation Type',
                    'type'  => 'Violation',
                ];
            }
        }

        // Remove duplicates by value & limit to 8
        $unique = collect($results)
            ->unique('value')
            ->take(8)
            ->values();

        return response()->json($unique);
    }

    public function approveAdmin(Request $request, User $user)
    {
        if (! $this->isPrimaryAdmin($request->user())) {
            abort(403, 'Only the primary LTO administrator can approve admin accounts.');
        }

        $user->update([
            'approval_status' => 'approved',
            'approved_at'     => now(),
        ]);

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Failed to send verification email after approval: ' . $e->getMessage());
        }

        return back()->with('success', "Admin account for {$user->email} has been approved.");
    }

    public function rejectAdmin(Request $request, User $user)
    {
        if (! $this->isPrimaryAdmin($request->user())) {
            abort(403, 'Only the primary LTO administrator can reject admin accounts.');
        }

        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', 'You cannot reject your own primary admin account.');
        }

        $email = $user->email;
        $user->delete();

        return back()->with('success', "Pending admin request for {$email} has been rejected and removed.");
    }

    public function destroyViolation(ViolationLog $violation)
    {
        try {
            $violation->delete();

            return back()->with('success', 'Violation log deleted successfully.');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to delete violation log.');
        }
    }

    public function destroySession(Request $request, string $sessionId)
    {
        if (! $this->isPrimaryAdmin($request->user())) {
            abort(403, 'Only the primary LTO administrator can manage active sessions.');
        }

        if ($sessionId === $request->session()->getId()) {
            return back()->with('error', 'Use the Logout button to end your current session.');
        }

        DB::table('sessions')
            ->where('id', $sessionId)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Selected device session terminated successfully.');
    }

    public function logoutOtherDevices(Request $request)
    {
        if (! $this->isPrimaryAdmin($request->user())) {
            abort(403, 'Only the primary LTO administrator can log out other devices.');
        }

        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Incorrect admin password. Could not log out other devices.']);
        }

        Auth::logoutOtherDevices($request->password);

        if (config('session.driver') === 'database') {
            DB::table('sessions')
                ->where('user_id', Auth::id())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return back()->with('success', 'All other active device sessions have been logged out.');
    }

    private function isPrimaryAdmin($user): bool
    {
        if (! $user) {
            return false;
        }

        $primaryAdminId = User::orderBy('id', 'asc')->value('id');

        return (int) $user->id === (int) $primaryAdminId;
    }

    private function parseDeviceLabel(string $ua): string
    {
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Microsoft Edge',
            str_contains($ua, 'Chrome/') => 'Google Chrome',
            str_contains($ua, 'Firefox/') => 'Mozilla Firefox',
            str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/') => 'Apple Safari',
            default => 'Browser',
        };

        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows PC',
            str_contains($ua, 'Android') => 'Android Phone',
            str_contains($ua, 'iPhone'), str_contains($ua, 'iPad') => 'iOS / iPadOS',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Unknown Device',
        };

        return "{$os} • {$browser}";
    }

    public function exportPdf(Request $request)
    {
        $range = $request->input('range', 'all');
        $search = $request->input('search');

        $query = ViolationLog::with('driver')->orderBy('recorded_at', 'desc');

        if ($range === 'today') {
            $query->whereDate('recorded_at', today());
            $rangeLabel = 'Today (' . now()->format('M d, Y') . ')';
        } elseif ($range === 'week') {
            $startOfWeek = now()->startOfWeek()->toDateTimeString();
            $endOfWeek   = now()->endOfWeek()->toDateTimeString();
            $query->whereBetween('recorded_at', [$startOfWeek, $endOfWeek]);
            $rangeLabel = 'This Week (' . now()->startOfWeek()->format('M d') . ' - ' . now()->endOfWeek()->format('M d, Y') . ')';
        } elseif ($range === 'month') {
            $query->whereMonth('recorded_at', now()->month)
                  ->whereYear('recorded_at', now()->year);
            $rangeLabel = 'This Month (' . now()->format('F Y') . ')';
        } else {
            $rangeLabel = 'All Time';
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('violation_type', 'like', "%{$search}%")
                    ->orWhereHas('driver', function ($driverQuery) use ($search) {
                        $driverQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('license_number', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->get();

        $pdf = Pdf::loadView('reports.violations-pdf', compact('logs', 'rangeLabel', 'search'));

        $filenameSuffix = ! empty($search) ? 'filtered' : $range;

        return $pdf->stream("DriveGuard_LTO_Report_{$filenameSuffix}.pdf");
    }
    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => ['required', 'string', 'max:500000'],
        ]);

        $photo = $request->input('profile_photo');
        if (! str_starts_with($photo, 'data:image/')) {
            return back()->with('error', 'Invalid image format. Please upload a valid photo.');
        }

        $request->user()->update([
            'profile_photo' => $photo,
        ]);

        return back()->with('success', 'Profile picture updated successfully.');
    }

    public function removeProfilePhoto(Request $request)
    {
        $request->user()->update([
            'profile_photo' => null,
        ]);

        return back()->with('success', 'Profile picture removed.');
    }
}
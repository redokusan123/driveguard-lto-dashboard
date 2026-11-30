<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\LoginActivity;
use App\Models\ViolationLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // 1. KPI Summary Stats
        $totalViolations = ViolationLog::count();
        $totalDrivers = Driver::count();
        $todayViolations = ViolationLog::whereDate('recorded_at', today())->count();
        $avgSpeed = round(ViolationLog::avg('speed') ?? 0, 1);

        // 2. Heatmap Data (exclude 0.0, 0.0 invalid GPS locks)
        $heatmapLogs = ViolationLog::whereNotNull('gps_latitude')
            ->whereNotNull('gps_longitude')
            ->where('gps_latitude', '!=', 0)
            ->where('gps_longitude', '!=', 0)
            ->get(['gps_latitude', 'gps_longitude']);

        $heatmapData = $heatmapLogs->map(function ($log) {
            return [(float) $log->gps_latitude, (float) $log->gps_longitude, 1.0];
        })->values()->toArray();

        // 3. Violation Breakdown for Donut Chart
        $violationBreakdown = ViolationLog::select('violation_type', DB::raw('count(*) as total'))
            ->groupBy('violation_type')
            ->orderByDesc('total')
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

        // 5. Login Activity Audit Logs (Step 2)
        $recentLoginActivities = LoginActivity::latest()->take(10)->get();
        $failedLoginCount = LoginActivity::where('status', 'failed')->count();

        return view('dashboard', compact(
            'logs',
            'heatmapData',
            'totalViolations',
            'totalDrivers',
            'todayViolations',
            'avgSpeed',
            'violationBreakdown',
            'search',
            'recentLoginActivities',
            'failedLoginCount'
        ));
    }

    public function exportPdf(Request $request)
    {
        $range = $request->input('range', 'all');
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

        $logs = $query->get();

        $pdf = Pdf::loadView('reports.violations-pdf', compact('logs', 'rangeLabel'));

        return $pdf->stream("DriveGuard_LTO_Report_{$range}.pdf");
    }
}
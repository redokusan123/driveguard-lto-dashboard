<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ViolationLog;
use Illuminate\Http\Request;

class TelemetryController extends Controller
{
    public function syncViolations(Request $request)
    {
        // Modawat og bulk array ('data') o single JSON object gikan sa Android
        $violations = $request->has('data') ? $request->input('data') : [$request->all()];

        $syncedCount = 0;

        foreach ($violations as $violation) {
            ViolationLog::create([
                'driver_id'      => $violation['driver_id'] ?? 1,
                'violation_type' => $violation['violation_type'] ?? 'Unknown',
                'gps_latitude'   => $violation['gps_latitude'] ?? 0.0,
                'gps_longitude'  => $violation['gps_longitude'] ?? 0.0,
                'speed'          => $violation['speed'] ?? $violation['speed_kmh'] ?? 0.0,
                'recorded_at'    => $violation['recorded_at'] ?? now(),
            ]);

            $syncedCount++;
        }

        return response()->json([
            'status' => 'success',
            'message' => "Successfully synced {$syncedCount} violation log(s) to the LTO Dashboard.",
        ], 200);
    }
}
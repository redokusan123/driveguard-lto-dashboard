<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\ViolationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
   public function index(Request $request)
    {
        $search = $request->input('search');

        $drivers = Driver::withCount('violationLogs')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('license_number', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $totalDrivers = Driver::count();
        $driversWithViolations = Driver::has('violationLogs')->count();
        $totalViolations = ViolationLog::count();

        return view('drivers.index', compact(
            'drivers',
            'totalDrivers',
            'driversWithViolations',
            'totalViolations',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'license_number' => 'required|string|max:50|unique:drivers,license_number',
            'plate_number'   => 'nullable|string|max:20',
            'vehicle_type'   => 'nullable|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'password'       => 'required|string|min:6',
        ]);

        Driver::create([
            'name'           => $request->name,
            'license_number' => strtoupper($request->license_number),
            'plate_number'   => $request->plate_number ? strtoupper($request->plate_number) : null,
            'vehicle_type'   => $request->vehicle_type,
            'contact_number' => $request->contact_number,
            'password'       => Hash::make($request->password),
        ]);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver account provisioned successfully.');
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'license_number' => 'required|string|max:50|unique:drivers,license_number,' . $driver->id,
            'plate_number'   => 'nullable|string|max:20',
            'vehicle_type'   => 'nullable|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'password'       => 'nullable|string|min:6',
        ]);

        $data = [
            'name'           => $request->name,
            'license_number' => strtoupper($request->license_number),
            'plate_number'   => $request->plate_number ? strtoupper($request->plate_number) : null,
            'vehicle_type'   => $request->vehicle_type,
            'contact_number' => $request->contact_number,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $driver->update($data);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver details updated successfully.');
    }
}
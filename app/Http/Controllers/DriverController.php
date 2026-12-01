<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\ViolationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $drivers = Driver::withCount('violationLogs')
            ->with(['violationLogs' => function ($query) {
                $query->orderByDesc('recorded_at')->take(20);
            }])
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
        $request->merge($this->normalizeDriverPayload($request));

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[A-Z0-9\s\'-]+$/'],
            'license_number' => ['required', 'string', 'unique:drivers,license_number', 'regex:/^[A-Z]\d{2}-\d{2}-\d{6}$/'],
            'plate_number'   => ['required', 'string', 'regex:/^[U-Z][A-Z]{2}\d{4}$/'],
            'vehicle_type'   => ['required', 'string', 'max:50'],
            'contact_number' => ['required', 'string', 'regex:/^09\d{2}-\d{3}-\d{4}$/'],
            'password'       => ['required', 'string', 'min:8', 'max:16'],
        ], [
            'name.required'           => 'The driver full name is required.',
            'name.regex'              => 'Full name must be in ALL CAPS and must not contain periods (.) or commas (,).',
            'license_number.required' => 'LTO license number is required.',
            'license_number.unique'   => 'This LTO license number is already registered.',
            'license_number.regex'    => 'License number must follow the format A00-00-000000 (1 letter and 10 digits with dashes).',
            'plate_number.required'   => 'Plate number is required and cannot be blank.',
            'plate_number.regex'      => 'Plate number must have 3 letters (starting with U to Z) and 4 digits (e.g., UAA1234).',
            'contact_number.required' => 'Contact number is required and cannot be blank.',
            'contact_number.regex'    => 'Contact number must start with 09 and have 11 digits with dashes (e.g., 0912-345-6789).',
            'password.required'       => 'App login password is required.',
            'password.min'            => 'Password must be at least 8 characters.',
            'password.max'            => 'Password must not exceed 16 characters.',
        ]);

        Driver::create([
            'name'           => $validated['name'],
            'license_number' => $validated['license_number'],
            'plate_number'   => $validated['plate_number'],
            'vehicle_type'   => $validated['vehicle_type'],
            'contact_number' => $validated['contact_number'],
            'password'       => Hash::make($validated['password']),
        ]);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver account provisioned successfully.');
    }

    public function update(Request $request, Driver $driver)
    {
        $request->merge($this->normalizeDriverPayload($request));

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[A-Z0-9\s\'-]+$/'],
            'license_number' => ['required', 'string', 'unique:drivers,license_number,' . $driver->id, 'regex:/^[A-Z]\d{2}-\d{2}-\d{6}$/'],
            'plate_number'   => ['required', 'string', 'regex:/^[U-Z][A-Z]{2}\d{4}$/'],
            'vehicle_type'   => ['required', 'string', 'max:50'],
            'contact_number' => ['required', 'string', 'regex:/^09\d{2}-\d{3}-\d{4}$/'],
            'password'       => ['nullable', 'string', 'min:8', 'max:16'],
        ], [
            'name.required'           => 'The driver full name is required.',
            'name.regex'              => 'Full name must be in ALL CAPS and must not contain periods (.) or commas (,).',
            'license_number.required' => 'LTO license number is required.',
            'license_number.unique'   => 'This LTO license number is already registered.',
            'license_number.regex'    => 'License number must follow the format A00-00-000000 (1 letter and 10 digits with dashes).',
            'plate_number.required'   => 'Plate number is required and cannot be blank.',
            'plate_number.regex'      => 'Plate number must have 3 letters (starting with U to Z) and 4 digits (e.g., UAA1234).',
            'contact_number.required' => 'Contact number is required and cannot be blank.',
            'contact_number.regex'    => 'Contact number must start with 09 and have 11 digits with dashes (e.g., 0912-345-6789).',
            'password.min'            => 'Password must be at least 8 characters.',
            'password.max'            => 'Password must not exceed 16 characters.',
        ]);

        $data = [
            'name'           => $validated['name'],
            'license_number' => $validated['license_number'],
            'plate_number'   => $validated['plate_number'],
            'vehicle_type'   => $validated['vehicle_type'],
            'contact_number' => $validated['contact_number'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $driver->update($data);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver details updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        try {
            DB::transaction(function () use ($driver) {
                if (method_exists($driver, 'violationLogs')) {
                    $driver->violationLogs()->delete();
                }

                $driver->delete();
            });

            return redirect()->route('drivers.index')
                ->with('success', 'Driver account removed successfully.');
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('drivers.index')
                ->withErrors([
                    'delete' => 'Unable to remove driver account: ' . $e->getMessage(),
                ]);
        }
    }

    private function normalizeDriverPayload(Request $request): array
    {
        $name = strtoupper(str_replace(['.', ','], '', trim((string) $request->input('name', ''))));

        $rawLicense = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $request->input('license_number', '')));
        $letter = preg_replace('/[^A-Z]/', '', substr($rawLicense, 0, 1));
        $digits = substr(preg_replace('/\D/', '', substr($rawLicense, strlen($letter))), 0, 10);
        $combinedLicense = $letter . $digits;

        $licenseFormatted = substr($combinedLicense, 0, 3);
        if (strlen($combinedLicense) > 3) {
            $licenseFormatted .= '-' . substr($combinedLicense, 3, 2);
        }
        if (strlen($combinedLicense) > 5) {
            $licenseFormatted .= '-' . substr($combinedLicense, 5, 6);
        }

        $plate = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $request->input('plate_number', '')));

        $rawContactDigits = preg_replace('/\D/', '', (string) $request->input('contact_number', ''));
        if ($rawContactDigits !== '' && !str_starts_with($rawContactDigits, '09')) {
            $rawContactDigits = '09' . ltrim($rawContactDigits, '0');
        }
        $contactDigits = substr($rawContactDigits, 0, 11);

        $contactFormatted = substr($contactDigits, 0, 4);
        if (strlen($contactDigits) > 4) {
            $contactFormatted .= '-' . substr($contactDigits, 4, 3);
        }
        if (strlen($contactDigits) > 7) {
            $contactFormatted .= '-' . substr($contactDigits, 7, 4);
        }

        return [
            'name'           => $name,
            'license_number' => $licenseFormatted,
            'plate_number'   => $plate,
            'contact_number' => $contactFormatted,
        ];
    }
}
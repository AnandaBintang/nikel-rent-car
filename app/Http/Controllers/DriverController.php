<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Region;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::with('region');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('license_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query->orderBy('name')->paginate(10)->withQueryString();
        $regions = Region::all();

        return view('drivers.index', compact('drivers', 'regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|unique:drivers',
            'region_id' => 'required|exists:regions,id',
        ]);

        $driver = Driver::create($validated);
        ActivityLogService::log('driver_created', $driver, $validated);

        return redirect()->route('drivers.index')->with('success', 'Driver berhasil ditambahkan.');
    }
}

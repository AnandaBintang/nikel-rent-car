<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Region;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('region');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('ownership')) {
            $query->where('ownership', $request->ownership);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->orderBy('registration_number')->paginate(10)->withQueryString();
        $regions = Region::all();

        return view('vehicles.index', compact('vehicles', 'regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_number' => 'required|string|unique:vehicles',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'type' => 'required|in:passenger,cargo',
            'ownership' => 'required|in:company,rental',
            'rental_company' => 'nullable|required_if:ownership,rental|string|max:200',
            'region_id' => 'required|exists:regions,id',
        ]);

        $vehicle = Vehicle::create($validated);
        ActivityLogService::log('vehicle_created', $vehicle, $validated);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }
}

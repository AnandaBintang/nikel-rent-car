<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use App\Models\BookingApproval;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleBooking::with(['vehicle', 'driver', 'user', 'approvals.approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('vehicle', fn($vq) => $vq->where('registration_number', 'like', "%{$search}%"))
                    ->orWhereHas('driver', fn($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', 'available')->with('region')->get();
        $drivers = Driver::where('status', 'available')->with('region')->get();
        $approvers = User::where('role', 'approver')->with('region')->get();

        return view('bookings.create', compact('vehicles', 'drivers', 'approvers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'purpose' => 'required|string|max:500',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'notes' => 'nullable|string|max:1000',
            'approvers' => 'required|array|min:2',
            'approvers.*' => 'required|exists:users,id',
        ], [
            'approvers.required' => 'Minimal 2 approver harus dipilih.',
            'approvers.min' => 'Minimal 2 approver harus dipilih.',
            'start_date.after_or_equal' => 'Tanggal mulai minimal hari ini.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $booking = VehicleBooking::create([
                'booking_number' => VehicleBooking::generateBookingNumber(),
                'user_id' => $request->user()->id,
                'vehicle_id' => $validated['vehicle_id'],
                'driver_id' => $validated['driver_id'],
                'purpose' => $validated['purpose'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create approval entries for each level
            foreach ($validated['approvers'] as $level => $approverId) {
                BookingApproval::create([
                    'booking_id' => $booking->id,
                    'approver_id' => $approverId,
                    'approval_level' => $level + 1,
                    'status' => 'pending',
                ]);
            }

            $booking->load(['vehicle', 'driver']);

            ActivityLogService::log('booking_created', $booking, [
                'booking_number' => $booking->booking_number,
                'vehicle' => $booking->vehicle->registration_number,
                'driver' => $booking->driver->name,
                'approver_count' => count($validated['approvers']),
            ]);
        });

        return redirect()->route('bookings.index')
            ->with('success', 'Pemesanan kendaraan berhasil dibuat.');
    }

    public function show(VehicleBooking $booking)
    {
        $booking->load(['vehicle.region', 'driver.region', 'user', 'approvals.approver', 'usageLogs']);

        return view('bookings.show', compact('booking'));
    }
}

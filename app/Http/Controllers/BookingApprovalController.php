<?php

namespace App\Http\Controllers;

use App\Models\BookingApproval;
use App\Models\VehicleBooking;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingApprovalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = BookingApproval::with(['booking.vehicle', 'booking.driver', 'booking.user', 'booking.approvals', 'approver'])
            ->where('approver_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: show pending first
            $query->orderByRaw("FIELD(booking_approvals.status, 'pending', 'approved', 'rejected')");
        }

        $approvals = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('approvals.index', compact('approvals'));
    }

    public function show(BookingApproval $approval, Request $request)
    {
        // Ensure only the assigned approver can see this
        if ($approval->approver_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke persetujuan ini.');
        }

        $approval->load(['booking.vehicle.region', 'booking.driver.region', 'booking.user', 'booking.approvals.approver']);

        return view('approvals.show', compact('approval'));
    }

    public function respond(BookingApproval $approval, Request $request)
    {
        if ($approval->approver_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke persetujuan ini.');
        }

        if (!$approval->canBeReviewed()) {
            return back()->with('error', 'Persetujuan ini tidak dapat diproses saat ini. Pastikan level sebelumnya sudah disetujui.');
        }

        $validated = $request->validate([
            'action' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($approval, $validated) {
            $approval->loadMissing(['booking.vehicle', 'booking.driver', 'approver']);
            
            $approval->update([
                'status' => $validated['action'],
                'notes' => $validated['notes'] ?? null,
                'responded_at' => now(),
            ]);

            $booking = $approval->booking;

            if ($validated['action'] === 'rejected') {
                // If any level rejects, the whole booking is rejected
                $booking->update(['status' => 'rejected']);

                ActivityLogService::log('booking_rejected', $booking, [
                    'approval_level' => $approval->approval_level,
                    'approver' => $approval->approver->name,
                    'notes' => $validated['notes'],
                ]);
            } elseif ($validated['action'] === 'approved') {
                ActivityLogService::log('booking_level_approved', $booking, [
                    'approval_level' => $approval->approval_level,
                    'approver' => $approval->approver->name,
                ]);

                // Check if all levels are approved
                if ($booking->isFullyApproved()) {
                    $booking->update(['status' => 'approved']);

                    // Update vehicle and driver status
                    $booking->vehicle->update(['status' => 'in_use']);
                    $booking->driver->update(['status' => 'on_duty']);

                    ActivityLogService::log('booking_fully_approved', $booking, [
                        'booking_number' => $booking->booking_number,
                    ]);
                }
            }
        });

        $actionLabel = $validated['action'] === 'approved' ? 'disetujui' : 'ditolak';

        return redirect()->route('approvals.index')
            ->with('success', "Pemesanan berhasil {$actionLabel}.");
    }
}

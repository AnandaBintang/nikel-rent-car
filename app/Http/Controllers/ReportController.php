<?php

namespace App\Http\Controllers;

use App\Models\VehicleBooking;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $bookings = VehicleBooking::with(['vehicle.region', 'driver', 'user', 'approvals.approver'])
            ->whereBetween('start_date', [$startDate, $endDate])
            ->orderBy('start_date', 'desc')
            ->get();

        // Summary stats
        $summary = [
            'total' => $bookings->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
        ];

        return view('reports.index', compact('bookings', 'startDate', 'endDate', 'summary'));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $bookings = VehicleBooking::with(['vehicle.region', 'driver', 'user', 'approvals.approver'])
            ->whereBetween('start_date', [$startDate, $endDate])
            ->orderBy('start_date', 'desc')
            ->get();

        ActivityLogService::log('report_exported', null, [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_records' => $bookings->count(),
        ]);

        $filename = "laporan_pemesanan_{$startDate}_{$endDate}.xlsx";

        $options = new \OpenSpout\Writer\XLSX\Options();
        $writer = new \OpenSpout\Writer\XLSX\Writer($options);
        $writer->openToBrowser($filename);

        // Header Row
        $headerRow = \OpenSpout\Common\Entity\Row::fromValues([
            'No', 'No. Booking', 'Tanggal Mulai', 'Tanggal Selesai', 
            'Kendaraan', 'Plat Nomor', 'Jenis', 'Driver', 
            'Tujuan/Keperluan', 'Region', 'Status', 
            'Approver 1', 'Status Approval 1', 
            'Approver 2', 'Status Approval 2',
            'Dibuat Oleh', 'Tanggal Dibuat'
        ]);
        $writer->addRow($headerRow);

        $statusLabels = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'completed' => 'Selesai'];

        foreach ($bookings as $idx => $booking) {
            $approvals = $booking->approvals->sortBy('approval_level');
            $approval1 = $approvals->firstWhere('approval_level', 1);
            $approval2 = $approvals->firstWhere('approval_level', 2);

            $row = \OpenSpout\Common\Entity\Row::fromValues([
                $idx + 1,
                $booking->booking_number,
                $booking->start_date->format('d/m/Y'),
                $booking->end_date->format('d/m/Y'),
                $booking->vehicle->brand . ' ' . $booking->vehicle->model,
                $booking->vehicle->registration_number,
                $booking->vehicle->type === 'passenger' ? 'Angkutan Orang' : 'Angkutan Barang',
                $booking->driver->name,
                $booking->purpose,
                $booking->vehicle->region->name ?? '-',
                $statusLabels[$booking->status] ?? $booking->status,
                $approval1?->approver?->name ?? '-',
                $statusLabels[$approval1?->status] ?? '-',
                $approval2?->approver?->name ?? '-',
                $statusLabels[$approval2?->status] ?? '-',
                $booking->user->name,
                $booking->created_at->format('d/m/Y H:i'),
            ]);

            $writer->addRow($row);
        }

        $writer->close();
        exit();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\BookingApproval;
use App\Models\FuelLog;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Summary cards
        $totalVehicles = Vehicle::count();
        $activeBookings = VehicleBooking::whereIn('status', ['pending', 'approved'])->count();
        $pendingApprovals = BookingApproval::where('status', 'pending')->count();
        $totalFuelCost = FuelLog::whereMonth('log_date', now()->month)->sum('cost');

        // Chart 1: Booking per month (last 6 months)
        $bookingsByMonth = VehicleBooking::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $bookingChartLabels = $bookingsByMonth->map(fn($b) => $this->monthName($b->month) . ' ' . $b->year);
        $bookingChartData = $bookingsByMonth->pluck('total');

        // Chart 2: Vehicle status distribution
        $vehicleStatusData = Vehicle::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Chart 3: Fuel consumption trend (last 6 months)
        $fuelByMonth = FuelLog::select(
            DB::raw('YEAR(log_date) as year'),
            DB::raw('MONTH(log_date) as month'),
            DB::raw('SUM(amount_liters) as total_liters'),
            DB::raw('SUM(cost) as total_cost')
        )
            ->where('log_date', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $fuelChartLabels = $fuelByMonth->map(fn($f) => $this->monthName($f->month) . ' ' . $f->year);
        $fuelChartLiters = $fuelByMonth->pluck('total_liters');
        $fuelChartCost = $fuelByMonth->pluck('total_cost');

        // Chart 4: Bookings by status
        $bookingStatusData = VehicleBooking::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // For approver: their pending count
        $myPendingApprovals = 0;
        if ($user->isApprover()) {
            $myPendingApprovals = $user->pendingApprovals()
                ->whereHas('booking', fn($q) => $q->where('status', 'pending'))
                ->count();
        }

        return view('dashboard.index', compact(
            'totalVehicles',
            'activeBookings',
            'pendingApprovals',
            'totalFuelCost',
            'bookingChartLabels',
            'bookingChartData',
            'vehicleStatusData',
            'fuelChartLabels',
            'fuelChartLiters',
            'fuelChartCost',
            'bookingStatusData',
            'myPendingApprovals',
        ));
    }

    private function monthName(int $month): string
    {
        $months = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ags', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        return $months[$month] ?? '';
    }
}

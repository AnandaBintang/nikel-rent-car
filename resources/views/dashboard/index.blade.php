@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem pemesanan kendaraan')

@section('content')
<div class="space-y-6 fade-in">

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Kendaraan -->
        <div class="card-hover bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-primary-500/15 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2-1h7zm0 0l6 0V8l-3-3h-3v11z"/></svg>
                </div>
                <span class="text-xs text-emerald-400 font-medium bg-emerald-400/10 px-2 py-0.5 rounded-full">Aktif</span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $totalVehicles }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Kendaraan</p>
        </div>

        <!-- Booking Aktif -->
        <div class="card-hover bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-accent-500/15 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <span class="text-xs text-accent-400 font-medium bg-accent-400/10 px-2 py-0.5 rounded-full">Aktif</span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $activeBookings }}</p>
            <p class="text-xs text-slate-500 mt-1">Pemesanan Aktif</p>
        </div>

        <!-- Pending Approvals -->
        <div class="card-hover bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-500/15 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if($pendingApprovals > 0)
                <span class="text-xs text-amber-400 font-medium bg-amber-400/10 px-2 py-0.5 rounded-full pulse-dot">Perlu Tindakan</span>
                @endif
            </div>
            <p class="text-2xl font-bold text-white">{{ auth()->user()->isApprover() ? $myPendingApprovals : $pendingApprovals }}</p>
            <p class="text-xs text-slate-500 mt-1">Menunggu Persetujuan</p>
        </div>

        <!-- Biaya BBM Bulan Ini -->
        <div class="card-hover bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-emerald-500/15 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs text-slate-500 font-medium">Bulan Ini</span>
            </div>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($totalFuelCost, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Biaya BBM</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Booking per Bulan -->
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Pemesanan per Bulan</h3>
            <div class="h-64">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        <!-- Status Kendaraan -->
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Status Kendaraan</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="vehicleStatusChart"></canvas>
            </div>
        </div>

        <!-- Konsumsi BBM -->
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Konsumsi BBM (Liter)</h3>
            <div class="h-64">
                <canvas id="fuelChart"></canvas>
            </div>
        </div>

        <!-- Status Booking -->
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Distribusi Status Pemesanan</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="bookingStatusChart"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.borderColor = 'rgba(51,65,85,0.5)';

    // 1. Booking per Bulan (Bar Chart)
    new Chart(document.getElementById('bookingChart'), {
        type: 'bar',
        data: {
            labels: @json($bookingChartLabels),
            datasets: [{
                label: 'Jumlah Pemesanan',
                data: @json($bookingChartData),
                backgroundColor: 'rgba(14,165,233,0.6)',
                borderColor: 'rgba(14,165,233,1)',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(51,65,85,0.3)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Vehicle Status (Doughnut)
    new Chart(document.getElementById('vehicleStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Digunakan', 'Maintenance'],
            datasets: [{
                data: [
                    {{ $vehicleStatusData['available'] ?? 0 }},
                    {{ $vehicleStatusData['in_use'] ?? 0 }},
                    {{ $vehicleStatusData['maintenance'] ?? 0 }}
                ],
                backgroundColor: ['rgba(52,211,153,0.8)', 'rgba(14,165,233,0.8)', 'rgba(251,191,36,0.8)'],
                borderColor: '#0f172a',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10 } }
            }
        }
    });

    // 3. Fuel Consumption (Line)
    new Chart(document.getElementById('fuelChart'), {
        type: 'line',
        data: {
            labels: @json($fuelChartLabels),
            datasets: [{
                label: 'Liter',
                data: @json($fuelChartLiters),
                borderColor: 'rgba(245,158,11,1)',
                backgroundColor: 'rgba(245,158,11,0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(245,158,11,1)',
                pointBorderColor: '#0f172a',
                pointBorderWidth: 2,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(51,65,85,0.3)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 4. Booking Status (Doughnut)
    new Chart(document.getElementById('bookingStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'],
            datasets: [{
                data: [
                    {{ $bookingStatusData['pending'] ?? 0 }},
                    {{ $bookingStatusData['approved'] ?? 0 }},
                    {{ $bookingStatusData['rejected'] ?? 0 }},
                    {{ $bookingStatusData['completed'] ?? 0 }}
                ],
                backgroundColor: ['rgba(251,191,36,0.8)', 'rgba(52,211,153,0.8)', 'rgba(248,113,113,0.8)', 'rgba(96,165,250,0.8)'],
                borderColor: '#0f172a',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10 } }
            }
        }
    });
});
</script>
@endpush

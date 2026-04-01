@extends('layouts.app')

@section('title', 'Laporan Pemesanan')
@section('page-title', 'Laporan Periodik')
@section('page-subtitle', 'Laporan pemesanan kendaraan dengan filter tanggal')

@section('content')
<div class="space-y-4 fade-in">

    <!-- Date Filter & Export -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-4">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col sm:flex-row items-end gap-3">
            <div class="flex-1 w-full">
                <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            </div>
            <div class="flex-1 w-full">
                <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            </div>
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-medium py-2.5 px-5 rounded-xl transition-colors text-sm whitespace-nowrap">
                Tampilkan
            </button>
            <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-medium py-2.5 px-5 rounded-xl transition-all shadow-lg shadow-emerald-500/20 text-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-white">{{ $summary['total'] }}</p>
            <p class="text-xs text-slate-500">Total</p>
        </div>
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-amber-400">{{ $summary['pending'] }}</p>
            <p class="text-xs text-slate-500">Menunggu</p>
        </div>
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-emerald-400">{{ $summary['approved'] }}</p>
            <p class="text-xs text-slate-500">Disetujui</p>
        </div>
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-red-400">{{ $summary['rejected'] }}</p>
            <p class="text-xs text-slate-500">Ditolak</p>
        </div>
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-blue-400">{{ $summary['completed'] }}</p>
            <p class="text-xs text-slate-500">Selesai</p>
        </div>
    </div>

    <!-- Report Table -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-800/50 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">
                Laporan: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </h3>
            <span class="text-xs text-slate-500">{{ $bookings->count() }} record</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800/50">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Booking</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kendaraan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Driver</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Keperluan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Region</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Approver 1</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Approver 2</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse($bookings as $idx => $booking)
                    @php
                        $approvals = $booking->approvals->sortBy('approval_level');
                        $a1 = $approvals->firstWhere('approval_level', 1);
                        $a2 = $approvals->firstWhere('approval_level', 2);
                    @endphp
                    <tr class="table-row hover:bg-slate-800/30 transition-colors">
                        <td class="px-4 py-3 text-slate-500">{{ $idx + 1 }}</td>
                        <td class="px-4 py-3 font-mono text-primary-400 font-medium text-xs">{{ $booking->booking_number }}</td>
                        <td class="px-4 py-3 text-slate-300 text-xs">
                            {{ $booking->start_date->format('d/m/Y') }}<br>
                            <span class="text-slate-500">s/d {{ $booking->end_date->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-white text-xs">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                            <p class="text-slate-500 text-xs">{{ $booking->vehicle->registration_number }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-300 text-xs">{{ $booking->driver->name }}</td>
                        <td class="px-4 py-3 text-slate-300 text-xs max-w-xs truncate">{{ $booking->purpose }}</td>
                        <td class="px-4 py-3 text-slate-300 text-xs">{{ $booking->vehicle->region->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge badge-{{ $booking->status_color }}">{{ $booking->status_label }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="text-slate-300">{{ $a1?->approver?->name ?? '-' }}</span>
                            @if($a1)
                            <br><span class="badge badge-{{ $a1->status_color }} mt-0.5">{{ $a1->status_label }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="text-slate-300">{{ $a2?->approver?->name ?? '-' }}</span>
                            @if($a2)
                            <br><span class="badge badge-{{ $a2->status_color }} mt-0.5">{{ $a2->status_label }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-12 text-center text-slate-500">Tidak ada data untuk periode ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

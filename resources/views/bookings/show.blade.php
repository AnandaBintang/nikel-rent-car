@extends('layouts.app')

@section('title', 'Detail Pemesanan')
@section('page-title', 'Detail Pemesanan')
@section('page-subtitle', $booking->booking_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-4 fade-in">

    <!-- Back button -->
    <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-300 text-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke daftar
    </a>

    <!-- Booking Info -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600/10 to-accent-600/10 px-6 py-4 border-b border-slate-800/50 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white font-mono">{{ $booking->booking_number }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Dibuat oleh {{ $booking->user->name }} — {{ $booking->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="badge badge-{{ $booking->status_color }} text-sm">{{ $booking->status_label }}</span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kendaraan -->
            <div class="space-y-4">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Informasi Kendaraan</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">Plat Nomor</p>
                        <p class="text-white font-medium">{{ $booking->vehicle->registration_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Kendaraan</p>
                        <p class="text-white">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Jenis</p>
                        <p class="text-white">{{ $booking->vehicle->type_label }} • {{ $booking->vehicle->ownership_label }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Lokasi</p>
                        <p class="text-white">{{ $booking->vehicle->region->name }}</p>
                    </div>
                </div>
            </div>

            <!-- Detail Pemesanan -->
            <div class="space-y-4">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Detail Pemesanan</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">Driver</p>
                        <p class="text-white font-medium">{{ $booking->driver->name }}</p>
                        <p class="text-xs text-slate-500">{{ $booking->driver->license_number }} • {{ $booking->driver->region->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Tanggal</p>
                        <p class="text-white">{{ $booking->start_date->format('d M Y') }} — {{ $booking->end_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Keperluan</p>
                        <p class="text-white">{{ $booking->purpose }}</p>
                    </div>
                    @if($booking->notes)
                    <div>
                        <p class="text-xs text-slate-500">Catatan</p>
                        <p class="text-slate-300 text-sm">{{ $booking->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Timeline -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-6">
        <h4 class="text-sm font-semibold text-white mb-4">Timeline Persetujuan</h4>

        <div class="space-y-4">
            @foreach($booking->approvals as $idx => $approval)
            <div class="flex gap-4">
                <!-- Timeline line -->
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0
                        {{ $approval->status === 'approved' ? 'bg-emerald-500/20 text-emerald-400' : ($approval->status === 'rejected' ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400') }}">
                        @if($approval->status === 'approved')
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        @elseif($approval->status === 'rejected')
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        @else
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                        @endif
                    </div>
                    @if(!$loop->last)
                    <div class="w-0.5 h-full {{ $approval->status === 'approved' ? 'bg-emerald-500/30' : 'bg-slate-700/50' }}"></div>
                    @endif
                </div>

                <!-- Content -->
                <div class="pb-4 flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-mono text-slate-500 bg-slate-800/50 px-2 py-0.5 rounded">Level {{ $approval->approval_level }}</span>
                        <span class="badge badge-{{ $approval->status_color }}">{{ $approval->status_label }}</span>
                    </div>
                    <p class="text-white font-medium text-sm">{{ $approval->approver->name }}</p>
                    @if($approval->notes)
                    <p class="text-slate-400 text-sm mt-1">"{{ $approval->notes }}"</p>
                    @endif
                    @if($approval->responded_at)
                    <p class="text-xs text-slate-600 mt-1">{{ $approval->responded_at->format('d M Y, H:i') }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Usage Logs -->
    @if($booking->usageLogs->isNotEmpty())
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-6">
        <h4 class="text-sm font-semibold text-white mb-4">Riwayat Pemakaian</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800/50">
                        <th class="text-left px-4 py-2 text-xs font-semibold text-slate-500">Tanggal</th>
                        <th class="text-left px-4 py-2 text-xs font-semibold text-slate-500">Jarak (km)</th>
                        <th class="text-left px-4 py-2 text-xs font-semibold text-slate-500">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @foreach($booking->usageLogs as $log)
                    <tr>
                        <td class="px-4 py-2 text-slate-300">{{ $log->usage_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-white font-medium">{{ number_format($log->distance_km) }} km</td>
                        <td class="px-4 py-2 text-slate-400">{{ $log->notes ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

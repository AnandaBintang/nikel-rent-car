@extends('layouts.app')

@section('title', 'Daftar Pemesanan')
@section('page-title', 'Pemesanan Kendaraan')
@section('page-subtitle', 'Kelola pemesanan kendaraan perusahaan')

@section('content')
<div class="space-y-4 fade-in">

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('bookings.create') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white font-medium py-2.5 px-5 rounded-xl transition-all shadow-lg shadow-primary-500/20 hover:shadow-primary-500/40 hover:-translate-y-0.5 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Pemesanan Baru
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-4">
        <form method="GET" action="{{ route('bookings.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. booking, kendaraan, driver..."
                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <select name="status" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-medium py-2.5 px-5 rounded-xl transition-colors text-sm">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
            <a href="{{ route('bookings.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-400 font-medium py-2.5 px-4 rounded-xl transition-colors text-sm text-center">
                Reset
            </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800/50">
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Booking</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kendaraan</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Driver</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Approval</th>
                        <th class="text-right px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse($bookings as $booking)
                    <tr class="table-row hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-mono text-primary-400 font-medium">{{ $booking->booking_number }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="text-white font-medium">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->vehicle->registration_number }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $booking->driver->name }}</td>
                        <td class="px-5 py-3.5">
                            <p class="text-slate-300">{{ $booking->start_date->format('d/m/Y') }}</p>
                            <p class="text-xs text-slate-500">s/d {{ $booking->end_date->format('d/m/Y') }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="badge badge-{{ $booking->status_color }}">{{ $booking->status_label }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-1">
                                @foreach($booking->approvals as $approval)
                                <div class="flex items-center gap-1" title="Level {{ $approval->approval_level }}: {{ $approval->approver->name }} - {{ $approval->status_label }}">
                                    @if($approval->status === 'approved')
                                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    @elseif($approval->status === 'rejected')
                                    <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                    @else
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('bookings.show', $booking) }}" class="text-primary-400 hover:text-primary-300 text-sm font-medium transition-colors">
                                Detail →
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-slate-500">Belum ada data pemesanan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
        <div class="px-5 py-4 border-t border-slate-800/50">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>

</div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Persetujuan')
@section('page-title', 'Persetujuan Pemesanan')
@section('page-subtitle', 'Kelola persetujuan pemesanan kendaraan')

@section('content')
<div class="space-y-4 fade-in">

    <!-- Filters -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-4">
        <form method="GET" action="{{ route('approvals.index') }}" class="flex flex-col sm:flex-row gap-3">
            <select name="status" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50 flex-1">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-medium py-2.5 px-5 rounded-xl transition-colors text-sm">
                Filter
            </button>
        </form>
    </div>

    <!-- Cards -->
    <div class="space-y-3">
        @forelse($approvals as $approval)
        <div class="card-hover bg-slate-900/80 border border-slate-800/50 rounded-2xl p-5 slide-in">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-mono text-primary-400 font-medium text-sm">{{ $approval->booking->booking_number }}</span>
                        <span class="badge badge-{{ $approval->status_color }}">{{ $approval->status_label }}</span>
                        <span class="text-xs font-mono text-slate-600 bg-slate-800/50 px-2 py-0.5 rounded">Level {{ $approval->approval_level }}</span>
                    </div>
                    <p class="text-white text-sm">{{ $approval->booking->purpose }}</p>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-xs text-slate-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            {{ $approval->booking->vehicle->brand }} {{ $approval->booking->vehicle->model }} ({{ $approval->booking->vehicle->registration_number }})
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $approval->booking->driver->name }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $approval->booking->start_date->format('d/m/Y') }} — {{ $approval->booking->end_date->format('d/m/Y') }}
                        </span>
                        <span>Oleh: {{ $approval->booking->user->name }}</span>
                    </div>
                </div>
                <div class="sm:text-right shrink-0">
                    @if($approval->canBeReviewed())
                    <a href="{{ route('approvals.show', $approval) }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-accent-600 to-accent-500 hover:from-accent-500 hover:to-accent-400 text-slate-900 font-medium py-2 px-4 rounded-xl transition-all shadow-lg shadow-accent-500/20 text-sm">
                        Review →
                    </a>
                    @elseif($approval->status === 'pending')
                    <span class="text-xs text-slate-500 italic">Menunggu level sebelumnya</span>
                    @elseif($approval->responded_at)
                    <span class="text-xs text-slate-500">{{ $approval->responded_at->format('d/m/Y H:i') }}</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-12 text-center">
            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-slate-500">Tidak ada persetujuan yang ditemukan</p>
        </div>
        @endforelse
    </div>

    @if($approvals->hasPages())
    <div class="mt-4">
        {{ $approvals->links() }}
    </div>
    @endif
</div>
@endsection

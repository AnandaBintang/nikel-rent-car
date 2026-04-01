@extends('layouts.app')

@section('title', 'Review Persetujuan')
@section('page-title', 'Review Persetujuan')
@section('page-subtitle', $approval->booking->booking_number . ' — Level ' . $approval->approval_level)

@section('content')
<div class="max-w-4xl mx-auto space-y-4 fade-in">

    <a href="{{ route('approvals.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-300 text-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke daftar
    </a>

    <!-- Booking Info -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-amber-600/10 to-accent-600/10 px-6 py-4 border-b border-slate-800/50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-white font-mono">{{ $approval->booking->booking_number }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Diminta oleh {{ $approval->booking->user->name }}</p>
                </div>
                <span class="badge badge-{{ $approval->booking->status_color }}">{{ $approval->booking->status_label }}</span>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kendaraan</h4>
                <div>
                    <p class="text-white font-medium">{{ $approval->booking->vehicle->brand }} {{ $approval->booking->vehicle->model }}</p>
                    <p class="text-xs text-slate-500">{{ $approval->booking->vehicle->registration_number }} • {{ $approval->booking->vehicle->type_label }}</p>
                    <p class="text-xs text-slate-500">{{ $approval->booking->vehicle->region->name }}</p>
                </div>
            </div>
            <div class="space-y-3">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Detail</h4>
                <div class="space-y-2 text-sm">
                    <p><span class="text-slate-500">Driver:</span> <span class="text-white">{{ $approval->booking->driver->name }}</span></p>
                    <p><span class="text-slate-500">Tanggal:</span> <span class="text-white">{{ $approval->booking->start_date->format('d M Y') }} — {{ $approval->booking->end_date->format('d M Y') }}</span></p>
                    <p><span class="text-slate-500">Keperluan:</span> <span class="text-white">{{ $approval->booking->purpose }}</span></p>
                    @if($approval->booking->notes)
                    <p><span class="text-slate-500">Catatan:</span> <span class="text-slate-300">{{ $approval->booking->notes }}</span></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Approval History -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-6">
        <h4 class="text-sm font-semibold text-white mb-4">Status Persetujuan</h4>
        <div class="space-y-3">
            @foreach($approval->booking->approvals as $app)
            <div class="flex items-center gap-3 p-3 rounded-xl {{ $app->id === $approval->id ? 'bg-primary-500/5 border border-primary-500/20' : 'bg-slate-800/30' }}">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0
                    {{ $app->status === 'approved' ? 'bg-emerald-500/20 text-emerald-400' : ($app->status === 'rejected' ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400') }}">
                    @if($app->status === 'approved')
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    @elseif($app->status === 'rejected')
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    @else
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-white font-medium">{{ $app->approver->name }}</span>
                        <span class="text-xs font-mono text-slate-500">Level {{ $app->approval_level }}</span>
                        @if($app->id === $approval->id)
                        <span class="text-xs text-primary-400 font-medium">(Anda)</span>
                        @endif
                    </div>
                    @if($app->notes)
                    <p class="text-xs text-slate-400 mt-0.5">"{{ $app->notes }}"</p>
                    @endif
                </div>
                <span class="badge badge-{{ $app->status_color }} shrink-0">{{ $app->status_label }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Action Form -->
    @if($approval->canBeReviewed())
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-6">
        <h4 class="text-sm font-semibold text-white mb-4">Tindakan</h4>

        <form method="POST" action="{{ route('approvals.respond', $approval) }}" class="space-y-4">
            @csrf

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-400 mb-1.5">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="500"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 resize-none"
                    placeholder="Tambahkan catatan untuk persetujuan ini..."></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" name="action" value="approved"
                    class="flex-1 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-semibold py-3 px-6 rounded-xl transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 hover:-translate-y-0.5 text-sm flex items-center justify-center gap-2"
                    onclick="return confirm('Yakin ingin MENYETUJUI pemesanan ini?')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Setujui
                </button>
                <button type="submit" name="action" value="rejected"
                    class="flex-1 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 text-white font-semibold py-3 px-6 rounded-xl transition-all shadow-lg shadow-red-500/20 hover:shadow-red-500/40 hover:-translate-y-0.5 text-sm flex items-center justify-center gap-2"
                    onclick="return confirm('Yakin ingin MENOLAK pemesanan ini?')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak
                </button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

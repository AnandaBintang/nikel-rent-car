@extends('layouts.app')

@section('title', 'Daftar Driver')
@section('page-title', 'Data Driver')
@section('page-subtitle', 'Kelola data driver perusahaan')

@section('content')
<div class="space-y-4 fade-in">

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <button onclick="document.getElementById('addDriverModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white font-medium py-2.5 px-5 rounded-xl transition-all shadow-lg shadow-primary-500/20 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Driver
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-4">
        <form method="GET" action="{{ route('drivers.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, SIM, telepon..."
                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <select name="status" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                <option value="">Semua Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="on_duty" {{ request('status') === 'on_duty' ? 'selected' : '' }}>Bertugas</option>
            </select>
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-medium py-2.5 px-5 rounded-xl transition-colors text-sm">Filter</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800/50">
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. SIM</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Telepon</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Region</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse($drivers as $driver)
                    <tr class="table-row hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center text-xs font-bold text-white">
                                    {{ strtoupper(substr($driver->name, 0, 2)) }}
                                </div>
                                <span class="text-white font-medium">{{ $driver->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-300 text-xs">{{ $driver->license_number }}</td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $driver->phone }}</td>
                        <td class="px-5 py-3.5 text-slate-300 text-xs">{{ $driver->region->name }}</td>
                        <td class="px-5 py-3.5">
                            <span class="badge {{ $driver->status === 'available' ? 'badge-emerald' : 'badge-amber' }}">
                                {{ $driver->status_label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data driver</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($drivers->hasPages())
        <div class="px-5 py-4 border-t border-slate-800/50">{{ $drivers->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Driver Modal -->
<div id="addDriverModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="document.getElementById('addDriverModal').classList.add('hidden')"></div>
    <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg shadow-2xl fade-in">
        <div class="px-6 py-4 border-b border-slate-800">
            <h3 class="text-lg font-semibold text-white">Tambah Driver Baru</h3>
        </div>
        <form method="POST" action="{{ route('drivers.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="Nama driver">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">No. Telepon *</label>
                    <input type="text" name="phone" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">No. SIM *</label>
                    <input type="text" name="license_number" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="SIM-A-XXX">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Region *</label>
                <select name="region_id" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                    @foreach($regions as $region)
                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium py-2.5 px-5 rounded-xl text-sm shadow-lg shadow-primary-500/20">Simpan</button>
                <button type="button" onclick="document.getElementById('addDriverModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-200 py-2.5 px-5 text-sm">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

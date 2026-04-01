@extends('layouts.app')

@section('title', 'Daftar Kendaraan')
@section('page-title', 'Data Kendaraan')
@section('page-subtitle', 'Kelola data kendaraan perusahaan')

@section('content')
<div class="space-y-4 fade-in">

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <button onclick="document.getElementById('addVehicleModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white font-medium py-2.5 px-5 rounded-xl transition-all shadow-lg shadow-primary-500/20 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kendaraan
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl p-4">
        <form method="GET" action="{{ route('vehicles.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari plat, merk, model..."
                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <select name="type" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                <option value="">Semua Jenis</option>
                <option value="passenger" {{ request('type') === 'passenger' ? 'selected' : '' }}>Angkutan Orang</option>
                <option value="cargo" {{ request('type') === 'cargo' ? 'selected' : '' }}>Angkutan Barang</option>
            </select>
            <select name="status" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                <option value="">Semua Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="in_use" {{ request('status') === 'in_use' ? 'selected' : '' }}>Digunakan</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            <select name="ownership" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                <option value="">Semua Kepemilikan</option>
                <option value="company" {{ request('ownership') === 'company' ? 'selected' : '' }}>Milik Perusahaan</option>
                <option value="rental" {{ request('ownership') === 'rental' ? 'selected' : '' }}>Sewa</option>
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
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Plat Nomor</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kendaraan</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jenis</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kepemilikan</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Region</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse($vehicles as $vehicle)
                    <tr class="table-row hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-mono text-primary-400 font-medium">{{ $vehicle->registration_number }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-white font-medium">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $vehicle->type_label }}</td>
                        <td class="px-5 py-3.5">
                            <span class="{{ $vehicle->ownership === 'rental' ? 'text-accent-400' : 'text-slate-300' }}">{{ $vehicle->ownership_label }}</span>
                            @if($vehicle->rental_company)
                            <p class="text-xs text-slate-500">{{ $vehicle->rental_company }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-300 text-xs">{{ $vehicle->region->name }}</td>
                        <td class="px-5 py-3.5">
                            <span class="badge {{ $vehicle->status === 'available' ? 'badge-emerald' : ($vehicle->status === 'in_use' ? 'badge-blue' : 'badge-amber') }}">
                                {{ $vehicle->status_label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada data kendaraan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
        <div class="px-5 py-4 border-t border-slate-800/50">{{ $vehicles->links() }}</div>
        @endif
    </div>
</div>

<!-- Add Vehicle Modal -->
<div id="addVehicleModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="document.getElementById('addVehicleModal').classList.add('hidden')"></div>
    <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg shadow-2xl fade-in">
        <div class="px-6 py-4 border-b border-slate-800">
            <h3 class="text-lg font-semibold text-white">Tambah Kendaraan Baru</h3>
        </div>
        <form method="POST" action="{{ route('vehicles.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Plat Nomor *</label>
                    <input type="text" name="registration_number" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="B 1234 ABC">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Merk *</label>
                    <input type="text" name="brand" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="Toyota">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Model *</label>
                    <input type="text" name="model" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="Fortuner">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Jenis *</label>
                    <select name="type" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                        <option value="passenger">Angkutan Orang</option>
                        <option value="cargo">Angkutan Barang</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Kepemilikan *</label>
                    <select name="ownership" required id="ownership_select" onchange="toggleRental()" class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                        <option value="company">Milik Perusahaan</option>
                        <option value="rental">Sewa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1">Region *</label>
                    <select name="region_id" required class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                        @foreach($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="rental_field" class="hidden">
                <label class="block text-sm font-medium text-slate-400 mb-1">Perusahaan Sewa</label>
                <input type="text" name="rental_company" class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" placeholder="Nama perusahaan sewa">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium py-2.5 px-5 rounded-xl text-sm shadow-lg shadow-primary-500/20">Simpan</button>
                <button type="button" onclick="document.getElementById('addVehicleModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-200 py-2.5 px-5 text-sm">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleRental() {
    document.getElementById('rental_field').classList.toggle('hidden', document.getElementById('ownership_select').value !== 'rental');
}
</script>
@endpush
@endsection

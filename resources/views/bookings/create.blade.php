@extends('layouts.app')

@section('title', 'Buat Pemesanan')
@section('page-title', 'Buat Pemesanan Baru')
@section('page-subtitle', 'Isi form untuk membuat pemesanan kendaraan')

@section('content')
<div class="max-w-4xl mx-auto fade-in">
    <div class="bg-slate-900/80 border border-slate-800/50 rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600/10 to-accent-600/10 px-6 py-4 border-b border-slate-800/50">
            <h3 class="text-lg font-semibold text-white">Form Pemesanan Kendaraan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Tentukan kendaraan, driver, dan pihak yang menyetujui</p>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Vehicle & Driver -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="vehicle_id" class="block text-sm font-medium text-slate-400 mb-1.5">Kendaraan <span class="text-red-400">*</span></label>
                    <select id="vehicle_id" name="vehicle_id" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500">
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->registration_number }} — {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->type_label }}) • {{ $vehicle->region->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="driver_id" class="block text-sm font-medium text-slate-400 mb-1.5">Driver <span class="text-red-400">*</span></label>
                    <select id="driver_id" name="driver_id" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500">
                        <option value="">-- Pilih Driver --</option>
                        @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->name }} ({{ $driver->license_number }}) • {{ $driver->region->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('driver_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Purpose -->
            <div>
                <label for="purpose" class="block text-sm font-medium text-slate-400 mb-1.5">Keperluan / Tujuan <span class="text-red-400">*</span></label>
                <textarea id="purpose" name="purpose" rows="3" required maxlength="500"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 resize-none"
                    placeholder="Jelaskan keperluan penggunaan kendaraan...">{{ old('purpose') }}</textarea>
                @error('purpose')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Dates -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-slate-400 mb-1.5">Tanggal Mulai <span class="text-red-400">*</span></label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required min="{{ date('Y-m-d') }}"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                    @error('start_date')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-medium text-slate-400 mb-1.5">Tanggal Selesai <span class="text-red-400">*</span></label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required min="{{ date('Y-m-d') }}"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                    @error('end_date')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-slate-400 mb-1.5">Catatan Tambahan</label>
                <textarea id="notes" name="notes" rows="2" maxlength="1000"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 resize-none"
                    placeholder="Catatan tambahan (opsional)...">{{ old('notes') }}</textarea>
            </div>

            <!-- Approvers (Dynamic) -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-400">Pihak yang Menyetujui <span class="text-red-400">*</span></label>
                        <p class="text-xs text-slate-600 mt-0.5">Minimal 2 level persetujuan. Approval dilakukan secara berjenjang.</p>
                    </div>
                    <button type="button" onclick="addApproverRow()"
                        class="text-xs bg-slate-800 hover:bg-slate-700 text-primary-400 hover:text-primary-300 px-3 py-1.5 rounded-lg transition-colors font-medium">
                        + Tambah Level
                    </button>
                </div>

                <div id="approvers-container" class="space-y-3">
                    @if(old('approvers'))
                        @foreach(old('approvers') as $idx => $approverId)
                        <div class="approver-row flex items-center gap-3 slide-in">
                            <span class="text-xs text-slate-500 font-mono w-20 shrink-0">Level {{ $idx + 1 }}</span>
                            <select name="approvers[]" required
                                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                                <option value="">-- Pilih Approver --</option>
                                @foreach($approvers as $approver)
                                <option value="{{ $approver->id }}" {{ $approverId == $approver->id ? 'selected' : '' }}>
                                    {{ $approver->name }} • {{ $approver->region->name }}
                                </option>
                                @endforeach
                            </select>
                            @if($idx >= 2)
                            <button type="button" onclick="removeApproverRow(this)" class="p-2 text-slate-500 hover:text-red-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                            @else
                            <div class="w-8"></div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <!-- Default: 2 levels -->
                        <div class="approver-row flex items-center gap-3 slide-in">
                            <span class="text-xs text-slate-500 font-mono w-20 shrink-0">Level 1</span>
                            <select name="approvers[]" required
                                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                                <option value="">-- Pilih Approver --</option>
                                @foreach($approvers as $approver)
                                <option value="{{ $approver->id }}">{{ $approver->name }} • {{ $approver->region->name }}</option>
                                @endforeach
                            </select>
                            <div class="w-8"></div>
                        </div>
                        <div class="approver-row flex items-center gap-3 slide-in">
                            <span class="text-xs text-slate-500 font-mono w-20 shrink-0">Level 2</span>
                            <select name="approvers[]" required
                                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                                <option value="">-- Pilih Approver --</option>
                                @foreach($approvers as $approver)
                                <option value="{{ $approver->id }}">{{ $approver->name }} • {{ $approver->region->name }}</option>
                                @endforeach
                            </select>
                            <div class="w-8"></div>
                        </div>
                    @endif
                </div>

                @error('approvers')
                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
                @error('approvers.*')
                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-800/50">
                <button type="submit"
                    class="bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white font-semibold py-3 px-6 rounded-xl transition-all shadow-lg shadow-primary-500/20 hover:shadow-primary-500/40 hover:-translate-y-0.5 text-sm">
                    Buat Pemesanan
                </button>
                <a href="{{ route('bookings.index') }}" class="text-slate-500 hover:text-slate-300 font-medium py-3 px-6 transition-colors text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addApproverRow() {
    const container = document.getElementById('approvers-container');
    const rows = container.querySelectorAll('.approver-row');
    const level = rows.length + 1;

    const approverOptions = `@foreach($approvers as $approver)<option value="{{ $approver->id }}">{{ $approver->name }} • {{ $approver->region->name }}</option>@endforeach`;

    const row = document.createElement('div');
    row.className = 'approver-row flex items-center gap-3 slide-in';
    row.innerHTML = `
        <span class="text-xs text-slate-500 font-mono w-20 shrink-0">Level ${level}</span>
        <select name="approvers[]" required
            class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
            <option value="">-- Pilih Approver --</option>
            ${approverOptions}
        </select>
        <button type="button" onclick="removeApproverRow(this)" class="p-2 text-slate-500 hover:text-red-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    `;
    container.appendChild(row);
}

function removeApproverRow(btn) {
    const container = document.getElementById('approvers-container');
    const rows = container.querySelectorAll('.approver-row');
    if (rows.length <= 2) {
        alert('Minimal 2 level approver diperlukan.');
        return;
    }
    btn.closest('.approver-row').remove();
    // Re-number levels
    container.querySelectorAll('.approver-row').forEach((row, idx) => {
        row.querySelector('span').textContent = `Level ${idx + 1}`;
    });
}
</script>
@endpush

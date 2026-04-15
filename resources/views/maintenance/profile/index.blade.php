<x-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profil & Ketersediaan</h1>
            <p class="text-gray-600 mt-1">Atur status Anda agar sistem AI dapat membagikan tugas dengan akurat.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-6">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-gray-900">Ubah Status Ketersediaan</h2>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-6 text-sm">
                    <strong>Penting:</strong> Jika Anda mengubah status menjadi "Sibuk" atau "Cuti", sistem AI tidak
                    akan menugaskan tiket baru kepada Anda sampai Anda mengubahnya kembali menjadi "Tersedia".
                </div>

                <form action="{{ route('maintenance.profile.update-ketersediaan') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Status Saat Ini</label>
                        <select name="status_ketersediaan" class="form-input">
                            <option value="Tersedia"
                                {{ $profile->status_ketersediaan === 'Tersedia' ? 'selected' : '' }}>Tersedia (Siap
                                Menerima Tugas)</option>
                            <option value="Sibuk" {{ $profile->status_ketersediaan === 'Sibuk' ? 'selected' : '' }}>
                                Sibuk (Sedang Banyak Pekerjaan)</option>
                            <option value="Cuti" {{ $profile->status_ketersediaan === 'Cuti' ? 'selected' : '' }}>Cuti
                                / Sedang Tidak Aktif</option>
                        </select>
                        @error('status_ketersediaan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="pt-2 text-right">
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-lg font-semibold text-gray-900">Informasi Keahlian Sistem</h2>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Tingkat Pengalaman</p>
                        <p class="font-medium text-gray-900">{{ $profile->level_pengalaman }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Bergabung Sejak</p>
                        <p class="font-medium text-gray-900">
                            {{ $profile->tanggal_bergabung ? $profile->tanggal_bergabung->format('d M Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tiket Aktif Saat Ini</p>
                        <span
                            class="badge {{ $profile->tiket_aktif_saat_ini > 0 ? 'badge-warning' : 'badge-success' }}">
                            {{ $profile->tiket_aktif_saat_ini }} Pekerjaan
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layout>

<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('admin.maintenance.index') }}"
                class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
                &larr; Kembali ke Daftar Teknisi
            </a>
        </div>

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Edit Data Teknisi</h1>
            <p class="text-gray-600 mt-1">Perbarui informasi akun atau promosikan tingkat pengalaman teknisi.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.maintenance.update', $teknisi->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-2">Informasi Akun</h3>

                            <div>
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-input"
                                    value="{{ old('name', $teknisi->name) }}" required>
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-input"
                                    value="{{ old('email', $teknisi->email) }}" required>
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label">Password Baru (Opsional)</label>
                                <input type="password" name="password" class="form-input" minlength="8">
                                @error('password')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-2">Profil Pekerjaan</h3>

                            @php
                                $currentLevel = old(
                                    'level_pengalaman',
                                    $teknisi->maintenanceProfile->level_pengalaman ?? '',
                                );
                            @endphp

                            <div>
                                <label class="form-label">Tingkat Pengalaman (Senioritas)</label>
                                <select name="level_pengalaman" class="form-input" required>
                                    <option value="Junior" {{ $currentLevel == 'Junior' ? 'selected' : '' }}>Junior
                                    </option>
                                    <option value="Middle" {{ $currentLevel == 'Middle' ? 'selected' : '' }}>Middle
                                    </option>
                                    <option value="Senior" {{ $currentLevel == 'Senior' ? 'selected' : '' }}>Senior
                                    </option>
                                    <option value="Expert" {{ $currentLevel == 'Expert' ? 'selected' : '' }}>Expert
                                    </option>
                                </select>
                                @error('level_pengalaman')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-2 mt-4">
                                <div>
                                    <span class="text-xs text-gray-500 block">Status Ketersediaan</span>
                                    <span
                                        class="font-medium">{{ $teknisi->maintenanceProfile->status_ketersediaan ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Tanggal Bergabung</span>
                                    <span
                                        class="font-medium">{{ $teknisi->maintenanceProfile->tanggal_bergabung ? $teknisi->maintenanceProfile->tanggal_bergabung->format('d M Y') : '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Tiket Aktif Saat Ini</span>
                                    <span
                                        class="font-medium">{{ $teknisi->maintenanceProfile->tiket_aktif_saat_ini ?? 0 }}
                                        Tugas</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 flex justify-end gap-3">
                        <a href="{{ route('admin.maintenance.index') }}" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>

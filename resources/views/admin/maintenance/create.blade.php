<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('admin.maintenance.index') }}"
                class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
                &larr; Kembali ke Daftar Teknisi
            </a>
        </div>

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Tambah Teknisi Baru</h1>
            <p class="text-gray-600 mt-1">Daftarkan akun teknisi agar sistem AI dapat memberikan penugasan otomatis.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.maintenance.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-2">Informasi Akun</h3>

                            <div>
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-input" value="{{ old('name') }}"
                                    required>
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-input" value="{{ old('email') }}"
                                    required>
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-input" required minlength="8">
                                @error('password')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold border-b pb-2">Profil Pekerjaan</h3>

                            <div>
                                <label class="form-label">Tingkat Pengalaman (Senioritas)</label>
                                <select name="level_pengalaman" class="form-input" required>
                                    <option value="">Pilih Level...</option>
                                    <option value="Junior" {{ old('level_pengalaman') == 'Junior' ? 'selected' : '' }}>
                                        Junior (Menangani Prioritas Rendah)</option>
                                    <option value="Middle" {{ old('level_pengalaman') == 'Middle' ? 'selected' : '' }}>
                                        Middle (Menangani Prioritas Sedang/Rendah)</option>
                                    <option value="Senior" {{ old('level_pengalaman') == 'Senior' ? 'selected' : '' }}>
                                        Senior (Menangani Prioritas Tinggi/Sedang)</option>
                                    <option value="Expert" {{ old('level_pengalaman') == 'Expert' ? 'selected' : '' }}>
                                        Expert (Menangani Prioritas Urgent/Tinggi)</option>
                                </select>
                                @error('level_pengalaman')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label">Tanggal Bergabung</label>
                                <input type="date" name="tanggal_bergabung" class="form-input"
                                    value="{{ old('tanggal_bergabung', date('Y-m-d')) }}" required>
                                @error('tanggal_bergabung')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="alert alert-info mt-4">
                                <p class="text-sm">Status teknisi baru secara default akan diatur menjadi
                                    <strong>"Tersedia"</strong> dengan beban kerja <strong>0 Tiket</strong>.</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 flex justify-end gap-3">
                        <a href="{{ route('admin.maintenance.index') }}" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Teknisi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>

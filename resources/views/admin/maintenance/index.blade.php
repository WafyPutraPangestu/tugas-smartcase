<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Manajemen Teknisi</h1>
                <p class="text-gray-600 mt-1">Kelola data teknisi, tingkat pengalaman, dan pantau beban kerja mereka.</p>
            </div>
            <a href="{{ route('admin.maintenance.create') }}" class="btn btn-primary whitespace-nowrap">
                <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Teknisi
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="card overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-600">
                        <th class="p-4 font-semibold">Nama & Email</th>
                        <th class="p-4 font-semibold">Level Pengalaman</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold">Beban Kerja</th>
                        <th class="p-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($teknisi as $tek)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4">
                                <div class="font-medium text-gray-900">{{ $tek->name }}</div>
                                <div class="text-sm text-gray-500">{{ $tek->email }}</div>
                            </td>
                            <td class="p-4">
                                @php
                                    $level = $tek->maintenanceProfile->level_pengalaman ?? '-';
                                    $badgeClass = match ($level) {
                                        'Expert' => 'badge-danger', // Merah gelap
                                        'Senior' => 'badge-warning',
                                        'Middle' => 'badge-primary',
                                        'Junior' => 'badge-success',
                                        default => 'badge-outline',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $level }}</span>
                            </td>
                            <td class="p-4">
                                @php
                                    $status = $tek->maintenanceProfile->status_ketersediaan ?? '-';
                                    $statusClass = match ($status) {
                                        'Tersedia' => 'text-success-600',
                                        'Sibuk' => 'text-warning-600',
                                        'Cuti' => 'text-danger-600',
                                        default => 'text-gray-500',
                                    };
                                @endphp
                                <span class="font-medium {{ $statusClass }}">{{ $status }}</span>
                            </td>
                            <td class="p-4">
                                <span class="text-sm text-gray-700 font-medium">
                                    {{ $tek->maintenanceProfile->tiket_aktif_saat_ini ?? 0 }} Tiket Aktif
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.maintenance.edit', $tek->id) }}"
                                        class="btn btn-outline text-sm py-1 px-3">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.maintenance.destroy', $tek->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun teknisi ini? Semua data terkait profilnya akan hilang.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger text-sm py-1 px-3">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                Belum ada data teknisi yang didaftarkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>

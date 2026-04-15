<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Tugas Tiket Saya</h1>
            <p class="text-gray-600 mt-1">Daftar masalah yang ditugaskan kepada Anda oleh sistem AI.</p>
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
                        <th class="p-4 font-semibold">Judul Tiket</th>
                        <th class="p-4 font-semibold">Kategori</th>
                        <th class="p-4 font-semibold">Prioritas</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4">
                                <div class="font-medium text-gray-900">{{ $ticket->judul }}</div>
                                <div class="text-xs text-gray-500 mt-1">Ditugaskan:
                                    {{ $ticket->waktu_ditugaskan ? $ticket->waktu_ditugaskan->diffForHumans() : '-' }}
                                </div>
                            </td>
                            <td class="p-4 text-sm text-gray-600">
                                {{ $ticket->kategori_gangguan_nama ?? 'Umum' }}
                            </td>
                            <td class="p-4">
                                @php
                                    $prioClass = match ($ticket->prioritas) {
                                        'Tinggi', 'Urgent' => 'badge-danger',
                                        'Sedang' => 'badge-warning',
                                        default => 'badge-success',
                                    };
                                @endphp
                                <span class="badge {{ $prioClass }}">{{ $ticket->prioritas }}</span>
                            </td>
                            <td class="p-4">
                                @php
                                    $statusClass = match ($ticket->status) {
                                        'Menunggu' => 'badge-warning',
                                        'Diproses' => 'badge-primary',
                                        'Selesai' => 'badge-success',
                                        default => 'badge-outline',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $ticket->status }}</span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('maintenance.tiket.show', $ticket->id) }}"
                                    class="btn btn-outline text-sm py-1 px-3">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                Belum ada tiket yang ditugaskan kepada Anda saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>

<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('maintenance.tiket.index') }}"
                class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
                &larr; Kembali ke Daftar Tugas
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-6">
            <div class="card-header flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $ticket->judul }}</h1>
                    <p class="text-sm text-gray-500 mt-1">Pelapor: {{ $ticket->user->name }} | Tiket ID:
                        #{{ $ticket->id }}</p>
                </div>
                <div class="flex gap-2">
                    <span
                        class="badge {{ $ticket->prioritas === 'Tinggi' ? 'badge-danger' : ($ticket->prioritas === 'Sedang' ? 'badge-warning' : 'badge-success') }}">
                        Prioritas: {{ $ticket->prioritas }}
                    </span>
                    <span
                        class="badge {{ $ticket->status === 'Selesai' ? 'badge-success' : ($ticket->status === 'Diproses' ? 'badge-primary' : 'badge-warning') }}">
                        {{ $ticket->status }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Deskripsi Masalah</h3>
                    <div class="bg-gray-50 rounded-lg p-4 text-gray-800 whitespace-pre-wrap border border-gray-100">
                        {{ $ticket->deskripsi }}</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <div>
                        <p class="text-sm text-gray-500">Kategori Gangguan</p>
                        <p class="font-medium text-gray-900">{{ $ticket->kategori_gangguan_nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kategori Pelanggan</p>
                        <p class="font-medium text-gray-900">{{ $ticket->kategori_pelanggan_nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Waktu Ditugaskan</p>
                        <p class="font-medium text-gray-900">
                            {{ $ticket->waktu_ditugaskan ? $ticket->waktu_ditugaskan->format('d M Y, H:i') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Waktu Selesai</p>
                        <p class="font-medium text-gray-900">
                            {{ $ticket->waktu_selesai ? $ticket->waktu_selesai->format('d M Y, H:i') : 'Belum selesai' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-gray-50 flex items-center justify-end">
                @if ($ticket->status === 'Menunggu')
                    <form action="{{ route('maintenance.tiket.update-status', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Diproses">
                        <button type="submit" class="btn btn-primary">
                            Mulai Kerjakan
                        </button>
                    </form>
                @elseif($ticket->status === 'Diproses')
                    <form action="{{ route('maintenance.tiket.update-status', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Selesai">
                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Apakah Anda yakin tiket ini sudah selesai?')">
                            Tandai Telah Selesai
                        </button>
                    </form>
                @else
                    <span class="text-success-600 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Tugas Selesai
                    </span>
                @endif
            </div>
        </div>
    </div>
</x-layout>

<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Teknisi</h1>
                <p class="text-gray-600 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
            </div>

            <div
                class="card inline-flex border-l-4 {{ $profile->status_ketersediaan === 'Tersedia' ? 'border-success-500' : ($profile->status_ketersediaan === 'Sibuk' ? 'border-warning-500' : 'border-danger-500') }}">
                <div class="card-body py-3 px-4 flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-600">Status Anda:</span>
                    <span
                        class="badge {{ $profile->status_ketersediaan === 'Tersedia' ? 'badge-success' : ($profile->status_ketersediaan === 'Sibuk' ? 'badge-warning' : 'badge-danger') }}">
                        {{ $profile->status_ketersediaan }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card border-t-4 border-warning-500">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Menunggu Diproses</p>
                            <h3 class="text-3xl font-bold text-gray-900">{{ $tiketBaru }}</h3>
                        </div>
                        <div class="p-3 bg-warning-50 text-warning-600 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-t-4 border-primary-500">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Sedang Dikerjakan</p>
                            <h3 class="text-3xl font-bold text-gray-900">{{ $tiketDiproses }}</h3>
                        </div>
                        <div class="p-3 bg-primary-50 text-primary-600 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-t-4 border-success-500">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Selesai</p>
                            <h3 class="text-3xl font-bold text-gray-900">{{ $tiketSelesai }}</h3>
                        </div>
                        <div class="p-3 bg-success-50 text-success-600 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('maintenance.tiket.index') }}" class="btn btn-primary">Lihat Daftar Tugas Saya</a>
        </div>
    </div>
</x-layout>

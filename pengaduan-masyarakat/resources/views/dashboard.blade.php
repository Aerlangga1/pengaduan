<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $beritas = $beritas ?? \App\Models\Berita::latest()->take(3)->get();
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Masyarakat Dashboard -->
            <div class="space-y-6">
                <!-- Welcome Section -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 overflow-hidden shadow-sm sm:rounded-lg p-6 text-white">
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    <p class="text-blue-100">Kelola pengaduan Anda dan pantau perkembangannya</p>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Aksi Cepat</h3>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('pengaduan.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Buat Pengaduan
                            </a>
                            <a href="{{ route('pengaduan.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Lihat Pengaduan Saya
                            </a>
                            <a href="{{ route('berita.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700">
                                Baca Berita
                            </a>
                        </div>
                    </div>
                </div>

                    <!-- Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4 border-l-4 border-gray-400">
                        <p class="text-gray-600 dark:text-gray-300 text-sm">Total Pengaduan</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">
                            {{ auth()->user()->pengaduans->count() }}</p>
                    </div>
                    <div
                        class="bg-yellow-50 dark:bg-yellow-900 overflow-hidden shadow-sm sm:rounded-lg p-4 border-l-4 border-yellow-400">
                        <p class="text-gray-600 dark:text-gray-300 text-sm">Pending</p>
                        <p class="text-3xl font-bold text-yellow-600">
                            {{ auth()->user()->pengaduans->where('status', 'pending')->count() }}</p>
                    </div>
                    <div
                        class="bg-blue-50 dark:bg-blue-900 overflow-hidden shadow-sm sm:rounded-lg p-4 border-l-4 border-blue-400">
                        <p class="text-gray-600 dark:text-gray-300 text-sm">Diproses</p>
                        <p class="text-3xl font-bold text-blue-600">
                            {{ auth()->user()->pengaduans->where('status', 'diproses')->count() }}</p>
                    </div>
                    <div
                        class="bg-green-50 dark:bg-green-900 overflow-hidden shadow-sm sm:rounded-lg p-4 border-l-4 border-green-400">
                        <p class="text-gray-600 dark:text-gray-300 text-sm">Selesai</p>
                        <p class="text-3xl font-bold text-green-600">
                            {{ auth()->user()->pengaduans->where('status', 'selesai')->count() }}</p>
                    </div>
                </div>

                <!-- Latest Berita Section -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Berita Terbaru</h3>
                            <a href="{{ route('berita.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat Semua →</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @forelse($beritas as $berita)
                                <a href="{{ route('berita.show', $berita) }}" class="group">
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                                        @if ($berita->foto)
                                            <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}" class="w-full h-40 object-cover group-hover:scale-105 transition">
                                        @else
                                            <div class="w-full h-40 bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                                <span class="text-gray-400">No Image</span>
                                            </div>
                                        @endif
                                        <div class="p-4">
                                            <h4 class="font-semibold text-gray-900 dark:text-gray-100 line-clamp-2 group-hover:text-blue-600">{{ $berita->judul }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $berita->created_at->format('d F Y') }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $berita->komentars->count() }} komentar</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full text-center py-8">
                                    <p class="text-gray-500 dark:text-gray-400">Belum ada berita tersedia</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Recent Pengaduan -->
                @if (auth()->user()->pengaduans->count() > 0)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Pengaduan
                                Terbaru</h3>
                            <div class="space-y-3">
                                @foreach (auth()->user()->pengaduans->take(3) as $pengaduan)
                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900 dark:text-gray-100">
                                                    {{ $pengaduan->judul }}</h4>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    {{ $pengaduan->created_at->format('d F Y') }}</p>
                                            </div>
                                            <span
                                                class="inline-block px-3 py-1 rounded text-sm font-semibold
                                                @if ($pengaduan->status == 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($pengaduan->status == 'diproses') bg-blue-100 text-blue-800
                                                @else bg-green-100 text-green-800 @endif">
                                                {{ ucfirst($pengaduan->status) }}
                                            </span>
                                        </div>
                                        <a href="{{ route('pengaduan.show', $pengaduan) }}"
                                            class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">Lihat
                                            Detail →</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

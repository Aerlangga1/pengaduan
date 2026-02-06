@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <!-- Admin View -->
        @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
            @include('admin.berita.index')
        @else
            <!-- Public View -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Berita dan Informasi</h1>
                @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                    <a href="{{ route('berita.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                        Buat Berita
                    </a>
                @endif
            </div>

            @if ($message = session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ $message }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($beritas as $berita)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        @if ($berita->foto)
                            <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}"
                                class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $berita->judul }}</h3>
                            <p class="text-gray-600 text-sm mb-4">
                                {{ Str::limit($berita->isi, 100) }}
                            </p>
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <span>{{ $berita->user->username }}</span>
                                <span>{{ $berita->created_at->format('d M Y') }}</span>
                            </div>
                            <a href="{{ route('berita.show', $berita) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">Tidak ada berita tersedia</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $beritas->links() }}
            </div>
        @endif
    </div>
@endsection

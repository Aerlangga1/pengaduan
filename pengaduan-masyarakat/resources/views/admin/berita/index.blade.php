@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="text-sm">
                <ol class="list-none p-0 inline-flex">
                    <li class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a>
                        <svg class="w-3 h-3 mx-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </li>
                    <li class="flex items-center text-gray-500">Kelola Berita</li>
                </ol>
            </nav>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Kelola Berita</h1>
            <a href="{{ route('berita.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                Buat Berita
            </a>
        </div>

        @if ($message = session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                {{ $message }}
            </div>
        @endif

        @if ($message = session('error'))
            <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                {{ $message }}
            </div>
        @endif

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-semibold">Total Berita</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] ?? 0 }}</p>
            </div>
            <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-400">
                <h3 class="text-gray-600 text-sm font-semibold">Berita Bulan Ini</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['bulan_ini'] ?? 0 }}</p>
            </div>
            <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-400">
                <h3 class="text-gray-600 text-sm font-semibold">Total Komentar</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['total_komentar'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form method="GET" action="{{ route('berita.index') }}" class="flex gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari berdasarkan judul atau penulis..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('berita.index') }}" 
                        class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Berita Table -->
        @if ($beritas->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Judul</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Penulis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Komentar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($beritas as $berita)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ ($beritas->currentPage() - 1) * $beritas->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="flex items-center space-x-3">
                                            @if ($berita->foto)
                                                <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}"
                                                    class="w-10 h-10 rounded object-cover">
                                            @else
                                                <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center">
                                                    <span class="text-xs text-gray-400">No Img</span>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ Str::limit($berita->judul, 40) }}</p>
                                                <p class="text-xs text-gray-500">{{ Str::limit($berita->isi, 50) }}</p>
                                                @if ($berita->edited_by)
                                                    <p class="text-xs text-gray-400">
                                                        Telah diedit oleh {{ $berita->editedBy->username ?? $berita->editedBy->name ?? 'Pengguna' }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $berita->user->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold">
                                            {{ $berita->komentars->count() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $berita->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                        <a href="{{ route('berita.show', $berita) }}"
                                            class="text-green-600 hover:text-green-800">Lihat</a>
                                        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'petugas')
                                            <a href="{{ route('berita.edit', $berita) }}"
                                                class="text-blue-600 hover:text-blue-800">Edit</a>
                                            <form method="POST" action="{{ route('berita.destroy', $berita) }}"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin hapus berita ini?')"
                                                    class="text-red-600 hover:text-red-800">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $beritas->links() }}
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500 text-lg mb-4">Tidak ada berita</p>
                <a href="{{ route('berita.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Buat Berita Pertama
                </a>
            </div>
        @endif
    </div>
@endsection

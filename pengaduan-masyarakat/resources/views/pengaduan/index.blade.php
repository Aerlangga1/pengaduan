@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Pengaduan</h1>
            @if (auth()->check() && auth()->user()->role == 'masyarakat')
                <a href="{{ route('pengaduan.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    + Buat Pengaduan
                </a>
            @endif
        </div>

        @if ($message = session('success'))
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                {{ $message }}
            </div>
        @endif

        @if ($pengaduans->count() > 0)
            <div class="space-y-4">
                @foreach ($pengaduans as $p)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900">{{ $p->judul }}</h3>
                                <p class="text-sm text-gray-600">{{ $p->user->username }} •
                                    {{ $p->created_at->format('d F Y H:i') }}</p>
                            </div>
                            <span
                                class="inline-block px-3 py-1 rounded-lg font-semibold
                            @if ($p->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($p->status == 'diproses') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </div>

                        <p class="text-gray-600 mb-4">
                            {{ Str::limit($p->isi, 150) }}
                        </p>

                        <div class="flex items-center space-x-4 text-sm">
                            @if ($p->foto)
                                <span class="text-gray-500">📎 Ada bukti foto</span>
                            @endif
                            @if ($p->tanggapan)
                                <span class="text-blue-600">💬 Ada tanggapan</span>
                            @else
                                <span class="text-yellow-600">⏳ Menunggu tanggapan</span>
                            @endif
                        </div>

                        <div class="mt-4 flex space-x-3">
                            @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                                <a href="{{ route('admin.pengaduan.show', $p) }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                    Beri Tanggapan
                                </a>
                            @else
                                <a href="{{ route('pengaduan.show', $p) }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                    Lihat Detail
                                </a>
                            @endif
                            @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas') && $p->foto)
                                <a href="{{ route('admin.pengaduan.download', $p) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    Download Foto
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $pengaduans->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500 text-lg">Belum ada pengaduan</p>
                @if (auth()->check() && auth()->user()->role == 'masyarakat')
                    <a href="{{ route('pengaduan.create') }}"
                        class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Buat Pengaduan Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection

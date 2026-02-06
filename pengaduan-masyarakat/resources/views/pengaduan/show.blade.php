@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $pengaduan->judul }}</h1>
                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <span>{{ $pengaduan->user->username }}</span>
                            <span>{{ $pengaduan->created_at->format('d F Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span
                            class="inline-block px-4 py-2 rounded-lg font-semibold
                        @if ($pengaduan->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($pengaduan->status == 'diproses') bg-blue-100 text-blue-800
                        @else bg-green-100 text-green-800 @endif">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Isi Pengaduan</h3>
                    <div class="prose max-w-none">
                        {!! nl2br($pengaduan->isi) !!}
                    </div>
                </div>

                @if ($pengaduan->foto)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Foto atau Bukti</h3>
                        <img src="{{ Storage::url($pengaduan->foto) }}" alt="Bukti Pengaduan"
                            class="max-w-md rounded shadow">
                        @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                            <div class="mt-3">
                                <a href="{{ route('admin.pengaduan.download', $pengaduan) }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Download Foto
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <hr class="my-8">

                @if ($pengaduan->tanggapan)
                    <div class="mb-6 bg-blue-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Tanggapan dari Petugas</h3>
                        <p class="text-sm text-gray-600 mb-3">
                            <strong>Dari:</strong> {{ $pengaduan->tanggapan->admin->username }} |
                            <strong>Tanggal:</strong> {{ $pengaduan->tanggapan->created_at->format('d F Y H:i') }}
                        </p>
                        <div class="prose max-w-none">
                            {!! nl2br($pengaduan->tanggapan->isi_tanggapan) !!}
                        </div>
                    </div>
                @else
                    <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400">
                        <p class="text-yellow-700">Belum ada tanggapan dari petugas</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('pengaduan.index') }}" class="px-6 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                Kembali
            </a>
            @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Beri Tanggapan
                </a>
            @elseif (auth()->check() && auth()->user()->id == $pengaduan->user_id && auth()->user()->role == 'masyarakat')
                <p class="text-sm text-gray-600 self-center">Anda dapat memantau progres pengaduan di sini</p>
            @endif
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Berikan Tanggapan</h1>

                <!-- Detail Pengaduan -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Detail Pengaduan: {{ $pengaduan->judul }}</h2>

                    <div class="grid grid-cols-2 gap-6 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Pemohon</p>
                            <p class="font-semibold text-gray-900">{{ $pengaduan->user->username }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-900">{{ $pengaduan->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pengaduan</p>
                            <p class="font-semibold text-gray-900">{{ $pengaduan->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status Saat Ini</p>
                            <p class="font-semibold">
                                <span
                                    class="inline-block px-3 py-1 rounded-lg
                                @if ($pengaduan->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($pengaduan->status == 'diproses') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <p class="text-sm text-gray-600 mb-2">Isi Pengaduan</p>
                    <div class="prose max-w-none">
                        {!! nl2br($pengaduan->isi) !!}
                    </div>

                    @if ($pengaduan->foto)
                        <hr class="my-4">
                        <p class="text-sm text-gray-600 mb-2">Bukti/Foto</p>
                        <img src="{{ Storage::url($pengaduan->foto) }}" alt="Bukti" class="max-w-sm rounded">
                        <div class="mt-3">
                            <a href="{{ route('admin.pengaduan.download', $pengaduan) }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Download Foto
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Form Tanggapan -->
                <form method="POST" action="{{ route('admin.pengaduan.store', $pengaduan) }}">
                    @csrf

                    <div class="bg-white border-2 border-green-200 rounded-lg p-8 mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Form Tanggapan</h2>

                        <div class="mb-6">
                            <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">
                                Ubah Status Pengaduan <span class="text-red-600">*</span>
                            </label>
                            <select id="status" name="status"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                required>
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="isi_tanggapan" class="block text-sm font-semibold text-gray-900 mb-2">
                                Isi Tanggapan <span class="text-red-600">*</span>
                            </label>
                            <textarea id="isi_tanggapan" name="isi_tanggapan" rows="8"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                placeholder="Tulis tanggapan untuk pengaduan ini..."
                                required>{{ optional($pengaduan->tanggapan)->isi_tanggapan }}</textarea>
                            @error('isi_tanggapan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 pt-6">
                            <button type="submit" class="flex-1 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg rounded-lg shadow-lg border-2 border-blue-800">
                                ✓ SIMPAN TANGGAPAN
                            </button>
                            <a href="{{ route('pengaduan.index') }}" class="flex-1 px-8 py-4 bg-gray-500 hover:bg-gray-600 text-white font-bold text-lg rounded-lg shadow-lg text-center border-2 border-gray-700">
                                ← KEMBALI
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Tanggapan Sebelumnya -->
                @if ($pengaduan->tanggapan)
                    <hr class="my-8">
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tanggapan Terakhir</h3>
                        <p class="text-gray-700 mb-4">{!! nl2br($pengaduan->tanggapan->isi_tanggapan) !!}</p>
                        <p class="text-sm text-gray-600">Diupdate pada:
                            {{ $pengaduan->tanggapan->updated_at->format('d F Y H:i') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

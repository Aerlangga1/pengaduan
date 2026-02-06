@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Buat Pengaduan Baru</h1>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500">
                    <ul class="text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label for="judul" class="block text-sm font-medium text-gray-900 mb-2">Judul Pengaduan</label>
                    <input type="text" name="judul" id="judul"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('judul') }}" required autofocus>
                    @error('judul')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="isi" class="block text-sm font-medium text-gray-900 mb-2">Isi Pengaduan</label>
                    <textarea name="isi" id="isi" rows="6"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>{{ old('isi') }}</textarea>
                    <p class="text-gray-500 text-sm mt-1">Jelaskan detail pengaduan Anda dengan jelas dan lengkap</p>
                    @error('isi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="foto" class="block text-sm font-medium text-gray-900 mb-2">Foto/Bukti (Opsional)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                        <input type="file" name="foto" id="foto" accept="image/*" class="w-full">
                        <p class="text-gray-500 text-sm mt-2">Max 5MB. Format: JPEG, PNG, JPG, GIF</p>
                    </div>
                    @error('foto')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex space-x-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Kirim Pengaduan
                    </button>
                    <a href="{{ route('pengaduan.index') }}"
                        class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

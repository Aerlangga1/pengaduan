@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali ke Daftar Petugas
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-6">
                <h1 class="text-3xl font-bold text-white">Detail Petugas</h1>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Informasi Pribadi -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Informasi Pribadi</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">NIK</p>
                            <p class="text-lg font-semibold text-gray-900">
                                <code class="bg-gray-100 px-3 py-1 rounded">{{ $user->nik }}</code>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Username</p>
                            <p class="text-lg font-semibold text-gray-900">
                                <code class="bg-gray-100 px-3 py-1 rounded">{{ $user->username }}</code>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Email</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">No. Telepon</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->no_telp }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Role</p>
                            <p class="text-lg">
                                <span class="inline-block px-4 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Informasi Akun -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Informasi Akun</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Tanggal Bergabung</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $user->created_at->format('d F Y H:i') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Terakhir Diupdate</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $user->updated_at->format('d F Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statistik Tanggapan -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Statistik Tanggapan</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-400">
                            <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Tanggapan</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $user->tanggapans->count() }}</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-6 border-l-4 border-green-400">
                            <h3 class="text-gray-600 text-sm font-semibold mb-2">Tanggapan Bulan Ini</h3>
                            <p class="text-3xl font-bold text-green-600">
                                {{ $user->tanggapans()->whereMonth('created_at', now()->month)->count() }}
                            </p>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-6 border-l-4 border-purple-400">
                            <h3 class="text-gray-600 text-sm font-semibold mb-2">Tanggapan Minggu Ini</h3>
                            <p class="text-3xl font-bold text-purple-600">
                                {{ $user->tanggapans()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                @if ($user->tanggapans->count() > 0)
                    <div class="mb-8">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Aktivitas Terakhir</h2>
                        <div class="space-y-4">
                            @foreach ($user->tanggapans()->latest()->take(5)->get() as $tanggapan)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-semibold text-gray-900">
                                            {{ $tanggapan->pengaduan->judul }}
                                        </h3>
                                        <span class="text-sm text-gray-500">
                                            {{ $tanggapan->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-2">
                                        {{ Str::limit($tanggapan->isi_tanggapan, 100) }}
                                    </p>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500">Status:</span>
                                        <span class="inline-block px-2 py-1 text-xs rounded
                                            @if($tanggapan->pengaduan->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($tanggapan->pengaduan->status == 'diproses') bg-blue-100 text-blue-800
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ ucfirst($tanggapan->pengaduan->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex space-x-4">
                    <a href="{{ route('admin.users.edit', $user) }}"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Edit Petugas
                    </a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                        onsubmit="return confirm('Yakin ingin menghapus petugas ini? Semua tanggapan yang dibuat akan tetap tersimpan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Hapus Petugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

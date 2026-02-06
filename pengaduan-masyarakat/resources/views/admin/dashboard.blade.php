@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Petugas' }}
            </h1>
            <p class="text-gray-600 mt-2">Selamat datang, {{ auth()->user()->name }}</p>
        </div>

        <!-- Statistics Overview -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Statistik Pengaduan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-gray-400">
                    <h3 class="text-gray-600 text-sm font-semibold">Total Pengaduan</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] ?? 0 }}</p>
                    <a href="{{ route('pengaduan.index') }}" class="text-sm text-blue-600 hover:text-blue-800 mt-2 inline-block">
                        Lihat semua →
                    </a>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-400">
                    <h3 class="text-gray-600 text-sm font-semibold">Pending</h3>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['pending'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">Menunggu proses</p>
                </div>
                <div class="bg-blue-50 rounded-lg shadow p-6 border-l-4 border-blue-400">
                    <h3 class="text-gray-600 text-sm font-semibold">Diproses</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['diproses'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">Sedang ditangani</p>
                </div>
                <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-400">
                    <h3 class="text-gray-600 text-sm font-semibold">Selesai</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['selesai'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">Sudah ditanggapi</p>
                </div>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Statistik Sistem</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-gray-600 text-sm font-semibold">Total Masyarakat</h3>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_masyarakat'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-indigo-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-gray-600 text-sm font-semibold">Total Petugas</h3>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_petugas'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-gray-600 text-sm font-semibold">Total Berita</h3>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_berita'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Menu Cepat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('pengaduan.index') }}" 
                    class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900">Lihat Pengaduan</h3>
                            <p class="text-sm text-gray-600">Kelola semua pengaduan</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.users.index') }}" 
                    class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-indigo-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900">Kelola Petugas</h3>
                            <p class="text-sm text-gray-600">Manajemen petugas</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('berita.index') }}" 
                    class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-green-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <div class="ml-4">
                            <h3 class="font-semibold text-gray-900">Kelola Berita</h3>
                            <p class="text-sm text-gray-600">Publikasi berita</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('berita.create') }}" 
                    class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 hover:shadow-lg transition text-white">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <div class="ml-4">
                            <h3 class="font-semibold">Buat Berita Baru</h3>
                            <p class="text-sm text-green-100">Publikasi berita</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Info:</strong> Untuk melihat daftar lengkap pengaduan, klik menu "Lihat Pengaduan" atau akses menu Pengaduan di navigasi atas.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

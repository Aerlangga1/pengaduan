<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Berita;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@pengaduan.com'],
            [
                'nik' => '1234567890123456',
                'name' => 'Admin',
                'username' => 'admin',
                'no_telp' => '08123456789',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Get or create petugas user
        $petugas = User::firstOrCreate(
            ['email' => 'petugas@pengaduan.com'],
            [
                'nik' => '1234567890123457',
                'name' => 'Petugas',
                'username' => 'petugas',
                'no_telp' => '08123456790',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        // Create sample berita only if they don't exist
        Berita::firstOrCreate(
            ['judul' => 'Sambutan Kepala Dinas'],
            [
                'user_id' => $admin->id,
                'isi' => 'Selamat datang di platform pengaduan masyarakat. Platform ini dirancang untuk memudahkan masyarakat melaporkan aduan mereka.',
                'foto' => null,
            ]
        );

        Berita::firstOrCreate(
            ['judul' => 'Peningkatan Layanan Publik 2026'],
            [
                'user_id' => $admin->id,
                'isi' => 'Tim kami berkomitmen untuk terus meningkatkan kualitas layanan publik. Berbagai inovasi sedang kami persiapkan untuk memberikan pengalaman terbaik kepada masyarakat.',
                'foto' => null,
            ]
        );

        Berita::firstOrCreate(
            ['judul' => 'Sosialisasi Platform Pengaduan Online'],
            [
                'user_id' => $admin->id,
                'isi' => 'Kami mengadakan sosialisasi penggunaan platform pengaduan online ke seluruh desa dan kelurahan. Semua masyarakat diharapkan dapat memanfaatkan layanan ini secara optimal.',
                'foto' => null,
            ]
        );

        Berita::firstOrCreate(
            ['judul' => 'Tips Mengajukan Pengaduan yang Efektif'],
            [
                'user_id' => $petugas->id,
                'isi' => 'Untuk hasil yang maksimal, ikuti tips berikut saat mengajukan pengaduan: 1) Tuliskan judul yang jelas, 2) Jelaskan permasalahan secara detail, 3) Sertakan foto atau dokumen pendukung jika diperlukan.',
                'foto' => null,
            ]
        );

        Berita::firstOrCreate(
            ['judul' => 'Pencapaian Penyelesaian Pengaduan Bulan Januari'],
            [
                'user_id' => $admin->id,
                'isi' => 'Berkat kerja keras tim kami, tingkat penyelesaian pengaduan pada bulan Januari mencapai 85%. Kami terus berinovasi untuk meningkatkan efisiensi penanganan pengaduan.',
                'foto' => null,
            ]
        );

        Berita::firstOrCreate(
            ['judul' => 'Jadwal Rapat Koordinasi Bulanan'],
            [
                'user_id' => $petugas->id,
                'isi' => 'Rapat koordinasi bulanan akan dilaksanakan pada tanggal 15 Februari 2026 pukul 10:00 WIB di ruang rapat utama. Semua petugas diharapkan hadir.',
                'foto' => null,
            ]
        );
    }
}


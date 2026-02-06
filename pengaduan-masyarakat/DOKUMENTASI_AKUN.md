# Dokumentasi Akun Default - Sistem Pengaduan Masyarakat

## Akun Admin
- **Email:** admin@pengaduan.com
- **Password:** password

## Akun Petugas
- **Email:** petugas@pengaduan.com
- **Password:** password

## Fitur Berdasarkan Role

### 1. MASYARAKAT
- ✅ Register/Login (default role = masyarakat)
- ✅ Membuat Pengaduan
- ✅ Upload Foto/Bukti pada Pengaduan
- ✅ Melihat Daftar Pengaduan Milik Sendiri
- ✅ Melihat Status Pengaduan (pending, diproses, selesai)
- ✅ Melihat Tanggapan dari Admin/Petugas
- ✅ Membaca Berita/Informasi
- ✅ Memberikan Komentar pada Berita
- ✅ Melihat Dashboard dengan Statistik Pengaduan

### 2. PETUGAS
- ✅ Login
- ✅ Melihat Semua Pengaduan Masyarakat
- ✅ Melihat Detail Pengaduan
- ✅ Download Foto dari Pengaduan
- ✅ Memberikan Tanggapan pada Pengaduan
- ✅ Mengubah Status Pengaduan
- ✅ Membuat Berita/Informasi
- ✅ Edit Berita Milik Sendiri
- ✅ Delete Berita Milik Sendiri
- ✅ Dashboard Petugas

### 3. ADMIN
- ✅ Login
- ✅ Semua Fitur Petugas
- ✅ Membuat Akun Petugas
- ✅ Edit Akun Petugas
- ✅ Hapus Akun Petugas
- ✅ Melihat Dashboard Admin dengan Statistik
- ✅ Kelola Petugas

## Struktur Database

### Users
- id, name, email, password, role (admin/petugas/masyarakat)

### Pengaduans
- id, user_id, judul, isi, foto (nullable), status (pending/diproses/selesai)

### Tanggapans
- id, pengaduan_id, admin_id, isi_tanggapan

### Beritas
- id, user_id, judul, isi, foto (nullable)

### Komentars
- id, berita_id, user_id, isi_komentar

## Rute Aplikasi

### Public Routes
- `/` - Halaman Welcome
- `/login` - Login
- `/register` - Register

### Authenticated Routes
- `/dashboard` - Dashboard Utama
- `/berita` - Daftar Berita
- `/berita/{id}` - Detail Berita
- `/pengaduan` - Daftar Pengaduan
- `/pengaduan/create` - Buat Pengaduan (Masyarakat only)
- `/pengaduan/{id}` - Detail Pengaduan

### Admin/Petugas Routes (prefix: /admin)
- `/admin/dashboard` - Admin Dashboard
- `/admin/pengaduan/{id}` - Beri Tanggapan
- `/admin/pengaduan/{id}/download` - Download Foto
- `/admin/users` - Kelola Petugas (Admin only)
- `/admin/users/create` - Buat Petugas (Admin only)
- `/admin/users/{id}/edit` - Edit Petugas (Admin only)
- `/admin/users/{id}` - Delete Petugas (Admin only)

## Testing Checklist

- [ ] Test Login dengan akun admin@pengaduan.com / password
- [ ] Test Login dengan akun petugas@pengaduan.com / password
- [ ] Test Register sebagai masyarakat baru
- [ ] Test Membuat Pengaduan dengan foto
- [ ] Test Upload Fotonya berhasil
- [ ] Test Admin Melihat Semua Pengaduan
- [ ] Test Admin Memberikan Tanggapan
- [ ] Test Mengubah Status Pengaduan
- [ ] Test Download Foto dari Admin
- [ ] Test Membuat Berita
- [ ] Test Komentar pada Berita
- [ ] Test Admin Membuat Akun Petugas
- [ ] Test Edit/Hapus Akun Petugas
- [ ] Test Dashboard Statistik

## Catatan Penting

1. **Middleware Role:** Menggunakan middleware `CheckRole` di prefix `/admin`
2. **File Upload:** Foto disimpan di `storage/app/public/pengaduan` dan `storage/app/public/berita`
3. **Soft Delete:** Tidak diimplementasikan, gunakan hard delete
4. **Email Verification:** Tidak diperlukan untuk testing
5. **Symlink Storage:** Pastikan symlink sudah dibuat dengan `php artisan storage:link`

## Perintah Penting

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate:fresh --seed

# Link storage untuk file upload
php artisan storage:link

# Run server
php artisan serve
npm run dev
```

# 🚀 QUICK START GUIDE

## ⚡ 3 Langkah Cepat Menjalankan Aplikasi

### Langkah 1: Terminal 1 - Jalankan Laravel Server
```bash
cd D:\manusia\laravel\pengaduan-masyarakat
php artisan serve
```
**Output:**
```
   INFO  Server running on [http://127.0.0.1:8000]
```

### Langkah 2: Terminal 2 - Jalankan Vite Dev Server
```bash
cd D:\manusia\laravel\pengaduan-masyarakat
npm run dev
```
**Output:**
```
  VITE v7.3.1 ready in xxx ms
  ➜  Local: http://localhost:5173/
```

### Langkah 3: Buka Browser
```
http://localhost:8000
```

---

## 🔑 Login Credentials

**Admin:**
```
Email: admin@example.com
Password: password
Akses: http://localhost:8000/admin/dashboard
```

**Masyarakat:** (lihat di database)
```
Email: (generated random)
Password: password
Akses: http://localhost:8000/pengaduan
```

---

## 📊 Cek Database di phpMyAdmin

```
URL: http://localhost/phpmyadmin
Database: pengaduan_masyarakat
Username: root
Password: (kosong)
```

---

## 🧪 Test Fitur

### 1. Test Sebagai Admin
1. Login dengan `admin@example.com`
2. Akses `/admin/dashboard`
3. Lihat daftar pengaduan
4. Klik "Berikan Tanggapan"
5. Isi form & simpan

### 2. Test Sebagai Masyarakat
1. Register akun baru
2. Login
3. Akses `/pengaduan`
4. Klik "+ Buat Pengaduan"
5. Isi form & submit
6. Lihat di daftar pengaduan

---

## ⚠️ Jika Ada Error

### Error: Database not found
**Solution:**
```bash
# Buat database
mysql -u root -e "CREATE DATABASE pengaduan_masyarakat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migration
php artisan migrate:fresh --seed
```

### Error: Server tidak jalan
**Solution:**
```bash
# Check port 8000 sudah digunakan?
netstat -ano | findstr :8000

# Gunakan port lain
php artisan serve --port=8001
```

### Error: Routes tidak ditemukan
**Solution:**
```bash
# Cache clear
php artisan cache:clear
php artisan route:cache

# Atau reload page
```

---

## 📁 File Dokumentasi

| File | Deskripsi |
|------|-----------|
| `DOKUMENTASI.md` | 📖 Dokumentasi lengkap project |
| `FILE_SUMMARY.md` | 📝 Ringkasan kode setiap file |
| `COMMAND_REFERENCE.md` | 🔧 Referensi command |
| `PROJECT_CHECK_REPORT.md` | ✅ Hasil check project |
| `README_FINAL.md` | 🎉 Project summary |
| `QUICK_START.md` | 🚀 Ini (quick reference) |

---

## 🎯 Routes Reference

### Public
- `GET /` - Welcome page
- `GET /login` - Login page
- `GET /register` - Register page

### Masyarakat (auth + role:masyarakat)
- `GET /pengaduan` - Daftar pengaduan
- `GET /pengaduan/create` - Form buat pengaduan
- `POST /pengaduan` - Simpan pengaduan

### Admin (auth + role:admin)
- `GET /admin/dashboard` - Dashboard admin
- `GET /admin/pengaduan/{id}` - Form tanggapan
- `POST /admin/pengaduan/{id}` - Simpan tanggapan

---

## 💾 Database Tables

### Users
- id, name, email, password, role, timestamps

### Pengaduans
- id, user_id, judul, isi, foto, status, timestamps

### Tanggapans
- id, pengaduan_id, admin_id, isi_tanggapan, timestamps

---

## 📱 Responsive Design

✅ Mobile-friendly
✅ Tablet-friendly
✅ Desktop-optimized

Test di browser developer tools (F12) untuk melihat responsive design.

---

## 🔐 Credentials for Testing

### Admin Account
```
Email: admin@example.com
Password: password
Role: admin
```

### Sample Masyarakat Accounts
```
(Auto-generated saat seeding)
Role: masyarakat
Password: password
```

---

## 🎓 Next Steps

1. ✅ Jalankan aplikasi
2. ✅ Test semua fitur
3. ✅ Cek database di phpMyAdmin
4. ✅ Baca dokumentasi lengkap
5. ✅ Customize sesuai kebutuhan

---

## 📞 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Server tidak mau start | `php artisan serve --port=8001` |
| Database error | Cek `.env` & phpMyAdmin |
| Routes not found | `php artisan route:cache --forget` |
| Assets not loading | `npm run dev` di terminal 2 |
| 403 Forbidden | Check role middleware |
| CSRF error | Clear cache & refresh page |

---

## 🎊 Status: READY TO USE

**Project Status:** ✅ 100% Complete

Semua fitur sudah siap untuk testing dan production deployment.

---

**Last Updated:** 22 Januari 2026

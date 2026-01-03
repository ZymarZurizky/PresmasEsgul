# 🚀 Quick Setup Guide - PresmasEsgul

## Step-by-Step Installation (5 menit)

### 1️⃣ Start XAMPP
```
1. Buka XAMPP Control Panel
2. Klik "Start" pada Apache
3. Klik "Start" pada MySQL
4. Tunggu hingga keduanya berwarna hijau
```

### 2️⃣ Create Database
```
1. Buka browser: http://localhost/phpmyadmin
2. Klik "New" di sidebar kiri
3. Database name: presmas_esgul
4. Collation: utf8mb4_unicode_ci
5. Klik "Create"
```

### 3️⃣ Import Database Schema
```
1. Klik database "presmas_esgul" yang baru dibuat
2. Klik tab "Import" di atas
3. Klik "Choose File"
4. Pilih file: C:\xampp\htdocs\Magang\database\schema.sql
5. Scroll ke bawah, klik "Go"
6. Tunggu hingga muncul "Import has been successfully finished"
```

### 4️⃣ Test Connection
```
Buka browser: http://localhost/Magang/test_connection.php

Jika berhasil, akan muncul:
✅ Database connection successful!
Total users in database: 4
```

### 5️⃣ Test Login
```
1. Buka: http://localhost/Magang/login.html
2. NIM: 20211001
3. Password: admin123
4. Klik "Masuk Sekarang"
5. Jika berhasil, akan redirect ke homepage
```

---

## 🎯 Akun Testing

### Admin
- **NIM**: ADM001
- **Password**: admin123
- **Role**: Administrator

### Mahasiswa 1
- **NIM**: 20211001
- **Password**: admin123
- **Nama**: Sarah Amalia
- **Fakultas**: Ilmu Komputer

### Mahasiswa 2
- **NIM**: 20211002
- **Password**: admin123
- **Nama**: Budi Santoso
- **Fakultas**: Teknik

### Mahasiswa 3
- **NIM**: 20221003
- **Password**: admin123
- **Nama**: Dewi Lestari
- **Fakultas**: Ekonomi

---

## 🔍 Troubleshooting

### ❌ Error: Database connection failed
**Solusi:**
```
1. Pastikan MySQL running di XAMPP
2. Cek di phpMyAdmin apakah database "presmas_esgul" ada
3. Jika belum, buat database dan import schema.sql
```

### ❌ Error: Cannot POST /api/auth/login.php
**Solusi:**
```
1. Pastikan Apache running
2. Buka http://localhost/Magang/ (bukan file://)
3. Clear browser cache (Ctrl + Shift + Del)
```

### ❌ Login button tidak berfungsi
**Solusi:**
```
1. Buka Developer Tools (F12)
2. Lihat tab Console untuk error
3. Pastikan file js/login.js ada
4. Check Network tab untuk request API
```

### ❌ CORS Error
**Solusi:**
```
1. Pastikan .htaccess ada di folder Magang
2. Enable mod_headers di Apache
3. Restart Apache di XAMPP
```

---

## 📊 Test API dengan Postman

### 1. Login
```
POST http://localhost/Magang/api/auth/login.php
Headers:
  Content-Type: application/json
Body (raw JSON):
{
  "nim": "20211001",
  "password": "admin123"
}
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Login berhasil",
  "token": "abc123xyz...",
  "user": {
    "id": 2,
    "nim": "20211001",
    "nama": "Sarah Amalia",
    "email": "sarah.amalia@esaunggul.ac.id",
    "role": "mahasiswa"
  }
}
```

### 2. Get Prestasi
```
GET http://localhost/Magang/api/prestasi/index.php?kategori=akademik&page=1
```

### 3. Get Publikasi
```
GET http://localhost/Magang/api/publikasi/index.php?jenis=jurnal
```

---

## 📁 File Structure Check

Pastikan struktur folder seperti ini:
```
C:\xampp\htdocs\Magang\
├── api/
│   ├── auth/
│   │   ├── login.php ✅
│   │   ├── register.php ✅
│   │   ├── logout.php ✅
│   │   └── verify.php ✅
│   ├── prestasi/
│   │   ├── index.php ✅
│   │   ├── detail.php ✅
│   │   └── create.php ✅
│   └── publikasi/
│       ├── index.php ✅
│       └── detail.php ✅
├── config/
│   ├── config.php ✅
│   └── database.php ✅
├── database/
│   └── schema.sql ✅
├── includes/
│   ├── auth.php ✅
│   └── helpers.php ✅
├── models/
│   ├── Prestasi.php ✅
│   └── Publikasi.php ✅
├── js/
│   └── login.js ✅
├── .htaccess ✅
├── README.md ✅
├── SETUP.md ✅ (this file)
├── test_connection.php ✅
├── index.html ✅
└── login.html ✅
```

---

## ✅ Checklist Setup

- [ ] XAMPP Apache running
- [ ] XAMPP MySQL running
- [ ] Database `presmas_esgul` created
- [ ] Schema imported (10 tables)
- [ ] Test connection berhasil
- [ ] Login page accessible
- [ ] Login API working
- [ ] Token tersimpan di localStorage

---

## 🎉 Done!

Jika semua checklist di atas sudah ✅, maka backend sudah siap digunakan!

**Next Steps:**
1. Customize tampilan frontend
2. Tambah fitur upload file
3. Implement prestasi detail page
4. Add admin dashboard
5. Deploy to production server

---

## 📞 Need Help?

Jika ada masalah:
1. Check console browser (F12)
2. Check error log Apache: `C:\xampp\apache\logs\error.log`
3. Check error log PHP: `C:\xampp\php\logs\php_error_log`
4. Test API dengan Postman
5. Baca README.md untuk dokumentasi lengkap

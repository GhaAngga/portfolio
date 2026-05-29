# 🌐 Website Portofolio — Angga Marfika Saptohadi

Website portofolio lengkap dengan sistem admin, CRUD pesan kontak, dan galeri proyek.

---

## 📁 Struktur File

```
portfolio/
├── index.html              ← Halaman utama portofolio
├── database.sql            ← Script SQL untuk PHPMyAdmin
├── config/
│   └── database.php        ← Konfigurasi koneksi database
├── api/
│   ├── auth.php            ← Login / Register / Logout admin
│   ├── contact.php         ← Kirim pesan kontak (publik)
│   ├── contacts_admin.php  ← CRUD pesan kontak (admin)
│   └── projects.php        ← CRUD galeri proyek
├── admin/
│   ├── login.html          ← Halaman login admin
│   ├── register.html       ← Halaman registrasi admin
│   └── dashboard.html      ← Dashboard admin lengkap
└── assets/
    └── img/projects/       ← Folder upload gambar proyek (dibuat otomatis)
```

---

## 🚀 Cara Instalasi (XAMPP)

### 1. Pindahkan ke htdocs
Salin seluruh folder `portfolio/` ke:
```
C:\xampp\htdocs\portfolio\
```

### 2. Import Database ke PHPMyAdmin
1. Buka **http://localhost/phpmyadmin**
2. Klik tab **"Import"**
3. Pilih file `database.sql`
4. Klik **"Go"** / **"Kirim"**

Database `portfolio_angga` akan otomatis dibuat dengan tabel:
| Tabel | Kolom |
|-------|-------|
| `contacts` | id, nama, email, whatsapp, pesan, is_read, created_at |
| `projects` | id, judul, deskripsi, teknologi, gambar, link_demo, link_github, created_at |
| `admins` | id, nama, username, email, password, created_at |

### 3. Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_USER', 'root');   // username MySQL Anda
define('DB_PASS', '');        // password MySQL Anda (biasanya kosong di XAMPP)
```

### 4. Akses Website
- **Portofolio:** http://localhost/portfolio/
- **Admin Login:** http://localhost/portfolio/admin/login.html
- **Admin Dashboard:** http://localhost/portfolio/admin/dashboard.html

---

## 🔐 Akun Admin Default

| Field | Value |
|-------|-------|
| Username | `angga_admin` |
| Password | `password` |

⚠️ **Segera ganti password setelah login pertama!**

Atau buat akun baru di: http://localhost/portfolio/admin/register.html

---

## ✨ Fitur

### Halaman Portofolio (index.html)
- ✅ Hero section dengan animasi
- ✅ Profil & informasi pribadi
- ✅ Timeline pengalaman kerja
- ✅ Skills (Tools, Hard Skills, Soft Skills)
- ✅ **Galeri Proyek** — tombol "Tambah Proyek" untuk upload langsung
- ✅ Prestasi & Sertifikasi
- ✅ **Form Kontak** — nama, email, WhatsApp, pesan
- ✅ Responsive design

### Panel Admin
- ✅ Login & Register admin (dengan session PHP)
- ✅ Dashboard stats (total pesan, belum dibaca, total proyek)
- ✅ **CRUD Pesan Kontak** — lihat detail, tandai terbaca, hapus, search & filter
- ✅ **CRUD Proyek** — tambah, edit, hapus, upload gambar
- ✅ Pagination otomatis
- ✅ Badge notifikasi pesan belum dibaca
- ✅ Logout

---

## 🗃️ Skema Tabel `contacts`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT UNSIGNED AUTO_INCREMENT | Primary Key |
| nama | VARCHAR(100) | Nama pengirim |
| email | VARCHAR(150) | Alamat email |
| whatsapp | VARCHAR(20) | Nomor WhatsApp |
| pesan | TEXT | Isi pesan |
| is_read | TINYINT(1) | 0=belum, 1=sudah dibaca |
| created_at | DATETIME | Waktu pengiriman |

---

## 📞 Kontak Developer

**Angga Marfika Saptohadi, A.Md.Kom**  
📧 ghaa.saptohadi17@gmail.com  
📱 081219510985  
📍 Kalideres, Jakarta Barat

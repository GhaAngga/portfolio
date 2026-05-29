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

### 4. Akses Website
- **Portofolio:** http://localhost/portfolio/
- **Admin Login:** http://localhost/portfolio/admin/login.html
- **Admin Dashboard:** http://localhost/portfolio/admin/dashboard.html

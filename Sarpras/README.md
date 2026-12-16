# 🚀 SIM Sarpras — AssetFlow School Dashboard

Sistem Informasi Manajemen Sarana & Prasarana Sekolah modern berbasis **PHP MVC**, didesain menggunakan **Stitch UI** (*Luminous Institutional Glass* & *Clean Modern Light*).

Seluruh modul dan fitur aplikasi saat ini telah **aktif 100%** dan saling terhubung.

---

## 🧭 Daftar Modul & Fitur yang Tersedia

| Menu | Path / URL | Keterangan |
|---|---|---|
| **Dashboard** | `?page=dashboard` | Ringkasan eksekutif, 4 kartu KPI, grafik distribusi kategori, dan aktivitas logistik terbaru. |
| **Data Aset** | `?page=data-aset` | Master tabel inventaris, live search, filter multi-kriteria (kategori, kondisi, lokasi), dan paginasi. |
| **Tambah Aset** | `?page=tambah-aset` | Formulir pendaftaran BMN/sarpras baru dengan spesifikasi, serial number, penempatan, dan valuasi. |
| **Kategori** | `?page=kategori` | Master data 7 kategori inventaris (Komputer, Jaringan, Audio Visual, AC, Printer, Mebel, Sains). |
| **Lokasi & Ruang** | `?page=lokasi` | Master data 9 ruangan kampus, sebaran gedung/lantai, PIC penanggung jawab, dan kapasitas. |
| **Laporan Aset** | `?page=laporan` | Lembar rekapitulasi audit fisik, evaluasi kelayakan sarpras, dan fitur cetak/print laporan. |
| **Pengaturan** | `?page=pengaturan` | Konfigurasi profil sekolah (SMK Setia Gama), semester aktif, dan informasi koneksi MySQL. |

---

## 📁 Struktur Direktori Proyek

```text
Sarpras/
├── app/
│   ├── Controllers/
│   │   ├── DashboardController.php   # Controller ringkasan eksekutif
│   │   ├── AsetController.php        # Controller inventaris & tambah aset
│   │   ├── KategoriController.php    # Controller master kategori
│   │   ├── LokasiController.php      # Controller master ruangan & gedung
│   │   ├── LaporanController.php     # Controller audit & rekapitulasi
│   │   └── PengaturanController.php  # Controller konfigurasi sistem
│   ├── Models/
│   │   ├── Aset.php                  # Model query inventaris & auto-fallback mock
│   │   ├── Kategori.php              # Model kelompok inventaris
│   │   └── Lokasi.php                # Model ruangan & lokasi
│   └── Views/
│       ├── layouts/
│       │   ├── sidebar.php           # Sidebar navigasi global terpadu (seluruh menu aktif)
│       │   └── topbar.php            # Header atas (pencarian, switch Dark/Light mode)
│       ├── dashboard/index.php       # Tampilan Executive Dashboard
│       ├── aset/
│       │   ├── index.php             # Tampilan Tabel Data Aset
│       │   └── tambah.php            # Tampilan Formulir Registrasi Aset Baru
│       ├── kategori/index.php        # Tampilan Master Kategori Sarpras
│       ├── lokasi/index.php          # Tampilan Master Lokasi & Ruangan
│       ├── laporan/index.php         # Tampilan Laporan & Rekapitulasi Audit
│       └── pengaturan/index.php      # Tampilan Pengaturan Sistem
├── config/
│   └── database.php                  # Koneksi PDO MySQL (standar XAMPP localhost:3306)
├── database/
│   └── sarpras.sql                   # Skema DDL tabel dan seeder data awal
├── public/
│   └── index.php                     # Public web server entry point
├── templates/
│   ├── dashboard.html                # Template asli Stitch UI - Dashboard
│   ├── data-aset-dark.html           # Template asli Stitch UI - Data Aset (Dark Mode)
│   └── data-aset-light.html          # Template asli Stitch UI - Data Aset (Light Mode)
│   ├── tambah-aset.html              # Template asli Stitch UI - Tambah Aset Baru
│   └── laporan-aset.html             # Template asli Stitch UI - Laporan Aset & Audit
├── index.php                         # Router utama aplikasi
├── preview.html                      # Hub navigasi visual (bisa diklik ganda dari explorer)
└── README.md
```

---

## ⚡ Cara Menjalankan Aplikasi

### Opsi 1: Menggunakan PHP Built-in Server (Praktis & Instan)

Buka PowerShell di folder ini, lalu jalankan:

```powershell
& "D:\Xampp\php\php.exe" -S localhost:8000
```

Buka browser dan akses:
👉 **[http://localhost:8000](http://localhost:8000)**

> **Catatan:** Seluruh menu sudah dilengkapi fitur *smart fallback mock data*. Anda bisa langsung menjelajahi seluruh menu tanpa harus menyalakan MySQL terlebih dahulu.

---

### Opsi 2: Menggunakan XAMPP Apache & MySQL

1. Jalankan **Apache** dan **MySQL** pada XAMPP Control Panel.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin/`), buat database `db_sarpras`, lalu import file `database/sarpras.sql`.
3. Akses via browser di `http://localhost/Sarpras`.

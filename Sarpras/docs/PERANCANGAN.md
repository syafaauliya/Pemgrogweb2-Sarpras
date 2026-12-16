# PERANCANGAN ASSETFLOW

## Sistem Manajemen Sarana dan Prasarana Berbasis Web

---

## 1. Identitas Project

| Komponen               | Keterangan                                      |
| ---------------------- | ----------------------------------------------- |
| Nama Project           | **AssetFlow**                                   |
| Jenis Sistem           | Sistem Informasi Manajemen Sarana dan Prasarana |
| Platform               | Web                                             |
| Target Pengguna        | Admin/Pengelola Sarana dan Prasarana            |
| Tema Visual            | **Glassmorphism**                               |
| Tools UI/Wireframe     | **Stitch by Google**                            |
| Tools Design           | **Figma**                                       |
| Teknologi Implementasi | HTML5, CSS3, JavaScript                         |
| Penyimpanan Data       | Mock Data / LocalStorage                        |
| Mata Kuliah            | Pemrograman Web 2 – Client-Side Programming     |

---

# 2. Deskripsi Sistem

**AssetFlow** merupakan rancangan antarmuka sistem informasi berbasis web yang digunakan untuk membantu admin dalam melakukan pengelolaan data sarana dan prasarana.

Sistem ini dirancang untuk mengelola berbagai jenis aset seperti komputer, laptop, proyektor, printer, meja, kursi, perangkat jaringan, dan fasilitas lainnya. Informasi aset yang dikelola meliputi kode aset, nama aset, kategori, lokasi, tanggal perolehan, harga perolehan, kondisi, serta status aset.

Pada project ini, pengembangan difokuskan pada sisi **front-end/client-side programming**, sehingga belum menggunakan database server atau backend. Data yang digunakan berupa **mock data** dan pada tahap implementasi dapat disimpan menggunakan **LocalStorage** pada browser.

Antarmuka sistem menggunakan konsep **Glassmorphism**, yaitu pendekatan desain yang memanfaatkan elemen transparan, efek blur, border tipis, bayangan lembut, dan kombinasi warna gradient untuk menghasilkan tampilan admin panel yang modern dan informatif.

---

# 3. Latar Belakang

Pengelolaan sarana dan prasarana membutuhkan informasi aset yang terstruktur agar admin dapat mengetahui jumlah aset, kategori aset, lokasi aset, serta kondisi setiap aset.

Apabila pengelolaan dilakukan secara manual, proses pencarian dan pemantauan informasi aset dapat menjadi kurang praktis. Oleh karena itu, diperlukan sebuah rancangan antarmuka sistem informasi yang dapat membantu admin mengelola informasi sarana dan prasarana melalui sebuah dashboard berbasis web.

Melalui project **AssetFlow**, dirancang sebuah admin panel yang memiliki navigasi terstruktur, dashboard informatif, tabel data aset, form input, halaman detail, dan laporan. Rancangan tersebut dibuat dengan memperhatikan aspek **UI/UX, responsivitas, konsistensi desain, dan kemudahan penggunaan**.

---

# 4. Tujuan Project

Tujuan dari perancangan AssetFlow adalah:

1. Merancang antarmuka admin panel untuk pengelolaan sarana dan prasarana.
2. Menyediakan struktur navigasi yang jelas dan mudah digunakan.
3. Menampilkan informasi aset secara terstruktur melalui dashboard dan tabel.
4. Merancang form yang dapat digunakan untuk memasukkan atau mengubah informasi aset.
5. Menyediakan rancangan halaman laporan untuk menampilkan rangkuman informasi aset.
6. Menerapkan konsep desain **Glassmorphism** pada antarmuka sistem.
7. Membuat rancangan UI yang dapat diterapkan pada perangkat desktop maupun mobile.
8. Menyiapkan rancangan antarmuka sebagai dasar implementasi HTML5 dan CSS3 pada Milestone 2.

---

# 5. Target Pengguna

Target utama pengguna sistem adalah:

### Admin/Pengelola Sarana dan Prasarana

Admin memiliki tanggung jawab untuk mengelola informasi aset yang terdapat di lingkungan sekolah.

Aktivitas utama admin meliputi:

* Melihat ringkasan data aset.
* Melihat daftar aset.
* Menambahkan data aset.
* Mengubah data aset.
* Melihat detail aset.
* Mengelompokkan aset berdasarkan kategori.
* Mengelola lokasi aset.
* Melihat kondisi aset.
* Melihat laporan aset.

---

# 6. Ruang Lingkup Sistem

Pada tahap perancangan, sistem memiliki ruang lingkup sebagai berikut:

### Data yang dikelola

* Data aset.
* Data kategori aset.
* Data lokasi aset.
* Data kondisi aset.
* Data status aset.

### Halaman yang dirancang

1. Halaman Login.
2. Halaman Dashboard.
3. Halaman Data Aset.
4. Halaman Form Aset.
5. Halaman Detail Aset.
6. Halaman Laporan.
7. Halaman Pengaturan.

### Batasan Project

Project ini berfokus pada pengembangan **front-end/client-side**. Oleh karena itu:

* Belum menggunakan backend.
* Belum menggunakan database server.
* Data pada tahap awal berupa mock data.
* Interaksi data akan dilakukan menggunakan JavaScript pada tahap implementasi berikutnya.
* Penyimpanan lokal dapat menggunakan LocalStorage.

---

# 7. Struktur Menu Sistem

Struktur navigasi utama AssetFlow dirancang sebagai berikut:

```text
AssetFlow
│
├── Dashboard
│
├── Manajemen Aset
│   ├── Data Aset
│   ├── Kategori
│   └── Lokasi
│
├── Laporan
│   └── Laporan Aset
│
└── Sistem
    ├── Pengaturan
    └── Logout
```

## 7.1 Dashboard

Dashboard merupakan halaman utama setelah admin berhasil masuk ke sistem.

Informasi yang ditampilkan:

* Total aset.
* Jumlah aset dalam kondisi baik.
* Jumlah aset rusak.
* Jumlah aset dalam perbaikan.
* Grafik kondisi aset.
* Grafik kategori aset.
* Aktivitas aset terbaru.

---

## 7.2 Data Aset

Halaman Data Aset digunakan untuk menampilkan seluruh data sarana dan prasarana dalam bentuk tabel.

Informasi yang ditampilkan meliputi:

* Kode aset.
* Nama aset.
* Kategori.
* Lokasi.
* Tanggal perolehan.
* Kondisi.
* Status.
* Aksi.

Aksi yang dirancang:

* Detail.
* Edit.
* Hapus.

---

## 7.3 Kategori

Halaman Kategori digunakan untuk mengelompokkan aset berdasarkan jenisnya.

Contoh kategori:

* Elektronik.
* Furniture.
* Peralatan Laboratorium.
* Perangkat Jaringan.
* Kendaraan.
* Lainnya.

---

## 7.4 Lokasi

Halaman Lokasi digunakan untuk mencatat tempat aset berada.

Contoh:

* Laboratorium Komputer.
* Ruang Tata Usaha.
* Ruang Guru.
* Kelas 10A.
* Kelas 11A.
* Perpustakaan.

---

## 7.5 Laporan Aset

Halaman Laporan digunakan untuk menampilkan rangkuman data aset berdasarkan periode, kategori, atau kondisi.

Informasi yang dapat ditampilkan:

* Total aset.
* Aset dalam kondisi baik.
* Aset rusak.
* Aset dalam perbaikan.
* Rekap berdasarkan kategori.
* Rekap berdasarkan lokasi.

---

## 7.6 Pengaturan

Halaman Pengaturan digunakan untuk menyediakan pengaturan sederhana yang berkaitan dengan antarmuka dan informasi admin.

---

## 7.7 Logout

Menu Logout digunakan untuk keluar dari halaman admin dan kembali ke halaman Login.

---

# 8. User Flow

User Flow menggambarkan alur penggunaan sistem dari proses login hingga pengelolaan data aset.

```text
                         ┌──────────────┐
                         │    LOGIN     │
                         └──────┬───────┘
                                │
                                ▼
                       ┌─────────────────┐
                       │    DASHBOARD    │
                       └────────┬────────┘
                                │
              ┌─────────────────┼─────────────────┐
              │                 │                 │
              ▼                 ▼                 ▼
        ┌───────────┐     ┌───────────┐    ┌─────────────┐
        │ DATA ASET │     │  LAPORAN  │    │ PENGATURAN  │
        └─────┬─────┘     └───────────┘    └─────────────┘
              │
       ┌──────┼───────────┐
       │      │           │
       ▼      ▼           ▼
    Tambah   Edit       Detail
       │      │           │
       └──────┴───────────┘
              │
              ▼
        ┌─────────────┐
        │  FORM ASET  │
        └──────┬──────┘
               │
               ▼
        ┌─────────────┐
        │ DATA TERSIMPAN│
        └─────────────┘
```

### Penjelasan User Flow

1. Admin membuka sistem melalui halaman Login.
2. Admin memasukkan informasi login.
3. Setelah berhasil masuk, admin diarahkan ke Dashboard.
4. Admin dapat memilih menu Data Aset.
5. Pada Data Aset, admin dapat melihat daftar aset.
6. Admin dapat menambahkan aset baru melalui Form Aset.
7. Admin dapat mengubah informasi aset melalui fitur Edit.
8. Admin dapat melihat informasi lengkap melalui fitur Detail.
9. Admin dapat melihat rangkuman informasi melalui halaman Laporan.
10. Admin dapat mengakses Pengaturan atau Logout.

---

# 9. Konsep ERD Sederhana

Meskipun project berfokus pada front-end, struktur data tetap dirancang sebagai dasar pengembangan sistem.

```mermaid
erDiagram

    KATEGORI ||--o{ ASET : memiliki
    LOKASI ||--o{ ASET : menempatkan

    KATEGORI {
        int id_kategori
        string nama_kategori
        string deskripsi
    }

    LOKASI {
        int id_lokasi
        string nama_lokasi
        string gedung
        string ruangan
    }

    ASET {
        int id_aset
        string kode_aset
        string nama_aset
        int id_kategori
        int id_lokasi
        date tanggal_perolehan
        decimal harga
        string kondisi
        string status
        string deskripsi
    }
```

### Penjelasan Entitas

#### Kategori

Digunakan untuk menyimpan kelompok atau jenis aset.

Contoh:

> Elektronik, Furniture, Perangkat Jaringan.

#### Lokasi

Digunakan untuk menyimpan tempat aset berada.

Contoh:

> Laboratorium Komputer, Ruang Guru, Tata Usaha.

#### Aset

Merupakan data utama yang menyimpan informasi sarana dan prasarana.

---

# 10. Konsep Visual Design

## 10.1 Tema

Tema visual yang digunakan dalam project ini adalah:

> **Glassmorphism**

Konsep ini dipilih untuk memberikan tampilan admin panel yang modern, bersih, dan memiliki kesan visual seperti kaca.

Karakteristik utama yang digunakan:

* Transparansi.
* Background blur.
* Border transparan.
* Shadow lembut.
* Gradient background.
* Rounded corners.
* Kontras teks yang jelas.
* Komponen dengan efek kaca.

---

# 11. Color Palette

Color palette yang digunakan:

| Nama           | HEX       | Penggunaan              |
| -------------- | --------- | ----------------------- |
| Primary        | `#6366F1` | Button dan elemen utama |
| Secondary      | `#8B5CF6` | Accent dan gradient     |
| Background     | `#0F172A` | Background utama        |
| Success        | `#22C55E` | Status baik             |
| Warning        | `#F59E0B` | Status perbaikan        |
| Danger         | `#EF4444` | Status rusak            |
| White          | `#FFFFFF` | Teks utama              |
| Secondary Text | `#CBD5E1` | Teks pendukung          |

### Glass Effect

Komponen glass menggunakan:

```text
Background:
rgba(255, 255, 255, 0.10)

Border:
rgba(255, 255, 255, 0.20)

Backdrop Blur:
20px
```

---

# 12. Typography

Font utama:

> **Inter**

Penggunaan typography:

| Elemen     | Ukuran | Weight    |
| ---------- | -----: | --------- |
| Heading 1  |   32px | Bold      |
| Heading 2  |   24px | Bold      |
| Heading 3  |   18px | Semi Bold |
| Body       |   16px | Regular   |
| Small Text |   14px | Regular   |
| Caption    |   12px | Regular   |

Penggunaan typography dibuat konsisten pada seluruh halaman untuk menjaga keterbacaan dan keseragaman desain.

---

# 13. Design Components

Design System pada Figma akan menggunakan beberapa komponen reusable.

## 13.1 Button

Jenis button:

```text
Button
├── Primary
├── Secondary
├── Danger
└── Ghost
```

Contoh:

> `+ Tambah Aset`

---

## 13.2 Input

Jenis input:

```text
Input
├── Default
├── Focus
├── Error
└── Disabled
```

Digunakan pada form dan search.

---

## 13.3 Card

Komponen card digunakan untuk:

* Statistik.
* Informasi aset.
* Ringkasan laporan.
* Informasi lainnya.

---

## 13.4 Status Badge

Status badge digunakan untuk membedakan kondisi aset.

```text
Baik              → Success
Dalam Perbaikan   → Warning
Rusak             → Danger
```

---

## 13.5 Sidebar

Sidebar merupakan komponen navigasi utama yang digunakan pada seluruh halaman admin.

Menu:

```text
Dashboard
Data Aset
Kategori
Lokasi
Laporan
Pengaturan
Logout
```

---

# 14. Rancangan Dashboard

Dashboard dirancang sebagai halaman utama admin.

Komponen yang digunakan:

```text
Dashboard
│
├── Header
│   ├── Search
│   ├── Notification
│   └── Profile
│
├── Page Title
│
├── Statistic Cards
│   ├── Total Aset
│   ├── Aset Baik
│   ├── Aset Rusak
│   └── Dalam Perbaikan
│
├── Chart
│   ├── Kondisi Aset
│   └── Kategori Aset
│
└── Recent Activity
```

Contoh informasi:

```text
Total Aset       : 245
Aset Baik        : 198
Aset Rusak       : 22
Dalam Perbaikan  : 25
```

---

# 15. Rancangan Halaman Data Aset

Halaman Data Aset menggunakan tabel sebagai komponen utama.

Struktur tabel:

| Kode    | Nama Aset       | Kategori   | Lokasi       | Kondisi | Status    | Aksi              |
| ------- | --------------- | ---------- | ------------ | ------- | --------- | ----------------- |
| AST-001 | Laptop Lenovo   | Elektronik | Lab Komputer | Baik    | Tersedia  | Detail/Edit/Hapus |
| AST-002 | Proyektor Epson | Elektronik | Ruang 10A    | Baik    | Tersedia  | Detail/Edit/Hapus |
| AST-003 | Printer Epson   | Elektronik | Tata Usaha   | Rusak   | Perbaikan | Detail/Edit/Hapus |

Di bagian atas tabel terdapat:

* Search.
* Filter kategori.
* Filter kondisi.
* Tombol Tambah Aset.

---

# 16. Rancangan Form Aset

Form digunakan untuk memasukkan informasi aset.

Field yang disediakan:

```text
Kode Aset
Nama Aset
Kategori
Lokasi
Tanggal Perolehan
Harga Perolehan
Kondisi
Status
Deskripsi
```

Button:

```text
[Batal]
[Simpan Aset]
```

Pada desain desktop, form menggunakan layout dua kolom.

Pada perangkat mobile, form berubah menjadi satu kolom agar lebih mudah digunakan.

---

# 17. Rancangan Halaman Laporan

Halaman Laporan dirancang untuk memberikan ringkasan informasi aset.

Komponen:

```text
Laporan Aset
│
├── Filter Periode
├── Filter Kategori
├── Filter Kondisi
│
├── Summary Cards
│
├── Grafik Kondisi
├── Grafik Kategori
│
└── Tabel Rekap Aset
```

Tersedia tombol:

```text
Cetak Laporan
```

---

# 18. Rancangan Responsive Design

Rancangan antarmuka dibuat untuk mendukung perangkat desktop dan mobile.

### Desktop

Ukuran frame:

> **1440 × 1024 px**

Layout:

```text
Sidebar + Header + Content
```

### Mobile

Ukuran frame:

> **390 × 844 px**

Layout:

```text
Header
   ↓
Content
   ↓
Card satu kolom
```

Sidebar pada perangkat mobile dirancang untuk dapat disembunyikan dan diakses melalui tombol menu.

---

# 19. Wireframe Menggunakan Stitch

Stitch digunakan untuk membuat rancangan awal dan eksplorasi layout antarmuka.

Halaman yang dirancang:

1. Dashboard.
2. Data Aset.
3. Tambah Aset.
4. Laporan.


---

# 20. High-Fidelity Design Menggunakan Figma

Setelah melakukan eksplorasi layout menggunakan Stitch, rancangan dikembangkan lebih lanjut menggunakan Figma.

Figma digunakan untuk:

* Menentukan color palette.
* Menentukan typography.
* Membuat reusable components.
* Membuat layout final.
* Membuat responsive design.
* Membuat prototype navigasi.

Halaman High-Fidelity:

1. Login.
2. Dashboard.
3. Data Aset.
4. Tambah Aset.
5. Kategori.
6. Lokasi & Ruangan.
7. Laporan Aset
8. Pengaturan 


---

# 21. Prototype Navigation Figma

Prototype dirancang untuk menggambarkan perpindahan antarhalaman.

Alur prototype:

```text
Login
  ↓
Dashboard
  ↓
Data Aset
  ↓
Tambah Aset
  ↓
Form Aset
  ↓
Data Aset
```

Navigasi lainnya:

```text
Dashboard
   ├── Data Aset
   ├── Kategori
   ├── Lokasi
   ├── Laporan
   └── Pengaturan
```

---

# 22. Link Project Design

### Stitch

> **Link Project Stitch:**
> https://stitch.withgoogle.com/projects/5890175978581391741?pli=1

### Figma

> **Link Project Figma:**
> https://www.figma.com/design/iTTvXrTQwyLLUazMopPcwC/AssetFlow?node-id=4-2517&t=2fkjq4SUcBqY0Dhf-0


---

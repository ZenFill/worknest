<div align="center">

# WorkNest

**Platform Booking Ruang Meeting & Coworking Space Modern**

[![Laravel 13](https://img.shields.io/badge/Laravel-13-0284C7?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-0369A1?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-0EA5E9?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite 8](https://img.shields.io/badge/Vite-8-F97316?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev)
[![Tests](https://img.shields.io/badge/Tests-21%20Lulus-16A34A?style=for-the-badge&logo=phpunit&logoColor=white)](#pengujian--kualitas-kode)
[![License: MIT](https://img.shields.io/badge/Lisensi-MIT-475569?style=for-the-badge)](https://opensource.org/licenses/MIT)

<p>
  <a href="README.md">English</a> &nbsp;&middot;&nbsp; <strong>Bahasa Indonesia</strong>
</p>

</div>

---

## Daftar Isi

- [Tentang WorkNest](#tentang-worknest)
- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Skema Database & Aturan Bisnis](#skema-database--aturan-bisnis)
- [Struktur Proyek](#struktur-proyek)
- [Prasyarat & Panduan Instalasi](#prasyarat--panduan-instalasi)
- [Akun Demo & Data Ruangan Awal](#akun-demo--data-ruangan-awal)
- [Ringkasan Route](#ringkasan-route)
- [Pengujian & Kualitas Kode](#pengujian--kualitas-kode)
- [Lisensi](#lisensi)

---

## Tentang WorkNest

**WorkNest** adalah aplikasi web reservasi ruang meeting dan coworking space full-stack yang dibangun dengan **Laravel 13**, **Tailwind CSS v4**, dan **MariaDB / MySQL**. Mengusung tampilan ramah bertema **Ocean Sky & Warm Coral** dengan tipografi **Google Sans** (self-hosted), WorkNest dirancang agar proses pencarian ruang, pengecekan slot jam, hingga pengelolaan jadwal oleh admin terasa cepat, jelas, dan nyaman.

Fokus utama pengembangan WorkNest:
- **Anti Bentrok Jadwal:** Transaksi database atomik dengan penguncian baris (`lockForUpdate()`) yang dipadukan dengan pengecekan slot real-time di sisi klien.
- **Tarif Transparan per Jam:** Perhitungan biaya otomatis di server berdasarkan durasi sesi (`07:00–22:00 WIB`).
- **Kontrol Akses Berbasis Peran:** Pemisahan hak akses ketat untuk Tamu (Guest), Member, dan Admin menggunakan Laravel Policy dan Middleware.
- **Animasi Halus & Ramah Aksesibilitas:** Transisi GSAP 3, smooth scrolling Lenis, transisi halaman *Curtain Iris* & *Curtain Clip-Wipe*, serta dukungan penuh `prefers-reduced-motion`.

---

## Fitur Utama

### Katalog Ruangan Publik
- **Bilah Pencarian & Filter Terpadu:** Cari berdasarkan nama ruang, lantai, atau deskripsi; filter berdasarkan kategori ruang, tanggal pemakaian, kapasitas minimal, serta urutkan menurut harga termurah, tertinggi, atau kapasitas terbesar.
- **Indikator Ketersediaan Harian:** Menampilkan jumlah sesi yang sudah terisi pada tanggal pilihan langsung di setiap kartu ruangan.
- **Kartu Ringkasan Kategori:** Akses cepat ke kategori (`Meeting Room`, `Private Office`, `Focus Pod`, `Event Space`) lengkap dengan jumlah ruang aktif dan tarif mulai per jam.

### Detail Ruangan & Pemesanan Interaktif
- **Grid Slot Jam (`07:00–21:00`):** Visualisasi jam kosong, terisi, dan jam terlewat hari ini secara langsung—dilengkapi default jam otomatis yang melewati waktu lampau serta pemilih tanggal cek jadwal untuk tamu.
- **Deteksi Bentrok Instan & Pengunci Submit:** Mengambil jadwal terbaru dari `GET /spaces/{room}/availability` setiap tanggal diubah, langsung memberi peringatan saat bentrok/jam lewat, dan menonaktifkan tombol kirim hingga slot aman dipilih.
- **Estimasi Biaya Otomatis:** Menghitung durasi dan total harga dalam Rupiah (`Rp`) secara langsung saat jam mulai/selesai diubah.

### Area Member (*Booking Saya*)
- **Ringkasan KPI & Jadwal Terdekat:** Menampilkan statistik booking menunggu, disetujui, dan selesai beserta kartu sorotan jadwal terdekat yang sudah dikonfirmasi.
- **E-Tiket Siap Cetak / PDF:** Modal tiket booking rapi berisi kode booking, info ruangan, jadwal, keperluan, dan catatan admin—siap dicetak atau disimpan sebagai PDF.
- **Kelola Mandiri:** Filter riwayat berdasarkan status, ubah jadwal untuk booking berstatus `Menunggu`, atau batalkan booking yang belum dimulai (otomatis terkunci jika waktu mulai sudah lewat).

### Admin Studio
- **Dashboard Ringkas:** Metrik utama secara real-time (total ruangan, antrean menunggu, booking hari ini, pendapatan terkonfirmasi), antrean persetujuan cepat, dan jadwal kronologis hari ini.
- **CRUD Ruangan Lengkap:** Tambah, ubah, dan kelola ruangan dengan unggah foto *drag-and-drop*, pratinjau format Rupiah langsung, serta pembersihan file foto secara atomik apabila penyimpanan database gagal.
- **Arsip & Pulihkan (Soft Delete):** Ruangan yang sudah memiliki riwayat booking akan diarsipkan secara aman agar data booking tidak hilang, lengkap dengan tab *Diarsipkan* dan tombol pulihkan 1 klik.
- **Moderasi Permintaan Booking:** Filter berdasarkan status, tanggal, atau kata kunci; setujui, selesaikan, batalkan, atau tolak booking disertai modal catatan khusus untuk member.

### Keamanan & Kenyamanan UI
- **Proteksi IDOR:** `BookingPolicy` memastikan member hanya bisa mengubah atau membatalkan booking miliknya sendiri yang belum dimulai.
- **Rate Limiting Autentikasi:** Endpoint `POST /login` dan `POST /register` dilindungi `throttle:6,1` (maksimal 6 percobaan per menit).
- **Validasi Tanggal Kalender Aman:** `Booking::parseSafeDate()` menyaring parameter tanggal tidak valid (misalnya `?date=2026-99-99`) agar aplikasi tidak pernah crash (HTTP 500).
- **Halaman Error Kustom & Lokalisasi Penuh:** Halaman error ramah bertema WorkNest (`403`, `404`, `429`, `500`), lokalisasi Bahasa Indonesia untuk validasi, tanggal, dan pagination (`lang/id/`), serta notifikasi toast melayang tanpa menggeser layout.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Framework Backend** | Laravel 13 (`laravel/framework ^13.17`) |
| **Bahasa Pemrograman** | PHP 8.3+ (teruji di PHP 8.4) |
| **Database** | MariaDB / MySQL (XAMPP) atau SQLite |
| **Template Engine** | Laravel Blade |
| **Styling** | Tailwind CSS v4 (`@tailwindcss/vite`) |
| **Tipografi** | **Google Sans** Variable Font (self-hosted via `laravel-vite-plugin/fonts`) |
| **Ikon** | Lucide Icons (`lucide`, tree-shaken) |
| **Animasi & Scroll** | GSAP 3 (`gsap`) + Lenis (`lenis`) |
| **Build Tool** | Vite 8 (`vite ^8.0`) |
| **Testing & Style** | PHPUnit 12 (`phpunit ^12.5`) & Laravel Pint (`laravel/pint`) |

---

## Skema Database & Aturan Bisnis

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    ROOMS ||--o{ BOOKINGS : dipesan_pada

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "member | admin"
        timestamp created_at
    }

    ROOMS {
        bigint id PK
        string name
        string slug UK
        string type "meeting_room | private_office | focus_pod | event_space"
        int capacity
        string floor_location
        json facilities
        int price_per_hour
        text description
        string photo_path
        string status "available | maintenance"
        timestamp deleted_at "nullable (soft delete)"
    }

    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint room_id FK
        date booking_date
        time start_time
        time end_time
        string purpose
        int total_price
        string status "pending | approved | rejected | cancelled | completed"
        text admin_note "nullable"
    }
```

### Aturan Penjadwalan Inti
- **Jam Operasional:** `07:00 – 22:00 WIB` dengan interval 30 menit; durasi pemesanan minimal **1 jam**.
- **Deteksi Bentrok Tepat:** Dua jadwal dianggap bentrok jika dan hanya jika:
  ```sql
  existing.start_time < new.end_time AND existing.end_time > new.start_time
  ```
  Sesi yang bersebelahan persis (contoh: `09:00–11:00` dan `11:00–13:00`) **diperbolehkan**.
- **Status Pengunci Slot:** Hanya status `pending` dan `approved` yang mengunci slot. Jika booking `rejected` atau `cancelled`, slot langsung terbuka kembali.
- **Proteksi Waktu Lampau:** Pemesanan hari yang sama tidak boleh dimulai pada jam yang sudah lewat, dan member tidak dapat mengubah atau membatalkan booking yang sesinya sudah dimulai.
- **Transisi Status Admin yang Valid:**
  - `pending` → `approved` atau `rejected`
  - `approved` → `completed` atau `cancelled`

---

## Struktur Proyek

```text
worknest/
├── app/
│   ├── Enums/                  # BookingStatus, RoomStatus, RoomType
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # DashboardController, RoomController, BookingController
│   │   │   ├── Auth/           # AuthController
│   │   │   ├── BookingController.php
│   │   │   └── SpaceController.php
│   │   ├── Middleware/         # EnsureUserIsAdmin
│   │   └── Requests/           # Admin (RoomRequest, Store/Update), Auth, Booking
│   ├── Models/                 # User, Room, Booking
│   ├── Policies/               # BookingPolicy
│   ├── Providers/              # AppServiceProvider (composer badge antrean admin)
│   └── Services/               # BookingService, RoomPhotoService
├── database/
│   ├── migrations/             # users (+role), rooms (soft deletes), bookings
│   └── seeders/                # DatabaseSeeder (3 akun, 6 ruangan, 4 sampel booking)
├── lang/                       # Terjemahan validasi & pagination Bahasa Indonesia (id/, id.json)
├── resources/
│   ├── css/app.css             # Tema Tailwind v4, tipografi Google Sans, kelas komponen
│   ├── js/
│   │   ├── app.js              # Entrypoint modular
│   │   └── modules/            # booking.js, curtains.js, icons.js, motion.js, ui.js
│   └── views/
│       ├── admin/              # dashboard, rooms (index/create/edit/_form), bookings
│       ├── auth/               # Halaman Login & Register split-screen terpadu
│       ├── bookings/           # Halaman Booking Saya & Ubah Jadwal
│       ├── components/         # page-curtains, toast
│       ├── errors/             # Halaman error kustom 403, 404, 429, 500
│       ├── layouts/            # app, auth
│       └── spaces/             # Katalog Ruangan (index) & Detail Ruangan (show)
├── routes/web.php              # Definisi route Publik, Auth, Member, dan Admin
└── tests/Feature/              # WorkNestBookingTest, AdminRoomCrudTest, AuthFlowTest, ExampleTest
```

---

## Prasyarat & Panduan Instalasi

### Prasyarat
- **PHP >= 8.3** (dengan ekstensi `pdo_mysql` atau `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- **Composer >= 2.6**
- **Node.js >= 20** & **npm**
- **MariaDB / MySQL** (misalnya lewat XAMPP) atau **SQLite**

> **Catatan Windows + XAMPP:** Apache bawaan XAMPP umumnya memakai PHP 8.2, sedangkan **Laravel 13 membutuhkan PHP 8.3+**. Nyalakan layanan **MySQL / MariaDB** di XAMPP Control Panel, lalu jalankan aplikasi melalui CLI PHP 8.3/8.4 menggunakan `php artisan serve`.

### Langkah Instalasi

1. **Masuk ke direktori proyek**
   ```bash
   cd worknest
   ```

2. **Instal dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur file konfigurasi `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Sesuaikan pengaturan database untuk **MySQL / MariaDB (XAMPP)**:
   ```env
   APP_NAME=WorkNest
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=worknest
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Buat database kosong bernama `worknest` di phpMyAdmin atau MariaDB terlebih dahulu. Jika ingin mencoba cepat tanpa MariaDB, biarkan `DB_CONNECTION=sqlite`.)*

4. **Tautkan storage publik, jalankan migrasi, dan isi data awal**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```

5. **Build aset frontend** (mengemas Tailwind CSS v4, ikon Lucide, GSAP, Lenis, dan font Google Sans)
   ```bash
   npm run build
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Buka **[http://127.0.0.1:8000](http://127.0.0.1:8000)** di browser.
   *(Untuk hot-reload saat mengedit tampilan, jalankan `npm run dev` di terminal terpisah.)*

---

## Akun Demo & Data Ruangan Awal

Perintah `php artisan migrate --seed` otomatis menyiapkan 3 akun siap pakai dan 6 ruang kerja unggulan:

### Akun Demo

| Peran | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Alya Pratama (Admin) | `admin@worknest.test` | `password` |
| **Member** | Raka Wijaya | `member@worknest.test` | `password` |
| **Member** | Nadia Kusuma | `nadia@worknest.test` | `password` |

### Daftar Ruangan Bawaan

| Nama Ruangan | Kategori | Kapasitas | Lantai / Lokasi | Tarif / Jam |
| :--- | :--- | :---: | :--- | ---: |
| **Skyline Boardroom** | Meeting Room | 12 orang | Lantai 3, Sayap Utara | Rp 250.000 |
| **Aurora Huddle Room** | Meeting Room | 6 orang | Lantai 2, Studio Timur | Rp 140.000 |
| **Cloud Studio Office** | Private Office | 8 orang | Lantai 4, Sky Deck | Rp 220.000 |
| **Breeze Duo Pod** | Focus Pod | 2 orang | Lantai 1, Atrium Taman | Rp 75.000 |
| **Solaris Solo Booth** | Focus Pod | 1 orang | Lantai 2, Zona Tenang | Rp 50.000 |
| **Horizon Event Lounge** | Event Space | 35 orang | Lantai 5, Paviliun Rooftop | Rp 450.000 |

---

## Ringkasan Route

| Akses | Metode | URI | Keterangan |
| :--- | :---: | :--- | :--- |
| **Publik** | `GET` | `/` | Katalog ruangan dengan pencarian, filter, pengurutan & kartu kategori |
| **Publik** | `GET` | `/spaces/{room}` | Detail ruangan, grid slot jam & formulir pemesanan |
| **Publik** | `GET` | `/spaces/{room}/availability` | Endpoint JSON jadwal terisi untuk tanggal tertentu |
| **Tamu** | `GET` / `POST` | `/login`, `/register` | Halaman masuk & daftar split-screen (`throttle:6,1` pada `POST`) |
| **Login** | `POST` | `/logout` | Keluar dari akun |
| **Member** | `GET` | `/my-bookings` | Daftar booking milik sendiri, filter status & E-Tiket siap cetak |
| **Member** | `POST` | `/bookings` | Buat booking baru dengan validasi bentrok & hitung tarif otomatis |
| **Member** | `GET` / `PUT` | `/my-bookings/{booking}/edit` | Ubah jadwal booking yang masih berstatus `Menunggu` |
| **Member** | `PATCH` | `/my-bookings/{booking}/cancel` | Batalkan booking `Menunggu`/`Disetujui` yang belum dimulai |
| **Admin** | `GET` | `/admin/dashboard` | Ringkasan KPI, antrean persetujuan & jadwal hari ini |
| **Admin** | `RESOURCE` | `/admin/rooms` | Tambah, lihat, filter, edit, arsipkan, atau hapus ruangan |
| **Admin** | `PATCH` | `/admin/rooms/{roomId}/restore` | Pulihkan ruangan yang diarsipkan ke daftar aktif |
| **Admin** | `GET` / `PATCH` / `DELETE` | `/admin/bookings` | Filter permintaan, setujui/tolak/selesaikan/batalkan, atau hapus data |

---

## Pengujian & Kualitas Kode

Aplikasi dilengkapi **21 automated feature test** (`132 assertions`) yang menguji pengurutan katalog & keamanan parameter tanggal, deteksi bentrok & slot bersebelahan, penolakan jam lampau & default jam pintar, halaman error kustom `403`/`404`, proteksi IDOR, rate limiting login, CRUD ruangan + pembersihan foto, arsip & pemulihan soft-delete, serta jadwal hari ini di dashboard admin.

Jalankan seluruh pengujian:
```bash
php artisan test
```

Periksa standar penulisan kode dengan Laravel Pint:
```bash
./vendor/bin/pint --test
```

Format otomatis file PHP:
```bash
./vendor/bin/pint
```

---

## Lisensi

Proyek ini dirilis sebagai perangkat lunak sumber terbuka di bawah [Lisensi MIT](https://opensource.org/licenses/MIT).

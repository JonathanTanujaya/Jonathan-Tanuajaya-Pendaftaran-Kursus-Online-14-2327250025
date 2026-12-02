# Kelasin: Case 14 Pendaftaran Kursus Online

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Jonathan Tanuajaya |
| NPM | 2327250025 |
| Case | 14: Pendaftaran Kursus Online |

## Deskripsi Aplikasi

Kelasin adalah aplikasi web pendaftaran kursus online dengan tiga tahapan verifikasi terstruktur untuk dua aktor: **Student** (calon peserta kursus) dan **Admin**. Sistem mengelola verifikasi akun peserta, pendaftaran kelas berbasis kuota, konfirmasi pembayaran dengan bukti transfer privat, serta pengumuman.

## Fitur Utama

**Student**
- [x] Pendaftaran akun dan melihat status pendaftaran (termasuk pengajuan ulang jika ditolak)
- [x] Login dan melihat daftar/detail kelas aktif serta pengumuman
- [x] Pendaftaran kelas dan pengajuan ulang jika ditolak (khusus akun disetujui)
- [x] Melihat status pendaftaran kelas dan pembayaran
- [x] Konfirmasi pembayaran dan unggah ulang bukti transfer jika ditolak

**Admin**
- [x] Login dan ringkasan dashboard
- [x] Verifikasi pendaftaran akun (terima/tolak dengan alasan)
- [x] Verifikasi pendaftaran kelas (terima/tolak dengan cek ulang kuota)
- [x] Verifikasi pembayaran (terima/tolak dan preview bukti transfer privat)
- [x] Kelola pengumuman (tambah, ubah, hapus beserta gambar)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3+ (`ext-bcmath`) |
| Laravel | 13.x (Blade, Session Auth) |
| Database | MySQL (5 tabel domain) |
| Framework CSS | Tailwind CSS v4 + Alpine.js |
| Library tambahan | SweetAlert2, Pest PHP |

## Struktur Database

Lima tabel domain utama:
- `users`: data Admin dan Student beserta status verifikasi akun (`pending`, `approved`, `rejected`)
- `courses`: katalog kelas aktif/nonaktif, harga, kuota, jadwal, thumbnail, dan URL video promosi
- `enrollments`: pendaftaran Student ke kelas (unik per pasangan `user_id` + `course_id`)
- `payments`: riwayat konfirmasi pembayaran dan path bukti transfer privat
- `announcements`: pengumuman dari Admin beserta lampiran gambar opsional

Detail skema dan ERD ada di [docs/DATABASE.md](docs/DATABASE.md).

## Instalasi

```bash
git clone https://github.com/JonathanTanujaya/Jonathan-Tanuajaya-Pendaftaran-Kursus-Online-14-2327250025
cd Jonathan-Tanuajaya-Pendaftaran-Kursus-Online-14-2327250025
composer install
npm install
cp .env.example .env
php artisan key:generate
# atur koneksi database MySQL di .env (DB_DATABASE=kelasin)
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@kelasin.test` | `password` |
| Student | `student@kelasin.test` | `password` |

## Dependensi

- **Composer**: `laravel/framework` (core MVC, Eloquent, auth, validasi), `laravel/tinker` (REPL), `pestphp/pest` & `pestphp/pest-plugin-laravel` (testing).
- **NPM**: `@tailwindcss/vite` & `tailwindcss` (styling), `alpinejs` (interaktivitas ringan), `sweetalert2` (alert konfirmasi dan notifikasi).

### Animasi landing page

- `gsap` + ScrollTrigger: judul muncul per kata dan cylinder carousel kelas.
- `motion`: animasi masuk komponen serta respons hover tombol.
- `lenis`: smooth scroll yang disinkronkan dengan ticker GSAP.

Modul `resources/js/landing-motion.js` dimuat secara dinamis hanya pada landing page. Carousel memiliki tombol sebelumnya/berikutnya, keyboard panah kiri/kanan, dan mode Lihat Semua Kelas. Pada prefers-reduced-motion, halaman menggunakan scroll native dan katalog grid tanpa animasi. Katalog juga tetap dapat dibaca jika JavaScript tidak aktif atau jumlah kelas kurang dari tiga. Gambar tetap berupa placeholder sesuai permintaan.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| Claude | Perancangan kebutuhan, arsitektur, dan dokumentasi | https://claude.ai/share/6586c01a-21bd-4929-8bc6-cbbde94a83bf |
| ChatGPT | Implementasi fitur, logika backend, dan debugging | https://chatgpt.com/share/6b0ef230-d1a8-83ec-b728-983da3804f22<br>https://chatgpt.com/s/cx_6b0ef29a16688191af24582455762ab4 |
| Gemini | Perbaikan tampilan UI/UX, styling Tailwind CSS, dan animasi | https://share.gemini.google/mIaZS8XMJxzi |


## Screenshot

### 1. Home

![Home](assets/p1.png)

### 2. Daftar Kelas

![Daftar Kelas](assets/p2.png)

### 3. Cara Pendaftaran

![Cara Pendaftaran](assets/p3.png)

### 4. Login

![Login](assets/p4.png)

### 5. Dashboard Student

![Dashboard Student](assets/p5.png)

### 6. Dashboard Admin

![Dashboard Admin](assets/p6.png)

### 7. Dashboard Admin

![Hasil perbaikan issue](assets/image.png)

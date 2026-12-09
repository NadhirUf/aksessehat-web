<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# AksesSehat Web

Website untuk membantu penyandang disabilitas berkomunikasi lebih baik dengan petugas rumah sakit, agar tidak terjadi miskomunikasi. Pasien tidak punya akun sendiri; yang login adalah pendamping dan petugas RS.

> Semua data di repo ini fiktif. Jangan memasukkan data pasien atau rumah sakit yang nyata.

## Kebutuhan

- Laravel Herd (PHP 8.5)
- DBngin (MySQL)
- Node.js dan npm
- Composer
- Git dan GitHub Desktop
- VS Code

## Cara menjalankan

1. Clone repo ke folder `~/Herd` (supaya otomatis muncul sebagai `aksessehat-web.test`).
2. Di DBngin, nyalakan server MySQL, lalu buat database kosong bernama `aksessehat`.
3. Di folder proyek, jalankan:

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

4. Buka http://aksessehat-web.test/login

Akun contoh (hanya untuk lokal, password `password`):

| Peran | Email |
|---|---|
| Admin | admin@aksessehat.test |
| Petugas RS | petugas@aksessehat.test |
| Pendamping | pendamping@aksessehat.test |
| Pasien | pasien@aksessehat.test |

## Aturan kerja tim

- Jangan commit langsung ke `main`. Buat branch: `fitur/nama-singkat` atau `latihan/namamu`.
- Satu branch untuk satu tugas, lalu buka Pull Request ke `main`. Lead meninjau sebelum digabung.
- Sebelum push, jalankan `php artisan test`. Kalau ada yang gagal, jangan push dulu.
- Jangan pernah commit file `.env`.
- Jangan force push.
- Email Git harus sama dengan email di akun GitHub.
- Jangan ubah file migrasi yang sudah ada. Untuk perubahan tabel, buat migrasi baru.

## Pembagian tugas

| Anggota | Bagian |
|---|---|
| Anggota 1 (Nadhir) | Fondasi, autentikasi, admin, API |
| Anggota 2 (Athi)   | Sisi petugas rumah sakit |
| Anggota 3 (Yoda)   | Sisi pendamping/pasien dan rumah sakit terdekat |

## Tabel utama

`hospitals`, `hospital_facilities`, `patients`, `caregiver_links`, `communication_profiles`, `visits`, `service_requests`, `phrase_templates`, `messages`.

## Panduan anggota baru

### 1. Akses GitHub

1. Terima undangan collaborator (cek email atau github.com/notifications).
2. Pastikan kamu bisa membuka repo ini dan tombol **Code** muncul.

### 2. Atur identitas Git

Email Git harus sama dengan email di akun GitHub-mu, supaya commit tercatat atas namamu.

```bash
git config --global user.name "Nama Kamu"
git config --global user.email "email-github-kamu@contoh.com"
```

### 3. Pasang dan jalankan proyek

Ikuti bagian **Cara menjalankan** di atas. Kalau berhasil, http://aksessehat-web.test/login terbuka dan akun contoh bisa masuk.

> DBngin hanya untuk macOS. Pengguna Windows memakai MySQL lain (misalnya Laragon) dan folder proyeknya berbeda. Tanyakan ke lead.

### 4. Latihan Git (wajib sebelum mengerjakan fitur)

1. Pastikan di `main` dan terbaru: `git checkout main` lalu `git pull`.
2. Buat branch: `git checkout -b latihan/namamu`
3. Ubah satu hal kecil di README (misalnya tulis namamu di tabel Pembagian tugas).
4. Commit dan push:

```bash
git add .
git commit -m "Latihan: tambah nama di README"
git push -u origin latihan/namamu
```

5. Di GitHub, buka **Pull Request** dari branch-mu ke `main`. Lead yang akan menggabungkan.
6. Setelah digabung, kembali ke `main` dan tarik perubahan: `git checkout main` lalu `git pull`.

### 5. Mengerjakan tugas

1. Tunggu lead memberi tahu bahwa fondasi sudah digabung ke `main`, lalu `git pull`.
2. Buat branch dari `main` yang terbaru: `fitur/nama-singkat`.
3. Kerjakan satu tugas per branch, dengan commit kecil dan pesan yang jelas.
4. Jalankan `php artisan test` sebelum push. Kalau ada yang gagal, perbaiki dulu.
5. Buka Pull Request ke `main` dan tunggu ditinjau.

### Kalau bingung

- Error saat `git push` atau `git pull`: jangan paksa. Kirim pesan error lengkapnya ke lead.
- Jangan pernah memakai `git push --force`.

## Panduan Tim

Pemasangan, alur Git, dan pembagian tugas ada di [PANDUAN-TIM.md](PANDUAN-TIM.md).

# Panduan Tim: Sisi Petugas dan Pendamping

Repo kerja: https://github.com/NadhirUf/aksessehat-web
Referensi: https://github.com/NadhirUf/aksessehat-ui (hanya untuk dilihat alur dan tampilannya; tulis kodenya sendiri di repo kerja, jangan push ke sana)

> Semua data fiktif. Jangan memasukkan data pasien atau rumah sakit nyata.

## 1. Siapa mengerjakan apa

| Anggota | Bagian | Awalan branch |
|---|---|---|
| Nadhir (lead) | Fondasi, autentikasi, admin, API, review PR | `fitur/` |
| Athi | Petugas rumah sakit | `fitur/petugas-` |
| Yoda | Pendamping dan rumah sakit terdekat | `fitur/pendamping-` |

## 2. Yang sudah ada di repo kerja

- Login dan register (Laravel Breeze, Blade)
- Kolom `role` dan middleware `role` (contoh: `role:petugas`)
- Tabel dan model: hospitals, hospital_facilities, patients, caregiver_links, communication_profiles, visits, service_requests, phrase_templates, messages
- Data contoh lewat seeder

Halaman petugas dan pendamping **belum ada**.

## 3. Pasang pertama kali

1. Terima undangan collaborator.
2. Atur identitas Git (email sama dengan akun GitHub):

```bash
git config --global user.name "Nama Kamu"
git config --global user.email "email-github-kamu@contoh.com"
```

3. Clone ke folder Herd:

```bash
cd ~/Herd
git clone https://github.com/NadhirUf/aksessehat-web.git
cd aksessehat-web
```

4. Nyalakan MySQL di DBngin, buat database kosong `aksessehat`.
5. Jalankan satu per satu:

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan test
```

6. Buka http://aksessehat-web.test/login. Password semua akun contoh: `password`.
   - `petugas@aksessehat.test`
   - `pendamping@aksessehat.test`

Pengguna Windows: pakai Herd for Windows atau Laragon. Tanyakan ke lead.

## 4. Alur kerja harian

```bash
git checkout main
git pull
git checkout -b fitur/petugas-daftar-kunjungan
```

(Yoda memakai nama `fitur/pendamping-...`.)

Setelah mengedit:

```bash
php artisan test
git status
git add .
git commit -m "Tambah daftar kunjungan petugas"
git push -u origin fitur/petugas-daftar-kunjungan
```

Lalu di GitHub: **Compare & pull request**, tujuan `main`, minta review Nadhir. Isi PR: apa yang dibuat, cara mencobanya, screenshot.

Kalau `main` berubah saat kamu masih mengerjakan:

```bash
git checkout main
git pull
git checkout fitur/petugas-daftar-kunjungan
git merge main
```

Kalau muncul *conflict*, jangan menebak. Kirim pesan lengkapnya ke lead.

## 5. Agar tidak bentrok

| Milik Athi | Milik Yoda |
|---|---|
| `app/Http/Controllers/Petugas/` | `app/Http/Controllers/Pendamping/` |
| `resources/views/petugas/` | `resources/views/pendamping/` |
| `routes/petugas.php` | `routes/pendamping.php` |
| `tests/Feature/Petugas...Test.php` | `tests/Feature/Pendamping...Test.php` |

File bersama (`routes/web.php`, `app/Models/`, `resources/views/layouts/`, `components/`, `database/`) hanya diubah setelah memberi tahu lead.

## 6. Tugas Athi (petugas)

Satu nomor = satu branch = satu PR. Kerjakan berurutan.

| No | Tugas | Selesai jika |
|---|---|---|
| P1 | Dashboard petugas | Hanya role petugas yang bisa membuka; role lain mendapat 403 |
| P2 | Daftar kunjungan | Hanya kunjungan di RS petugas itu; petugas tanpa RS melihat halaman kosong, bukan error |
| P3 | Detail kunjungan | Tampil data pasien, profil komunikasi, permintaan layanan; kunjungan RS lain mendapat 403 |
| P4 | Status permintaan layanan | Status maju berurutan, tidak bisa melompat atau mundur (nama status disepakati dengan lead) |
| P5 | Tandai kunjungan selesai | `terjadwal` bisa jadi `selesai`; yang dibatalkan tidak bisa |
| P6 | Pesan | Kirim teks dan frasa cepat; pengirim diambil dari akun login, bukan dari form |

## 7. Tugas Yoda (pendamping)

| No | Tugas | Selesai jika |
|---|---|---|
| D1 | Dashboard pendamping | Role lain mendapat 403 |
| D2 | Data pasien dan profil komunikasi | Bisa tambah, lihat, ubah, hapus pasien sendiri; pasien pendamping lain tidak bisa diakses |
| D3 | Kunjungan | Bisa buat, lihat, ubah, batalkan; jadwal di masa lalu ditolak |
| D4 | Permintaan layanan | Bisa minta dan batalkan; status tidak bisa diatur lewat form |
| D5 | Pesan | Sama seperti P6; kunjungan selesai atau dibatalkan tidak bisa dikirimi pesan |
| D6 | Rumah sakit terdekat | Setelah D1 sampai D5; cara menghitungnya dibahas dengan lead |

P6 dan D5 saling berhubungan. Sepakati tampilan percakapan sebelum mulai.

## 8. Aturan kode

- Pakai middleware `auth` dan `role:...` pada semua rute.
- Cek kepemilikan data di server (Policy atau Gate), bukan hanya menyembunyikan tombol.
- Validasi input, pesan error berbahasa Indonesia.
- Jangan menambah `role` atau `hospital_id` ke `$fillable` User.
- Jangan ubah migrasi lama. Butuh kolom baru? Bicarakan, lalu buat migrasi baru.
- Setiap fitur punya tes, termasuk tes akses ditolak.

## 9. Aksesibilitas

- Huruf isi minimal 18px, tombol minimal tinggi 48px.
- Informasi tidak boleh hanya dibedakan lewat warna.
- Setiap input punya label.
- Informasi penting tidak boleh hanya lewat suara.
- Coba di lebar 360px dan coba pakai keyboard saja.

## 10. Dilarang

- Commit langsung ke `main`
- `git push --force`
- Commit file `.env`
- Push ke repo referensi

## 11. Checklist sebelum minta review

- [ ] `php artisan test` lulus
- [ ] Sudah dicoba di browser dengan akun peran yang sesuai
- [ ] Sudah dicoba dengan akun peran lain (harus ditolak)
- [ ] Tidak ada file di luar tugas yang ikut berubah (`git status`)
- [ ] PR berisi penjelasan dan screenshot

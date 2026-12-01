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

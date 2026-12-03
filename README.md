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

## Panduan Tim

Pemasangan, alur Git, dan pembagian tugas ada di [PANDUAN-TIM.md](PANDUAN-TIM.md).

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

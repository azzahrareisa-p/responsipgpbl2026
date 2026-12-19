# Jejak Cagar Budaya Yogyakarta

Aplikasi web geospasial (responsif, dapat dibuka dari perangkat bergerak) untuk menjelajahi cagar budaya dan situs bersejarah di Kota Yogyakarta lewat peta interaktif, garis waktu, rute tematik, dan paspor stempel.

> Dibuat oleh: **Azzahra Reisa Putri** (NIM 24/540468/SV/24849) - Responsi Praktikum PGPBL 2026, Universitas Gadjah Mada

## Deskripsi Produk

Jejak Cagar Budaya mengumpulkan 12 situs bersejarah Kota Yogyakarta dalam satu peta, mulai dari Tugu, Keraton, Taman Sari, sampai Kawasan Kotagede. Pengguna dapat:

- melihat marker situs pada peta dan menyaringnya berdasarkan kategori (bangunan, situs, struktur, kawasan),
- menggeser **time slider** untuk melihat situs yang sudah berdiri sampai tahun tertentu,
- membuka halaman detail berisi sejarah singkat, status, alamat, jam buka, tiket, dan petunjuk arah,
- mengikuti **rute tematik** berurutan yang digambar pada peta,
- melakukan **check-in** dengan GPS (radius 100 m dari lokasi) untuk mengoleksi stempel pada halaman Paspor,
- melihat progres, gelar, dan komentar dari maskot **Kucing Blangkon**, lalu mengunduh **piagam digital** setelah seluruh stempel terkumpul.

## Komponen Pembangun

| Komponen | Fungsi |
|---|---|
| Laravel 13 (PHP 8.4) | Backend, routing, Eloquent ORM, Blade template |
| SQLite | Basis data (tabel `situs`, `rute`, `rute_situs`) |
| Leaflet.js 1.9 | Peta interaktif di sisi klien |
| OpenStreetMap | Peta dasar (tile) |
| JavaScript (Geolocation API, localStorage, Canvas) | Lokasi pengguna, check-in, penyimpanan stempel, dan pembuatan piagam |
| SVG | Gambar maskot Kucing Blangkon |
| HTML + CSS | Antarmuka bertema krem dan coklat |

## Sumber Data

- **Koordinat lokasi:** OpenStreetMap dan Google Maps (pengecekan manual).
- **Sejarah dan tahun bangunan:** Wikipedia, laman resmi Keraton Yogyakarta, Kementerian Sekretariat Negara (Istana Kepresidenan Yogyakarta), Dinas Pariwisata DIY, dan literatur akademik.
- **Jam buka dan tiket:** laman resmi pengelola dan portal berita (detik, Telkomsel, IDN Times, Times Indonesia, JawaPos), diperiksa Desember 2026. Informasi ini dapat berubah sewaktu-waktu.
- **Peta dasar:** kontributor OpenStreetMap.

### Sumber Foto

ISI: tulis sumber foto yang kamu pakai, misalnya "Foto Taman Sari: nama fotografer, Wikimedia Commons, lisensi CC BY-SA 4.0" atau "Foto dokumentasi pribadi".

## Tangkapan Layar

| Peta dan time slider | Detail situs |
|---|---|
| ![Peta](docs/screenshots/peta.png) | ![Detail](docs/screenshots/detail.png) |

| Rute tematik | Paspor stempel |
|---|---|
| ![Rute](docs/screenshots/rute.png) | ![Paspor](docs/screenshots/paspor.png) |

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru dan Composer.

```bash
git clone https://github.com/azzahrareisa-p/responsipgpbl2026.git
cd responsipgpbl2026
composer install
copy .env.example .env      # Windows (Linux/Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Fitur check-in butuh izin lokasi dan hanya berjalan di `localhost` atau HTTPS.

## Struktur Utama

```
app/Models/            Situs.php, Rute.php
app/Http/Controllers/  PetaController.php, RuteController.php
database/migrations/   tabel situs, rute, rute_situs
database/seeders/      data situs dan rute
resources/views/       peta, detail situs, rute, paspor
public/css/style.css   tema tampilan
public/img/            foto situs
```

## Catatan Riwayat Commit

Akun GitHub saya sebelumnya tidak dapat diakses (tidak bisa login). Saya sudah menghubungi tim GitHub, tetapi belum mendapat tanggapan hingga mendekati tenggat, sehingga saya membuat akun dan repositori baru ini.

Produk sudah dikerjakan secara lokal sebelum repositori ini dibuat. Karena itu, riwayat commit awal dibuat setelah produk selesai dan dibagi per fitur mengikuti urutan pengerjaannya. Tanggal commit menunjukkan waktu commit dibuat, bukan waktu pengerjaan.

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

Foto situs dikumpulkan dari internet untuk keperluan akademik (praktikum). Hak cipta foto tetap milik pemilik atau penerbit masing-masing. Sumber per situs:

| Situs | Sumber foto |
|---|---|
| Tugu Yogyakarta | [Wikipedia: Tugu Yogyakarta](https://en.wikipedia.org/wiki/Tugu_Yogyakarta) |
| Stasiun Yogyakarta (Tugu) | [Telkomsel Jelajah: Mengenal 6 Stasiun Yogyakarta yang Bersejarah](https://www.telkomsel.com/en/jelajah/jelajah-nusantara/jelajah-jogja/mengenal-6-stasiun-yogyakarta-yang-bersejarah) |
| Pasar Beringharjo | [Orami Magazine: Pasar Beringharjo Yogyakarta](https://www.orami.co.id/magazine/pasar-beringharjo-yogyakarta) |
| Gedung Agung | Kebudayaan Kemdikbud (kebudayaan.kemdikbud.go.id): Gedung Agung, Istana Kepresidenan Yogyakarta |
| Benteng Vredeburg | [Telkomsel Jelajah: Museum Benteng Vredeburg](https://www.telkomsel.com/en/jelajah/jelajah-nusantara/jelajah-jogja/museum-benteng-vredeburg-wisata-sejarah-keren-di-jogja) |
| Museum Sonobudoyo | [Museum Sonobudoyo: Sekilas dan Sejarah](https://sonobudoyo.jogjaprov.go.id/id/museum/sekilas-dan-sejarah) |
| Keraton Yogyakarta | [Kebudayaan Kota Yogyakarta: Kawasan Kraton](https://kebudayaan.jogjakota.go.id/page/index/kawasan-kraton) |
| Masjid Gedhe Kauman | [Atourin: Masjid Gedhe Kauman](https://atourin.com/destination/yogyakarta/masjid-gedhe-kauman) |
| Taman Sari | [Wikipedia: Taman Sari Yogyakarta](https://id.wikipedia.org/wiki/Taman_Sari_Yogyakarta) |
| Panggung Krapyak | [Ambarrukmo: Panggung Krapyak Jogja](https://ambarrukmo.com/panggung-krapyak-jogja/) |
| Puro Pakualaman | [Kebudayaan Kota Yogyakarta: Puro Pakualaman](https://kebudayaan.jogjakota.go.id/detail/index/858) |
| Kawasan Kotagede | [Wikipedia: Keraton Kotagede](https://id.wikipedia.org/wiki/Keraton_Kotagede) |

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

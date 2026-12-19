<?php

namespace Database\Seeders;

use App\Models\Rute;
use App\Models\Situs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Info jam buka & tiket dicek dari berbagai sumber per Desember 2026 dan bisa berubah.
        // Koordinat tetap perkiraan: cocokkan marker dengan lokasi asli di OpenStreetMap.
        $data = [
            [
                'nama' => 'Tugu Yogyakarta', 'kategori' => 'struktur', 'tahun' => 1755, 'gaya' => 'Jawa-Eropa',
                'status' => 'Bagian Sumbu Filosofi (Warisan Dunia UNESCO 2023)',
                'alamat' => 'Perempatan Jl. Jenderal Sudirman - Jl. Margo Utomo - Jl. Diponegoro, Gowongan, Jetis',
                'lat' => -7.7828, 'lng' => 110.3670,
                'deskripsi' => 'Monumen ikonik di ujung utara Malioboro yang menjadi penanda utara Sumbu Filosofi Yogyakarta.',
                'cerita' => 'Tugu aslinya bernama Golong Gilig dan roboh akibat gempa 1867. Bentuk yang sekarang dibangun ulang pada 1889.',
                'jam_buka' => 'Ruang publik di perempatan jalan, bisa dilihat kapan saja',
                'tiket' => 'Gratis',
                'foto' => 'tugu.jpg',
            ],
            [
                'nama' => 'Stasiun Yogyakarta (Tugu)', 'kategori' => 'bangunan', 'tahun' => 1887, 'gaya' => 'Indische',
                'status' => 'Bangunan cagar budaya (peringkat penetapan belum diverifikasi)',
                'alamat' => 'Jl. Pangeran Mangkubumi No.1, Sosromenduran, Gedong Tengen',
                'lat' => -7.7893, 'lng' => 110.3634,
                'deskripsi' => 'Stasiun kereta api utama Yogyakarta yang dibuka pada masa kolonial dan masih aktif sampai sekarang.',
                'cerita' => 'Stasiun ini dibangun oleh perusahaan kereta api Hindia Belanda untuk jalur Yogyakarta - Semarang.',
                'jam_buka' => 'Beroperasi setiap hari mengikuti jadwal kereta',
                'tiket' => 'Tidak ada tiket kunjungan. Masuk peron untuk penumpang bertiket kereta',
                'foto' => 'stasiuntugu.jpg',
            ],
            [
                'nama' => 'Pasar Beringharjo', 'kategori' => 'bangunan', 'tahun' => 1758, 'gaya' => 'Jawa-Kolonial',
                'status' => 'Pasar bersejarah di kawasan Malioboro',
                'alamat' => 'Jl. Margo Mulyo No.16, Ngupasan, Gondomanan',
                'lat' => -7.7988, 'lng' => 110.3657,
                'deskripsi' => 'Pasar tradisional tertua di Yogyakarta, terkenal dengan batik dan jajanan.',
                'cerita' => 'Nama Beringharjo berkaitan dengan hutan beringin yang dulu tumbuh di lokasi ini. Bangunan permanen yang sekarang dibangun pada 1920-an.',
                'jam_buka' => 'Setiap hari, umumnya 08.30 - 21.00 WIB (jam tiap kios bisa berbeda)',
                'tiket' => 'Gratis (pasar umum)',
                'foto' => 'pasarberingharjo.jpg',
            ],
            [
                'nama' => 'Gedung Agung', 'kategori' => 'bangunan', 'tahun' => 1824, 'gaya' => 'Indische',
                'status' => 'Istana Kepresidenan RI; bangunan bersejarah',
                'alamat' => 'Jl. Ahmad Yani No.1, Ngupasan, Gondomanan',
                'lat' => -7.8008, 'lng' => 110.3655,
                'deskripsi' => 'Istana Kepresidenan Yogyakarta, bangunan bergaya kolonial di ujung Malioboro.',
                'cerita' => 'Saat ibu kota Republik Indonesia pindah ke Yogyakarta (1946-1949), gedung ini jadi istana presiden.',
                'jam_buka' => 'Kunjungan umum langsung: Senin - Kamis, 09.00 - 12.00 dan 13.00 - 14.00 WIB (bawa KTP/SIM). Bisa daftar lewat telepon 0274-512005 atau situs isturayogya.istanapresiden.go.id',
                'tiket' => 'Gratis',
                'foto' => 'gedungagung.jpg',
            ],
            [
                'nama' => 'Benteng Vredeburg', 'kategori' => 'bangunan', 'tahun' => 1765, 'gaya' => 'Benteng kolonial',
                'status' => 'Benteng bersejarah; kini Museum Benteng Vredeburg',
                'alamat' => 'Jl. Margo Mulyo No.6, Ngupasan, Gondomanan',
                'lat' => -7.8003, 'lng' => 110.3663,
                'deskripsi' => 'Benteng peninggalan Belanda yang kini menjadi museum sejarah perjuangan.',
                'cerita' => 'Tahun pasti perlu dicek ulang: bangunan awal berdiri sekitar 1760-an lalu diperkuat bertahap sampai akhir abad ke-18. Sejak 1992 menjadi museum khusus perjuangan nasional.',
                'jam_buka' => 'Selasa - Kamis 08.00 - 20.00; Jumat - Minggu 08.00 - 21.00 WIB; Senin libur (kecuali hari libur nasional)',
                'tiket' => 'Selasa - Kamis dewasa Rp15.000; Jumat - Minggu Rp20.000 (sebelum 16.00) atau Rp25.000 (setelah 16.00). Harga anak dan WNA berbeda, bisa berubah',
                'foto' => 'bentengvredeburg.jpg',
            ],
            [
                'nama' => 'Museum Sonobudoyo', 'kategori' => 'bangunan', 'tahun' => 1935, 'gaya' => 'Arsitektur Jawa',
                'status' => 'Museum milik Pemda DIY (Unit I) berarsitektur Jawa',
                'alamat' => 'Jl. Pangurakan No.6, Ngupasan, Gondomanan',
                'lat' => -7.8014, 'lng' => 110.3640,
                'deskripsi' => 'Museum budaya Jawa dengan koleksi wayang, keris, dan topeng.',
                'cerita' => 'Bangunannya dirancang dengan gaya arsitektur Jawa dan berada di sisi Alun-alun Utara. Di sini rutin digelar pagelaran wayang.',
                'jam_buka' => 'Unit I: Selasa - Minggu 08.00 - 21.00 WIB (tiket dijual sampai 20.00); Senin tutup',
                'tiket' => 'Dewasa Rp10.000; anak Rp5.000; WNA Rp20.000. Pagelaran wayang tiket terpisah (domestik Rp20.000)',
                'foto' => 'museumsonobudoyo.jpg',
            ],
            [
                'nama' => 'Keraton Yogyakarta', 'kategori' => 'kawasan', 'tahun' => 1756, 'gaya' => 'Jawa',
                'status' => 'Kawasan Cagar Budaya Kraton; bagian Sumbu Filosofi (Warisan Dunia UNESCO 2023)',
                'alamat' => 'Jl. Rotowijayan Blok No.1, Panembahan, Kraton',
                'lat' => -7.8053, 'lng' => 110.3642,
                'deskripsi' => 'Istana Kesultanan Yogyakarta yang sampai kini masih menjadi tempat tinggal Sultan dan pusat budaya Jawa.',
                'cerita' => 'Dibangun oleh Sultan Hamengkubuwono I setelah Perjanjian Giyanti 1755 dan menjadi titik pusat Sumbu Filosofi.',
                'jam_buka' => 'Selasa - Minggu sekitar 08.30 - 14.00 WIB (Senin tutup untuk perawatan; Jumat biasanya lebih singkat; berubah saat upacara adat)',
                'tiket' => 'Domestik dewasa Rp15.000, anak Rp10.000; WNA dewasa Rp25.000, anak Rp20.000; izin kamera profesional dikenakan biaya tambahan',
                'foto' => 'keraton.jpg',
            ],
            [
                'nama' => 'Masjid Gedhe Kauman', 'kategori' => 'bangunan', 'tahun' => 1773, 'gaya' => 'Jawa',
                'status' => 'Cagar budaya tingkat provinsi (DIY)',
                'alamat' => 'Jl. Masjid Gedhe, Ngupasan, Gondomanan (sisi barat Alun-alun Utara)',
                'lat' => -7.8051, 'lng' => 110.3627,
                'deskripsi' => 'Masjid Kesultanan di sebelah barat Alun-alun Utara, dikelilingi kampung Kauman.',
                'cerita' => 'Dibangun pada masa Sultan Hamengkubuwono I dan selesai pada 29 Mei 1773, sebagai masjid resmi keraton.',
                'jam_buka' => 'Terbuka sebagai tempat ibadah; wisatawan sebaiknya menyesuaikan waktu salat dan berpakaian sopan',
                'tiket' => 'Gratis',
                'foto' => 'masjidkauman.jpg',
            ],
            [
                'nama' => 'Taman Sari', 'kategori' => 'situs', 'tahun' => 1758, 'gaya' => 'Jawa-Eropa',
                'status' => 'Bagian Kawasan Cagar Budaya Kraton',
                'alamat' => 'Patehan, Kraton, Kota Yogyakarta 55133',
                'lat' => -7.8100, 'lng' => 110.3594,
                'deskripsi' => 'Bekas taman istirahat dan benteng keluarga sultan dengan kolam pemandian dan lorong bawah tanah.',
                'cerita' => 'Di dalamnya ada Sumur Gumuling, masjid bawah tanah berbentuk melingkar dengan tangga yang saling bertemu di tengah.',
                'jam_buka' => 'Setiap hari 09.00 - 15.00 WIB',
                'tiket' => 'Domestik dewasa Rp15.000, anak Rp10.000; WNA dewasa Rp25.000, anak Rp20.000',
                'foto' => 'tamansari.jpg',
            ],
            [
                'nama' => 'Panggung Krapyak', 'kategori' => 'struktur', 'tahun' => 1760, 'gaya' => 'Jawa',
                'status' => 'Bagian Sumbu Filosofi (Warisan Dunia UNESCO 2023)',
                'alamat' => 'Kampung Krapyak, Panggungharjo, Sewon, Bantul (dekat Jl. D.I. Panjaitan)',
                'lat' => -7.8226, 'lng' => 110.3594,
                'deskripsi' => 'Bangunan panggung di selatan keraton yang dulu dipakai sebagai tempat berburu rusa.',
                'cerita' => 'Bangunan ini menandai ujung selatan Sumbu Filosofi, berhadapan dengan Tugu di ujung utara.',
                'jam_buka' => 'Bangunan terbuka di tengah kampung, umumnya dilihat dari luar (belum ada jam resmi)',
                'tiket' => 'Tidak ada loket resmi yang ditemukan',
                'foto' => 'krapyak.jpg',
            ],
            [
                'nama' => 'Puro Pakualaman', 'kategori' => 'kawasan', 'tahun' => 1813, 'gaya' => 'Jawa',
                'status' => 'Kawasan Cagar Budaya Puro Pakualaman',
                'alamat' => 'Jl. Sultan Agung, Purwokinanti, Pakualaman',
                'lat' => -7.8040, 'lng' => 110.3764,
                'deskripsi' => 'Istana Kadipaten Pakualaman, kerajaan kecil di dalam wilayah Yogyakarta.',
                'cerita' => 'Didirikan oleh Pangeran Notokusumo yang bergelar Paku Alam I pada 1813.',
                'jam_buka' => 'Museum Puro Pakualaman: Senin - Kamis 08.00 - 13.00; Jumat 08.00 - 11.00; Sabtu - Minggu 08.00 - 13.00 WIB (data dari situs pariwisata DIY, cek ulang sebelum datang)',
                'tiket' => 'Belum ditemukan sumber resmi, tanyakan di lokasi',
                'foto' => 'pakualaman.jpg',
            ],
            [
                'nama' => 'Kawasan Kotagede', 'kategori' => 'kawasan', 'tahun' => 1587, 'gaya' => 'Jawa',
                'status' => 'Kawasan Cagar Budaya Kotagede (salah satu dari 14 KCB DIY)',
                'alamat' => 'Kemantren Kotagede, Kota Yogyakarta (sebagian kawasan inti di Bantul)',
                'lat' => -7.8290, 'lng' => 110.3990,
                'deskripsi' => 'Bekas ibu kota Kerajaan Mataram Islam, terkenal dengan rumah tradisional Jawa dan kerajinan perak.',
                'cerita' => 'Tahun pasti perlu dicek lagi: Kotagede berdiri pada abad ke-16 di masa Panembahan Senopati. Di sini ada Masjid Gedhe Mataram dan makam pendiri Mataram.',
                'jam_buka' => 'Kawasan kampung terbuka. Kompleks makam raja dibuka terbatas dan biasanya ditutup selama Ramadan, tanyakan juru kunci',
                'tiket' => 'Kawasan gratis; masuk makam ada tata tertib dan busana khusus',
                'foto' => 'kotagede.jpg',
            ],
        ];

        $ids = [];
        foreach ($data as $d) {
            $s = Situs::create($d + ['slug' => Str::slug($d['nama'])]);
            $ids[$d['nama']] = $s->id;
        }

        $rute = [
            ['Sumbu Filosofi: Tugu ke Keraton', 180, 'Jalan dari Tugu menyusuri Malioboro sampai ke Keraton, mengikuti garis imajiner Yogyakarta.',
                ['Tugu Yogyakarta', 'Stasiun Yogyakarta (Tugu)', 'Pasar Beringharjo', 'Gedung Agung', 'Benteng Vredeburg', 'Museum Sonobudoyo', 'Keraton Yogyakarta']],
            ['Jejak Keraton, Kauman & Tamansari', 150, 'Kawasan dalam benteng keraton, dari masjid kesultanan sampai taman air.',
                ['Keraton Yogyakarta', 'Masjid Gedhe Kauman', 'Taman Sari', 'Panggung Krapyak']],
            ['Dua Kerajaan: Pakualaman & Kotagede', 120, 'Dari puro kecil di timur kota sampai bekas ibu kota Mataram Islam.',
                ['Puro Pakualaman', 'Kawasan Kotagede']],
        ];

        foreach ($rute as $r) {
            $model = Rute::create([
                'nama' => $r[0], 'slug' => Str::slug($r[0]), 'durasi_menit' => $r[1], 'deskripsi' => $r[2],
            ]);
            foreach ($r[3] as $i => $nama) {
                $model->situs()->attach($ids[$nama], ['urutan' => $i + 1]);
            }
        }
    }
}

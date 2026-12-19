@extends('layouts.app')
@section('title', 'Peta Cagar Budaya')

@section('content')
<section class="hero">
    <h1>Peta Jejak Cagar Budaya</h1>
    <p>Geser garis waktu untuk melihat bangunan dan situs bersejarah
        <br>yang sudah berdiri pada tahun tertentu.</p>
</section>

<section class="panel kontrol">
    <div class="slider-wrap">
        <label for="tahun">Berdiri sampai tahun <strong id="tahunLabel">{{ $tahunMax }}</strong></label>
        <input type="range" id="tahun" min="{{ $tahunMin }}" max="{{ $tahunMax }}" value="{{ $tahunMax }}" step="1">
        <div class="skala"><span>{{ $tahunMin }}</span><span>{{ $tahunMax }}</span></div>
    </div>
    <div class="chips" id="chips">
        <button class="chip on" data-k="semua">Semua</button>
        <button class="chip" data-k="bangunan">Bangunan</button>
        <button class="chip" data-k="situs">Situs</button>
        <button class="chip" data-k="struktur">Struktur</button>
        <button class="chip" data-k="kawasan">Kawasan</button>
    </div>
    <button class="btn" id="btnLokasi">Lokasi saya</button>
</section>

<div id="map" class="map-besar"></div>
<p class="catatan" id="jumlah"></p>
@endsection

@push('scripts')
<script>
    const peta = buatPeta('map');
    const lapisan = L.layerGroup().addTo(peta);
    let semua = [], kategori = 'semua';

    function gambar() {
        lapisan.clearLayers();
        const maks = +document.getElementById('tahun').value;
        document.getElementById('tahunLabel').textContent = maks;
        const tampil = semua.filter(s => s.tahun <= maks && (kategori === 'semua' || s.kategori === kategori));
        tampil.forEach(s => {
            L.marker([s.lat, s.lng], {icon: ikon(s.kategori)}).addTo(lapisan)
                .bindPopup(`<strong>${s.nama}</strong><br><em>${s.kategori}, ${s.tahun}</em><br><a href="/situs/${s.slug}">Lihat detail &rarr;</a>`);
        });
        document.getElementById('jumlah').textContent = `${tampil.length} dari ${semua.length} situs ditampilkan.`;
    }

    fetch('{{ route('data.situs') }}').then(r => r.json()).then(d => {
        semua = d;
        if (d.length) peta.fitBounds(d.map(s => [s.lat, s.lng]), {padding: [40, 40]});
        gambar();
    });

    document.getElementById('tahun').addEventListener('input', gambar);
    document.querySelectorAll('#chips .chip').forEach(c => c.addEventListener('click', () => {
        document.querySelectorAll('#chips .chip').forEach(x => x.classList.remove('on'));
        c.classList.add('on'); kategori = c.dataset.k; gambar();
    }));

    let penandaSaya;
    document.getElementById('btnLokasi').addEventListener('click', () => {
        peta.locate({setView: true, maxZoom: 16});
    });
    peta.on('locationfound', e => {
        if (penandaSaya) peta.removeLayer(penandaSaya);
        penandaSaya = L.circleMarker(e.latlng, {radius: 8, color: '#3b2a1e', fillColor: '#d9b382', fillOpacity: 1}).addTo(peta)
            .bindPopup('Kamu di sini').openPopup();
    });
    peta.on('locationerror', () => alert('Lokasi tidak bisa diakses. Pastikan izin lokasi aktif.'));
</script>
@endpush

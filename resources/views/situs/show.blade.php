@extends('layouts.app')
@section('title', $situs->nama)

@section('content')
<article class="detail">
    @if(request('dari') === 'paspor')
        <a href="{{ route('paspor') }}" class="kembali">&larr; Kembali ke paspor</a>
    @else
        <a href="{{ route('peta') }}" class="kembali">&larr; Kembali ke peta</a>
    @endif
    <h1>{{ $situs->nama }}</h1>
    <p class="sub">{{ ucfirst($situs->kategori) }} &middot; {{ $situs->tahun }}@if($situs->gaya) &middot; Gaya {{ $situs->gaya }}@endif</p>

    <div class="grid2">
        <div>
            @if($situs->foto_url)
                <img class="foto" src="{{ $situs->foto_url }}" alt="{{ $situs->nama }}">
            @else
                <div class="foto kosong">Foto belum tersedia</div>
            @endif
            <p>{{ $situs->deskripsi }}</p>
            @if($situs->cerita)
                <blockquote><strong>Tahukah kamu?</strong><br>{{ $situs->cerita }}</blockquote>
            @endif
        </div>
        <aside class="kartu">
            <h3>Info singkat</h3>
            <dl>
                <dt>Status</dt><dd>{{ $situs->status ?? '-' }}</dd>
                <dt>Alamat</dt><dd>{{ $situs->alamat ?? '-' }}</dd>
                <dt>Jam buka</dt><dd>{{ $situs->jam_buka ?? '-' }}</dd>
                <dt>Tiket</dt><dd>{{ $situs->tiket ?? '-' }}</dd>
            </dl>
            <div id="mini" class="map-mini"></div>
            <a class="btn" target="_blank" href="https://www.google.com/maps/dir/?api=1&destination={{ $situs->lat }},{{ $situs->lng }}">Petunjuk arah</a>
            <button class="btn btn-isi" id="btnCheckin">Check-in stempel</button>
            <p class="catatan" id="pesan"></p>

            @if($situs->rute->count())
                <h3>Masuk dalam rute</h3>
                <ul>@foreach($situs->rute as $r)<li><a href="{{ route('rute.show', $r->slug) }}">{{ $r->nama }}</a></li>@endforeach</ul>
            @endif
        </aside>
    </div>
</article>
@endsection

@push('scripts')
<script>
    const S = {slug: @json($situs->slug), lat: {{ $situs->lat }}, lng: {{ $situs->lng }}};
    const m = buatPeta('mini', [S.lat, S.lng], 16);
    L.marker([S.lat, S.lng], {icon: ikon(@json($situs->kategori))}).addTo(m);

    const pesan = document.getElementById('pesan'), tombol = document.getElementById('btnCheckin');

    function cekTombol() {
        if (ambilStempel().includes(S.slug)) { tombol.textContent = 'Stempel sudah dikoleksi'; tombol.disabled = true; }
    }
    cekTombol();

    // Kalau semua stempel sudah terkumpul, arahkan ke Paspor untuk ucapan selamat
    function cekSelesai() {
        fetch('{{ route('data.situs') }}').then(r => r.json()).then(d => {
            const punya = ambilStempel();
            if (d.every(s => punya.includes(s.slug))) {
                localStorage.setItem('selamat_baru', '1');
                pesan.textContent = 'Semua stempel terkumpul! Membuka paspor...';
                setTimeout(() => location.href = '{{ route('paspor') }}', 1500);
            }
        });
    }

    tombol.addEventListener('click', () => {
        if (!navigator.geolocation) { pesan.textContent = 'Browser tidak mendukung GPS.'; return; }
        pesan.textContent = 'Mencari lokasimu...';
        navigator.geolocation.getCurrentPosition(p => {
            const j = Math.round(jarakMeter(p.coords.latitude, p.coords.longitude, S.lat, S.lng));
            if (j <= 100) {
                const arr = ambilStempel(); arr.push(S.slug);
                localStorage.setItem('stempel', JSON.stringify(arr));
                pesan.textContent = 'Berhasil! Stempel ditambahkan ke paspormu.';
                cekTombol();
                cekSelesai();
            } else {
                pesan.textContent = `Kamu masih ${j} m dari lokasi. Dekati sampai maksimal 100 m.`;
            }
        }, () => pesan.textContent = 'Izin lokasi ditolak atau gagal.', {enableHighAccuracy: true});
    });
</script>
@endpush

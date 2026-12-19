@extends('layouts.app')
@section('title', $rute->nama)

@section('content')
<section class="hero">
    <a href="{{ route('rute.index') }}" class="kembali">&larr; Semua rute</a>
    <h1>{{ $rute->nama }}</h1>
    <p>
        {{ $rute->deskripsi }}
        @if($rute->slug === 'dua-kerajaan-pakualaman-kotagede')
            <br>
        @endif
        Sekitar {{ $rute->durasi_menit }} menit.
    </p>
</section>

<div class="grid2 rute-grid">
    <div id="map" class="map-besar"></div>
    <ol class="daftar-rute">
        @foreach($rute->situs as $s)
            <li><a href="{{ route('situs.show', $s->slug) }}"><strong>{{ $s->nama }}</strong></a><br><small>{{ $s->tahun }} &middot; {{ ucfirst($s->kategori) }}</small></li>
        @endforeach
    </ol>
</div>
@endsection

@push('scripts')
@php
    $titik = $rute->situs->map(function ($s) {
        return [
            'nama' => $s->nama,
            'kat'  => $s->kategori,
            'lat'  => (float) $s->lat,
            'lng'  => (float) $s->lng,
        ];
    })->values();
@endphp
<script>
    const titik = @json($titik);
    const peta = buatPeta('map');
    titik.forEach((t, i) => L.marker([t.lat, t.lng], {icon: ikon(t.kat, i + 1)}).addTo(peta).bindPopup(`${i + 1}. ${t.nama}`));
    const garis = L.polyline(titik.map(t => [t.lat, t.lng]), {color: '#7b4b2a', weight: 3, dashArray: '6 8'}).addTo(peta);
    peta.fitBounds(garis.getBounds(), {padding: [40, 40]});
</script>
@endpush

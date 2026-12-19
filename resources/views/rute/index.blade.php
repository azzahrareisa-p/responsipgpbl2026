@extends('layouts.app')
@section('title', 'Rute Tematik')

@section('content')
<section class="hero">
    <h1>Rute Tematik</h1>
    <p>Pilih satu rute, lalu jelajahi situsnya secara berurutan.</p>
</section>
<div class="kartu-grid">
    @foreach($daftar as $r)
        <a class="kartu kartu-link" href="{{ route('rute.show', $r->slug) }}">
            <h3>{{ $r->nama }}</h3>
            <p>{{ $r->deskripsi }}</p>
            <small>{{ $r->situs_count }} pemberhentian &middot; sekitar {{ $r->durasi_menit }} menit</small>
        </a>
    @endforeach
</div>
@endsection

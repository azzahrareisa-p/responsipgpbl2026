<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jejak Cagar Budaya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar">
    <a href="{{ route('peta') }}" class="brand">Jejak<span>Cagar Budaya</span></a>
    <nav>
        <a href="{{ route('peta') }}" class="{{ request()->routeIs('peta') ? 'on' : '' }}">Peta</a>
        <a href="{{ route('rute.index') }}" class="{{ request()->routeIs('rute.*') ? 'on' : '' }}">Rute</a>
        <a href="{{ route('paspor') }}" class="{{ request()->routeIs('paspor') ? 'on' : '' }}">Paspor</a>
    </nav>
</header>

<main>@yield('content')</main>

<footer class="footbar">
    Sumber data: OpenStreetMap, Wikipedia/Wikidata, Direktori Cagar Budaya Kemdikbud. Peta &copy; kontributor OpenStreetMap.
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Ikon marker bulat, warna per kategori
    const WARNA = {bangunan:'#7b4b2a', situs:'#a06a3b', struktur:'#5b6b4a', kawasan:'#b08968'};
    function ikon(kategori, label = '') {
        return L.divIcon({
            className: '',
            html: `<div class="pin" style="background:${WARNA[kategori] || '#7b4b2a'}">${label}</div>`,
            iconSize: [26, 26], iconAnchor: [13, 13], popupAnchor: [0, -12]
        });
    }
    function buatPeta(id, pusat = [-7.8014, 110.3647], zoom = 13) {
        const m = L.map(id).setView(pusat, zoom);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap'
        }).addTo(m);
        return m;
    }
    function jarakMeter(a, b, c, d) { // haversine
        const R = 6371000, r = x => x * Math.PI / 180;
        const dLat = r(c - a), dLng = r(d - b);
        const h = Math.sin(dLat/2)**2 + Math.cos(r(a)) * Math.cos(r(c)) * Math.sin(dLng/2)**2;
        return 2 * R * Math.asin(Math.sqrt(h));
    }
    function ambilStempel() {
        try { return JSON.parse(localStorage.getItem('stempel') || '[]'); } catch (e) { return []; }
    }
</script>
@stack('scripts')
</body>
</html>

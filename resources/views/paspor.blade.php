@extends('layouts.app')
@section('title', 'Paspor Stempel')

@section('content')
<section class="hero">
    <h1>Paspor Stempel</h1>
    <p>Kunjungi situsnya langsung, lalu check-in dari halaman detail<br>untuk mengumpulkan stempel.</p>
</section>

<div class="paspor-atas">
    <div class="maskot-wrap">
        <div id="maskot"></div>
        <div class="gelembung" id="gelembung"></div>
    </div>
    <div class="progres">
        <div class="progres-info"><strong id="gelar"></strong><span id="angka"></span></div>
        <div class="bar"><div class="bar-isi" id="bar"></div></div>
        <button class="btn btn-isi" id="btnSelamat" hidden>Lihat ucapan selamat</button>
    </div>
</div>

<div class="stempel-grid" id="grid"></div>

<div class="modal" id="modal" hidden role="dialog" aria-modal="true" aria-labelledby="judulModal">
    <div class="modal-isi">
        <div id="maskotModal"></div>
        <h2 id="judulModal">Sugeng! Kamu tuntas!</h2>
        <p id="teksModal"></p>
        <input type="text" id="nama" maxlength="40" placeholder="Tulis namamu untuk piagam">
        <button class="btn" id="btnUnduh">Unduh piagam</button>
        <button class="btn btn-isi" id="btnTutup">Tutup</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const WARNA_KONFETI = ['#7b4b2a', '#d9b382', '#c9a227', '#f3e9d2', '#5b3a29'];

    // Kucing berblangkon, digambar dengan SVG
    function maskot(mood) {
        const senang = mood === 'senang';
        const mata = senang
            ? '<path d="M77 101 Q84 92 91 101" fill="none" stroke="#3b2a1e" stroke-width="3.5" stroke-linecap="round"/>' +
              '<path d="M109 101 Q116 92 123 101" fill="none" stroke="#3b2a1e" stroke-width="3.5" stroke-linecap="round"/>'
            : '<circle cx="84" cy="98" r="5" fill="#3b2a1e"/><circle cx="116" cy="98" r="5" fill="#3b2a1e"/>';
        const mulut = senang
            ? '<path d="M91 113 Q100 127 109 113 Z" fill="#7b3b2a" stroke="#3b2a1e" stroke-width="2.5" stroke-linejoin="round"/>'
            : '<path d="M100 111 Q95 118 90 114 M100 111 Q105 118 110 114" fill="none" stroke="#3b2a1e" stroke-width="2.5" stroke-linecap="round"/>';
        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="200" height="200" role="img" aria-label="Maskot kucing berblangkon">
            <path d="M146 165 Q190 160 180 112" fill="none" stroke="#3b2a1e" stroke-width="18" stroke-linecap="round"/>
            <path d="M146 165 Q190 160 180 112" fill="none" stroke="#d9b382" stroke-width="12" stroke-linecap="round"/>
            <ellipse cx="100" cy="150" rx="48" ry="40" fill="#d9b382" stroke="#3b2a1e" stroke-width="3"/>
            <ellipse cx="100" cy="158" rx="28" ry="26" fill="#f3e9d2"/>
            <ellipse cx="78" cy="187" rx="14" ry="8" fill="#d9b382" stroke="#3b2a1e" stroke-width="3"/>
            <ellipse cx="122" cy="187" rx="14" ry="8" fill="#d9b382" stroke="#3b2a1e" stroke-width="3"/>
            <polygon points="62,72 56,36 88,58" fill="#d9b382" stroke="#3b2a1e" stroke-width="3" stroke-linejoin="round"/>
            <polygon points="138,72 144,36 112,58" fill="#d9b382" stroke="#3b2a1e" stroke-width="3" stroke-linejoin="round"/>
            <polygon points="64,62 62,46 78,57" fill="#b08968"/>
            <polygon points="136,62 138,46 122,57" fill="#b08968"/>
            <ellipse cx="100" cy="97" rx="46" ry="40" fill="#d9b382" stroke="#3b2a1e" stroke-width="3"/>
            <path d="M62 74 C60 42 140 42 138 74 L138 82 C112 72 88 72 62 82 Z" fill="#5b3a29" stroke="#3b2a1e" stroke-width="3" stroke-linejoin="round"/>
            <circle cx="100" cy="45" r="7" fill="#5b3a29" stroke="#3b2a1e" stroke-width="3"/>
            <polygon points="84,66 89,61 94,66 89,71" fill="#c9a227"/>
            <polygon points="97,62 102,57 107,62 102,67" fill="#c9a227"/>
            <polygon points="110,66 115,61 120,66 115,71" fill="#c9a227"/>
            <circle cx="72" cy="108" r="7" fill="#e0a07a" opacity=".55"/>
            <circle cx="128" cy="108" r="7" fill="#e0a07a" opacity=".55"/>
            ${mata}
            <polygon points="96,106 104,106 100,111" fill="#b0654a"/>
            ${mulut}
            <path d="M70 112 L48 108 M70 117 L48 119 M130 112 L152 108 M130 117 L152 119" stroke="#3b2a1e" stroke-width="2" stroke-linecap="round"/>
        </svg>`;
    }

    function gelar(n, total) {
        if (total && n === total) return 'Juru Kunci Yogyakarta';
        if (total && n / total >= 0.5) return 'Penjelajah';
        if (n >= 1) return 'Pelancong';
        return 'Tamu Baru';
    }

    function konfeti() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        for (let i = 0; i < 70; i++) {
            const k = document.createElement('div');
            k.className = 'konfeti';
            k.style.left = Math.random() * 100 + 'vw';
            k.style.background = WARNA_KONFETI[i % WARNA_KONFETI.length];
            k.style.animationDuration = 2.5 + Math.random() * 2.5 + 's';
            k.style.animationDelay = Math.random() * 0.8 + 's';
            document.body.appendChild(k);
            setTimeout(() => k.remove(), 6500);
        }
    }

    let DATA = [];
    const modal = document.getElementById('modal');

    // Hanya true kalau SEMUA stempel sudah terkumpul
    function semuaTerkumpul() {
        const punya = ambilStempel();
        return DATA.length > 0 && DATA.every(s => punya.includes(s.slug));
    }

    function buka() {
        if (!semuaTerkumpul()) return;
        document.getElementById('maskotModal').innerHTML = maskot('senang');
        document.getElementById('teksModal').textContent =
            `Kamu sudah mengumpulkan seluruh ${DATA.length} stempel cagar budaya Yogyakarta dan menyandang gelar Juru Kunci.`;
        document.getElementById('nama').value = localStorage.getItem('nama_penjelajah') || '';
        modal.hidden = false;
        konfeti();
        document.getElementById('nama').focus();
    }
    function tutup() { modal.hidden = true; }

    async function unduhPiagam() {
        if (!semuaTerkumpul()) return;
        const nama = (document.getElementById('nama').value || 'Penjelajah').trim();
        localStorage.setItem('nama_penjelajah', nama);
        await Promise.all([
            document.fonts.load('700 76px "Playfair Display"'),
            document.fonts.load('400 30px "Lora"'),
            document.fonts.load('italic 400 30px "Lora"')
        ]);
        const c = document.createElement('canvas');
        c.width = 1400; c.height = 1000;
        const g = c.getContext('2d');
        g.fillStyle = '#f3e9d2'; g.fillRect(0, 0, 1400, 1000);
        g.strokeStyle = '#7b4b2a'; g.lineWidth = 10; g.strokeRect(40, 40, 1320, 920);
        g.lineWidth = 2.5; g.strokeRect(62, 62, 1276, 876);
        g.textAlign = 'center'; g.fillStyle = '#3b2a1e';

        g.font = '400 28px "Lora"'; g.fillStyle = '#7b4b2a';
        g.fillText('JEJAK CAGAR BUDAYA YOGYAKARTA', 700, 150);
        g.fillStyle = '#3b2a1e'; g.font = '700 84px "Playfair Display"';
        g.fillText('Piagam Penjelajah', 700, 260);
        g.font = 'italic 400 32px "Lora"'; g.fillText('diberikan kepada', 700, 340);
        g.font = '700 70px "Playfair Display"'; g.fillText(nama, 700, 440);
        g.strokeStyle = '#7b4b2a'; g.lineWidth = 2;
        g.beginPath(); g.moveTo(350, 470); g.lineTo(1050, 470); g.stroke();
        g.font = '400 32px "Lora"';
        g.fillText(`yang telah mengumpulkan seluruh ${DATA.length} stempel cagar budaya`, 700, 535);
        g.fillText('dan berhak menyandang gelar Juru Kunci Yogyakarta', 700, 580);

        const img = new Image();
        await new Promise((ok, gagal) => {
            img.onload = ok; img.onerror = gagal;
            img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(maskot('senang'));
        });
        g.drawImage(img, 570, 640, 260, 260);

        g.textAlign = 'left'; g.font = 'italic 400 28px "Lora"'; g.fillStyle = '#3b2a1e';
        g.fillText(new Date().toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}), 150, 890);

        g.save(); g.translate(1130, 790); g.rotate(-0.2);
        g.strokeStyle = '#7b4b2a'; g.lineWidth = 6;
        g.beginPath(); g.arc(0, 0, 90, 0, Math.PI * 2); g.stroke();
        g.lineWidth = 2; g.beginPath(); g.arc(0, 0, 76, 0, Math.PI * 2); g.stroke();
        g.fillStyle = '#7b4b2a'; g.textAlign = 'center'; g.font = '700 34px "Playfair Display"';
        g.fillText('TUNTAS', 0, 12);
        g.restore();

        c.toBlob(b => {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(b);
            a.download = 'piagam-jejak-cagar-budaya.png';
            a.click();
            setTimeout(() => URL.revokeObjectURL(a.href), 2000);
        });
    }

    function tampil() {
        const punya = ambilStempel();
        const total = DATA.length;
        const n = DATA.filter(s => punya.includes(s.slug)).length;
        const selesai = total > 0 && n === total;

        document.getElementById('angka').textContent = `${n} dari ${total} stempel`;
        document.getElementById('gelar').textContent = gelar(n, total);
        document.getElementById('bar').style.width = (total ? n / total * 100 : 0) + '%';
        document.getElementById('maskot').innerHTML = maskot(n > 0 ? 'senang' : 'biasa');
        document.getElementById('btnSelamat').hidden = !selesai;

        // Komentar maskot
        const gb = document.getElementById('gelembung');
        gb.textContent = '';
        if (selesai) {
            gb.textContent = 'Matur nuwun! Kamu sudah menyusuri semuanya. Hebat!';
        } else {
            const berikut = DATA.find(s => !punya.includes(s.slug));
            if (n === 0) gb.append('Sugeng rawuh! Belum ada stempel nih. Mulai dari ');
            else gb.append(`Mantap, tinggal ${total - n} lagi! Selanjutnya mungkin `);
            if (berikut) {
                const a = document.createElement('a');
                a.href = '/situs/' + berikut.slug + '?dari=paspor';
                a.textContent = berikut.nama;
                gb.append(a, '?');
            }
        }

        document.getElementById('grid').innerHTML = DATA.map(s => {
            const ada = punya.includes(s.slug);
            return `<a href="/situs/${s.slug}?dari=paspor" class="stempel ${ada ? 'ada' : ''}">
                <span>${ada ? '&#10003;' : '?'}</span><strong>${s.nama}</strong><small>${s.tahun}</small></a>`;
        }).join('');

        if (selesai && localStorage.getItem('selamat_baru') === '1') {
            localStorage.removeItem('selamat_baru');
            buka();
        }
    }

    document.getElementById('btnSelamat').addEventListener('click', buka);
    document.getElementById('btnTutup').addEventListener('click', tutup);
    document.getElementById('btnUnduh').addEventListener('click', unduhPiagam);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });

    fetch('{{ route('data.situs') }}').then(r => r.json()).then(d => { DATA = d; tampil(); });
</script>
@endpush

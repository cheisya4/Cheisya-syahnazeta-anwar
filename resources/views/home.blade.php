<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Veloura Bakery</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    font-family:Poppins, sans-serif;
    background:#0b0b0b;
    color:#f5e6d8;
}

/* HEADER */
header {
    padding:20px 50px;
    background:#1a1410;
}
header h1 {
    font-family:'Playfair Display', serif;
    color:#d9a066;
    margin: 0;
}

/* HERO */
.hero {
    height:70vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    /* Perhatikan: jika croissant.jpg pecah, pastikan filenya ada di public/img */
    background:linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.2)),
    url('{{ asset("img/croissant2.jpg") }}'); 
    background-size:cover;
    background-position: center;
}
.hero h2 {
    font-size:50px;
    color:#e7b17a;
}

/* MENU */
.section {
    padding:60px;
    text-align:center;
}
.cards {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:25px;
}

.card {
    background:#1a1410;
    padding:20px;
    border-radius:15px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* --- SOLUSI AGAR GAMBAR SEJAJAR & SAMA POSISI --- */
.card img {
    width:100%;
    height: 250px;       /* Paksa semua gambar tingginya sama */
    object-fit: cover;   /* Potong gambar secara otomatis agar tidak gepeng */
    object-position: center;
    border-radius:10px;
}

.price {
    color:#d9a066;
    font-weight: bold;
    margin-top: 10px;
}

.wa-btn {
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    background:#25D366;
    color:white;
    border-radius:20px;
    text-decoration:none;
    font-weight: bold;
}
.wa-btn:hover {
    background: #128C7E;
}
</style>
</head>

<body>

<header>
    <h1>Veloura Bakery</h1>
</header>

<section class="hero">
    <div>
        <h2>FRESHLY BAKED</h2>
        <p>Klik untuk pesan langsung via WhatsApp</p>
    </div>
</section>

<section class="section">
    <h2>Our Menu</h2>

    @php
    /* PERBAIKAN NAMA FILE: Pastikan sesuai dengan folder public/img Anda */
    $menus = [
        ["name"=>"Donat Coklat","desc"=>"Manis & lembut","price"=>10000,"img"=>"donat coklat.jpg"],
        ["name"=>"Roti Tawar","desc"=>"Fresh setiap hari","price"=>15000,"img"=>"roti tawar.jpg"],
        ["name"=>"Sweet Bun","desc"=>"Roti manis premium","price"=>12000,"img"=>"sweet bun.jpg"],
        ["name"=>"Brioche","desc"=>"French style bread","price"=>20000,"img"=>"brioche2.jpg"], // Tambah angka 2
        ["name"=>"Croissant","desc"=>"Crispy & buttery","price"=>18000,"img"=>"croissant2.jpg"], // Tambah angka 2
        ["name"=>"Bagel","desc"=>"Healthy bakery","price"=>17000,"img"=>"bagel2.jpg"] // Ubah begel jadi bagel2
    ];
    @endphp

    <div class="cards">
        @foreach($menus as $m)

        @php
        $pesan = urlencode("Halo, saya ingin pesan {$m['name']} seharga Rp {$m['price']}");
        $wa = "https://wa.me/6283879759448?text=".$pesan;
        @endphp

        <div class="card">
            <div>
                <img src="{{ asset('img/'.$m['img']) }}" alt="{{ $m['name'] }}">
                <h3>{{ $m['name'] }}</h3>
                <p>{{ $m['desc'] }}</p>
            </div>
            
            <div>
                <div class="price">Rp {{ number_format($m['price'], 0, ',', '.') }}</div>
                <a href="{{ $wa }}" target="_blank" class="wa-btn">
                    Pesan via WhatsApp
                </a>
            </div>
        </div>

        @endforeach
    </div>

</section>

</body>
</html>
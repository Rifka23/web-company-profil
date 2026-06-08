<!DOCTYPE html>
<html lang="id">

<head>

    <link rel="stylesheet" href="assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - Beranda</title>
</head>

<body>
    <?php include "navbar.php"; ?>

    <h1 class="judul-utama">PT Maju Jaya Teknologi</h1>
    <img src="PT MAJU JAYA.png" alt="PT MAJU JAYA" class="logo">
    
    <hr>

    <div class="container">
        <div class="box"><h2>Visi</h2>
            <p>Menjadi perusahaan teknologi terdepan dalam inovasi dan layanan digital.</p>
        </div>
        <div class="box"><h2>Misi</h2>
            <p>
             Memberikan solusi teknologi yang efektif, efisien, dan berkualitas tinggi.</p>
        </div>
        <div class="box"><h2>Layanan Perusahaan</h2>
            <p>Kami menyediakan layanan <strong>pengembangan web</strong>,
            <em>mobile application</em>, dan sistem informasi.</p>
        </div>

    <div id="konten">

        <p>ini adalah konten saya</p>

        <h2>Tentang Kami</h2>
    <p>
        PT Maju Jaya Teknologi adalah perusahaan yang bergerak di bidang
        pengembangan perangkat lunak dan solusi digital.
    </p>

    <p>
        PT Maju Jaya Teknologi adalah perusahaan yang bergerak di bidang
        pengembangan perangkat lunak dan solusi digital.<br>
        PT Maju Jaya Teknologi adalah perusahaan yang bergerak di bidang
        pengembangan perangkat lunak dan solusi digital.
    </p>

    <button onclick="tampilPesan()">Klik Saya</button>

    <button onclick="gantiWarna()">Tombol Ganti Warna </button>

    <button onclick="tampilJam()">Tampilkan Jam</button>
    
    <p id="info"></p>

    <script src="assets/js/script.js"></script>

</body>

</html>
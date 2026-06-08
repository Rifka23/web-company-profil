<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran</title>
</head>
<body>
    
    <?php include "navbar.php"; ?>
    
    <hr>

    <h1>Form Pendaftaran</h1>

        <form action="proses.php" method="POST">

        <label>Nama:</label><br>
        <input type="text" name="nama"  placeholder="Masukkan nama lengkap anda"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"  placeholder="Masukkan email dengan benar"><br><br>

        <label>Program:</label><br>
        <select name="program">
        <option>Web Development</option>
        <option>UI/UX Design</option>
        </select><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Masukkan password"><br><br>

        <label>Tanggal Lahir</label><br>
        <input type="date" name="tanggal_lahir"><br><br>

        <label>Nomor Telpon</label><br>
        <input type="tel" name="nt" placeholder="Masukkan nomor telpon anda"><br><br>
    
        <label>Jurusan:</label><br>
        <select name="jurusan">
            <option value="TI">Teknologi Informasi</option>
            <option value="PTI  ">Pendidikan Teknologi Informasi</option>
            <option value="SI">Sistem Informasi</option>
        </select><br><br>
    
        <label>Alamat:</label><br>
        <textarea name="alamat"></textarea><br><br>
    
        <button type="submit">Daftar</button>
    
    </form>

    <p id="pesan"></p>

</div> 
    
    <script src="assets/js/script.js"></script>
    
</body>
</html>

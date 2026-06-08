<?php

$nama = $_POST['nama'];
$email = $_POST['email'];
$program = $_POST['program'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$nt = $_POST['nt'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Hasil</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php

if($nama == "") {

    echo "Nama wajib diisi";

}
elseif (strlen($nama) < 3) {
    echo "Nama terlalu pendek";
}


else {

    echo "<h2>Data Pendaftaran</h2>";

    echo "Nama: " . $nama . "<br>";
    echo "Email: " . $email. "<br>";
    echo "program: " . $program. "<br>";
    echo "Tanggal Lahir: " . $tanggal_lahir. "<br>";
    echo "Nomor Telpon: " . $nt. "<br>";
    echo "jurusan: " . $jurusan . "<br>";
    echo "Alamat: " . $alamat . "<br>";
    echo "Tanggal Pendaftaran: " . date ("d-m-Y"). "<br>";
    echo "Halo " . $nama. "<br>";
    echo "Selamat datang, " . $nama;

}

?>

</body>
</html>
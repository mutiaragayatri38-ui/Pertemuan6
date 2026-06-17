<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $posisi = $_POST['posisi'];
    $nomor = $_POST['nomor'];
    $negara = $_POST['negara'];

    mysqli_query($koneksi, "INSERT INTO pemain_barca
    VALUES('','$nama','$posisi','$nomor','$negara')");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Pemain</title>
</head>

<body>

    <h2>Tambah Pemain Barcelona</h2>

    <form method="POST">
        Nama Pemain <br>
        <input type="text" name="nama"><br><br>

        Posisi <br>
        <input type="text" name="posisi"><br><br>

        Nomor Punggung <br>
        <input type="number" name="nomor"><br><br>

        Negara <br>
        <input type="text" name="negara"><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

</body>

</html>
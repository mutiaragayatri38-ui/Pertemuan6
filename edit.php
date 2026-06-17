<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM pemain_barca WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $posisi = $_POST['posisi'];
    $nomor = $_POST['nomor'];
    $negara = $_POST['negara'];

    mysqli_query($koneksi, "UPDATE pemain_barca SET
    nama_pemain='$nama',
    posisi='$posisi',
    nomor_punggung='$nomor',
    negara='$negara'
    WHERE id='$id'");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Pemain</title>
</head>

<body>

    <h2>Edit Pemain Barcelona</h2>

    <form method="POST">
        Nama Pemain <br>
        <input type="text" name="nama" value="<?php echo $d['nama_pemain']; ?>"><br><br>

        Posisi <br>
        <input type="text" name="posisi" value="<?php echo $d['posisi']; ?>"><br><br>

        Nomor Punggung <br>
        <input type="number" name="nomor" value="<?php echo $d['nomor_punggung']; ?>"><br><br>

        Negara <br>
        <input type="text" name="negara" value="<?php echo $d['negara']; ?>"><br><br>

        <button type="submit" name="update">Update</button>
    </form>

</body>

</html>
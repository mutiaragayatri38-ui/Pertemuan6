<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Pemain Barcelona</title>
</head>

<body>

    <h2>Data Pemain FC Barcelona</h2>

    <a href="tambah.php">Tambah Pemain</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama Pemain</th>
            <th>Posisi</th>
            <th>No Punggung</th>
            <th>Negara</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM pemain_barca");

        while ($d = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?php echo $d['id']; ?></td>
                <td><?php echo $d['nama_pemain']; ?></td>
                <td><?php echo $d['posisi']; ?></td>
                <td><?php echo $d['nomor_punggung']; ?></td>
                <td><?php echo $d['negara']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
                    |
                    <a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>
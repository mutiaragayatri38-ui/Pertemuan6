<?php
$koneksi = mysqli_connect("localhost", "root", "", "viscabarca_db", 3307);

if (!$koneksi) {
    die("Koneksi Gagal : " . mysqli_connect_error());
}

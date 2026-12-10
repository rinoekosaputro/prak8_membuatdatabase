<?php
include "koneksi.php";

$nama_pelanggan = mysqli_real_escape_string($host, $_POST['nama_pelanggan']);
$jenis_motor    = mysqli_real_escape_string($host, $_POST['jenis_motor']);
$keluhan        = mysqli_real_escape_string($host, $_POST['keluhan']);
$biaya          = mysqli_real_escape_string($host, $_POST['biaya']);

$sql = "INSERT INTO service_motor (nama_pelanggan, jenis_motor, keluhan, biaya)
        VALUES ('$nama_pelanggan', '$jenis_motor', '$keluhan', '$biaya')";

if (mysqli_query($host, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($host);
}
?>
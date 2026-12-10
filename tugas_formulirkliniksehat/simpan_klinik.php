<?php
include "koneksi.php";

$nama_pasien = mysqli_real_escape_string($host, $_POST['nama_pasien']);
$umur        = mysqli_real_escape_string($host, $_POST['umur']);
$poli        = mysqli_real_escape_string($host, $_POST['poli']);
$keluhan     = mysqli_real_escape_string($host, $_POST['keluhan']);

$sql = "INSERT INTO klinik_sehat (nama_pasien, umur, poli, keluhan)
        VALUES ('$nama_pasien', '$umur', '$poli', '$keluhan')";

if (mysqli_query($host, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($host);
}
?>
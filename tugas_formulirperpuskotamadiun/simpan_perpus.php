<?php
include "koneksi.php";

$no_anggota        = mysqli_real_escape_string($host, $_POST['no_anggota']);
$nama              = mysqli_real_escape_string($host, $_POST['nama']);
$alamat            = mysqli_real_escape_string($host, $_POST['alamat']);
$jenis_keanggotaan = mysqli_real_escape_string($host, $_POST['jenis_keanggotaan']);

$sql = "INSERT INTO perpuskotamadiun (no_anggota, nama, alamat, jenis_keanggotaan)
        VALUES ('$no_anggota', '$nama', '$alamat', '$jenis_keanggotaan')";

if (mysqli_query($host, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($host);
}
?>
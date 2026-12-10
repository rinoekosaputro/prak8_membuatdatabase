<?php
include "koneksi.php";
$query = mysqli_query($host, "SELECT * FROM klinik_sehat ORDER BY id_pasien DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien Klinik Sehat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Data Pasien Klinik Sehat</h1>
    <a href="Formulir_Kliniksehat.html">+ Tambah Pasien</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Umur</th>
                <th>Poli Tujuan</th>
                <th>Keluhan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
                <td><?= htmlspecialchars($row['umur']); ?> th</td>
                <td><?= htmlspecialchars($row['poli']); ?></td>
                <td><?= htmlspecialchars($row['keluhan']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
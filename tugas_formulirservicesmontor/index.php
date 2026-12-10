<?php
include "koneksi.php";
$query = mysqli_query($host, "SELECT * FROM service_motor ORDER BY id_service DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Service Motor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Data Service Motor</h1>
    <a href="Formulir_Servicesmotor.html">+ Tambah Service Motor</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Jenis Motor</th>
                <th>Keluhan / Service</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                <td><?= htmlspecialchars($row['jenis_motor']); ?></td>
                <td><?= htmlspecialchars($row['keluhan']); ?></td>
                <td>Rp <?= number_format($row['biaya'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
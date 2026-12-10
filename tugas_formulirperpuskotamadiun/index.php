<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpus Kota Madiun</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
        .table {
            width: 100%;
            border-collapse: collapse; /* menyatukan garis border agar tidak dobel */
        }
        .table th, .table td {
            border: 1px solid #333; /* warna dan ketebalan garis */
            padding: 8px 12px;     /* jarak isi teks ke garis border */
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="Judul">
        <h1>Data Anggota Perpustakaan</h1>
        <h2>Perpustakaan Kota Madiun</h2>
    </div>
    <br/>
    <a href="Formulir_Perpuskotamadiun.html">+ Tambah Anggota</a>
    <br/>
    <br/>
    <table class="table">
        <tr>
            <th>No. Anggota</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jenis Keanggotaan</th>
        </tr>
        <?php
        include "koneksi.php"; // sesuaikan dengan file koneksimu
        $query = mysqli_query($host, "SELECT * FROM perpuskotamadiun ORDER BY id DESC") or die(mysqli_error($host));
        while ($data = mysqli_fetch_array($query)) {
            echo "<tr>";
            echo "<td>" . $data['no_anggota'] . "</td>";
            echo "<td>" . $data['nama'] . "</td>";
            echo "<td>" . $data['alamat'] . "</td>";
            echo "<td>" . $data['jenis_keanggotaan'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
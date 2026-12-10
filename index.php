<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membuat database dan menampilkan data dari database</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
    <div class="Judul">
        <h1>Menampilkan Data dari Database</h1>
        <h2>Universitas PGRI Madiun</h2>
        <h3>Program Studi Teknik Informatika</h3>
    </div>
    <br/>    
    <br/>
    <h3>Data Mahasiswa</h3>
    <table border="1" class="table">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>    
            <th>Kelas</th>
        </tr>
        <?php
            include "koneksi.php";
            $query = mysqli_query($host, "SELECT * FROM mahasiswa") or die(mysqli_error($host));
            while($data = mysqli_fetch_array($query)){
                echo "<tr>";
                echo "<td>".$data['npm']."</td>";
                echo "<td>".$data['nama']."</td>";
                echo "<td>".$data['alamat']."</td>";
                echo "<td>".$data['kelas']."</td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>
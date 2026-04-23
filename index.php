<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- ISI -->
    <div class="container">
        <a href="tambah.php" class="btn">Tambah Data</a>
        <table>
            <tr>
                <th>id</th>
                <th>Nama</th>
                <th>Kelompok</th>
                <th>Waktu</th>
                <th>Alamat</th>
                <th>Filter</th>
            </tr>
    </div>

</div>

        <?php
            $data = mysqli_query($conn, "SELECT * FROM data_tamu");
            while($item = mysqli_fetch_array($data)){
        ?>
            <tr>
                <td><?= $item['id']; ?></td>
                <td><?= $item['nama']; ?></td>
                <td><?= $item['kelompok']; ?></td>
                <td><?= $item['waktu']; ?></td>
                <td><?= $item['alamat']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $item['id']; ?>" class= "edit">Edit</a>
                    <a href="hapus.php?id=<?= $item['id']; ?>" class="hapus">Hapus</a>
                </td>
            </tr>

        <?php
            } 
        ?>        
        </table>
    </div>
</body>
</html>
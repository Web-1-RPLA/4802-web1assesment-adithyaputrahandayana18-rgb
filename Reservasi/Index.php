<?php
require_once "../koneksi.php";

$sql = "SELECT m.id,m.tamu as 'id_tamu', m.id, m.kamar as 'id_kamar' FROM mahasiswa m INNER JOIN kelas k ON m.idKelas = k.id";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4802 607062500005 Adithya Putra Handayana</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <a href="../index.php">Home<a/>
    <a href="create_reservasi.php">Tambah Reservasi</a><br>
    <table border="1">
        <thead>
            <tr>    
                <th>ID</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Tipe</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><?= $row['Tamu'] ?></td>
                    <td><?= $row['Kamar'] ?></td>
                    <td><?= $row['Tipe'] ?></td>
                    <td><?= $row['Check-in'] ?></td>
                    <td><?= $row['Check-out'] ?></td>
                    <td><?= $row['Status'] ?></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>

</html>
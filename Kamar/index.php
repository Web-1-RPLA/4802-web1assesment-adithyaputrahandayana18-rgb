<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM kamar";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4802 607062500005 Adithya Putra Handayana</title>
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "delete_kelas.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <h1>Data Kamar</h1>
    <a href="../index.php">Home<a/>
    <a href="create_tamu.php">Tambah Kelas</a><br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><a href="kelas.php?id=<?= htmlspecialchars($row['ID']) ?>"><?= htmlspecialchars($row['ID']) ?></a></td>
                    <td><a href="kelas.php?id=<?= htmlspecialchars($row['Nomor Kamar']) ?>"><?= htmlspecialchars($row['Nomor Kamar']) ?></a></td>
                    <td><a href="kelas.php?id=<?= htmlspecialchars($row['Tipe']) ?>"><?= htmlspecialchars($row['Tipe']) ?></a></td>
                    <td><a href="kelas.php?id=<?= htmlspecialchars($row['Harga/Malam']) ?>"><?= htmlspecialchars($row['Harga/Malam']) ?></a></td>
                    <td><a href="kelas.php?id=<?= htmlspecialchars($row['Status']) ?>"><?= htmlspecialchars($row['Status']) ?></a></td>
                    <td><a href="edit_kelas.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>

</html>
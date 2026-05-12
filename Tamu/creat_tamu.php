<?php
require_once "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM tamu WHERE id="$id");
$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");
$result = mysqli_fetch_assoc
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4802 607062500005 Adithya Putra Handayana</title>
</head>

<body>
    <h2>Form Tambah Tamu</h2>
    <form action="tamu.php" method="post">
        <label for="Nama">Input Nama Lengkap : </label>
        <input type="text" name="nama" id=""><br>
        <label for="No">Input No KTP : </label>
        <input type="text" name="No" id=""><br>
        <label for="No">Input No HP : </label>
        <input type="text" name="No" id=""><br>
        <label for="Alamat">Input alamat : </label>
        <select name="Alamat">
            <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
            ?>
                <option value="<?= htmlspecialchars($opsi['id']) ?>"><?= htmlspecialchars($opsi['nama']) ?></option>
            <?php } ?>
        </select>
        <br>
        <input type="submit" value="Simpan">
        <a href="Tamu/index.php">Home<a/>
    </form>
</body>

</html>
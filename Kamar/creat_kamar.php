<?php
require_once "../koneksi.php";
 
$result = mysqli_query($conn, "SELECT * FROM ktamu ORDER BY nama");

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
    <form action="kamar.php" method="post">
        <label for="Nomor ">Input Nomor Kamar : </label>
        <input type="text" name="kamar" id=""><br>
        <label for="Tipe Kamar">Input Tipe Kamar : </label>
        <input type="text" name="Tipe Kamar" id=""><br>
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

    </form>
</body>

</html>
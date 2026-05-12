<?php
require_once "../koneksi.php";
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM Reservasi WHERE id = '$id'");
$result = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4802 607062500005 Adithya Putra Handayana</title>
</head>

<body>
    <h2>Form Edit Reservasi</h2>
    <form action="proses_update_reservasi.php?id=<?= $id ?>" method="post">
        <label for="reservasi">Input Reservasi : </label>
        <input type="text" name="reservasi" id="" value="<?= $result['nama'] ?>">
        <br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>
<?php
require_once "../koneksi.php";

$tamu = mysqli_real_escape_string($conn, trim($_POST['tamu']));


if (empty($tamu)) {
    echo "tamu is required";
    exit();
}
if (strlen($tamu) != 11) {
    echo "tamu harus 11 karakter";
    exit();
}

$tamu = strtoupper($tamu);


$sql = "INSERT INTO tamu (nama) VALUE ('$tamuUpper')";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
}

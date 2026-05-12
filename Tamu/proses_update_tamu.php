<?php
require_once "../koneksi.php";

$tamu = mysqli_real_escape_string($conn, trim($_POST['tamu']));
$id = mysqli_real_escape_string($conn, trim($_GET['id']));

if (empty($tamu)) {
    echo "tamu is required";
    exit();
}
if (strlen($tamu) != 11) {
    echo "tamu harus 11 karakter";
    exit();
}

$kelasUpper = strtoupper($tamu);


$sql = "UPDATE tamu SET nama='$tamu' WHERE id='$id'";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
}

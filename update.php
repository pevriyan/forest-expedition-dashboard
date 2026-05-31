<?php

include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$jenis  = $_POST['jenis'];
$durasi = $_POST['durasi'];
$jumlah = $_POST['jumlah'];

mysqli_query(
$conn,
"UPDATE expedition
SET
nama='$nama',
jenis='$jenis',
durasi='$durasi',
jumlah='$jumlah'
WHERE id='$id'"
);

header("Location: explorer.php");

?>
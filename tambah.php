<?php

include 'koneksi.php';

$nama   = $_POST['nama'];
$jenis  = $_POST['jenis'];
$durasi = $_POST['durasi'];
$jumlah = $_POST['jumlah'];

$query = mysqli_query(
    $conn,
    "INSERT INTO expedition
    (nama,jenis,durasi,jumlah)
    VALUES
    ('$nama','$jenis','$durasi','$jumlah')"
);

if($query){

    echo "DATA BERHASIL MASUK";

}else{

    echo "ERROR : " . mysqli_error($conn);

}

?>
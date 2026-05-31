<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "forest_expedition"
);

if(!$conn){
    die("Koneksi database gagal!");
}

?>
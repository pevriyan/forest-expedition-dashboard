<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM expedition WHERE id='$id'"
);

header("Location: explorer.php");

?>
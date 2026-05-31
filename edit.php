<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$conn,
"SELECT * FROM expedition WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit Data</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<nav class="navbar">

<div class="logo">
🌲 Forest Expedition
</div>

<ul class="nav-menu">
<li><a href="dashboard.html">Dashboard</a></li>
<li><a href="input.php">Input Data</a></li>
<li><a href="explorer.php">Explorer Data</a></li>
</ul>

</nav>

<section class="page">

<div class="title-box glass">
<h1>Edit Expedition Data</h1>
</div>

<div class="form-box glass">

<form action="update.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $d['id']; ?>">

<input
type="text"
name="nama"
value="<?= $d['nama']; ?>"
required>

<select name="jenis">

<option
value="Camping"
<?= $d['jenis']=="Camping" ? "selected" : "" ?>>
Camping
</option>

<option
value="Survival"
<?= $d['jenis']=="Survival" ? "selected" : "" ?>>
Survival
</option>

</select>

<input
type="text"
name="durasi"
value="<?= $d['durasi']; ?>">

<input
type="number"
name="jumlah"
value="<?= $d['jumlah']; ?>">

<button type="submit">
Update Data
</button>

</form>

</div>

</section>

</body>
</html>
<?php
include 'koneksi.php';

$data = mysqli_query(
$conn,
"SELECT * FROM expedition ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Explorer Data</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<nav class="navbar">

<div class="logo">
🌲 Forest Expedition
</div>

<ul class="nav-menu">
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="input.php">Input Data</a></li>
<li><a href="explorer.php">Explorer Data</a></li>
<li><a href="gallery.php">Gallery</a></li>
<li><a href="about.php">About</a></li>
</ul>

</nav>

<section class="page">

<div class="title-box glass">
<h1>Explorer Database</h1>
<p>All expedition data stored in MySQL.</p>
</div>

<div class="table-box glass">

<table>

<thead>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Jenis</th>
<th>Durasi</th>
<th>Jumlah</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['jenis']; ?></td>
<td><?= $d['durasi']; ?></td>
<td><?= $d['jumlah']; ?></td>

<td>

<a
class="edit-btn"
href="edit.php?id=<?= $d['id']; ?>">
Edit
</a>

<a
class="delete-btn"
href="hapus.php?id=<?= $d['id']; ?>"
onclick="return confirm('Hapus data ini?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</section>

<footer>
© 2026 Forest Expedition Dashboard | Designed by Pebriyan
</footer>

</body>
</html>
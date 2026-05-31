<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Explorer Data</title>

  <link rel="stylesheet" href="style.css">

</head>
<body>

<nav class="navbar">

  <div class="logo">
    🌲 Forest Expedition
  </div>

  <ul class="nav-menu">
    <li><a href="index.php">Dashboard</a></li>
    <li><a href="input.php">Input Data</a></li>
    <li><a href="data.php">Explorer Data</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="about.php">About</a></li>
  </ul>

</nav>

<section class="page">

  <div class="title-box glass">
    <h1>Explorer Database</h1>
  </div>

  <div class="table-box glass">

    <input type="text"
    id="searchInput"
    placeholder="Cari explorer..."
    onkeyup="searchTable()">

    <table id="myTable">

      <thead>
        <tr>
          <th>Nama</th>
          <th>Jenis</th>
          <th>Durasi</th>
          <th>Jumlah</th>
        </tr>
      </thead>



    </table>

  </div>

</section>

<footer>
  © 2026 Forest Expedition Dashboard | Designed by Pebriyan
</footer>

<script>

function searchTable(){

  let input =
  document.getElementById("searchInput")
  .value.toLowerCase();

  let rows =
  document.querySelectorAll("#myTable tbody tr");

  rows.forEach(row => {

    let text = row.innerText.toLowerCase();

    row.style.display =
    text.includes(input) ? "" : "none";

  });

}

</script>

</body>
</html>
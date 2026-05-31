<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data</title>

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

        <h1>Input Expedition Data</h1>

        <p>
            Add new explorer expedition data into database.
        </p>

    </div>

    <div class="form-box glass">

        <form action="tambah.php" method="POST">

            <input
            type="text"
            name="nama"
            placeholder="Explorer Name"
            required>

            <select
            name="jenis"
            required>

                <option value="">Choose Expedition Type</option>
                <option value="Camping">Camping</option>
                <option value="Survival">Survival</option>

            </select>

            <input
            type="text"
            name="durasi"
            placeholder="Duration">

            <input
            type="number"
            name="jumlah"
            placeholder="Number Of Members">

            <button type="submit">
                Add Expedition
            </button>

        </form>

    </div>

</section>

<footer>
    © 2026 Forest Expedition Dashboard | Designed by Pebriyan
</footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Forest Expedition Login</title>

  <link rel="stylesheet" href="style.css">

  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- LEAVES -->
<div class="leaves">
  <span>🍂</span>
  <span>🍁</span>
  <span>🍃</span>
  <span>🍂</span>
  <span>🍁</span>
</div>

<!-- LOGIN -->
<div class="login-container">

  <div class="login-box glass">

    <h1>
      <i class="fa-solid fa-tree"></i>
      Forest Expedition
    </h1>

    <p class="subtitle">
      Admin Dashboard Login
    </p>

    <div class="input-box">
      <i class="fa-solid fa-user"></i>
      <input type="text" id="username" placeholder="Username">
    </div>

    <div class="input-box">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="password" placeholder="Password">
    </div>

    <button onclick="loginAdmin()">
      Login Dashboard
    </button>

    <div class="login-info">
      Username : admin <br>
      Password : admin123
    </div>

  </div>

</div>

<script>

function loginAdmin(){

  const username =
  document.getElementById("username").value;

  const password =
  document.getElementById("password").value;

  if(username === "admin" &&
     password === "admin123"){

     window.location.href = "dashboard.php";

  } else {

    alert("Username atau Password salah!");

  }

}

</script>

</body>
</html>
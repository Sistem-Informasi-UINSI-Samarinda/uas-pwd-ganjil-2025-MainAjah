<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UTS Web</title>
    <link rel="stylesheet" href="../assets/css/web.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
  </head>
  <body class="home-html">
    <nav>
      <img src="../assets/img/image.png" />
      <input type="checkbox" id="menu-toggle" />
      <label for="menu-toggle" class="hamburger">
        <i class="fas fa-bars"></i>
      </label>
      <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="product.php">Product</a></li>
        <li><a href="about.php">About us</a></li>
        <li><a href="pesan.php">Contact</a></li>
      </ul>
    </nav>
    <script>
      let lanjut = confirm("Apakah Anda Masih Ingin Menjelajah?");
      if (lanjut) {
        alert("Selamat Menjelajah🫡");
      } else {
        alert("Jangan Lupa Kembali Kesini👌");
      }
    </script>
  </body>
</html>

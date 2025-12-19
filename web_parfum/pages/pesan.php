<?php
include "admin/config.php";

if(isset($_POST['kirim'])){
    $email = $_POST['email'];
    $nama = $_POST['nama'];
    $pesan = $_POST['pesan'];

    mysqli_query($conn, "INSERT INTO pesan (email,nama,pesan,tanggal)
                         VALUES ('$email', '$nama', '$pesan', NOW())");

    echo "<script>alert('Pesan terkirim!')</script>";
}
?>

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
    <script src="https://unpkg.com/feather-icons"></script>
  </head>
  <body class="contact-bg">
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

    <section class="contact">
      <h2 class="contact-section">Contact Us</h2>
      <div class="contact-content"></div>
      <form method="POST" class="contact-form">
        <label>Email</label>
        <input type="email" name="email" required>
    
        <label>Nama</label>
        <input type="text" name="nama" required>
    
        <label>Pesan</label>
        <textarea name="pesan" required></textarea>
    
        <button type="submit" name="kirim">Kirim</button>
      </form>
    </section>

    <script>
      feather.replace();
    </script>
  </body>
</html>

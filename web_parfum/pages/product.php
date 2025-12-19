<?php

include 'admin/config.php';
$sql = "SELECT * FROM parfums ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>


<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UTS WEB</title>
    <link rel="stylesheet" href="../assets/css/web.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
   <style>
    @import url('https://fonts.googleapis.com/css2?family=Bitcount+Grid+Single:wght@100..900&display=swap');
    .parfums {
     font-family: 'Bitcount Grid Single', monospace !important;;
    }
   </style>

  </head>
  <body class="product-bg">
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
    <section class="products">
      <h2>Our Perfume</h2>
      <div class="product-grid">
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
          <div class="parfum">
              <img src="../assets/imgs/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
              <div class="parfums">
                  <h3><?= $row['nama']; ?></h3>
                  <p class="prices">Rp<?= number_format($row['harga'],0,',','.'); ?></p>
              </div>
          </div>
      <?php } ?>
      </div>

        
      </section>
  </body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


include 'config.php';
$query = "SELECT * FROM parfums";
$parfum = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/css/adminStyles.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="../index.php">Home</a></li>
      <li><a href="data.php">Product</a></li>
      <li><a href="tambah.php">Tambah Parfum</a></li>
      <li><a href="adminpesan.php">Pesan</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
   

    <section class="cards">
      <div class="card">
        <table>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Foto</th>
            <th>Action</th>
          </tr>
          <?php 
          $no = 1;
          if(mysqli_num_rows($parfum) > 0){
            while($row = mysqli_fetch_assoc($parfum)){ 
          ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td>Rp<?=  $row['harga']; ?></td>
            <td>
              <img src="../../assets/imgs/<?= $row['gambar']; ?>" alt="" width="80">
            </td>
            <td> 
              <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> | 
               <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
          <?php   
            }
          } ?>
        </table>
      </div>
     
    </section>
  </div>

</body>
</html>
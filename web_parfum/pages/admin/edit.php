<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
} 

include 'config.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM parfums WHERE id = '$id'");
    $data = mysqli_fetch_assoc($result);
} 

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    

$update = "
        UPDATE parfums 
        SET nama='$nama', harga='$harga'
        WHERE id=$id
    ";

    if(mysqli_query($conn, $update)){
        echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href='data.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data!');
        </script>";
    }
}


?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Parfum</title>
  <link rel="stylesheet" href="../../assets/css/adminStyles.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="data.php">Product</a></li>
      <li><a href="tambah.php">Tambah Parfum</a></li>
      <li><a href="adminpesan.php">Pesan</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <section class="cards">
        <form action="" method="post">
            <label for="">Nama Parfum:</label><br>
            <input type="text" name="nama" value="<?php echo $data['nama'] ?>" required>
            <br>
            <br>
            <label for="">Harga:</label> <br>
            <input type="number" name="harga" value="<?php echo $data['harga'] ?>" required>
            <br>
            <br>
            <button type="submit" name="update">Simpan</button>
            <a href="data.php">Batal</a>
        </form>
     
    </section>
  </div>


</body>
</html>
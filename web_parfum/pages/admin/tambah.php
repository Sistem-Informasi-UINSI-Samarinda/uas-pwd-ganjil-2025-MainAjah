<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Parfum</title>
  <link rel="stylesheet" href="../../assets/css/adminStyles.css">
</head>
<body>

  <div class="sidebar">
    <h2>Tambah Parfum</h2>
    <ul>
      <li><a href="../index.php">Home</a></li>
      <li><a href="data.php">Product</a></li>
      <li><a href="tambah.php">Tambah Parfum</a></li>
      <li><a href="adminpesan.php">Pesan</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
   <h2>Form Tambah Parfum</h2>

    <section class="cards">
        <div class="card">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="">Nama Parfum:</label> <br>
                <input type="text" name="nama" placeholder="Masukkan Nama Parfum" required>
                <br>
                <br>

                <label for="">Harga:</label> <br>
                <input type="number" name="harga">
                <br>
                <br>

                <label for="">Gambar</label> <br>
                <input type="file" name="gambar">

                <br>
                <br>
                <button type="submit" name="submit">Simpan</button>
            </form>
        </div>
    </section>
  </div>

<?php 
    if(isset($_POST['submit'])){
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        

    
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = '../../assets/imgs/';

        
        $gambar = uniqid() .  "_" . $gambar;

        
        if($_FILES['gambar']['error'] !== UPLOAD_ERR_OK){
            echo "ERROR UPLOAD GAMBAR, KODE: ". $_FILES['gambar']['error'];
        }
        
        move_uploaded_file($tmp, $folder . $gambar);

        $query = "
        INSERT INTO parfums (nama, harga, gambar)
        VALUES ('$nama', '$harga', '$gambar')
        ";

        if(mysqli_query($conn, $query)){
            echo "<script>
                alert('Data Telah Berhasil ditambahkan');
                window.location.href='data.php';
            </script>";
        }
        else{
             echo "<script>
                alert('Gagal Menambahkan');
                window.location.href='index.php';
            </script>";
        }
    }
?>

</body>
</html>
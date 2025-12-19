<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include  'config.php';





$query = mysqli_query($conn, "SELECT * FROM pesan ORDER BY tanggal DESC");
$pesan = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesan</title>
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
    <h2>Daftar Pesan</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Nama</th>
            <th>Pesan</th>
            <th>Tanggal</th>
        </tr>

        <?php foreach ($pesan as $row) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['pesan'] ?></td>
            <td><?= $row['tanggal'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>

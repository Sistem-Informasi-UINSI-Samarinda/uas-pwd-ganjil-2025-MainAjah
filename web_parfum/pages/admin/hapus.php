<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "DELETE FROM parfums WHERE id = '$id'";

    
    if(mysqli_query($conn, $query)){
        header("Location: data.php");
        exit();
    }

    else{
        header("Location: data.php");
        exit();
    }
} else{
    
    header("Location: data.php");
        exit();
}

?>
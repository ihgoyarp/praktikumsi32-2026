<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../../config/koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM kategori WHERE id_kategori = '$id'";
    if(mysqli_query($conn, $query)){
        header("Location: kategori.php");
        exit();
    }
    else{
        echo "Gagal hapus: ". mysqli_error($conn);
    }
} else {
    echo "<script>
        alert('ID tidak ditemukan');
        window.location.href='kategori.php';
    </script>";
}
?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include '../../config/koneksi.php';
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/admin/adminStyles.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="#">Dashboard</a></li>
      <li><a href="#">User</a></li>
      <li><a href="berita.php">Berita</a></li>
      <li><a href="kategori.php">Kategori</a></li>
      <li><a href="#">Galeri</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      
    </header>

    <section class="cards">
     <form action="" method="POST" enctype="multipart/form-data">
        <label for="">Nama Kategori</label> <br>
        <select name="id_kategori" id="">
            <?php while ($row = mysqli_fetch_assoc($kategori)) { ?> 
                <option value="<?= $row['id_kategori'] ?>"> <?= $row['nama_kategori'] ?></option>
            <?php } ?>
        </select> <br>

        <label for="">Judul Berita</label> <br>
        <input type="text" name="judul_berita" required> <br>

        <label for="">Isi Berita</label> <br>
        <textarea name="isi_berita" id=""></textarea> <br>

        <label for="">Tanggal Berita</label> <br>
        <input type="date" name="tanggal_berita"> <br>

        <label for="">Foto Berita</label> <br>
        <input type="file" name="foto_berita"> <br> <br>

        <button type="submit" name="submit">Simpan</button>
     </form>
    </section>
  </div>

  <?php

  if(isset($_POST['submit'])){
    $id_kategori = $_POST['id_kategori'];
    $judul_berita = $_POST['judul_berita'];
    $isi_berita = $_POST['isi_berita'];
    $tanggal_berita = $_POST['tanggal_berita'];
    $created_at = date("Y-m-d H:i:s");

    // upload Foto
    $foto = $_FILES['foto_berita']['name'];
    $tmp = $_FILES['foto_berita']['tmp_name'];
    $folder = "../../uploads/";

    $foto_baru = uniqid() . "-" . $foto;

    move_uploaded_file($tmp, $folder . $foto_baru);


    $query = "INSERT INTO berita (id_kategori, judul_berita, isi_berita, tanggal_berita, foto_berita, created_at) VALUES ('$id_kategori', '$judul_berita', '$isi_berita', '$tanggal_berita', '$foto_baru', '$created_at')";
    
    if(mysqli_query($conn, $query)){
        header("Location: berita.php");
        exit();
    }
    else{
        echo "Gagal insert: ". mysqli_error($conn);
    }
  }
  ?>
</body>
</html>

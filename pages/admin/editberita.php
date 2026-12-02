<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include '../../config/koneksi.php';

$id = $_GET['id'];
$berita = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita = '$id'");
$data = mysqli_fetch_assoc($berita);

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if(isset($_POST['update'])){
    $id_kategori = $_POST['id_kategori'];
    $judul_berita = $_POST['judul_berita'];
    $isi_berita = $_POST['isi_berita'];
    $tanggal_berita = $_POST['tanggal_berita'];

    if($_FILES['foto_berita']['name'] !== ""){
        $foto = $_FILES['foto_berita']['name'];
        $tmp = $_FILES['foto_berita']['tmp'];
        $folder = "../../uploads/";
        $foto_baru = uniqid() . "-" . $foto;

        // hapus jika ada foto lama
        if(file_exists($folder . $data['foto_berita'])){
            unlink($folder. $data['foto_berita']);
        }
        move_uploaded_file($tmp, $folder . $foto_baru);
    } else {
        $foto_baru = $data['foto_berita'];
    }

    $query = "UPDATE berita SET
              id_kategori = '$id_kategori',
              judul_berita = '$judul_berita',
              isi_berita = '$isi_berita',
              foto_berita = '$foto_baru'
              WHERE id_berita = ''$id";
    
    if(mysqli_query($conn, $query)){
        header("Location: berita.php");
        exit();
    }
    else{
        echo "Gagal insert: ". mysqli_error($conn);
    }
}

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
      <h1>Edit Berita</h1>
    </header>

    <section class="cards">
     <form action="" method="POST" enctype="multipart/form-data">
        <label for="">Nama Kategori</label> <br>
        <select name="id_kategori" id="">
            <?php while ($row = mysqli_fetch_assoc($kategori)) { ?> 
                <option
                value="<?= $row['id_kategori'] ?>"
                <?= ($row['id_kategori'] == $data['id_kategori'] ? 'selected' : '') ?>
                > <?= $row['nama_kategori'] ?></option>
            <?php } ?>
        </select> <br>

        <label for="">Judul Berita</label> <br>
        <input type="text" name="judul_berita" value="<?= $data['judul_berita'] ?>" required> <br>

        <label for="">Isi Berita</label> <br>
        <textarea name="isi_berita" id=""><?= $data['isi_berita'] ?></textarea> <br>

        <label for="">Tanggal Berita</label> <br>
        <input type="date" name="tanggal_berita" value="<?= $row['tanggal_berita'] ?>"> <br>

        <label for="">Foto Lama</label> <br>
        <?php if($data['foto_berita']) { ?>
            <img src="../../uploads/<?= $data['foto_berita'] ?>" alt="" width="100">
        <?php } ?>
        <label for="">Foto Berita</label> <br>
        <input type="file" name="foto_berita"> <br> <br>

        <button type="submit" name="update">Simpan</button>
     </form>
    </section>
  </div>

</body>
</html>

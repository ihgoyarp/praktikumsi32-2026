<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$berita = mysqli_query($conn, "
    SELECT berita.*, kategori.nama_kategori
    FROM berita
    LEFT JOIN kategori ON berita.id_kategori = kategori.id_kategori
    ORDER BY berita.id_berita DESC        
");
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
      <a href="kategori.php">List Kategori</a>
      <a href="tambahberita.php">+ Tambah Berita</a>
    </header>

    <section class="cards">
     <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Foto Berita</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($berita)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['judul_berita']; ?></td>
                <td><?php echo $row['nama_kategori'] ?></td>
                <td>
                    <?php
                    if($row['foto_berita']) { ?> 
                        <img src="../../uploads/<?= $row['foto_berita'] ?>" alt="" width="100">
                    <?php } ?>
                </td>
                <td>
                    <a href="editberita.php?id=<?= $row['id_berita'] ?>">edit</a> |
                    <a href="hapusberita.php?id=<?= $row['id_berita'] ?>" onclick="return confirm('Yakin ingn menghapus?')">hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
     </div>
     
    </section>
  </div>

</body>
</html>

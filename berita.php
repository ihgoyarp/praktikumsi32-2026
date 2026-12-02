<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>
<?php 
include 'config/koneksi.php';

$berita = mysqli_query($conn, "
    SELECT berita.*, kategori.nama_kategori
    FROM berita
    LEFT JOIN kategori ON berita.id_kategori = kategori.id_kategori
    ORDER BY berita.id_berita DESC        
");

?>

<section>
   <?php
   $no = 1;
   while ($row = mysqli_fetch_assoc($berita)) {
   ?>

    <div class="card">
        <img src="uploads/<?= $row['foto_berita'] ?>" alt="" width="100">
        <div class="konten-berita">
            <h3><?= $row['judul_berita'] ?></h3>
            <p><?= substr($row['isi_berita'], 0, 100); ?></p>
            <small><?= date('d M Y', strtotime($row['tanggal_berita'])); ?> - <?= $row['nama_kategori'] ?></small>
            <a href="detailberita.php?id=<?= $row['id_berita'] ?>">Selengkapnya</a>
        </div>
    </div>

   <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>

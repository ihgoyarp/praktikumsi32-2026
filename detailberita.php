<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>
<?php 
include 'config/koneksi.php';

if(!isset($_GET['id'])){
    echo "<script> alert('Berita tidak ditemukan'); window.location.href='index.php'</script>";
    exit();
}

$id = $_GET['id'];


$query = "
    SELECT berita.*, kategori.nama_kategori
    FROM berita
    LEFT JOIN kategori ON berita.id_kategori = kategori.id_kategori
    WHERE berita.id_berita = '$id' LIMIT 1       
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
     echo "<script> alert('Berita tidak ditemukan'); window.location.href='index.php'</script>";
    exit();
}
$row = mysqli_fetch_assoc($result);

?>

<section>
  
    <div class="card">
        <img src="uploads/<?= $row['foto_berita'] ?>" alt="" width="100">
        <div class="konten-berita">
            <h3><?= $row['judul_berita'] ?></h3>
            
            <small><?= date('d M Y', strtotime($row['tanggal_berita'])); ?> - <?= $row['nama_kategori'] ?></small>
            <p><?= $row['isi_berita']; ?></p>
        </div>
    </div>

</section>

<?php include 'includes/footer.php'; ?>

<?php 
include 'config/koneksi.php';

// Variabel dengan value statis
$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);
$nama_lengkap = "Administrator Website";

// query insert data
$query = "INSERT INTO users (username, email, password, nama_lengkap)
         VALUES ('$username', '$email', '$password', '$nama_lengkap')";

// eksekusi
if(mysqli_query($conn, $query))
{
    echo "Akun berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}

?>
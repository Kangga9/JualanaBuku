<?php 
session_start();

include "admin/koneksi.php";

$username = $_POST['name'];
$password = $_POST['pass'];

$query = "select * from tb_pelanggan where username='$username' and password='$password'";
$data = mysqli_query($conn, $query);

$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $row = mysqli_fetch_array($data);
    session_start();

    $_SESSION['id_pelanggan'] = $row['id_pelanggan'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['nama_pelanggan'] = $row['nama_pelanggan'];
    $_SESSION['no_telp'] = $row['no_telp'];
    $_SESSION['alamat'] = $row['alamat'];
    $_SESSION['email'] = $row['email'];
    header("location:index.php"); 
} else {
    header("location:index.php?p=login&pesan=gagal" );
}
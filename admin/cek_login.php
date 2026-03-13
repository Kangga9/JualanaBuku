<?php 
session_start();

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = "select * from tb_admin where username='$username' and password='$password'";
$data = mysqli_query($conn, $query);

$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $row = mysqli_fetch_array($data);
    session_start();
    $_SESSION['username'] = $row['username'];
    $_SESSION['hak'] = $row['hak_akses'];
    $_SESSION['nama_admin'] = $row['nama_admin'];
    header("location:index.php"); 
} else {
    header("location:login.php?pesan=gagal#".$username."#".$password);
}

    
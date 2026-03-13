<?php 
include "admin/koneksi.php";

//mengambil nilai pada form
$x1 = $_POST['nama'];
$x2 = $_POST['username'];
$x3 = $_POST['pass'];
$x6 = $_POST['alamat'];
$x7 = $_POST['hp'];
$x8 = $_POST['email'];

$sql = "insert into tb_pelanggan (nama_pelanggan,username, password, alamat,no_telp,email) values ('$x1','$x2', '$x3','$x6','$x7','$x8')";

echo $sql;
mysqli_query($conn, $sql);
header ("location:index.php?p=login");

?>
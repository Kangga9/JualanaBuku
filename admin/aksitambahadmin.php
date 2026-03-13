<?php 
include "koneksi.php";

//mengambil nilai pada form

$x2 = $_POST ['nama'];
$x3 = $_POST ['username'];
$x4 = $_POST ['password'];
$x5 = $_POST ['hak'];

//perintah insert
$sql = "insert into tb_admin (nama_admin, username, password, hak_akses) values ('$x2', '$x3',' $x4', '$x5')";

echo $sql;

mysqli_query($conn, $sql);
header ('location:index.php?p=admin');

?>
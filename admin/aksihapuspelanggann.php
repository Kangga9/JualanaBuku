<?php
include "koneksi.php";

$id = $_GET ['id'];
$sql = "delete from tb_pelanggan where id_pelanggan = '$id' ";
mysqli_query($conn, $sql);

header ('location:index.php?p=pelanggan');

?>
<?php
include "koneksi.php";

$id = $_GET ['id'];
$sql = "delete from tb_pemesanan where id_pemesanan = '$id' ";
mysqli_query($conn, $sql);

header ('location:index.php?p=pemesanan');

?>
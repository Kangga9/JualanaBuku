<?php
include "koneksi.php";

$id = $_GET ['id'];
$sql = "delete from tb_pembayaran where id_pembayaran = '$id' ";
mysqli_query($conn, $sql);

header ('location:index.php?p=pembayaran');

?>
<?php
include "koneksi.php";

$id = $_GET ['id'];
$sql = "delete from tb_buku where id_buku = '$id' ";
mysqli_query($conn, $sql);

header ('location:index.php?p=buku');

?>
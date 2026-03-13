<?php
include "koneksi.php";

$id = $_GET ['id'];
$sql = "delete from tb_admin where id_admin = '$id' ";
mysqli_query($conn, $sql);

header ('location:index.php?p=admin');

?>
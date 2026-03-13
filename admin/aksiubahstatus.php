<?php 
include "koneksi.php";

//mengambil nilai pada form

$x1 =  $_GET ['id'];


$query = "UPDATE tb_pemesanan SET 
status_pembayaran = 'Sudah Terbayar'
WHERE id_pemesanan = '$x1'";

echo $query;
mysqli_query($conn,$query);

header ('location:index.php?p=pemesanan');

?>
<?php 
include "koneksi.php";

//mengambil nilai pada form

$x1 =  $_POST ['id'];
$x2 =  $_POST ['nama'];
$x3 =  $_POST ['username'];
$x4 =  $_POST ['password'];
$x5 =  $_POST ['hak'];

$query = "UPDATE tb_admin SET 
nama_admin = '$x2',
username = '$x3',
password = '$x4',
hak_akses = '$x5'
WHERE id_admin = '$x1'";

echo $query;
mysqli_query($conn,$query);

header ('location:index.php?p=admin');

?>
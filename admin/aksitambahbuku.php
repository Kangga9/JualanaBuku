<?php 
include "koneksi.php";

//mengambil nilai pada form

$x2 = $_POST ['nama'];
$x3 = $_POST ['kategori'];
$x4 = $_POST ['harga'];
$x5 = $_POST ['stok'];
$x6 = $_POST ['admin'];
$foto = $_FILES ['foto']['name'];
$tmp = $_FILES ['foto']['tmp_name'];

// set patch folder tempat menyimpan foto
$path = "assets/img/" . $foto;

move_uploaded_file ($tmp,$path);// CEK APAKAH GAMBAR BERHASIL DI UPLOAD ATAU TIDAK

//perintah insert
$sql = "insert into tb_buku (nama_buku, kategori_buku, harga, stok_buku, id_admin, foto_buku) values ('$x2', '$x3',' $x4', '$x5', '1','$foto')";

echo $sql;

mysqli_query($conn, $sql);
header ('location:index.php?p=buku');

?>
<?php 
include "koneksi.php";

//mengambil nilai pada form

$x1 =  $_POST ['id'];
$x2 =  $_POST ['nama'];
$x3 =  $_POST ['kategori'];
$x4 =  $_POST ['harga'];
$x5 =  $_POST ['stok'];
$x6 = $_POST ['admin'];
$foto = $_FILES ['foto']['name'];
$tmp  = $_FILES ['foto']['tmp_name'];
 // set path folder tempat menyimpan foto
$path = "assets/img/" . $foto;


//query update
if(move_uploaded_file($tmp, $path)){
    $query = "UPDATE tb_buku SET 
    nama_buku = '$x2',
    kategori_buku = '$x3',
    harga = '$x4',
    stok_buku = '$x5',
    id_admin = '$x6',
    foto_buku = '$foto' 
    WHERE id_buku = '$x1'";
} else {
    $query = "UPDATE tb_buku SET 
    nama_buku = '$x2',
    kategori_buku = '$x3',
    harga = '$x4',
    stok_buku = '$x5',
    id_admin = '$x6'
    WHERE id_buku = '$x1'";
}

echo $query;
mysqli_query($conn,$query);

header ('location:index.php?p=buku');

?>
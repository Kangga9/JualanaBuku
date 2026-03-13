<?php

if(empty($_GET)){
    include "konten/dashboard.php";
}else if($_GET['p']=='dashboard'){
    include "konten/dashboard.php";
}else if($_GET['p']=='admin'){
    include "konten/admin.php";
}else if($_GET['p']=='buku'){
    include "konten/buku.php";
}else if($_GET['p']=='pelanggan'){
    include "konten/pelanggan.php";
}else if($_GET['p']=='pemesanan'){
    include "konten/pemesanan.php";
}else if($_GET['p']=='pembayaran'){
    include "konten/pembayaran.php";
}else if($_GET['p']=='tambahbuku'){
    include "konten/tambahbuku.php";
}else if($_GET['p']=='editbuku'){
    include "konten/editbuku.php";
}else if($_GET['p']=='tambahadmin'){
    include "konten/tambahadmin.php";
}else if($_GET['p']=='editadmin'){
    include "konten/editadmin.php";
}
?>
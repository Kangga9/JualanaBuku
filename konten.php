<?php

if(empty($_GET)){
    include "konten/beranda.php";
}else if($_GET['p']=='beranda'){
    include "konten/beranda.php";
}else if($_GET['p']=='about'){
    include "konten/about.php";
}else if($_GET['p']=='shop'){
    include "konten/shop.php";
}else if($_GET['p']=='kontak'){
    include "konten/kontak.php";
}else if($_GET['p']=='detail'){
    include "konten/detail.php";
}else if($_GET['p']=='login'){
    include "konten/login.php";
}else if($_GET['p']=='chart'){
    include "konten/chart.php";
}else if($_GET['p']=='nota'){
    include "konten/nota.php";
}else if($_GET['p']=='carabayar'){
    include "konten/carabayar.php";
}else if($_GET['p']=='konfirmasi'){
    include "konten/konfirmasi.php";
}
?>

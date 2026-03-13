<?php
    include "admin/koneksi.php";  
    session_start();  
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Shu.com - Jual Buku Terpercaya</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <link rel="icon" type="image/png"  href="img/logoshu.jpg" />
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="admin/assets/fontawesome-free-6.7.2-web/css/all.min.css" rel="stylesheet" />
</head>

<body>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <small><i class="fa fa-map-marker-alt me-2"></i>Jalan Kebo Iwa Gang II No 7/A</small>
                <small class="ms-4"><i class="fa fa-envelope me-2"></i>kangga777@gmail.co.id</small>
            </div>  
            <div class="col-lg-6 px-5 text-end">
                <small>Ikuti Kami :</small>
                <!-- <a class="text-body ms-3" href=""><i class="fab fa-facebook-f"></i></a> -->
                <a class="text-body ms-3" href="https://www.tiktok.com/@kangga9"><i class="fab fa-tiktok"></i></a>
                <!-- <a class="text-body ms-3" href=""><i class="fab fa-linkedin-in"></i></a> -->
                <a class="text-body ms-3" href="https://www.instagram.com/k_angga164/"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
            <a href="index.php?p=beranda" class="navbar-brand ms-4 ms-lg-0">
                <h1 cindex.php?p="about text-primary m-0"><span class="text-secondary">Shu</span>.com</h1>
            </a>
            <button tindex.php?p=testimoni class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="index.php?p=beranda" class="nav-item nav-link active">Beranda</a>
                    <a href="index.php?p=about" class="nav-item nav-link">Tentang Kami</a>
                    <a href="index.php?p=shop" class="nav-item nav-link">Toko</a>   
                    <a href="index.php?p=kontak" class="nav-item nav-link">Kontak Kami</a>
                </div>
                
                <div class="d-none d-lg-flex ms-2">
                    <?php if(@$_SESSION['nama_pelanggan']=='') { ?>
                    <a class="btn-sm-square bg-white rounded-circle ms-3" href="index.php?p=login">
                        <small class="fa fa-user text-body"></small>
                    </a>
                    <?php } else { ?>
                    <a class="btn-sm-square bg-white rounded-circle ms-3" href="logout.php">
                        <small class="fa fa-sign-out text-body" style="color: black;"></small>
                    </a>
                    <a class="btn-sm-square bg-white rounded-circle ms-3" href="">
                        <small class="fa fa-shopping-bag text-body"></small>
                    </a>
                    <?php } ?>
                </div> 
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Mainnyaa -->
    <?php include "konten.php" ?>
    

    <!-- Footer Start -->
    <div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h1 class="fw-bold text-primary mb-4"><span class="text-secondary">Shu</span>.com</h1>
                    <p style="text-align: center;">"Surga Buku Ada di Ujung Jari Anda!"</p>
                    <p style="text-align: justify;">"Jelajahi ribuan buku dengan mudah dan nikmati pengalaman berbelanja yang cepat, aman, dan nyaman."</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.tiktok.com/@kangga9"><i class="fab fa-tiktok"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.instagram.com/k_angga164/"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.youtube.com/@krisnaangga3806"><i class="fab fa-youtube"></i></a>
                        <!-- <a class="btn btn-square btn-outline-light rounded-circle me-0" href=""><i class="fab fa-linkedin-in"></i></a> -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Alamat</h4>
                    <p><i class="fa fa-map-marker-alt me-3"></i>Jalan Kebo Iwa Gang II No 7/A</p>
                    <p><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p><i class="fa fa-envelope me-3"></i>kangga777@gmail.co.id</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Quick Links</h4>
                    <a class="btn btn-link" href="">Tentang Kami</a>
                    <a class="btn btn-link" href="">Kontak Kami</a>
                    <a class="btn btn-link" href="">Toko</a>
                    <a class="btn btn-link" href="">Testimoni</a>
                    <a class="btn btn-link" href="">Chart</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Berita Baru</h4>
                    <p>Jika ingin mendapatkan berita lebih cepat dan diskon setiap hari , bisa Berlangganan pada kami</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Berlangganan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">Shu.com</a> Kangga, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/--> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
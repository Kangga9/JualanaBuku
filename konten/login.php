
<!DOCTYPE html>
<html >

<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link rel="shortcut icon" href="img/fav.png">
	<!-- Author Meta -->
	<meta name="author" content="CodePixar">
	<!-- Meta Description -->
	<meta name="description" content="">
	<!-- Meta Keyword -->
	<meta name="keywords" content="">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>Karma Shop</title>

	<!--
		CSS
		============================================= -->
	<link rel="stylesheet" href="css/linearicons.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/main.css">
	<link rel="stylesheet" href="css/anggaganteng.css">
</head>

<body>

	<!--================Login Box Area =================-->
	<section class="login_box_area section_gap">
		<div class="container" style="margin-top: 50px;">
			<div class="row">
				<div class="col-lg-6">
					<div class="login_box_img">
						<img class="img-fluid" src="img/logoshu.jpg" alt="" >
						<div class="hover">
						<h1 cindex.php?p="about text-primary m-0" style="color: white;" ><span class="text-secondary">Shu</span>.com</h1>
							<p>Belum punya akun ? Ayo Buat Akun Sekarang Bung !</p>

							<a href="#" onclick="document.getElementById('id01').style.display='block'" class="primary-btn" href="registration.html">Buat Akun</a>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="login_form_inner">
						<h3>Log in Customer</h3>
						<form action="cek_login.php" class="row login_form" method="post">
							<div class="col-md-12 form-group">
								<input type="text" class="form-control" id="name" name="name" placeholder="Username" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Username'">
							</div>
							<div class="col-md-12 form-group">
								<input type="password" class="form-control" id="name" name="pass" placeholder="Password" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Password'">
							</div>
							<div class="col-md-12 form-group">
							</div>
							<div class="col-md-12 form-group">
								<button type="submit" value="submit" class="primary-btn">Log In</button>
								<?php 
                            if(isset($_GET['pesan'])) {
                                if ($_GET['pesan'] == "gagal") {
                                    echo "KETIK PASSWORD YANG BENER WOYYY !";
                                } else if ($_GET['pesan'] == "logout") {
                                    echo "Anda Telah Berhasil Logout";
                                } else if ($_GET['pesan'] == "belum_login") {
                                    echo "EITTS HARUS LOGIN DULU BOY";
                                }
                            }
							?>
							</div>
						</form>
					</div>
				</div>
			</div>
			<!-- daftar -->
			<div id="id01" class="modal">
			<span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
			<div class="modal-content">
			<form  action="aksi_tambah_daftar.php" method="post" enctype="multipart/form-data">
				<div class="containery">
				<h1 style="text-align:center">DAFTAR AKUN PELANGGAN</h1>
				<p style="text-align:center" >Kamu Keren Bung</p>
				<hr>
				<label for="nama"><b>Nama</b></label>
				<input type="text" placeholder="Masukkan nama anda!" name="nama" required class="dftr">

				<label for="username"><b>Username</b></label>
				<input type="text" placeholder="Masukkan username anda!" name="username" required class="dftr">
								
				<label for="pass"><b>Password</b></label>
				<input type="password" placeholder="Masukkan Password" name="pass" class="dftr" required>

				<label for="hp"><b>Telphone</b></label>
				<input type="number" placeholder="+62" name="hp" class="dftr" required>
				
				<label for="alamat"><b>Alamat</b></label>
				<textarea name="alamat" id="" class="text-area" placeholder="Kabupaten(), Kota(), Nama jalan(), no. rumah. Masukkan data dengan jelas dan spesifik"></textarea>
				
				<label for="Email"><b>Email</b></label>
				<input type="email" placeholder="Masukkan Email anda!" name="email" required class="dftr">
				
				<div class="clearfix">
					<input type="submit" value="Daftar"class="signupbtn" >
					<br>
					<button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">CANCEL</button>
				</div>
				</div>
			</form>
			</div>
			</div>
		</div>
	</section>
	
	
</body>

</html>
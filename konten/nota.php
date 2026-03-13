<?php
	include "admin/koneksi.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="images/logo.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

		<!-- Bootstrap CSS -->
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
		<link href="css/tiny-slider.css" rel="stylesheet">
		<link href="css/style.css" rel="stylesheet">
        <link rel="stylesheet" href="css/anggaganteng.css">
		<title>Shu.com solusi berbelanja Buku dengan mudah</title>
	</head>

	<body>
    
    <!-- nota -->
    <?php
        $ambil = $conn->query("SELECT * FROM tb_pemesanan INNER JOIN tb_pelanggan ON tb_pemesanan.id_pelanggan=tb_pelanggan.id_pelanggan WHERE id_pemesanan = '$_GET[id]'");
        $detail = $ambil->fetch_assoc(); 
    ?>
    <div class="nota">
        <div class="box-nota">
            <h4>DETAIL TAGIHAN</h4>
            <table>
                <tr>
                    <td>ID Tagihan</td>
                    <td>:</td>
                    <td><?= $detail['id_pemesanan'] ?></td>
                </tr>
                <tr>
                    <td>Atas Nama</td>
                    <td>:</td>
                    <td><?= $detail['nama_pelanggan'] ?></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>:</td>
                    <td>Transfer Bank</td>
                </tr>
                <tr>
                    <td>Tanggal Tagihan</td>
                    <td>:</td>
                    <td><?= $detail['tanggal_pemesanan'] ?></td>
                </tr>
                <tr>
                    <td>Batas Pembayaran</td>
                    <td>:</td>
                    <td>24 Jam</td>
                </tr>
            </table>
        </div> 
<br> <br> <br>
        <div class="box-nota">
            <h4>STATUS TAGIHAN</h4>
            <div class="wait"><p>Menunggu Pembayaran</p></div>
            <h6>Saat ini status tagihan anda sedang menunggu proses pembayaran
                <br> Silahkan klik tombol Lakukan Pembayaran untuk panduan melakukan pembayaran  </h6>
            <br> <br>
            <h5 style="text-align:center">- Shu.com -</h5>
        </div>
<br> <br> <br>    
        <div class="total">
            <h4>Total Yang Harus Di Bayar</h4>
            <p>Rp. <?= number_format($detail['total_harga_pemesanan']); ?></p>
        </div>
 <br> <br> <br> 

        <div class="pil">
            <table>
                <tr>
                    <td> <div class="pil1"><a href="index.php?p=carabayar&id=<?= $detail['id_pemesanan'] ?>">Lakukan Pembayaran</a> </div> </td>
                    <td> <div class="pil2"><a href="index.php?p=konfirmasi&id=<?= $detail['id_pemesanan'] ?>">Konfirmasi Pembayaran</a> </div> </td>
                </tr>
            </table>
        </div>

    </div>
    <!-- batas nota -->
</body>
</html>
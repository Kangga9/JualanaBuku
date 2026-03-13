<?php

    include "admin/koneksi.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail-pembayaran</title>
    <link rel="stylesheet" href="css/anggaganteng.css" type="text/css">
    <link rel="stylesheet" href="asset/fontawesome-free-5.7.2-web/css/all.css" type="text/css">
    <link rel="icon" type="image/png"  href="asset/image/lk.png" />
</head>
<body>
    <!-- nota -->
    <?php
        $ambil = $conn->query("SELECT * FROM tb_pemesanan INNER JOIN tb_pelanggan ON tb_pemesanan.id_pelanggan=tb_pelanggan.id_pelanggan WHERE id_pemesanan = '$_GET[id]'");
        $detail = $ambil->fetch_assoc(); 
    ?>
    <div class="nota1">
        <div class="konfir"> 
            <p> Konfirmasi metode pembayaran melalui <b> Transfer Bank</b> dilakukan secara otomatis(5 - 10 menit setelah transfer), jam online konfirmasi otomatis <b>05:00 - 21:00 WITA,</b>  bagi anda yang melakukan transfer diatas jam 21:00 WITA, akan diproses keesokan harinya pukul <b>05:00 WITA</b>  </p>
        </div>
        <br> <br> <br>
        <div class="box-nota">
            <div class="p">
            <p>Jumlah yang harus di transfer</p>
            <p> <b>(Harap sesuai nominal)</b> </p>
            <h2>Rp. <?= number_format($detail['total_harga_pemesanan']); ?></h2>
            </div>
            <h4>Silahkan transfer ke salah satu rekening dibawah ini.</h4>
        </div>
        <br> <br> <br>
        <div class="cont">
        <div class="row">
            <div class="col-4 col-m-12 col-s-12">
                <div class="bank">
                    <img src="asset/image/bca.png" alt="">
                    <table>
                        <tr>
                            <td>Bank</td>
                            <td>:</td>
                            <td>BCA</td>
                        </tr>
                        <tr>
                            <td>No. Rekening</td>
                            <td>:</td>
                            <td> <a href="">10204777454</a> </td>
                        </tr>
                        <tr>
                            <td>Atas Nama</td>
                            <td>:</td>
                            <td>Miseri Cordias Domini</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-4 col-m-12 col-s-12">
                <div class="bank">
                    <img src="asset/image/mandiri.png" alt="">
                    <table>
                        <tr>
                            <td>Bank</td>
                            <td>:</td>
                            <td>Mandiri</td>
                        </tr>
                        <tr>
                            <td>No. Rekening</td>
                            <td>:</td>
                            <td> <a href="">10204777454</a> </td>
                        </tr>
                        <tr>
                            <td>Atas Nama</td>
                            <td>:</td>
                            <td>Juniawati Ni Kadek</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-4 col-m-12 col-s-12">
            <div class="bank">
                    <img src="asset/image/bni.png" alt="">
                    <table>
                        <tr>
                            <td>Bank</td>
                            <td>:</td>
                            <td>BNI</td>
                        </tr>
                        <tr>
                            <td>No. Rekening</td>
                            <td>:</td>
                            <td> <a href="">10204777454</a> </td>
                        </tr>
                        <tr>
                            <td>Atas Nama</td>
                            <td>:</td>
                            <td>Krisna Angga Wiryana</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        </div>
        <br> <br> <br>
        <div class="konfir1"> 
            <p> <b>HARAP BACA PENTING! </b> <br>  <br>* Mohon transfer sesuai jumlah yang tertera <b>(tidak lebih atau tidak kurang),</b>  ini bertujuan agar kami bisa melakukan pengecekan secara otomatis bahwa memang kamu sudah transfer. Terimakasih.  </p>
        </div>
        <br> <br> 
        <div class="konfir"> 
            <p> * Jika kamu salah <b>nominal</b> transfer, harap segera kontak kami melalui chat whatsapp dibawah ini dengan menyertakan screenshoot bukti transfer dan ID Tagihan. </p>
        </div>
        <br> <br> <br>
        
        <div class="pil">
            <table>
                <tr>
                    <td> <div class="pil2"><a href="https://api.whatsapp.com/send?phone=6285237022350"> <i class="fab fa-whatsapp"></i> Chat whatsapp</a> </div> </td>
                </tr> 
                <tr>
                    <td> <br><div class="pil1"><a href="index.php?p=nota&id=<?= $detail['id_pemesanan'] ?>"> <i class="fa fa-home"></i> Kembali</a> </div> </td>
                </tr>
            </table>
        </div>
    </div>
    <!-- batas nota -->
</body>
</html>
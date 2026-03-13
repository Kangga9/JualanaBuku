<?php
    include "admin/koneksi.php";
?>

<?php
    $id_pem = $_GET['id'];
    $ambil = $conn->query ("SELECT * FROM tb_pemesanan WHERE id_pemesanan = '$id_pem'");
    $detpem = $ambil->fetch_assoc ();

    $id_pelanggan_beli = $detpem['id_pelanggan'];
    $id_pelanggan_login = $_SESSION['id_pelanggan'];

    if ($id_pelanggan_login !== $id_pelanggan_beli) {
        echo "<script>alert('Jangan Nakal');</script>";
        echo "<script>location='index.php';</script>";
        exit();
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Bayar</title>
    <link rel="stylesheet" href="css/anggaganteng.css" type="text/css">
    <link rel="stylesheet" href="assets/fontawesome-free-5.7.2-web/css/all.css" type="text/css">
    <link rel="icon" type="image/png"  href="asset/image/lk.png" />
</head>
<body>
    
      
    <!-- batas menubar -->
<!-- konfirmasi -->
<div class="confirm">
    <div class="detil-konfirm">
        <h1>Konfirmasi Pembayaran</h1>
        
        <form method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td><label for="id">ID Tagihan</label></td>
                    <td>:</td>
                    <td>
                        <input type="text" name="id" id="" placeholder="Masukkan ID Tagihan anda!" class="payment-confirm" value="<?= $detpem['id_pemesanan'] ?>" readonly>
                    </td>
                </tr>
                <tr>
                    <td><label for="id">Nama Penyetor</label></td>
                    <td>:</td>
                    <td>
                        <input type="text" name="nama" id="" placeholder="Masukkan Nama Lengkap anda!" class="payment-confirm" >
                    </td>
                </tr>
                <tr>
                    <td><label for="rekening">Rekening Tujuan Transfer</label></td>
                    <td>:</td>
                    <td>
                    <select name="bank" id="" class="payment-confirm">
                        <option value="-">--Klik untuk memilih Rekening Tujuan--</option>
                        <option value="bca">BCA</option>
                        <option value="bni">BNI</option>
                        <option value="mandiri">MANDIRI</option>
                    </select>
                    </td>
                </tr > 
                <tr>
                    <td><label for="jumlah">Jumlah</label></td>
                    <td>:</td>
                    <td>
                    <input type="text" name="jumlah" id="" placeholder="Rp.<?= number_format( $detpem['total_harga_pemesanan']); ?> (KETIK ULANG ANGKA)" class="payment-confirm" value="" >
                    </td>
                </tr>
                <tr>
                    <td><label for="foto">Pilih Foto</label></td>
                    <td>:</td>
                    <td>
                        <input type="file" name="bukti" id="" class="payment-confirms">
                    </td>   
                </tr>
                <tr>
                    <td colspan="3">
                        <button name="kirim" class="send-confirm" >   
                            Konfirmasi
                        </button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
<?php
    if (isset($_POST["kirim"])) {
        $namabukti = $_FILES["bukti"]["name"];
        $lokasibukti = $_FILES["bukti"]["tmp_name"];
        $namafiks = date("YmdHis").$namabukti;
        move_uploaded_file ($lokasibukti , "buktipembayaran/$namafiks");





        $nama = $_POST["nama"];
        $bank = $_POST["bank"];
        $jumlah = $_POST["jumlah"];
        $tanggal = date("Y-m-d");

        $conn->query ("INSERT INTO tb_pembayaran (no_invoice,nama_penyetor,metode_pembayaran,total_pembayaran,tanggal_pembayaran,bukti_pembayaran) VALUES ('$id_pem','$nama','$bank','$jumlah','$tanggal','$namafiks')");

        $conn->query("UPDATE tb_pemesanan SET status_pembayaran = 'PROSESS' WHERE id_pemesanan ='$id_pem'");

        echo "<script>alert('Terima Kasih Telah Mengirim Bukti Pembayaran');</script>";
        echo "<script>location='index.php';</script>";
        exit();
    }
?>
<!-- batas konfirmasi -->
</body>
</html>
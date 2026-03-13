<?php
    include "admin/koneksi.php";
    session_start();
                                
    $id_pelanggan = $_SESSION['id_pelanggan'];
    $tanggal_pembelian = date("Y-m-d");

    $total_pembelian = $_POST['harga'];  

    $pemasukan = "INSERT INTO tb_pemesanan (id_pelanggan , tanggal_pemesanan , total_harga_pemesanan , status_pembayaran) VALUES ('$id_pelanggan' , '$tanggal_pembelian' , '$total_pembelian' , 'Belum Bayar')";
    $pemasukan_data = mysqli_query($conn,$pemasukan);
    
    $id_pembelian_baru = $conn->insert_id;

    foreach ($_SESSION['keranjang'] as $id_barang => $jumlah) {
        $pemasukan_pembelian = "INSERT INTO tb_order ( id_pemesanan , id_pelanggan , id_buku , Jumlah_order) VALUES ( '$id_pembelian_baru' , '$id_pelanggan' , '$id_barang' , '$jumlah')";
        $pemasukan_pembelian_baru = mysqli_query($conn, $pemasukan_pembelian);
    }


    // Mendapatkan nomor invoice terakhir
    $stmt = $conn->query("SELECT nama_invoice FROM tb_invoice ORDER BY no_invoice DESC LIMIT 1");
    $lastInvoice = mysqli_fetch_assoc ($stmt);

    // Jika tidak ada invoice sebelumnya, mulai dari nomor 1
    if ($lastInvoice) {
        $lastNumber = (int) substr($lastInvoice['nama_invoice'], -4); // Ambil 4 digit terakhir
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    // Format nomor invoice baru
    $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($newNumber, 4, '0');

    // Simpan invoice baru ke database
    $stmt = "INSERT INTO tb_invoice ( nama_invoice , id_pelanggan , id_pemesanan) VALUES ( '$invoiceNumber' , '$id_pelanggan' , '$id_pembelian_baru')";
    $buatinvoice = mysqli_query($conn, $stmt);

    unset ($_SESSION['keranjang']);

    header ("location: index.php?p=nota&id=$id_pembelian_baru");
                                
?>
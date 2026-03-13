<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart - Shu.com</title>
    <link rel="stylesheet" href="css/anjay.css">
</head>

<!-- Start Hero Section -->
<div class="hero" style="margin-top: 120px; ">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Cart</h1>
                </div>
            </div>
            <div class="col-lg-7">
                
            </div>
        </div>
    </div>
</div>
<!-- End Hero Section -->



<div class="untree_co-section before-footer-section">
    <div class="container" style="text-align: center;">
        <div class="row mb-5">
        <form class="col-md-12" method="post">
            <div class="site-blocks-table">
            <table class="table">
                <thead>
                <tr>
                    <th>No</th>
                    <th class="product-thumbnail">Image</th>
                    <th class="product-name">Product</th>
                    <th class="product-price">Price</th>
                    <th class="product-quantity">Quantity</th>
                    <th class="product-total">Total</th>
                    <th class="product-remove">Remove</th>
                </tr>
                </thead>
                <tbody>
                    <?php
                        if(@$_SESSION['keranjang']=='') {
                    ?>
                    <tr>
                        <td colspan="6" style="text-align: center; font-size:2vw; padding:40px; color:black; font-family:Arial, Helvetica, sans-serif; font-style:normal;">
                                Belum Ada Keranjang 
                        </td>
                    </tr>
                    <?php
							}else {
                    ?>
                        <?php $no = 1; ?>
                        <?php $total_belanja = 0 ?>
                        <?php foreach ($_SESSION['keranjang'] as $id_barang	=> $jumlah ) : ?>
                        <?php 
                            $query = "SELECT * FROM tb_buku  WHERE id_buku = $id_barang";
                            $ambil = mysqli_query($conn , $query);
                            $pecah = mysqli_fetch_assoc ($ambil);
                            $subharga = $pecah['harga'] * $jumlah;
                            
                        ?>
                    <tr style="text-align: center;">
                        <td><?= $no++ ?></td>
                        <td class="product-thumbnail">
                        <img src="admin/assets/img/<?= $pecah['foto_buku'] ?>" alt="Image" class="img-fluid">
                        </td>
                        <td class="product-name">
                        <h2 class="h5 text-black"><?= $pecah['nama_buku'] ?></h2>
                        </td>
                        <td>Rp.<?= number_format($pecah['harga']) ?></td>
                        <td>
                        <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width: 120px; text-align:center">
                            <?= $jumlah ?>
                        </div>

                        </td>
                        <td>Rp.<?= number_format($subharga) ?></td>
                        <td><a href="hapus_keranjang.php?id=<?= $id_barang; ?>" class="btn btn-black btn-sm">X</a></td>
                    </tr>
                        <?php $no++; ?>
                        <?php $total_belanja += $subharga;?>
                    <?php endforeach ?>
                    <?php
							}
                    ?>
                </tbody>
            </table>
            </div>
        </form>
        </div>

        <div class="row">
            <div class="col-md-6">
            <div class="row mb-5">
                <div class="col-md-6">
                    <a href="index.php">
                        <button class="btn btn-outline-black btn-sm btn-block">Lanjut Belanja</button>
                    </a>
                    
                </div>
            </div>
        </div>
        <div class="col-md-6 pl-5">
            <div class="row justify-content-end">
                <div class="col-md-7">
                    <div class="row">
                        <div class="col-md-12 text-right border-bottom mb-5">
                            <h3 class="text-black h4 text-uppercase">Cart Totals</h3>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <span class="text-black">Subtotal</span>
                        </div>
                        <div class="col-md-6 text-right">
                                <strong class="text-black">Rp. <?= number_format($total_belanja) ?></strong>
                            </div>
                        </div>
                        
                        <form action="aksi_checkout.php" method="post">
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <span class="text-black">Total</span>
                            </div>
                            <div class="col-md-6 text-right">
                                <strong class="text-black">Rp. <?= number_format($total_belanja) ?></strong>
                            </div>
                        </div>
                        <div class="row">
                            <form action="aksi_checkout.php" method="post">
                                <input type="hidden" name="harga" value="<?= $total_belanja ?>">
                                <div class="col-md-12">
                                    <button type="submit"  class="btn btn-black btn-lg" name="checkout" >Yakin Checkout</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
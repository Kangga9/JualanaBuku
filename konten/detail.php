<?php
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_buku where id_buku = '$id' "; 
    $sql = mysqli_query ($conn, $query);
    $row = mysqli_fetch_array ($sql);

?>

<!-- Open Content -->
<section class="bg-light">
    <div class="container pb-5" style="margin-top: 100px;">
        <div class="row">
            <div class="col-lg-5 mt-5">
                <div class="card mb-3">
                    <img class="card-img img-fluid" src="admin/assets/img/<?= $row['foto_buku']; ?>" alt="Card image cap" id="product-detail">
                </div>
                
            </div>
            <!-- col end -->
            <div class="col-lg-7 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h2"><?= $row['nama_buku']; ?></h1>
                        <p class="h3 py-2">Rp. <?= number_format($row['harga'], 2, ",", "."); ?></p>
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <h6>Kategori Buku :</h6>
                            </li>
                            <li class="list-inline-item">
                                <p class="text-muted"><strong><?= $row['kategori_buku']; ?></strong></p>
                            </li>
                            <li><a style="text-decoration: none; color: green;" href="https://api.whatsapp.com/send?phone=6285237022350"> <i class="fab fa-whatsapp" ></i> CHAT </a></li>
                        </ul>

                        <h6>Deskripsi : </h6>
                        <p><?= $row['deskripsi'] ?></p>

                        <?php 
                        if(@$_SESSION['nama_pelanggan']=='') {
                                $link = 'index.php?p=login';
                            }else {
                                echo "";
                                $link = 'beli.php?id='.$row['id_buku'];
                            }
                        ?>
                        <form action="<?= $link ?>" method="POST">
                            <input type="hidden" name="product-title" value="Activewear">
                            <div class="row">
                                <div class="col-auto">
                                    <ul class="list-inline pb-3">
                                        <li class="list-inline-item">Stok : <?= $row['stok_buku'] ?> </li>
                                    </ul>
                                </div>
                                <div class="col-auto">
                                    
                                </div>
                                
                            </div>
                            <div class="row pb-3">
                                <div class="col d-grid">
                                    <button type="submit" class="btn btn-info btn-lg" style="color: white;" name="submit" value="buy">Tambahkan Ke Keranjang</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Close Content -->

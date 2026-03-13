<!-- Product Start -->


<div class="container-xxl py-5">
    <div class="container" style="margin-top: 90px;">
        <div class="row g-0 gx-5 align-items-end">
            <div class="col-lg-6">
                <div class="section-header text-start mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                    <h1 class="display-5 mb-3">Produk Kami</h1>
                    <p>Produk buku kami sangat berkualitas , ori dan pengiriman kami sangat daapt dipercaya.</p>
                </div>
            </div>
            <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show p-0 active">
                <div class="row">
                        <?php
                            $query = "SELECT * FROM tb_buku";
                            $result = $conn->query($query);
                            
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    // Cara benar untuk mencetak data
                        ?>
                        <div class="col-4 wow slideInRight" data-wow-delay="0.1s">
                            
                            <div class="product-item" style="margin:10px;">
                                <div class="position-relative bg-light">
                                    <img class="img-fluid w-100" src="admin/assets/img/<?= $row['foto_buku'] ?>" alt="" style="height: 200px;">
                                    <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?= $row['kategori_buku'] ?></div>
                                </div>
                                <div class="text-center p-4">
                                    <a class="h5 mb-2" href=""><?= $row['nama_buku'] ?></a>
                                    <hr>
                                    <p>Rp.<span class="text-primary me-1"><?= number_format($row['harga']) ?></span></p>
                                    <p></p>
                                </div>   
                                <div class="d-flex border-top">
                                    <small class="w-50 text-center border-end py-2">
                                        <a class="text-body" href="index.php?p=detail&id=<?= $row['id_buku'] ?>"><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                    </small>
                                    <?php 
                                    if(@$_SESSION['nama_pelanggan']=='') {
                                            $link = 'index.php?p=login';
                                        }else {
                                            echo "";
                                            $link = 'beli.php?id='.$row['id_buku'];
                                        }
                                    ?>
                                    <small class="w-50 text-center py-2">
                                        <a class="text-body" href="<?= $link ?>"><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php
                                }
                            } else {
                                echo "Error: " . $mysqli->error;
                            }
                            
                        ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product End -->
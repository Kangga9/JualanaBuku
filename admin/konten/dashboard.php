<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                    <?php
                        $query="SELECT * FROM tb_pelanggan";
                        $sql = mysqli_query($conn,$query);
                        $count=mysqli_num_rows($sql)
                    ?>
                <div class="card-body">Pelanggan</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a href=""></a>
                    <div class="small text-white"><span>Total</span> <i class="fas fa-equals"></i> <?= $count ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <?php
                    $query="SELECT * FROM tb_buku";
                    $sql = mysqli_query($conn,$query);
                    $count=mysqli_num_rows($sql)
                ?>
                <div class="card-body">Buku</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a href=""></a>
                    <div class="small text-white"><span>Total</span> <i class="fas fa-equals"></i> <?= $count ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <?php
                    $query="SELECT * FROM tb_pemesanan";
                    $sql = mysqli_query($conn,$query);
                    $count=mysqli_num_rows($sql)
                ?>
                <div class="card-body">Pemesanan</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a href=""></a>
                    <div class="small text-white"><span>Total</span> <i class="fas fa-equals"></i> <?= $count ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <?php
                    $query="SELECT * FROM tb_pembayaran";
                    $sql = mysqli_query($conn,$query);
                    $count=mysqli_num_rows($sql)
                
                ?>
                <div class="card-body">Pembayaran</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a href=""></a>
                    <div class="small text-white"><span>Total</span> <i class="fas fa-equals"></i> <?= $count ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
            <li class="breadcrumb-item">Charts</li>
        </ol>
        <div class="chart-container">
            <div class="chart">
                <?php
                // Data untuk chart
                $data = [
                    "Jan" => 50,
                    "Feb" => 10,
                    "Mar" => 150,
                    "Apr" => 100,
                    "May" => 200,
                    "Jun" => 175
                ];

                // Menampilkan bar berdasarkan data
                foreach ($data as $label => $value) {
                    echo '<div class="bar" style="height: ' . $value . 'px;">
                            <span>' . $value . '</span>
                        </div>';
                }
                ?>
            </div>

            <div class="x-axis">
                <?php
                // Menampilkan label sumbu-x
                foreach ($data as $label => $value) {
                    echo '<span>' . $label . '</span>';
                }
                ?>
            </div>
        </div>
    </div> 
</div>
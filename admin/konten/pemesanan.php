<div class="container-fluid px-4">
    <h1 class="mt-4">Pemesanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li><li class="breadcrumb-item">Pemesanan</li>
    </ol>
    <div class="card mb-4">
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Pemesanan
        </div>
        <div class="card-body">
            <div class="tablebarang"> 
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Buku</th>
                            <th>Harga Buku</th>
                            <th>Jumlah Buku</th>
                            <th>Sub Total</th>
                            <th>Status</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <?php  
                        $query="SELECT * FROM tb_pemesanan INNER JOIN tb_order on tb_order.id_pemesanan=tb_pemesanan.id_pemesanan inner join tb_buku on tb_buku.id_buku = tb_order.id_buku INNER JOIN tb_pelanggan on tb_pelanggan.id_pelanggan = tb_pemesanan.id_pelanggan";
                        $sql = mysqli_query($conn, $query);
                    ?>
                    <?php while ($row = mysqli_fetch_array($sql)) :?>
                    <tbody>
                        <tr>
                            <td><?= $row['id_pemesanan'] ?></td>
                            <td><?= $row['nama_pelanggan'] ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td>Rp.<?= number_format($row['harga']) ?></td>
                            <td><?= $row['Jumlah_order'] ?></td>
                            <td>Rp.<?= number_format($row['Jumlah_order'] * $row['harga']) ?></td>
                            <td><?= $row['status_pembayaran'] ?></td>
                            <td>
                                <a href="index.php?p=buku&id=<?= $row['id_pemesanan']; ?>"> <i class=""></i> Cetak</a>
                            </td>
                            <td>
                            <a href="aksihapuspemesanan.php?id=<?= $row['id_pemesanan']; ?>" onclick=" return confirm ( 'Hapus Riwayat pemesanan?' )"> <i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    </tbody>
                    <?php endwhile ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <h1 class="mt-4">Pembayaran</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li><li class="breadcrumb-item">Pembayaran</li>
    </ol>
    <div class="card mb-4">
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Pembayaran
        </div>
        <div class="card-body">
            <div class="tablebarang"> 
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penyetor</th>
                            <th>Bukti Pembayaran</th>
                            <th>Invoice</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <?php  
                        $query="SELECT * FROM tb_pembayaran  INNER JOIN  tb_invoice on tb_invoice.no_invoice=tb_pembayaran.no_invoice INNER JOIN tb_pelanggan on tb_pelanggan.id_pelanggan = tb_invoice.id_pelanggan inner join tb_pemesanan on tb_pemesanan.id_pemesanan=tb_invoice.id_pemesanan";
                        $sql = mysqli_query($conn, $query);
                    ?>
                    <?php while ($row = mysqli_fetch_array($sql)) :?>
                    <tbody>
                        <tr>
                            <td><?= $row['id_pembayaran'] ?></td>
                            <td><?= $row['nama_penyetor'] ?></td>
                            <td>
                                <button class="btn btn-info" style="color: black;" id="show-popup">Lihat Bukti</button>
                                <div id="popup">
                                    <div class="popup-content">
                                        <img src="../buktipembayaran/<?= $row['bukti_pembayaran'] ?>" alt="" style="width: 100%; height:auto; "><br>
                                        <button class="close-btn" id="close-popup">Tutup</button>
                                    </div>
                                </div>
                                <script>
                                    // Mengontrol popup menggunakan JavaScript
                                    const popup = document.getElementById('popup');
                                    const showPopupBtn = document.getElementById('show-popup');
                                    const closePopupBtn = document.getElementById('close-popup');

                                    // Tampilkan popup
                                    showPopupBtn.addEventListener('click', () => {
                                        popup.style.display = 'flex';
                                    });

                                    // Tutup popup
                                    closePopupBtn.addEventListener('click', () => {
                                        popup.style.display = 'none';
                                    });
                                </script>
                            </td>
                            <td><?= $row['nama_invoice'] ?></td>
                            <td><?= $row['total_pembayaran'] ?></td>
                            <td><?= $row['metode_pembayaran'] ?></td>
                            <?php if($row['status_pembayaran'] != 'Sudah Terbayar') { ?>
                                <td><a href="aksiubahstatus.php?id=<?= $row['id_pemesanan']; ?>"> <i class=""></i> Approve</a></td>
                                <td><a href="aksihapuspembayaran.php?id=<?= $row['id_pembayaran']; ?>" onclick=" return confirm ( 'Hapus Riwayat pemesanan?' )"> <i class="fa fa-trash"></i> Hapus</a></td>
                            <?php } else { ?>
                            
                            <td>
                            <a href="aksihapuspembayaran.php?id=<?= $row['id_pembayaran']; ?>" onclick=" return confirm ( 'Hapus Riwayat pemesanan?' )"> <i class="fa fa-trash"></i> Hapus</a>
                            </td>
                            <?php } ?>
                        </tr>
                    </tbody>
                    <?php endwhile ?>
                </table>
            </div>
        </div>
    </div>
</div>

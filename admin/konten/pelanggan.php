<div class="container-fluid px-4">
    <h1 class="mt-4">Pelanggan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li><li class="breadcrumb-item">Pelanggan</li>
    </ol>
    <div class="card mb-4">
        
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Pelanggan
        </div>
        <div class="card-body">
            <div class="tablebarang"> 
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>No Telp</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <?php  
                        $query="SELECT * FROM tb_pelanggan";
                        $sql = mysqli_query($conn, $query);
                    ?>
                    <?php while ($row = mysqli_fetch_array($sql)) :?>
                    <tbody>
                        <tr>
                            <td><?= $row['id_pelanggan'] ?></td>
                            <td><?= $row['nama_pelanggan'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['password'] ?></td>
                            <td><?= $row['no_telp'] ?></td>
                            <td><?= $row['alamat'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td>
                            <a href="aksihapuspelanggan.php?id=<?= $row['id_pelanggan']; ?>" onclick=" return confirm ( 'Hapus data admin?' )"> <i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    </tbody>
                    <?php endwhile ?>
                </table>
            </div>
        </div>
    </div>
</div>

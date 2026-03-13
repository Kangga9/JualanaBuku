<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li><li class="breadcrumb-item">Buku</li>
    </ol>
    <div class="card mb-4">
        <div class="card-body">
            <button type="button" class="btn btn-outline-primary">
                <a href="index.php?p=tambahbuku" style="text-decoration: none; color:black;">Tambah Buku</a>
            </button>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Buku
        </div>
        <div class="card-body">
            <div class="tablebarang"> 
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Foto</th>
                            <th>Admin</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <?php  
                        $query="SELECT * FROM tb_buku inner join tb_admin on tb_buku.id_admin=tb_admin.id_admin";
                        $sql = mysqli_query($conn, $query);
                    ?>
                    <?php while ($row = mysqli_fetch_array($sql)) :?>
                    <tbody>
                        <tr>
                            <td><?= $row['id_buku'] ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['kategori_buku'] ?></td>
                            <td><?= $row['harga'] ?></td>
                            <td><?= $row['stok_buku'] ?></td>
                            <td><img src="assets/img/<?= $row['foto_buku'] ?>" alt="" style="width: 80px; height:80px;"></td>
                            <td><?= $row['nama_admin'] ?></td>
                            <td>
                                <a href="index.php?p=editbuku&id=<?= $row['id_buku']; ?>"> <i class="fa fa-trash"></i> Edit</a>
                            </td>
                            <td>
                            <a href="aksihapusbuku.php?id=<?= $row['id_buku']; ?>" onclick=" return confirm ( 'Stoknya dah habis yaa T_T' )"> <i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    </tbody>
                    <?php endwhile ?>
                </table>
            </div>
        </div>
    </div>
</div>

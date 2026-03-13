<div class="container-fluid px-4">
    <h1 class="mt-4">Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li><li class="breadcrumb-item">Admin</li>
    </ol>
    <div class="card mb-4">
        <div class="card-body">
            <button type="button" class="btn btn-outline-primary">
                <a href="index.php?p=tambahadmin" style="text-decoration: none; color:black;">Tambah Admin</a>
            </button>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Admin
        </div>
        <div class="card-body">
            <div class="tablebarang"> 
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Admin</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Hak Akses</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <?php  
                        $query="SELECT * FROM tb_admin";
                        $sql = mysqli_query($conn, $query);
                    ?>
                    <?php while ($row = mysqli_fetch_array($sql)) :?>
                    <tbody>
                        <tr>
                            <td><?= $row['id_admin'] ?></td>
                            <td><?= $row['nama_admin'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['password'] ?></td>
                            <td><?= $row['hak_akses'] ?></td>
                            <td>
                                <a href="index.php?p=editadmin&id=<?= $row['id_admin']; ?>"> <i class="fa fa-trash"></i> Edit</a>
                            </td>
                            <td>
                            <a href="aksihapusadmin.php?id=<?= $row['id_admin']; ?>" onclick=" return confirm ( 'Hapus data admin?' )"> <i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    </tbody>
                    <?php endwhile ?>
                </table>
            </div>
        </div>
    </div>
</div>

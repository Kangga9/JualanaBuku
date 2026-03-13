<?php
    include "koneksi.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_buku where id_buku = '$id' "; 
    $sql = mysqli_query ($conn, $query);
    $row = mysqli_fetch_array ($sql);

?>

<div class="barang-tambah">
    <h2>Edit Buku</h2>
    <hr>

    <div class="form-barang">
        <form action="aksieditbuku.php" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td></td>
                    <td><input type="hidden" size="30" name="id" placeholder = "" required readonly value="<?= $row['id_buku']; ?>" class = "input-barang"></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Nama Buku</label></td>
                    <td><input type="text" required name="nama" class="input-barang" placeholder="" value="<?= $row['nama_buku']; ?>"></td>
                </tr>

                <tr>
                    <td class="input-label">Kategori Buku</td>
                    <td>
                        <select name="kategori" id="" required class = "input-barang" value="<?= $row['kategori_buku']; ?>">
                            <option value="<?= $row['kategori_buku']; ?>"><?= $row['kategori_buku']; ?></option>
                            <option value="Novel">Novel</option>
                            <option value="Novel">Manga</option>
                            <option value="Novel">Pendidikan</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td class="input-label"><label>Harga Buku</label></td>
                    <td><input type="text" required name="harga" class="input-barang" placeholder="" value="<?= $row['harga']; ?>"></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Stok Buku</label></td>
                    <td><input type="text" required name="stok" class="input-barang" placeholder="" value="<?= $row['stok_buku']; ?>"></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Id Admin</label></td>
                    <td><input type="text" name="admin" class="input-barang" placeholder="1" value="<?= $row['id_admin']; ?>"></td>
                </tr>           
                <tr>
                    <td></td>
                    <td><img src="asset/img/<?= $row['foto_buku'] ?>" alt="" width="80px" height="80px"></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Foto</label></td>
                    <td><input type="file" name="foto" class="input-barang" value="<?= $row['foto_buku']; ?>"></td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" class="input-submit" value="Edit"></td>
                </tr>
            </table>
        </form>
    </div>
</div>
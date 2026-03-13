<?php
    include "koneksi.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_admin where id_admin = '$id' "; 
    $sql = mysqli_query ($conn, $query);
    $row = mysqli_fetch_array ($sql);

?>

<div class="barang-tambah">
    <h2>Edit Admin</h2>
    <hr>

    <div class="form-barang">
        <form action="aksieditadmin.php" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td></td>
                    <td><input type="hidden" size="30" name="id" placeholder = "" required readonly value="<?= $row['id_admin']; ?>" class = "input-barang"></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Nama Admin</label></td>
                    <td><input type="text" required name="nama" class="input-barang" placeholder="" value="<?= $row['nama_admin']; ?>"></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Username</label></td>
                    <td><input type="text" required name="username" class="input-barang" placeholder="" value="<?= $row['username']; ?>"></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Password</label></td>
                    <td><input type="text" required name="password" class="input-barang" placeholder="" value="<?= $row['password']; ?>"></td>
                </tr>    
                <tr>
                    <td class="input-label">Hak Akses</td>
                    <td>
                        <select name="hak" id="" required class = "input-barang" value="<?= $row['hak_akses']; ?>">
                            <option value="<?= $row['hak_akses']; ?>"><?= $row['hak_akses']; ?></option>
                            <option value="Admin">Admin</option>
                            <option value="Petugas">Petugas</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" class="input-submit" value="Edit"></td>
                </tr>
            </table>
        </form>
    </div>
</div>
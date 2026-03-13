<div class="barang-tambah">
    <h2>Tambah Admin</h2>
    <hr>

    <div class="form-barang">
        <form action="aksitambahadmin.php" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td class="input-label"><label>Nama Admin</label></td>
                    <td><input type="text" required name="nama" class="input-barang" placeholder=""></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Username</label></td>
                    <td><input type="text" required name="username" class="input-barang" placeholder=""></td>
                </tr>
                <tr>
                    <td class="input-label"><label>Password</label></td>
                    <td><input type="password" required name="password" class="input-barang" placeholder=""></td>
                </tr>
                <tr>
                    <td class="input-label">Hak Akses</td>
                    <td>
                        <select name="hak" id="" required class = "input-barang">
                            <option value="Admin">Admin</option>
                            <option value="Petugas">Petugas</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" class="input-submit" value="Tambah"></td>
                </tr>
            </table>
        </form>
    </div>
</div>
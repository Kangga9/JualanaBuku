<div class="barang-tambah">
    <h2>Tambah Buku</h2>
    <hr>

    <div class="form-barang">
        <form action="aksitambahbuku.php" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td class="input-label"><label>Nama Buku</label></td>
                    <td><input type="text" required name="nama" class="input-barang" placeholder=""></td>
                </tr>

                <tr>
                    <td class="input-label">Kategori Buku</td>
                    <td>
                        <select name="kategori" id="" required class = "input-barang">
                            <option value="Novel">Novel</option>
                            <option value="Novel">Manga</option>
                            <option value="Novel">Pendidikan</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td class="input-label"><label>Harga Buku</label></td>
                    <td><input type="text" required name="harga" class="input-barang" placeholder=""></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Stok Buku</label></td>
                    <td><input type="text" required name="stok" class="input-barang" placeholder=""></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Id Admin</label></td>
                    <td><input type="text" name="admin" class="input-barang" placeholder="1"></td>
                </tr>

                <tr>
                    <td class="input-label"><label>Foto</label></td>
                    <td><input type="file" name="foto" class="input-barang" ></td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" class="input-submit" value="Tambah"></td>
                </tr>
            </table>
        </form>
    </div>
</div>
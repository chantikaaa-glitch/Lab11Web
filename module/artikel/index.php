<?php
$db = new Database();
$result = $db->getAll("data_barang");
?>
<h2>Daftar Artikel / Data Barang</h2>
<?php if (Auth::check()): ?>
    <p><a href="/Lab11Web/artikel/tambah" class="btn">+ Tambah Data</a></p>
<?php endif; ?>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <?php if (Auth::check()): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars((string) $row["harga_beli"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars((string) $row["harga_jual"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars((string) $row["stok"], ENT_QUOTES, "UTF-8") ?></td>
                    <?php if (Auth::check()): ?>
                        <td>
                            <a href="/Lab11Web/artikel/ubah?id=<?= (int) $row["id_barang"] ?>" class="btn">Ubah</a>
                            <a href="/Lab11Web/artikel/hapus?id=<?= (int) $row["id_barang"] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">Belum ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
$pageTitle = "Daftar Barang";
$db = new Database();
$rows = $db->getAllBarang();
?>
<div class="card">
    <div class="card-header">
        <div>
            <h2>Daftar Barang</h2>
            <p class="muted">Daftar inventaris barang pada database.</p>
        </div>
        <?php if (Auth::check()): ?>
            <a href="<?= Auth::e(Auth::url("barang/tambah")) ?>" class="btn btn-primary">+ Tambah Barang</a>
        <?php endif; ?>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($rows) > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <?php
                    $gambar = $row["gambar"] ?? "";
                    $imgPath = __DIR__ . "/../../assets/images/" . basename($gambar);
                    ?>
                    <tr>
                        <td>
                            <?php if ($gambar !== "" && file_exists($imgPath)): ?>
                                <img src="<?= Auth::e(Auth::url("assets/images/" . basename($gambar))) ?>" alt="<?= Auth::e($row["nama"]) ?>" class="thumb">
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= Auth::e($row["nama"]) ?></strong></td>
                        <td><span class="tag"><?= Auth::e($row["kategori"]) ?></span></td>
                        <td><?= Auth::e(Auth::formatRupiah($row["harga_jual"])) ?></td>
                        <td><?= Auth::e(Auth::formatRupiah($row["harga_beli"])) ?></td>
                        <td><?= (int) $row["stok"] ?></td>
                        <td>
                            <?php if (Auth::check()): ?>
                                <div class="actions">
                                    <a href="<?= Auth::e(Auth::url("barang/ubah?id=" . (int) $row["id_barang"])) ?>" class="btn btn-sm btn-edit">Ubah</a>
                                    <form method="post" action="<?= Auth::e(Auth::url("barang/hapus")) ?>" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data barang ini?');">
                                        <input type="hidden" name="id" value="<?= (int) $row["id_barang"] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="muted">Login untuk kelola</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="muted">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

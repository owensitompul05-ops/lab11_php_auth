<?php
$pageTitle = "Dashboard";
$user = Auth::user();
$db = new Database();
$stats = $db->getBarangStats();
?>
<div class="card">
    <div class="card-header">
        <div>
            <h2>Dashboard</h2>
            <p class="muted">Selamat datang, <strong><?= Auth::e($user["nama"]) ?></strong>.</p>
        </div>
        <a href="<?= Auth::e(Auth::url("auth/logout")) ?>" class="btn btn-danger">Logout</a>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-label">Total Jenis Barang</div>
            <div class="stat-value"><?= (int) $stats["total_produk"] ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Unit Stok</div>
            <div class="stat-value"><?= (int) $stats["total_stok"] ?> unit</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Estimasi Nilai Aset</div>
            <div class="stat-value"><?= Auth::e(Auth::formatRupiah($stats["nilai_aset"])) ?></div>
        </div>
    </div>

    <table class="data-table">
        <tr>
            <th style="width: 180px;">ID Pengguna</th>
            <td><?= (int) $user["id"] ?></td>
        </tr>
        <tr>
            <th>Nama</th>
            <td><?= Auth::e($user["nama"]) ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= Auth::e($user["email"]) ?></td>
        </tr>
        <tr>
            <th>Role</th>
            <td><span class="tag <?= $user["role"] === "admin" ? "tag-admin" : "" ?>"><?= Auth::e($user["role"]) ?></span></td>
        </tr>
    </table>
</div>

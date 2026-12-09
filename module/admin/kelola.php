<?php
Auth::requireRole("admin");
$pageTitle = "Kelola Sistem (Admin)";
$db = new Database();
$users = $db->getAllUsers();
$stats = $db->getBarangStats();
?>
<div class="card">
    <div class="card-header">
        <div>
            <h2>Panel Administrasi (Khusus Role Admin)</h2>
            <p class="muted">Halaman ini dilindungi oleh <code>Auth::requireRole('admin')</code>. Pengguna role <code>user</code> akan ditolak dengan HTTP 403.</p>
        </div>
        <span class="tag tag-admin">Admin Only</span>
    </div>

    <p>Total Produk Inventaris: <strong><?= (int) $stats["total_produk"] ?></strong> | Total Pengguna Terdaftar: <strong><?= count($users) ?></strong></p>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u["id"] ?></td>
                    <td><?= Auth::e($u["nama"]) ?></td>
                    <td><?= Auth::e($u["email"]) ?></td>
                    <td><span class="tag <?= $u["role"] === "admin" ? "tag-admin" : "" ?>"><?= Auth::e($u["role"]) ?></span></td>
                    <td><?= Auth::e($u["created_at"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

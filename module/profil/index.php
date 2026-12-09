<?php
$pageTitle = "Profil Pengguna";
$user = Auth::user();
?>
<div class="card">
    <div class="card-header">
        <h2>Profil Pengguna (Session)</h2>
        <a href="<?= Auth::e(Auth::url("dashboard/index")) ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <table class="data-table">
        <tr>
            <th style="width: 200px;">Nama Lengkap</th>
            <td><?= Auth::e($user["nama"]) ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= Auth::e($user["email"]) ?></td>
        </tr>
        <tr>
            <th>Role Akses</th>
            <td><span class="tag <?= $user["role"] === "admin" ? "tag-admin" : "" ?>"><?= Auth::e($user["role"]) ?></span></td>
        </tr>
        <tr>
            <th>Status Autentikasi</th>
            <td>Terautentikasi (Session Aktif)</td>
        </tr>
    </table>
</div>

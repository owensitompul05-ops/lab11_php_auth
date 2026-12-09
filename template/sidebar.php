<?php $current = $activeRoute ?? ""; ?>
<aside class="sidebar">
    <nav>
        <div class="nav-section">Menu Utama</div>
        <a href="<?= Auth::e(Auth::url("barang/index")) ?>" class="<?= $current === "barang/index" ? "active" : "" ?>">Daftar Barang</a>

        <?php if (Auth::check()): ?>
            <a href="<?= Auth::e(Auth::url("dashboard/index")) ?>" class="<?= $current === "dashboard/index" ? "active" : "" ?>">Dashboard</a>
            <a href="<?= Auth::e(Auth::url("barang/tambah")) ?>" class="<?= $current === "barang/tambah" ? "active" : "" ?>">Tambah Barang</a>
            <a href="<?= Auth::e(Auth::url("profil/index")) ?>" class="<?= $current === "profil/index" ? "active" : "" ?>">Profil Saya</a>

            <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
                <div class="nav-section">Administrasi</div>
                <a href="<?= Auth::e(Auth::url("admin/kelola")) ?>" class="<?= $current === "admin/kelola" ? "active" : "" ?>">Kelola Sistem (Admin)</a>
            <?php endif; ?>

            <div class="nav-section">Sesi</div>
            <a href="<?= Auth::e(Auth::url("auth/logout")) ?>" class="nav-logout">Logout</a>
        <?php else: ?>
            <div class="nav-section">Autentikasi</div>
            <a href="<?= Auth::e(Auth::url("auth/login")) ?>" class="<?= $current === "auth/login" ? "active" : "" ?>">Login</a>
            <a href="<?= Auth::e(Auth::url("auth/register")) ?>" class="<?= $current === "auth/register" ? "active" : "" ?>">Registrasi</a>
        <?php endif; ?>
    </nav>
</aside>

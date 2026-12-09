<?php
$pageTitle = "Registrasi Pengguna";
$pesan = "";
$pesanType = "error";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $pesanType = "success";
                    $nama = "";
                    $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<div class="card">
    <h2>Registrasi Pengguna</h2>
    <p class="muted">Buat akun baru dengan role standar <code>user</code>. Password diamankan dengan <code>password_hash()</code>.</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?= Auth::e($pesanType) ?>">
            <?= Auth::e($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="plain-form">
        <label for="reg_nama">Nama</label>
        <input id="reg_nama" type="text" name="nama" value="<?= Auth::e($nama) ?>" required>

        <label for="reg_email">Email</label>
        <input id="reg_email" type="email" name="email" value="<?= Auth::e($email) ?>" required>

        <label for="reg_pass">Password</label>
        <input id="reg_pass" type="password" name="password" minlength="8" required>

        <label for="reg_konf">Konfirmasi Password</label>
        <input id="reg_konf" type="password" name="konfirmasi" minlength="8" required>

        <div>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </div>
    </form>

    <p class="muted" style="margin-top: 14px;">
        Sudah punya akun? <a href="<?= Auth::e(Auth::url("auth/login")) ?>">Login di sini</a>
    </p>
</div>

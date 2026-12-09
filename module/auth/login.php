<?php
$pageTitle = "Login";
$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            Auth::setFlash("success", "Login berhasil. Selamat datang, " . $user["nama"] . ".");
            header("Location: " . Auth::url("dashboard/index"));
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<div class="card">
    <h2>Login Pengguna</h2>
    <p class="muted">Masuk untuk mengakses dashboard, profil, dan pengelolaan data barang.</p>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error">
            <?= Auth::e($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="plain-form">
        <label for="login_email">Email</label>
        <input id="login_email" type="email" name="email" value="<?= Auth::e($email) ?>" required>

        <label for="login_pass">Password</label>
        <input id="login_pass" type="password" name="password" required>

        <div>
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </form>

    <p class="muted" style="margin-top: 14px;">
        Belum punya akun? <a href="<?= Auth::e(Auth::url("auth/register")) ?>">Registrasi di sini</a>
    </p>
</div>

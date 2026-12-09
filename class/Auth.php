<?php

class Auth
{
    public static function basePath()
    {
        $scriptName = $_SERVER["SCRIPT_NAME"] ?? "/index.php";
        $dir = str_replace("\\", "/", dirname($scriptName));
        if ($dir === "/" || $dir === ".") {
            return "";
        }
        return rtrim($dir, "/");
    }

    public static function url($path = "")
    {
        $path = ltrim($path, "/");
        $base = self::basePath();
        return ($base === "" ? "" : $base) . "/" . $path;
    }

    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            self::setFlash("error", "Silakan login terlebih dahulu untuk mengakses halaman tersebut.");
            header("Location: " . self::url("auth/login"));
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }

    public static function setFlash($type, $message)
    {
        $_SESSION["flash"] = [
            "type" => $type,
            "message" => $message
        ];
    }

    public static function getFlash()
    {
        if (!isset($_SESSION["flash"])) {
            return null;
        }
        $flash = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        return $flash;
    }

    public static function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public static function formatRupiah($angka)
    {
        return "Rp " . number_format((float) $angka, 0, ",", ".");
    }
}

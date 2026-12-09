<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    Auth::setFlash("error", "Penghapusan data harus melalui metode POST.");
    header("Location: " . Auth::url("barang/index"));
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
if ($id > 0) {
    $db = new Database();
    if ($db->deleteBarang($id)) {
        Auth::setFlash("success", "Data barang berhasil dihapus.");
    } else {
        Auth::setFlash("error", "Gagal menghapus data barang.");
    }
} else {
    Auth::setFlash("error", "ID barang tidak valid.");
}

header("Location: " . Auth::url("barang/index"));
exit;

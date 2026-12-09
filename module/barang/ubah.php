<?php
$pageTitle = "Ubah Barang";
$db = new Database();
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$barang = $db->getBarangById($id);

if (!$barang) {
    Auth::setFlash("error", "Data barang tidak ditemukan.");
    header("Location: " . Auth::url("barang/index"));
    exit;
}

$errors = [];
$nama = trim($_POST["nama"] ?? $barang["nama"]);
$kategori = trim($_POST["kategori"] ?? $barang["kategori"]);
$hargaJual = trim($_POST["harga_jual"] ?? (string) $barang["harga_jual"]);
$hargaBeli = trim($_POST["harga_beli"] ?? (string) $barang["harga_beli"]);
$stok = trim($_POST["stok"] ?? (string) $barang["stok"]);

$allowedCategories = [
    "Elektronik" => "Elektronik",
    "Komputer" => "Komputer",
    "Hand Phone" => "Hand Phone"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nama === "") {
        $errors[] = "Nama barang wajib diisi.";
    }
    if (!array_key_exists($kategori, $allowedCategories)) {
        $errors[] = "Kategori barang tidak valid.";
    }
    if (!is_numeric($hargaJual) || (float) $hargaJual < 0) {
        $errors[] = "Harga jual harus berupa angka yang valid.";
    }
    if (!is_numeric($hargaBeli) || (float) $hargaBeli < 0) {
        $errors[] = "Harga beli harus berupa angka yang valid.";
    }
    if (!ctype_digit($stok)) {
        $errors[] = "Stok harus berupa bilangan bulat non-negatif.";
    }

    $gambar = $barang["gambar"] ?? "";
    if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["file_gambar"]["name"], PATHINFO_EXTENSION));
        $allowedExt = ["jpg", "jpeg", "png", "webp"];
        if (!in_array($ext, $allowedExt, true)) {
            $errors[] = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } else {
            $safeName = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["file_gambar"]["name"]));
            $targetDir = __DIR__ . "/../../assets/images/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $targetDir . $safeName)) {
                $gambar = $safeName;
            }
        }
    }

    if (count($errors) === 0) {
        $ok = $db->updateBarang($id, $nama, $kategori, (float) $hargaJual, (float) $hargaBeli, (int) $stok, $gambar);
        if ($ok) {
            Auth::setFlash("success", "Data barang \"" . $nama . "\" berhasil diperbarui.");
            header("Location: " . Auth::url("barang/index"));
            exit;
        }
        $errors[] = "Gagal memperbarui data barang.";
    }
}

$form = new Form(Auth::url("barang/ubah?id=" . $id), "Simpan Perubahan", "multipart/form-data");
$form->addHidden("id", $id);
$form->addField("nama", "Nama Barang", "text", [], true, $nama);
$form->addField("kategori", "Kategori", "select", $allowedCategories, true, $kategori);
$form->addField("harga_jual", "Harga Jual (Rp)", "number", [], true, $hargaJual);
$form->addField("harga_beli", "Harga Beli (Rp)", "number", [], true, $hargaBeli);
$form->addField("stok", "Stok", "number", [], true, $stok);
$form->addField("file_gambar", "Ganti Gambar (Opsional)", "file", [], false);
?>
<div class="card">
    <div class="card-header">
        <h2>Ubah Data Barang</h2>
        <a href="<?= Auth::e(Auth::url("barang/index")) ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?>
                <div><?= Auth::e($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>
</div>

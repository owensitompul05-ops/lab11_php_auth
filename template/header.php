<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Auth::e($pageTitle ?? "Aplikasi Modular PHP OOP") ?></title>
    <link rel="stylesheet" href="<?= Auth::e(Auth::url("assets/css/style.css")) ?>">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div>
            <h1>Sistem Inventaris Barang</h1>
            <p class="subtitle">Margent Ouwen Sitompul • 312510463</p>
        </div>
        <div class="user-badge">
            <?php if (Auth::check()): ?>
                <?php $u = Auth::user(); ?>
                <span class="badge badge-login"><?= Auth::e($u["nama"]) ?> (<?= Auth::e($u["role"]) ?>)</span>
            <?php else: ?>
                <span class="badge badge-guest">Mode Tamu</span>
            <?php endif; ?>
        </div>
    </div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="content">
        <?php $flash = Auth::getFlash(); ?>
        <?php if ($flash): ?>
            <div class="alert alert-<?= Auth::e($flash["type"]) ?>">
                <?= Auth::e($flash["message"]) ?>
            </div>
        <?php endif; ?>

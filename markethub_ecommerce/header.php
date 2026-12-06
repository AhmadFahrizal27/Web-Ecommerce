
<?php require_once 'functions.php'; ?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title><?=isset($pageTitle)?e($pageTitle).' - ':''?>MarketHub</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="topbar">
        <a class="brand" href="index.php">Market<span>Hub</span></a>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="index.php?type=store">Produk Toko</a>
            <a href="index.php?type=user">Produk Pengguna</a>
            <a href="auction.php">Lelang</a>

            <?php if(current_user()): ?>
                <a href="affiliate.php">Affiliate</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="cart.php">Keranjang</a>

                <?php if(current_user()['role']==='admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>

                <a href="logout.php">Keluar</a>

            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Daftar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <?php show_flash(); ?>

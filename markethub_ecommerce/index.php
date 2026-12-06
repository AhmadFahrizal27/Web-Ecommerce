
<?php
require_once 'functions.php';

$type = $_GET['type'] ?? '';

$sql = "SELECT p.*,u.name seller FROM products p LEFT JOIN users u ON u.id=p.user_id WHERE p.status='active'";
$args = [];

if ($type === 'user') {
    $sql .= " AND p.product_type=?";
    $args[] = 'user';
}

$sql .= " ORDER BY p.created_at DESC";

$s = $pdo->prepare($sql);
$s->execute($args);
$products = $s->fetchAll();

// Mengambil data lelang aktif
$auctions = $pdo->query("
    SELECT a.*,u.name seller
    FROM auctions a
    JOIN users u ON u.id=a.seller_id
    WHERE a.status='active' AND a.end_at>NOW()
    ORDER BY a.end_at
")->fetchAll();

$pageTitle = 'Beranda';
include 'header.php';
?>

<section class="hero">
    <span class="tag">B2C + C2C Marketplace</span>

    <h1>Belanja, jual, dan menangkan produk dalam satu tempat.</h1>

    <p>
        MarketHub menggabungkan penjualan langsung dari toko, penjualan antar pengguna,
        program affiliate, dan lelang online.
    </p>

    <a class="btn" href="#produk">Jelajahi Produk</a>
    <a class="btn secondary" href="auction.php">Lihat Lelang</a>
</section>

<div class="grid product-grid">

    <div class="panel">
        <h3>Online Direct Marketing</h3>
        <p class="muted">Toko menjual produk langsung kepada konsumen (B2C).</p>
    </div>

    <div class="panel">
        <h3>Affiliate Marketing</h3>
        <p class="muted">Promosikan produk dan dapatkan komisi pesanan.</p>
    </div>

    <div class="panel">
        <h3>Online Auctions</h3>
        <p class="muted">Pengguna menjual dan menawar barang (C2C).</p>
    </div>

</div>

<div class="section-head" id="produk">

    <h2>
        <?= $type === 'store' ? 'Produk Toko' : ($type === 'user' ? 'Produk Pengguna' : 'Produk Terbaru') ?>
    </h2>

    <a class="btn secondary" href="dashboard.php">Jual Produk</a>

</div>

<div class="grid product-grid">

    <!-- Menampilkan produk biasa -->
    <?php foreach ($products as $p): ?>

        <article class="card">

            <img
                src="<?=e($p['image_url']?:'https://placehold.co/600x400')?>"
                alt="<?=e($p['name'])?>"
            >

            <span class="tag">
                <?=$p['product_type']==='store'?'B2C • Toko':'C2C • Pengguna'?>
            </span>

            <h3><?=e($p['name'])?></h3>

            <p class="muted">
                <?=e(mb_strimwidth($p['description']??'',0,90,'...'))?>
            </p>

            <div class="price">
                <?=rupiah($p['price'])?>
            </div>

            <p class="muted">
                Stok: <?=$p['stock']?>
            </p>

            <a class="btn" href="product.php?id=<?=$p['id']?>">
                Lihat Produk
            </a>

        </article>

    <?php endforeach; ?>

    <!-- Menampilkan produk lelang -->
    <?php foreach ($auctions as $a): ?>

        <article class="card">

            <img
                src="<?=e($a['image_url']?:'https://placehold.co/600x400')?>"
                alt="<?=e($a['title'])?>"
            >

            <span class="tag">LELANG • C2C</span>

            <h3><?=e($a['title'])?></h3>

            <p class="muted">
                <?=e(mb_strimwidth($a['description']??'',0,90,'...'))?>
            </p>

            <div class="price">
                <?=rupiah($a['current_price'])?>
            </div>

            <p class="muted">
                Penjual: <?=e($a['seller'])?>
            </p>

            <p class="muted">
                Berakhir: <?=e($a['end_at'])?>
            </p>

            <a class="btn" href="auction.php">
                Lihat Lelang
            </a>

        </article>

    <?php endforeach; ?>

    <?php if (!$products && !$auctions): ?>

        <div class="empty">
            Belum ada produk.
        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

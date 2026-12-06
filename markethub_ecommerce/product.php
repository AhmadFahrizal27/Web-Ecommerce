<?php
require_once 'functions.php';

$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare("SELECT p.*,u.name seller FROM products p LEFT JOIN users u ON u.id=p.user_id WHERE p.id=? AND p.status='active'");
$s->execute([$id]);
$p = $s->fetch();

if (!$p) {
    exit('Produk tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();

    $qty = max(1, (int)($_POST['quantity'] ?? 1));

    if ($qty > $p['stock']) {
        flash('Jumlah melebihi stok.', 'error');
    } elseif ((int)($p['user_id'] ?? 0) === current_user()['id']) {
        flash('Tidak dapat membeli produk sendiri.', 'error');
    } else {
        $s = $pdo->prepare("INSERT INTO cart(user_id,product_id,quantity) VALUES(?,?,?) ON DUPLICATE KEY UPDATE quantity=quantity+VALUES(quantity)");
        $s->execute([current_user()['id'], $id, $qty]);

        flash('Produk ditambahkan ke keranjang.');
    }

    header("Location: product.php?id=$id");
    exit;
}

$pageTitle = $p['name'];
include 'header.php';
?>

<div class="grid">
    <div class="card">
        <img src="<?=e($p['image_url']?:'https://placehold.co/600x400')?>" alt="<?=e($p['name'])?>">
    </div>

    <div class="panel">
        <span class="tag">
            <?=$p['product_type']==='store'?'B2C':'C2C'?>
        </span>

        <h1><?=e($p['name'])?></h1>

        <div class="price"><?=rupiah($p['price'])?></div>

        <p><?=nl2br(e($p['description']))?></p>

        <p class="muted">
            Stok: <?=$p['stock']?> | Penjual: <?=e($p['seller']??'MarketHub')?>
        </p>

        <form method="post" class="row">
            <input
                type="number"
                name="quantity"
                min="1"
                max="<?=$p['stock']?>"
                value="1"
                style="width:85px;padding:10px"
            >

            <button>Tambah ke Keranjang</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

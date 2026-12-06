
<?php

require_once 'functions.php';
require_login();

$uid = current_user()['id'];

$s = $pdo->prepare("SELECT affiliate_code FROM users WHERE id=?");
$s->execute([$uid]);
$code = $s->fetchColumn();

$s = $pdo->prepare("
    SELECT ac.*, o.total order_total
    FROM affiliate_commissions ac
    JOIN orders o ON o.id=ac.order_id
    WHERE ac.affiliate_user_id=?
    ORDER BY ac.id DESC
");
$s->execute([$uid]);
$rows = $s->fetchAll();

$sum = 0;

foreach ($rows as $r) {
    $sum += $r['amount'];
}

$pageTitle = 'Affiliate';
include 'header.php';

?>

<h1>Affiliate Marketing</h1>

<div class="panel">
    <p>
        Bagikan link referral. Pesanan checkout dari sesi referral
        akan tercatat pada akun affiliate.
    </p>

    <div class="notice">
        Link affiliate:<br>
        <?= e('http://localhost/markethub_ecommerce/index.php?ref='.$code) ?>
    </div>

    <h2>
        Total komisi:
        <span class="price"><?= rupiah($sum) ?></span>
    </h2>

    <p class="muted">
        Komisi contoh ditetapkan sebesar 5% dari total pesanan.
    </p>
</div>

<h2>Riwayat Komisi</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>Pesanan</th>
            <th>Total</th>
            <th>Komisi</th>
            <th>Status</th>
        </tr>

        <?php foreach ($rows as $r): ?>
            <tr>
                <td>#<?= $r['order_id'] ?></td>
                <td><?= rupiah($r['order_total']) ?></td>
                <td><?= rupiah($r['amount']) ?></td>
                <td><?= e($r['status']) ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$rows): ?>
            <tr>
                <td colspan="4">Belum ada komisi.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<?php include 'footer.php'; ?>

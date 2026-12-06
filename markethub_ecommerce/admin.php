
<?php

require_once 'functions.php';
require_admin();

if (isset($_GET['toggle'])) {
    $s = $pdo->prepare("UPDATE products SET status=IF(status='active','inactive','active') WHERE id=?");
    $s->execute([(int)$_GET['toggle']]);

    header('Location: admin.php');
    exit;
}

if (
    isset($_GET['order'], $_GET['status']) &&
    in_array($_GET['status'], ['menunggu', 'diproses', 'selesai'], true)
) {
    $s = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $s->execute([$_GET['status'], (int)$_GET['order']]);

    header('Location: admin.php');
    exit;
}

$products = $pdo->query("
    SELECT p.*, u.name seller
    FROM products p
    LEFT JOIN users u ON u.id=p.user_id
    ORDER BY p.id DESC
")->fetchAll();

$orders = $pdo->query("
    SELECT o.*, u.name buyer
    FROM orders o
    JOIN users u ON u.id=o.user_id
    ORDER BY o.id DESC
")->fetchAll();

$users = $pdo->query("
    SELECT name, email, role
    FROM users
    ORDER BY id DESC
")->fetchAll();

$pageTitle = 'Admin';
include 'header.php';

?>

<h1>Dashboard Admin</h1>

<h2>Produk</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>Produk</th>
            <th>Penjual</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= e($p['name']) ?></td>
                <td><?= e($p['seller'] ?? 'MarketHub') ?></td>
                <td><?= e($p['product_type']) ?></td>
                <td><?= rupiah($p['price']) ?></td>
                <td><?= e($p['status']) ?></td>
                <td>
                    <a href="admin.php?toggle=<?= $p['id'] ?>">Aktif/Nonaktif</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<h2>Pesanan</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Pembeli</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td><?= e($o['buyer']) ?></td>
                <td><?= rupiah($o['total']) ?></td>
                <td><?= e($o['status']) ?></td>
                <td>
                    <a href="admin.php?order=<?= $o['id'] ?>&status=diproses">Proses</a> |
                    <a href="admin.php?order=<?= $o['id'] ?>&status=selesai">Selesai</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<h2>Pengguna</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>

        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'footer.php'; ?>

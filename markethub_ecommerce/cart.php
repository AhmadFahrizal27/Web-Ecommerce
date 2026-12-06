
<?php

require_once 'functions.php';
require_login();

$uid = current_user()['id'];

if (isset($_GET['remove'])) {
    $s = $pdo->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $s->execute([(int)$_GET['remove'], $uid]);

    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $cid => $q) {
        $s = $pdo->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?");
        $s->execute([max(1, (int)$q), (int)$cid, $uid]);
    }

    header('Location: cart.php');
    exit;
}

$s = $pdo->prepare("
    SELECT c.id cid, c.quantity, p.*
    FROM cart c
    JOIN products p ON p.id=c.product_id
    WHERE c.user_id=?
");

$s->execute([$uid]);
$items = $s->fetchAll();

$total = 0;

$pageTitle = 'Keranjang';
include 'header.php';

?>

<h1>Keranjang Belanja</h1>

<?php if (!$items): ?>

    <div class="panel empty">
        Keranjang masih kosong.
    </div>

<?php else: ?>

    <form method="post">
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>

                <?php foreach ($items as $it): ?>

                    <?php
                    $sub = $it['price'] * $it['quantity'];
                    $total += $sub;
                    ?>

                    <tr>
                        <td><?= e($it['name']) ?></td>
                        <td><?= rupiah($it['price']) ?></td>
                        <td>
                            <input
                                style="width:70px"
                                type="number"
                                min="1"
                                name="qty[<?= $it['cid'] ?>]"
                                value="<?= $it['quantity'] ?>"
                            >
                        </td>
                        <td><?= rupiah($sub) ?></td>
                        <td>
                            <a href="cart.php?remove=<?= $it['cid'] ?>">Hapus</a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </table>
        </div>

        <p class="right">
            <b>Total: <?= rupiah($total) ?></b>
        </p>

        <button class="secondary">Perbarui</button>
    </form>

    <br>

    <form method="post" action="checkout.php">
        <button>Checkout</button>
    </form>

<?php endif; ?>

<?php include 'footer.php'; ?>

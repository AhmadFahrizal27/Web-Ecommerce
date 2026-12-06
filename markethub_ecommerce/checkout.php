<?php

require_once 'functions.php';
require_login();

$uid = current_user()['id'];

try {
    $pdo->beginTransaction();

    $s = $pdo->prepare("
        SELECT c.quantity, p.id, p.name, p.price, p.stock
        FROM cart c
        JOIN products p ON p.id=c.product_id
        WHERE c.user_id=?
        FOR UPDATE
    ");

    $s->execute([$uid]);
    $items = $s->fetchAll();

    if (!$items) {
        throw new Exception('Keranjang kosong.');
    }

    $total = 0;

    foreach ($items as $it) {
        if ($it['quantity'] > $it['stock']) {
            throw new Exception('Stok '.$it['name'].' tidak cukup.');
        }

        $total += $it['quantity'] * $it['price'];
    }

    $aff = $_SESSION['affiliate_user_id'] ?? null;

    if ($aff === $uid) {
        $aff = null;
    }

    $s = $pdo->prepare("
        INSERT INTO orders(user_id,total,affiliate_user_id)
        VALUES(?,?,?)
    ");

    $s->execute([$uid, $total, $aff]);
    $oid = $pdo->lastInsertId();

    foreach ($items as $it) {
        $s = $pdo->prepare("
            INSERT INTO order_items(order_id,product_id,quantity,price)
            VALUES(?,?,?,?)
        ");

        $s->execute([
            $oid,
            $it['id'],
            $it['quantity'],
            $it['price']
        ]);

        $s = $pdo->prepare("
            UPDATE products SET stock=stock-? WHERE id=?
        ");

        $s->execute([
            $it['quantity'],
            $it['id']
        ]);
    }

    if ($aff) {
        $s = $pdo->prepare("
            INSERT INTO affiliate_commissions(order_id,affiliate_user_id,amount)
            VALUES(?,?,?)
        ");

        $s->execute([
            $oid,
            $aff,
            $total * .05
        ]);
    }

    $s = $pdo->prepare("DELETE FROM cart WHERE user_id=?");
    $s->execute([$uid]);

    $pdo->commit();

    unset($_SESSION['affiliate_user_id']);

    flash("Pesanan #$oid berhasil dibuat. Menunggu konfirmasi admin.");

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    flash($e->getMessage(), 'error');
}

header('Location: dashboard.php');
exit;

?>

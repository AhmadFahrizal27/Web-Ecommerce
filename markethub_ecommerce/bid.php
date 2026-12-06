<?php

require_once 'functions.php';
require_login();

$id = (int)($_POST['auction_id'] ?? 0);
$amount = (float)($_POST['bid_amount'] ?? 0);

try {
    $pdo->beginTransaction();

    $s = $pdo->prepare("SELECT * FROM auctions WHERE id=? FOR UPDATE");
    $s->execute([$id]);
    $a = $s->fetch();

    if (!$a || $a['status'] !== 'active' || strtotime($a['end_at']) <= time()) {
        throw new Exception('Lelang sudah berakhir.');
    }

    if ((int)$a['seller_id'] === current_user()['id']) {
        throw new Exception('Penjual tidak dapat menawar barang sendiri.');
    }

    if ($amount <= $a['current_price']) {
        throw new Exception('Tawaran harus lebih tinggi.');
    }

    $s = $pdo->prepare("INSERT INTO bids(auction_id,user_id,bid_amount) VALUES(?,?,?)");
    $s->execute([$id, current_user()['id'], $amount]);

    $s = $pdo->prepare("UPDATE auctions SET current_price=?,highest_bidder_id=? WHERE id=?");
    $s->execute([$amount, current_user()['id'], $id]);

    $pdo->commit();

    flash('Penawaran berhasil.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    flash($e->getMessage(), 'error');
}

header('Location: auction.php');
exit;

?>

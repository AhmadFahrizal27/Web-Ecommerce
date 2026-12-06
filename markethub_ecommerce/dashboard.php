
<?php

require_once 'functions.php';
require_login();

$uid = current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $imageUrl = '';

    if ($name === '' || $price <= 0 || $stock < 0) {
        flash('Data produk tidak valid.', 'error');
    } else {

        // Proses upload gambar
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                flash('Gagal mengupload gambar.', 'error');
                header('Location: dashboard.php');
                exit;
            }

            // Maksimal ukuran gambar 5 MB
            if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                flash('Ukuran gambar maksimal 5 MB.', 'error');
                header('Location: dashboard.php');
                exit;
            }

            // Memeriksa jenis gambar
            $imageInfo = getimagesize($_FILES['image']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $mime = $imageInfo['mime'] ?? '';

            if (!$imageInfo || !isset($allowedTypes[$mime])) {
                flash('Format gambar harus JPG, PNG, atau WEBP.', 'error');
                header('Location: dashboard.php');
                exit;
            }

            // Membuat folder penyimpanan jika belum ada
            $uploadDir = __DIR__ . '/uploads/products/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Membuat nama file unik
            $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

            $targetFile = $uploadDir . $fileName;

            // Memindahkan gambar ke folder
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                flash('Gambar gagal disimpan.', 'error');
                header('Location: dashboard.php');
                exit;
            }

            $imageUrl = 'uploads/products/' . $fileName;
        }

        // Menyimpan produk ke database
        $s = $pdo->prepare("
            INSERT INTO products(user_id,name,description,price,stock,image_url,product_type)
            VALUES(?,?,?,?,?,?,'user')
        ");

        $s->execute([
            $uid,
            $name,
            trim($_POST['description'] ?? ''),
            $price,
            $stock,
            $imageUrl
        ]);

        flash('Produk berhasil dipublikasikan.');
    }

    header('Location: dashboard.php');
    exit;
}

// Mengambil produk milik pengguna
$s = $pdo->prepare("SELECT * FROM products WHERE user_id=? ORDER BY id DESC");
$s->execute([$uid]);
$mine = $s->fetchAll();

// Mengambil pesanan pengguna
$s = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
$s->execute([$uid]);
$orders = $s->fetchAll();

$pageTitle = 'Dashboard';
include 'header.php';

?>

<h1>Dashboard Pengguna</h1>

<p>Halo, <?= e(current_user()['name']) ?>.</p>

<div class="grid">

    <div class="panel">
        <h3>Jual Produk</h3>
        <p class="muted">Jual barang kepada pengguna lain (C2C).</p>
    </div>

    <div class="panel">
        <h3>Affiliate</h3>
        <a href="affiliate.php">Kelola link dan komisi</a>
    </div>

    <div class="panel">
        <h3>Lelang</h3>
        <a href="auction.php">Buka sistem lelang</a>
    </div>

</div>

<h2>Tambah Produk</h2>

<form class="form" method="post" enctype="multipart/form-data">

    <input type="hidden" name="add_product" value="1">

    <label>Nama produk</label>
    <input name="name" required>

    <label>Deskripsi</label>
    <textarea name="description"></textarea>

    <label>Harga</label>
    <input type="number" name="price" min="1" required>

    <label>Stok</label>
    <input type="number" name="stock" min="0" required>

    <label>Upload Gambar Produk</label>
    <input
        type="file"
        name="image"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <p class="muted">Format JPG, PNG, WEBP. Maksimal 5 MB.</p>

    <br><br>

    <button>Publikasikan</button>

</form>

<h2>Produk Saya</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>

        <?php foreach ($mine as $p): ?>
            <tr>
                <td><?= e($p['name']) ?></td>
                <td><?= rupiah($p['price']) ?></td>
                <td><?= $p['stock'] ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$mine): ?>
            <tr>
                <td colspan="3">Belum ada produk.</td>
            </tr>
        <?php endif; ?>

    </table>
</div>

<h2>Pesanan Saya</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>

        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td><?= rupiah($o['total']) ?></td>
                <td><?= e($o['status']) ?></td>
                <td><?= e($o['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$orders): ?>
            <tr>
                <td colspan="4">Belum ada pesanan.</td>
            </tr>
        <?php endif; ?>

    </table>
</div>

<?php include 'footer.php'; ?>

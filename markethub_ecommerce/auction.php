
<?php

require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();

    $title = trim($_POST['title'] ?? '');
    $price = (float)($_POST['starting_price'] ?? 0);
    $end = $_POST['end_at'] ?? '';
    $imageUrl = '';

    if ($title === '' || $price <= 0 || strtotime($end) <= time()) {
        flash('Data lelang tidak valid.', 'error');
    } else {

        // Proses upload gambar
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                flash('Gagal mengupload gambar.', 'error');
                header('Location: auction.php');
                exit;
            }

            // Maksimal ukuran gambar 5 MB
            if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                flash('Ukuran gambar maksimal 5 MB.', 'error');
                header('Location: auction.php');
                exit;
            }

            // Memeriksa jenis gambar
            $imageInfo = getimagesize($_FILES['image']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['image']['tmp_name']);

            if (!$imageInfo || !isset($allowedTypes[$mime])) {
                flash('Format gambar harus JPG, PNG, atau WEBP.', 'error');
                header('Location: auction.php');
                exit;
            }

            // Membuat folder penyimpanan jika belum ada
            $uploadDir = __DIR__ . '/uploads/auctions/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Membuat nama file unik
            $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

            $targetFile = $uploadDir . $fileName;

            // Memindahkan gambar ke folder
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                flash('Gambar gagal disimpan.', 'error');
                header('Location: auction.php');
                exit;
            }

            $imageUrl = 'uploads/auctions/' . $fileName;
        }

        // Menyimpan data lelang
        $s = $pdo->prepare("
            INSERT INTO auctions(seller_id,title,description,starting_price,current_price,end_at,image_url)
            VALUES(?,?,?,?,?,?,?)
        ");

        $s->execute([
            current_user()['id'],
            $title,
            trim($_POST['description'] ?? ''),
            $price,
            $price,
            date('Y-m-d H:i:s', strtotime($end)),
            $imageUrl
        ]);

        flash('Lelang dibuat.');
    }

    header('Location: auction.php');
    exit;
}

// Mengambil daftar lelang aktif
$auctions = $pdo->query("
    SELECT a.*,u.name seller
    FROM auctions a
    JOIN users u ON u.id=a.seller_id
    WHERE a.status='active' AND a.end_at>NOW()
    ORDER BY a.end_at
")->fetchAll();

$pageTitle = 'Lelang';
include 'header.php';

?>

<h1>Online Auctions <span class="tag">C2C</span></h1>

<?php if (current_user()): ?>

    <form class="form" method="post" enctype="multipart/form-data">

        <h3>Buat lelang barang</h3>

        <label>Nama barang</label>
        <input name="title" required>

        <label>Deskripsi</label>
        <textarea name="description"></textarea>

        <label>Harga awal (Rp)</label>
        <input type="number" name="starting_price" min="1" required>

        <label>Upload Gambar Barang</label>
        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <p class="muted">
            Format JPG, PNG, WEBP. Maksimal 5 MB.
        </p>

        <label>Berakhir pada</label>
        <input type="datetime-local" name="end_at" required>

        <br><br>

        <button>Buat Lelang</button>

    </form>

    <br>

<?php else: ?>

    <p class="notice">
        Login untuk membuat lelang atau menawar.
    </p>

<?php endif; ?>

<div class="grid">

    <?php foreach ($auctions as $a): ?>

        <div class="card">

            <?php if (!empty($a['image_url'])): ?>
                <img
                    src="<?= e($a['image_url']) ?>"
                    alt="<?= e($a['title']) ?>"
                >
            <?php endif; ?>

            <span class="tag">Lelang aktif</span>

            <h3><?= e($a['title']) ?></h3>

            <p><?= e($a['description']) ?></p>

            <p class="muted">
                Penjual: <?= e($a['seller']) ?>
            </p>

            <div class="price">
                <?= rupiah($a['current_price']) ?>
            </div>

            <p class="muted">
                Berakhir: <?= e($a['end_at']) ?>
            </p>

            <?php if (current_user() && (int)current_user()['id'] !== (int)$a['seller_id']): ?>

                <form method="post" action="bid.php">

                    <input
                        type="hidden"
                        name="auction_id"
                        value="<?= $a['id'] ?>"
                    >

                    <input
                        type="number"
                        name="bid_amount"
                        min="<?= floor($a['current_price']) + 1 ?>"
                        placeholder="Tawaran Rp"
                        required
                    >

                    <button>Tawar</button>

                </form>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

    <?php if (!$auctions): ?>

        <div class="empty">
            Belum ada lelang aktif.
        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>


<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) {
        flash('Data tidak valid. Password minimal 6 karakter.', 'error');
    } else {
        try {
            $code = 'MH' . strtoupper(bin2hex(random_bytes(3)));

            $s = $pdo->prepare("INSERT INTO users(name,email,password,affiliate_code) VALUES(?,?,?,?)");
            $s->execute([
                $name,
                $email,
                password_hash($pw, PASSWORD_DEFAULT),
                $code
            ]);

            flash('Pendaftaran berhasil. Silakan login.');
            header('Location: login.php');
            exit;

        } catch (PDOException $e) {
            flash('Email sudah digunakan.', 'error');
        }
    }
}

$pageTitle = 'Daftar';
include 'header.php';
?>

<h1>Buat Akun</h1>

<form class="form" method="post">
    <label>Nama lengkap</label>
    <input name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password (minimal 6 karakter)</label>
    <input type="password" name="password" minlength="6" required>

    <br><br>

    <button>Daftar</button>
</form>

<?php include 'footer.php'; ?>

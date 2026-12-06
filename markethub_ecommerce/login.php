
<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $s->execute([trim($_POST['email'] ?? '')]);
    $u = $s->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role']
        ];

        flash('Login berhasil.');
        header('Location: index.php');
        exit;
    }

    flash('Email atau password salah.', 'error');
}

$pageTitle = 'Login';
include 'header.php';
?>

<h1>Login</h1>

<form class="form" method="post">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <br><br>

    <button>Masuk</button>
</form>

<?php include 'footer.php'; ?>

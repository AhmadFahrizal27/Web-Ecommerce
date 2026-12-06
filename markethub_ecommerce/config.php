<?php

$host = 'localhost';
$db = 'markethub';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa config.php dan database MySQL.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_GET['ref'])) {
    $s = $pdo->prepare("SELECT id FROM users WHERE affiliate_code=?");
    $s->execute([$_GET['ref']]);

    if ($r = $s->fetch()) {
        $_SESSION['affiliate_user_id'] = (int)$r['id'];
    }
}

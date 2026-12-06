
<?php

require_once __DIR__.'/config.php';

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function rupiah($v) {
    return 'Rp '.number_format((float)$v, 0, ',', '.');
}

function current_user() {
    return $_SESSION['user']??null;
}

function require_login() {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    require_login();

    if (current_user()['role']!=='admin') {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}

function flash($m, $t='success') {
    $_SESSION['flash']=['message'=>$m,'type'=>$t];
}

function show_flash() {
    if (isset($_SESSION['flash'])) {
        $f=$_SESSION['flash'];
        echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
        unset($_SESSION['flash']);
    }
}

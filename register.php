<?php
require 'db.php';
$msg = '';

if (isset($_POST['login'])) {
    $l = trim($_POST['login']);
    $p = trim($_POST['password']);

    if (strlen($l) < 3 || strlen($l) > 20 || !ctype_alnum($l)) {
        $msg = 'Логин: 3-20 латинских букв или цифр';
    } elseif (strlen($p) < 4 || strlen($p) > 20 || strpos($p, ' ') !== false) {
        $msg = 'Пароль: 4-20 символов без пробелов';
    } else {
        $login = post('login');
        $pass = post('password');
        if (mysqli_query($db, "INSERT INTO users (login, password, role_id) VALUES ('$login', '$pass', 2)")) {
            go('auth.php');
        }
        $msg = 'Такой логин уже есть';
    }
}
?>
<h2>Регистрация</h2>
<p><?= $msg ?></p>
<form method="post">
    <input name="login" placeholder="Логин" minlength="3" maxlength="20" required>
    <input name="password" type="password" placeholder="Пароль" minlength="4" maxlength="20" required>
    <button>Зарегистрироваться</button>
</form>
<a href="auth.php">Вход</a>
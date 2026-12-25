<?php
require 'db.php';
$msg = '';

if (isset($_POST['login'])) {
    $login = post('login');
    $pass = post('password');
    $res = mysqli_query($db, "SELECT users.*, roles.name AS role FROM users
        JOIN roles ON roles.id = role_id
        WHERE login = '$login' AND password = '$pass'");
    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user'] = $row;
        go('index.php');
    }
    $msg = 'Неверный логин или пароль';
}
?>
<h2>Вход</h2>
<p><?= $msg ?></p>
<form method="post">
    <input name="login" placeholder="Логин" required>
    <input name="password" type="password" placeholder="Пароль" required>
    <button>Войти</button>
</form>
<a href="register.php">Регистрация</a>
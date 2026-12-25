<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$db = mysqli_connect('localhost', 'root', '', 'PIVO_PIVO') or die('Нет подключения к БД');
mysqli_set_charset($db, 'utf8');
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

function post($key) { // значение из формы, безопасное для SQL
    global $db;
    return mysqli_real_escape_string($db, trim($_POST[$key]));
}
function h($s) { return htmlspecialchars($s); } // безопасный вывод
function go($page) { header("Location: $page"); exit; }
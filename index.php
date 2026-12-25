<?php
require 'db.php';
if (!$user) go('auth.php');
$admin = $user['role'] == 'admin';

if ($admin && isset($_POST['title'])) {
    $title = post('title');
    $author = (int)$_POST['author_id'];
    $uid = (int)$user['id'];
    if ($title != '') mysqli_query($db, "INSERT INTO books (title, author_id, user_id) VALUES ('$title', $author, $uid)");
    go('index.php');
}
?>
<p><?= h($user['login']) ?> (<?= $user['role'] ?>) | <a href="logout.php">Выйти</a></p>

<h2>Книги</h2>
<table border="1" cellpadding="5">
    <tr><th>Название</th><th>Автор</th><th>Кто добавил</th></tr>
    <?php foreach (mysqli_query($db, "SELECT title, name, login FROM books
        JOIN authors ON authors.id = author_id
        JOIN users ON users.id = user_id") as $b): ?>
    <tr><td><?= h($b['title']) ?></td><td><?= h($b['name']) ?></td><td><?= h($b['login']) ?></td></tr>
    <?php endforeach; ?>
</table>

<?php if ($admin): ?>
<h3>Добавить книгу</h3>
<form method="post">
    <input name="title" placeholder="Название" required>
    <select name="author_id">
        <?php foreach (mysqli_query($db, "SELECT * FROM authors") as $a): ?>
        <option value="<?= $a['id'] ?>"><?= h($a['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Добавить</button>
</form>
<?php endif; ?>
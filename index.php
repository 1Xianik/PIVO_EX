<?php
require 'db.php';
if (!$user) go('auth.php');
$admin = $user['role'] == 'admin';

// Добавление, изменение и удаление доступны администратору.
if ($admin && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'add' || $action == 'edit') {
        $title = post('title');
        $author = (int)$_POST['author_id'];

        if ($title != '' && $author > 0) {
            if ($action == 'add') {
                $uid = (int)$user['id'];
                mysqli_query($db, "INSERT INTO books (title, author_id, user_id) VALUES ('$title', $author, $uid)");
            } else {
                $id = (int)$_POST['id'];
                mysqli_query($db, "UPDATE books SET title = '$title', author_id = $author WHERE id = $id");
            }
        }
    }

    if ($action == 'delete') {
        $id = (int)$_POST['id'];
        mysqli_query($db, "DELETE FROM books WHERE id = $id");
    }

    go('index.php');
}

$editBook = null;
if ($admin && isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($db, "SELECT * FROM books WHERE id = $id");
    $editBook = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Книги</title>
</head>
<body>
    <p><?= h($user['login']) ?> (<?= h($user['role']) ?>) | <a href="logout.php">Выйти</a></p>

    <h2>Книги</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Название</th>
            <th>Автор</th>
            <th>Кто добавил</th>
            <?php if ($admin): ?><th>Действия</th><?php endif; ?>
        </tr>
        <?php
        $books = mysqli_query($db, "SELECT books.id, books.title, authors.name, users.login
            FROM books
            JOIN authors ON authors.id = books.author_id
            JOIN users ON users.id = books.user_id");
        foreach ($books as $b):
        ?>
        <tr>
            <td><?= h($b['title']) ?></td>
            <td><?= h($b['name']) ?></td>
            <td><?= h($b['login']) ?></td>
            <?php if ($admin): ?>
            <td>
                <a href="index.php?edit=<?= (int)$b['id'] ?>">Изменить</a>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <button type="submit" onclick="return confirm('Удалить эту книгу?')">Удалить</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($admin): ?>
        <?php if ($editBook): ?>
            <h3>Изменить книгу</h3>
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= (int)$editBook['id'] ?>">
                <input name="title" placeholder="Название" value="<?= h($editBook['title']) ?>" required>
                <select name="author_id" required>
                    <?php foreach (mysqli_query($db, "SELECT * FROM authors") as $a): ?>
                        <option value="<?= (int)$a['id'] ?>" <?= $a['id'] == $editBook['author_id'] ? 'selected' : '' ?>><?= h($a['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Сохранить</button>
                <a href="index.php">Отмена</a>
            </form>
        <?php else: ?>
            <h3>Добавить книгу</h3>
            <form method="post">
                <input type="hidden" name="action" value="add">
                <input name="title" placeholder="Название" required>
                <select name="author_id" required>
                    <?php foreach (mysqli_query($db, "SELECT * FROM authors") as $a): ?>
                        <option value="<?= (int)$a['id'] ?>"><?= h($a['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Добавить</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>

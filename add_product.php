<?php
require_once 'config.php';

if (!isAuth() || !isAdmin()) {
    redirect('login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $size = trim($_POST['size']);
    $image = trim($_POST['image']);

    if ($title === '' || $price <= 0 || $size === '') {
        $error = 'Заполните обязательные поля';
    } else {
        $stmt = $mysqli->prepare('INSERT INTO products (title, description, price, size, image) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssdss', $title, $description, $price, $size, $image);
        $stmt->execute();
        redirect('admin.php');
    }
}

$pageTitle = 'Добавить товар';
require_once 'header.php';
?>
<h2>Добавить товар</h2>
<?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form class="form-box" method="post">
    <label>Название</label>
    <input type="text" name="title" required>

    <label>Описание</label>
    <textarea name="description"></textarea>

    <label>Цена</label>
    <input type="number" step="0.01" name="price" required>

    <label>Размер</label>
    <input type="text" name="size" required>

    <label>Ссылка на картинку</label>
    <input type="text" name="image">

    <button type="submit">Добавить</button>
</form>
<?php require_once 'footer.php'; ?>

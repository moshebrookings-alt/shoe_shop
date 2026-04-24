<?php
require_once 'config.php';

if (!isAuth() || !isAdmin()) {
    redirect('login.php');
}

$products = $mysqli->query('SELECT * FROM products ORDER BY id DESC');
$pageTitle = 'Админ-панель';
require_once 'header.php';
?>
<h2>Админ-панель</h2>
<p><a class="btn" href="add_product.php">Добавить товар</a></p>
<table>
    <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Цена</th>
        <th>Размер</th>
        <th>Действие</th>
    </tr>
    <?php while ($product = $products->fetch_assoc()): ?>
        <tr>
            <td><?php echo $product['id']; ?></td>
            <td><?php echo htmlspecialchars($product['title']); ?></td>
            <td><?php echo htmlspecialchars($product['price']); ?> руб.</td>
            <td><?php echo htmlspecialchars($product['size']); ?></td>
            <td><a class="btn" href="delete_product.php?id=<?php echo $product['id']; ?>" onclick="return confirm('Удалить товар?')">Удалить</a></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once 'footer.php'; ?>

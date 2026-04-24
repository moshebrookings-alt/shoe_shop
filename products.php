<?php
require_once 'config.php';

if (!isAuth()) {
    redirect('login.php');
}

// Добавление товара в корзину
if (isset($_GET['add'])) {
    $productId = (int)$_GET['add'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = 0;
    }
    $_SESSION['cart'][$productId]++;
    redirect('cart.php');
}

$products = $mysqli->query('SELECT * FROM products ORDER BY id DESC');
$pageTitle = 'Товары';
require_once 'header.php';
?>
<h2>Каталог обуви</h2>
<div class="products">
    <?php while ($product = $products->fetch_assoc()): ?>
        <div class="product">
            <?php if ($product['image']): ?>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="">
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($product['title']); ?></h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
            <p>Размер: <?php echo htmlspecialchars($product['size']); ?></p>
            <p><strong><?php echo htmlspecialchars($product['price']); ?> руб.</strong></p>
            <?php if (!isAdmin()): ?>
                <a class="btn" href="products.php?add=<?php echo $product['id']; ?>">Добавить в корзину</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
<?php require_once 'footer.php'; ?>

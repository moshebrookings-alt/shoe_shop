<?php
require_once 'config.php';

if (!isAuth()) {
    redirect('login.php');
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($product = $result->fetch_assoc()) {
        $quantity = $cart[$product['id']];
        $sum = $quantity * $product['price'];
        $total += $sum;
        $items[] = [
            'id' => $product['id'],
            'title' => $product['title'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'sum' => $sum
        ];
    }
}

$pageTitle = 'Корзина';
require_once 'header.php';
?>
<h2>Ваш заказ</h2>
<?php if (!$items): ?>
    <p>Корзина пустая.</p>
    <p><a class="btn" href="products.php">Перейти к товарам</a></p>
<?php else: ?>
    <table>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['title']); ?></td>
                <td><?php echo $item['price']; ?> руб.</td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo $item['sum']; ?> руб.</td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Итого</th>
            <th><?php echo $total; ?> руб.</th>
        </tr>
    </table>
    <p><a class="btn" href="order.php">Подтвердить заказ</a></p>
<?php endif; ?>
<?php require_once 'footer.php'; ?>

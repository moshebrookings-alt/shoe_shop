<?php
require_once 'config.php';

if (!isAuth()) {
    redirect('login.php');
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    redirect('cart.php');
}

$ids = implode(',', array_map('intval', array_keys($cart)));
$result = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
$items = [];
$total = 0;
$orderText = "Поздравляем, " . $_SESSION['user_name'] . "! Ваш заказ подтвержден.\n\nСостав заказа:\n";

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
    $orderText .= $product['title'] . " - " . $quantity . " шт. - " . $sum . " руб.\n";
}
$orderText .= "\nИтого: " . $total . " руб.";

$userId = $_SESSION['user_id'];
$stmt = $mysqli->prepare('INSERT INTO orders (user_id, total_price) VALUES (?, ?)');
$stmt->bind_param('id', $userId, $total);
$stmt->execute();
$orderId = $stmt->insert_id;

$stmtItem = $mysqli->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
foreach ($items as $item) {
    $stmtItem->bind_param('iiid', $orderId, $item['id'], $item['quantity'], $item['price']);
    $stmtItem->execute();
}

// Отправка email. На локальном MAMP mail() может не отправить письмо без настройки SMTP.
$email = $_SESSION['email'];
$subject = 'Ваш заказ в магазине обуви';
$headers = "Content-Type: text/plain; charset=utf-8\r\n";
@mail($email, $subject, $orderText, $headers);

unset($_SESSION['cart']);

$pageTitle = 'Заказ подтвержден';
require_once 'header.php';
?>
<h2>Заказ подтвержден</h2>
<div class="message">
    <pre><?php echo htmlspecialchars($orderText); ?></pre>
</div>
<p>Такой же текст был отправлен на email покупателя: <?php echo htmlspecialchars($email); ?></p>
<p><a class="btn" href="products.php">Вернуться к товарам</a></p>
<?php require_once 'footer.php'; ?>

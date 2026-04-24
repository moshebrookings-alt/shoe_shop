<?php
require_once 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $userData = $result->fetch_assoc();

    if ($userData && password_verify($password, $userData['password'])) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['user_name'] = $userData['name'];
        $_SESSION['email'] = $userData['email'];
        $_SESSION['role'] = $userData['role'];

        if ($userData['role'] === 'admin') {
            redirect('admin.php');
        }
        redirect('products.php');
    } else {
        $error = 'Неверный email или пароль';
    }
}

$pageTitle = 'Вход';
require_once 'header.php';
?>
<h2>Авторизация</h2>
<p>Администратор для проверки: admin@example.com / admin123</p>
<?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form class="form-box" method="post">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Пароль</label>
    <input type="password" name="password" required>

    <button type="submit">Войти</button>
</form>
<?php require_once 'footer.php'; ?>

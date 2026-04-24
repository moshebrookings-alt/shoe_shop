<?php
require_once 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Заполните все поля';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'buyer';

        $stmt = $mysqli->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $hash, $role);

        if ($stmt->execute()) {
            redirect('login.php');
        } else {
            $error = 'Пользователь с таким email уже существует';
        }
    }
}

$pageTitle = 'Регистрация';
require_once 'header.php';
?>
<h2>Регистрация покупателя</h2>
<?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form class="form-box" method="post">
    <label>Имя</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Пароль</label>
    <input type="password" name="password" required>

    <button type="submit">Зарегистрироваться</button>
</form>
<?php require_once 'footer.php'; ?>

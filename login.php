<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
            $stmt->execute([$login, $login]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['role'] = $user['role'];
                redirect('cabinet.php');
            } else {
                $error = 'Неверный email или пароль';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка базы данных';
        }
    }
}
?>

<div class="container">
    <div class="form-container">
        <div class="card">
            <h2 class="form-title">
                Вход в систему
                <span>Войдите в свой аккаунт</span>
            </h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="login">Email или Телефон</label>
                    <input type="text" id="login" name="login" placeholder="ivan@myrma.ru" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="Введите пароль" required>
                </div>
                
                <button type="submit" class="btn" style="width:100%; padding:14px; font-size:16px;">
                    Войти
                </button>
            </form>
            
            <p style="text-align:center; margin-top:20px; color:#7A7A7A; font-size:15px;">
                Нет аккаунта? <a href="register.php" style="color:#E67E22; font-weight:600;">Зарегистрируйтесь</a>
            </p>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const login = document.getElementById('login').value.trim();
    const password = document.getElementById('password').value.trim();
    if (!login || !password) {
        e.preventDefault();
        alert('Пожалуйста, заполните все поля');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
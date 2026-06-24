<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name' => trim($_POST['last_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password_confirm' => $_POST['password_confirm'] ?? ''
    ];
    
    if (empty($formData['first_name'])) $errors['first_name'] = 'Имя обязательно';
    if (empty($formData['last_name'])) $errors['last_name'] = 'Фамилия обязательна';
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Email обязателен';
    } elseif (!validateEmail($formData['email'])) {
        $errors['email'] = 'Некорректный email';
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Телефон обязателен';
    } elseif (!validatePhone($formData['phone'])) {
        $errors['phone'] = 'Используйте формат +7 (XXX) XXX-XX-XX';
    }
    
    if (empty($formData['password'])) {
        $errors['password'] = 'Пароль обязателен';
    } elseif (strlen($formData['password']) < 6) {
        $errors['password'] = 'Пароль должен содержать минимум 6 символов';
    }
    
    if ($formData['password'] !== $formData['password_confirm']) {
        $errors['password_confirm'] = 'Пароли не совпадают';
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
            $stmt->execute([$formData['email'], $formData['phone']]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Пользователь с таким email уже существует';
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Ошибка базы данных';
        }
    }
    
    if (empty($errors)) {
        try {
            $passwordHash = password_hash($formData['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (first_name, last_name, email, phone, password_hash) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $formData['first_name'],
                $formData['last_name'],
                $formData['email'],
                $formData['phone'],
                $passwordHash
            ]);
            
            redirect('login.php');
        } catch (PDOException $e) {
            $errors['general'] = 'Ошибка при регистрации';
        }
    }
}
?>

<div class="container">
    <div class="form-container">
        <div class="card">
            <h2 class="form-title">
                Регистрация
                <span>Создайте новый аккаунт</span>
            </h2>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="first_name">Имя</label>
                    <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>" required>
                    <?php if (isset($errors['first_name'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['first_name']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Фамилия</label>
                    <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>" required>
                    <?php if (isset($errors['last_name'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['last_name']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['email']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="text" id="phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX" value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" required>
                    <?php if (isset($errors['phone'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['phone']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="Минимум 6 символов" required>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['password']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password_confirm">Подтверждение пароля</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                    <?php if (isset($errors['password_confirm'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['password_confirm']) ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn" style="width:100%; padding:14px; font-size:16px;">
                    Создать аккаунт
                </button>
            </form>
            
            <p style="text-align:center; margin-top:20px; color:#7A7A7A; font-size:15px;">
                Уже есть аккаунт? <a href="login.php" style="color:#E67E22; font-weight:600;">Войдите</a>
            </p>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirm').value;
    if (password !== confirm) {
        e.preventDefault();
        alert('Пароли не совпадают');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
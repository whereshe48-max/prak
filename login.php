<?php if (is_logged_in()) { header('Location: ?page=cabinet'); exit; } ?>

<h2 style="text-align:center; margin-bottom: 24px;">Вход</h2>

<?php if (!empty($login_error)): ?>
    <div style="color:#dc3545; text-align:center; margin-bottom:16px; font-size:14px;">
        <?= htmlspecialchars($login_error) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['registered'])): ?>
    <div style="color:#28a745; text-align:center; margin-bottom:16px; font-size:14px;">
        Регистрация прошла успешно! Войдите в систему.
    </div>
<?php endif; ?>

<div class="login-form">
    <form method="POST" action="?page=login">
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                   placeholder="Введите логин" required autofocus>
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" placeholder="Введите пароль" required>
        </div>
        <button type="submit" class="login-btn">Войти</button>
    </form>
    <p style="text-align:center; margin-top:16px; font-size:14px;">
        Нет аккаунта? <a href="?page=register" style="color:#007AFF;">Зарегистрироваться</a>
    </p>
</div>

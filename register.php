<?php if (is_logged_in()) { header('Location: ?page=cabinet'); exit; } ?>

<h2 style="text-align:center; margin-bottom: 24px;">Регистрация</h2>


<?php if (!empty($register_errors)): ?>
    <div style="color:#dc3545; margin-bottom:16px; font-size:14px; background:#fff3f3; padding:10px 16px; border-radius:8px;">
        <?php foreach ($register_errors as $err): ?>
            <div>— <?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="register-form">
    <form method="POST" action="?page=register">
        <div style="display:flex; gap:15px;">
            <div class="form-group">
                <label>Фамилия</label>
                <input type="text" name="surname"
                       value="<?= htmlspecialchars($_POST['surname'] ?? '') ?>"
                       placeholder="Введите фамилию" required>
            </div>
            <div class="form-group">
                <label>Имя</label>
                <input type="text" name="name"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="Введите имя" required>
            </div>
            <div class="form-group">
                <label>Отчество</label>
                <input type="text" name="patronymic"
                       value="<?= htmlspecialchars($_POST['patronymic'] ?? '') ?>"
                       placeholder="Введите отчество">
            </div>
        </div>
        <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="example@mail.ru" required>
        </div>
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login"
                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                   placeholder="Придумайте логин" required>
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password"
                   placeholder="От 6 до 32 символов" maxlength="32" required>
        </div>
        <div class="form-group">
            <label>Повторите пароль</label>
            <input type="password" name="confirm_password"
                   placeholder="Повторите пароль" required>
        </div>
        <button type="submit" class="register-btn">Зарегистрироваться</button>
    </form>
    <p style="text-align:center; margin-top:16px; font-size:14px;">
        Уже есть аккаунт? <a href="?page=login" style="color:#007AFF;">Войти</a>
    </p>
</div>

<?php
require_auth();
$stmt = getDB()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

// После успешного сохранения перечитываем данные из БД
if ($settings_success) {
    $stmt->execute([$_SESSION['user_id']]);
    $profile = $stmt->fetch();
}

// При ошибках используем отправленные POST-значения, иначе — данные из БД
$v = function(string $field, string $post_key) use ($profile): string {
    if (!empty($GLOBALS['settings_errors']) && isset($_POST[$post_key])) {
        return htmlspecialchars($_POST[$post_key]);
    }
    return htmlspecialchars((string)($profile[$field] ?? ''));
};
?>

<div style="display:flex; gap:8px; margin-bottom:24px; border-bottom:2px solid #e0e8f0; padding-bottom:12px; flex-wrap:wrap;">
    <?php foreach (['cabinet' => 'Профиль', 'settings' => 'Редактировать', 'order' => 'Оформить заказ', 'my_orders' => 'Мои заказы'] as $p => $label): ?>
        <a href="?page=<?= $p ?>"
           style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;
                  background:<?= $page === $p ? '#007AFF' : '#e0e8f0' ?>;
                  color:<?= $page === $p ? '#fff' : '#1E2A3A' ?>;">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
    <?php if (is_admin()): ?>
        <a href="?page=admin" style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#ffd700; color:#1E2A3A;">Панель администратора</a>
    <?php endif; ?>
    <a href="?page=logout" style="margin-left:auto; padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#f8d7da; color:#842029;">Выйти</a>
</div>

<h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">Редактирование профиля</h2>

<?php if ($settings_success): ?>
    <div style="color:#28a745; background:#f0fff4; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-weight:600;">
        Данные успешно обновлены.
    </div>
<?php endif; ?>

<?php if (!empty($settings_errors)): ?>
    <div style="color:#dc3545; background:#fff3f3; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
        <?php foreach ($settings_errors as $err): ?>
            <div><?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="?page=settings" style="max-width:600px;">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 20px;">
        <div class="form-group">
            <label>Фамилия *</label>
            <input type="text" name="last_name" value="<?= $v('last_name', 'last_name') ?>" required>
        </div>
        <div class="form-group">
            <label>Имя *</label>
            <input type="text" name="first_name" value="<?= $v('first_name', 'first_name') ?>" required>
        </div>
        <div class="form-group">
            <label>Отчество</label>
            <input type="text" name="middle_name" value="<?= $v('middle_name', 'middle_name') ?>">
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="tel" name="phone" value="<?= $v('phone', 'phone') ?>" placeholder="+7 (___) ___-__-__">
        </div>
        <div class="form-group" style="grid-column:1 / -1;">
            <label>E-mail *</label>
            <input type="email" name="email" value="<?= $v('email', 'email') ?>" required>
        </div>
    </div>

    <div style="border-top:1px solid #e0e8f0; margin:20px 0 16px;"></div>
    <div style="font-size:14px; font-weight:600; color:#1E2A3A; margin-bottom:16px;">
        Изменение пароля <span style="font-weight:400; color:#8A9BB0;">(заполните, только если хотите сменить пароль)</span>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 20px;">
        <div class="form-group" style="grid-column:1 / -1;">
            <label>Текущий пароль</label>
            <input type="password" name="current_password" placeholder="Текущий пароль">
        </div>
        <div class="form-group">
            <label>Новый пароль</label>
            <input type="password" name="new_password" placeholder="Не менее 6 символов">
        </div>
        <div class="form-group">
            <label>Повторите новый пароль</label>
            <input type="password" name="confirm_password" placeholder="Повторите новый пароль">
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-top:8px;">
        <button type="submit" class="login-btn" style="width:200px;">Сохранить</button>
        <a href="?page=cabinet" style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Отмена</a>
    </div>
</form>

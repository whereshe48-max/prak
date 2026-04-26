<?php
require_auth();
$stmt = getDB()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

$orders_count = (int)getDB()
    ->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?")
    ->execute([$_SESSION['user_id']]) ? 0 : 0;
$cnt_stmt = getDB()->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$cnt_stmt->execute([$_SESSION['user_id']]);
$orders_count = (int)$cnt_stmt->fetchColumn();

$new_cnt_stmt = getDB()->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'new'");
$new_cnt_stmt->execute([$_SESSION['user_id']]);
$orders_new = (int)$new_cnt_stmt->fetchColumn();
?>

<?php /* Навигация личного кабинета */ ?>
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
        <a href="?page=admin" style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#ffd700; color:#1E2A3A;">
            Панель администратора
        </a>
    <?php endif; ?>
    <a href="?page=logout" style="margin-left:auto; padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#f8d7da; color:#842029;">Выйти</a>
</div>

<div style="display:flex; gap:32px; align-items:flex-start; flex-wrap:wrap;">
    <!-- Аватар -->
    <div style="flex-shrink:0; text-align:center;">
        <div style="width:100px; height:100px; border-radius:50%; background:#C8DEFF; display:flex; align-items:center; justify-content:center; font-size:38px; font-weight:700; color:#007AFF; margin-bottom:8px;">
            <?= mb_strtoupper(mb_substr($profile['first_name'], 0, 1)) ?>
        </div>
        <div style="font-size:12px; font-weight:600; color:<?= $profile['role'] === 'admin' ? '#fd7e14' : '#007AFF' ?>; background:<?= $profile['role'] === 'admin' ? '#fff3e0' : '#e7f0ff' ?>; border-radius:20px; padding:3px 10px;">
            <?= $profile['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?>
        </div>
    </div>

    <!-- Данные профиля -->
    <div style="flex:1; min-width:260px;">
        <h2 style="font-size:20px; font-weight:700; color:#1E2A3A; margin-bottom:4px;">
            <?= htmlspecialchars(trim($profile['last_name'] . ' ' . $profile['first_name'] . ' ' . $profile['middle_name'])) ?>
        </h2>
        <div style="font-size:13px; color:#8A9BB0; margin-bottom:20px;">
            На сайте с <?= date('d.m.Y', strtotime($profile['created_at'])) ?>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; max-width:560px; margin-bottom:24px;">
            <?php
            $fields = [
                'Логин'   => $profile['login'],
                'E-mail'  => $profile['email'],
                'Телефон' => $profile['phone'] ?: '—',
                'Заказов' => $orders_count . ($orders_new ? " (новых: {$orders_new})" : ''),
            ];
            foreach ($fields as $label => $value): ?>
                <div style="background:#f5f8ff; border-radius:8px; padding:12px 16px;">
                    <div style="font-size:11px; color:#8A9BB0; font-weight:600; text-transform:uppercase; margin-bottom:4px;"><?= $label ?></div>
                    <div style="font-size:14px; font-weight:600; color:#1E2A3A;"><?= htmlspecialchars((string)$value) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="?page=order" style="padding:10px 24px; background:#007AFF; color:#fff; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Оформить заказ</a>
            <a href="?page=my_orders" style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Мои заказы</a>
            <a href="?page=settings" style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Редактировать профиль</a>
        </div>
    </div>
</div>

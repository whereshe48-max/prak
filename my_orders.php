<?php
require_auth();

$statuses = [
    'new'        => ['label' => 'Новый',    'color' => '#007AFF', 'bg' => '#e7f0ff'],
    'processing' => ['label' => 'В работе', 'color' => '#fd7e14', 'bg' => '#fff3e0'],
    'done'       => ['label' => 'Выполнен', 'color' => '#28a745', 'bg' => '#f0fff4'],
    'cancelled'  => ['label' => 'Отменён',  'color' => '#dc3545', 'bg' => '#fff3f3'],
];

// ── Детальная страница заказа ──────────────────────────────────────────────
$order_id = (int)($_GET['id'] ?? 0);
if ($order_id > 0) {
    $stmt = getDB()->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();

    if (!$order) {
        echo '<p style="color:#dc3545;">Заявка не найдена.</p>';
        echo '<a href="?page=my_orders" style="color:#007AFF; font-weight:600;">← Мои заявки</a>';
        return;
    }

    $st      = $statuses[$order['status']] ?? $statuses['new'];
    $qty_str = rtrim(rtrim(number_format((float)$order['quantity'], 3, '.', ''), '0'), '.') . ' ' . htmlspecialchars($order['unit']);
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

    <div style="margin-bottom:20px;">
        <a href="?page=my_orders" style="font-size:13px; color:#007AFF; font-weight:600; text-decoration:none;">← Все заявки</a>
    </div>

    <div style="display:flex; align-items:center; gap:14px; margin-bottom:24px; flex-wrap:wrap;">
        <h2 style="font-size:20px; font-weight:700; color:#1E2A3A;">Заявка #<?= $order['id'] ?></h2>
        <span style="padding:6px 16px; border-radius:20px; font-size:13px; font-weight:600;
                     background:<?= $st['bg'] ?>; color:<?= $st['color'] ?>;">
            <?= $st['label'] ?>
        </span>
    </div>

    <div style="max-width:560px; display:flex; flex-direction:column; gap:0;">

        <div style="display:grid; grid-template-columns:160px 1fr; border:1px solid #e0e8f0; border-radius:10px 10px 0 0; overflow:hidden;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Продукция</div>
            <div style="padding:14px 16px; font-size:14px; font-weight:600; color:#1E2A3A;"><?= htmlspecialchars($order['product']) ?></div>
        </div>

        <div style="display:grid; grid-template-columns:160px 1fr; border:1px solid #e0e8f0; border-top:none;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Количество</div>
            <div style="padding:14px 16px; font-size:14px; color:#2C3E4F;"><?= $qty_str ?></div>
        </div>

        <div style="display:grid; grid-template-columns:160px 1fr; border:1px solid #e0e8f0; border-top:none;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Статус</div>
            <div style="padding:14px 16px; font-size:14px; color:#2C3E4F;"><?= $st['label'] ?></div>
        </div>

        <div style="display:grid; grid-template-columns:160px 1fr; border:1px solid #e0e8f0; border-top:none;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Дата подачи</div>
            <div style="padding:14px 16px; font-size:14px; color:#2C3E4F;"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></div>
        </div>

        <div style="display:grid; grid-template-columns:160px 1fr; border:1px solid #e0e8f0; border-top:none; border-radius:0 0 10px 10px; overflow:hidden;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Комментарий</div>
            <div style="padding:14px 16px; font-size:14px; color:#2C3E4F; line-height:1.6; white-space:pre-wrap;"><?php
                echo $order['comment']
                    ? htmlspecialchars($order['comment'])
                    : '<span style="color:#C8D0D8;">Не указан</span>';
            ?></div>
        </div>

    </div>

    <?php if ($order['status'] === 'new' || $order['status'] === 'processing'): ?>
        <div style="margin-top:20px; background:#e7f0ff; border-radius:8px; padding:12px 16px; max-width:560px; font-size:13px; color:#1E2A3A; line-height:1.6;">
            Ваша заявка принята и находится в обработке. По вопросам свяжитесь с отделом продаж:
            <strong>+7 (3439) 39-53-00</strong> или <strong>any@kumw.ru</strong>
        </div>
    <?php endif; ?>

    <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="?page=my_orders" style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none;">← Назад</a>
        <a href="?page=order" style="padding:10px 24px; background:#007AFF; color:#fff; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none;">+ Новая заявка</a>
    </div>

    <?php
    return;
}

// ── Список заявок ──────────────────────────────────────────────────────────
$stmt = getDB()->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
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

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">Мои заявки</h2>
    <a href="?page=order" style="padding:8px 20px; background:#007AFF; color:#fff; border-radius:8px; font-weight:600; font-size:13px; text-decoration:none;">+ Новая заявка</a>
</div>

<?php if (!empty($_GET['ordered'])): ?>
    <div style="color:#28a745; background:#f0fff4; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
        Заявка успешно отправлена. Менеджер свяжется с вами в ближайшее время.
    </div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div style="text-align:center; padding:40px 0; color:#8A9BB0;">
        <div style="font-size:40px; margin-bottom:12px;">📋</div>
        <div style="font-size:15px; font-weight:600; margin-bottom:8px;">Заявок пока нет</div>
        <div style="font-size:13px; margin-bottom:20px;">Оформите первую заявку на продукцию КУМЗ</div>
        <a href="?page=order" style="padding:10px 28px; background:#007AFF; color:#fff; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Оформить заявку</a>
    </div>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:14px;">
            <thead>
                <tr style="background:#f5f8ff; text-align:left;">
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">№</th>
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">Продукция</th>
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">Количество</th>
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">Комментарий</th>
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">Дата</th>
                    <th style="padding:10px 14px; font-weight:600; color:#8A9BB0; font-size:12px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;">Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order):
                    $st      = $statuses[$order['status']] ?? $statuses['new'];
                    $qty_str = rtrim(rtrim(number_format((float)$order['quantity'], 3, '.', ''), '0'), '.') . ' ' . htmlspecialchars($order['unit']);
                ?>
                    <tr onclick="window.location='?page=my_orders&id=<?= $order['id'] ?>'"
                        style="border-bottom:1px solid #e0e8f0; cursor:pointer; transition:background 0.15s;"
                        onmouseover="this.style.background='#f0f5ff'"
                        onmouseout="this.style.background=''">
                        <td style="padding:12px 14px; color:#8A9BB0; font-weight:600;">#<?= $order['id'] ?></td>
                        <td style="padding:12px 14px; font-weight:600; color:#1E2A3A;">
                            <?= htmlspecialchars($order['product']) ?>
                        </td>
                        <td style="padding:12px 14px; color:#2C3E4F;"><?= $qty_str ?></td>
                        <td style="padding:12px 14px; color:#5A6874; max-width:200px;">
                            <?= $order['comment'] ? htmlspecialchars(mb_strimwidth($order['comment'], 0, 60, '...')) : '<span style="color:#ccc;">—</span>' ?>
                        </td>
                        <td style="padding:12px 14px; color:#5A6874; white-space:nowrap;"><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                        <td style="padding:12px 14px;">
                            <span style="padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;
                                         background:<?= $st['bg'] ?>; color:<?= $st['color'] ?>;">
                                <?= $st['label'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p style="font-size:12px; color:#C8D0D8; margin-top:10px;">Нажмите на заявку, чтобы посмотреть подробности.</p>
<?php endif; ?>

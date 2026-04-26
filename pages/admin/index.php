<?php
$pdo = getDB();

$orders_new     = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='new'")->fetchColumn();
$orders_total   = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$feedback_new   = (int)$pdo->query("SELECT COUNT(*) FROM feedback WHERE status='new'")->fetchColumn();
$feedback_total = (int)$pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();
$news_pub       = (int)$pdo->query("SELECT COUNT(*) FROM news WHERE published=1")->fetchColumn();
$news_total     = (int)$pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$users_total    = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$vac_open       = (int)$pdo->query("SELECT COUNT(*) FROM vacancies WHERE status='open'")->fetchColumn();
$vac_total      = (int)$pdo->query("SELECT COUNT(*) FROM vacancies")->fetchColumn();

$cards = [
    ['Новых заказов',     $orders_new,                    'orders',    '#007AFF', '#e7f0ff'],
    ['Всего заказов',     $orders_total,                  'orders',    '#5856D6', '#f0eeff'],
    ['Новых обращений',   $feedback_new,                  'feedback',  '#dc3545', '#fff3f3'],
    ['Всего обращений',   $feedback_total,                'feedback',  '#6c757d', '#f5f5f5'],
    ['Опубл. новостей',   $news_pub . '/' . $news_total,  'news',      '#28a745', '#f0fff4'],
    ['Открытых вакансий', $vac_open . '/' . $vac_total,   'vacancies', '#17a2b8', '#e7f9fc'],
    ['Пользователей',     $users_total,                   null,        '#fd7e14', '#fff3e0'],
];

$statuses = [
    'new'        => ['Новый',    '#007AFF', '#e7f0ff'],
    'processing' => ['В работе', '#fd7e14', '#fff3e0'],
    'done'       => ['Выполнен', '#28a745', '#f0fff4'],
    'cancelled'  => ['Отменён',  '#dc3545', '#fff3f3'],
];

$recent_orders = $pdo->query(
    "SELECT o.id, o.product, o.quantity, o.unit, o.status, o.created_at,
            u.last_name, u.first_name
     FROM orders o LEFT JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC LIMIT 6"
)->fetchAll();
?>

<h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">Дашборд</h2>

<style>
.dash-card {
    border-radius: 10px;
    padding: 18px 20px;
    text-decoration: none;
    display: block;
    transition: filter 0.15s, transform 0.15s;
}
.dash-card:hover {
    filter: brightness(0.88);
    transform: translateY(-1px);
}
.dash-card-static {
    border-radius: 10px;
    padding: 18px 20px;
}
</style>

<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:14px; margin-bottom:28px;">
    <?php foreach ($cards as [$label, $value, $sec, $color, $bg]): ?>
        <?php if ($sec): ?>
            <a href="?page=admin&section=<?= $sec ?>" class="dash-card"
               style="background:<?= $bg ?>; border-left:4px solid <?= $color ?>;">
        <?php else: ?>
            <div class="dash-card-static" style="background:<?= $bg ?>; border-left:4px solid <?= $color ?>;">
        <?php endif; ?>

            <div style="font-size:26px; font-weight:700; color:<?= $color ?>; margin-bottom:4px;"><?= $value ?></div>
            <div style="font-size:13px; font-weight:600; color:#1E2A3A;"><?= $label ?></div>

        <?php if ($sec): ?>
            </a>
        <?php else: ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A;">Последние заявки</h3>
    <a href="?page=admin&section=orders" style="font-size:13px; color:#007AFF; font-weight:600; text-decoration:none;">Все заявки →</a>
</div>

<?php if (empty($recent_orders)): ?>
    <p style="color:#8A9BB0; font-size:14px;">Заявок пока нет</p>
<?php else: ?>
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#f5f8ff; text-align:left;">
                <?php foreach (['№', 'Клиент', 'Продукция', 'Кол-во', 'Дата', 'Статус'] as $h): ?>
                    <th style="padding:8px 12px; font-weight:600; color:#8A9BB0; font-size:11px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;"><?= $h ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_orders as $o):
                $st = $statuses[$o['status']] ?? $statuses['new'];
                $qty = rtrim(rtrim(number_format((float)$o['quantity'], 3, '.', ''), '0'), '.') . ' ' . htmlspecialchars($o['unit']);
            ?>
                <tr style="border-bottom:1px solid #e0e8f0;">
                    <td style="padding:8px 12px; color:#8A9BB0;">#<?= $o['id'] ?></td>
                    <td style="padding:8px 12px; font-weight:600;"><?= htmlspecialchars($o['last_name'] . ' ' . $o['first_name']) ?></td>
                    <td style="padding:8px 12px;"><?= htmlspecialchars($o['product']) ?></td>
                    <td style="padding:8px 12px; white-space:nowrap;"><?= $qty ?></td>
                    <td style="padding:8px 12px; color:#5A6874; white-space:nowrap;"><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
                    <td style="padding:8px 12px;">
                        <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:<?= $st[2] ?>; color:<?= $st[1] ?>;">
                            <?= $st[0] ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

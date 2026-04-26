<?php
$orders = getDB()->query(
    "SELECT o.*, u.last_name, u.first_name, u.email, u.phone
     FROM orders o LEFT JOIN users u ON o.user_id = u.id
     ORDER BY FIELD(o.status,'new','processing','done','cancelled'), o.created_at DESC"
)->fetchAll();

$statuses = [
    'new'        => ['Новый',    '#007AFF', '#e7f0ff'],
    'processing' => ['В работе', '#fd7e14', '#fff3e0'],
    'done'       => ['Выполнен', '#28a745', '#f0fff4'],
    'cancelled'  => ['Отменён',  '#dc3545', '#fff3f3'],
];
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">Заявки на продукцию</h2>
    <span style="font-size:13px; color:#8A9BB0;">Всего: <?= count($orders) ?></span>
</div>

<?php if (empty($orders)): ?>
    <p style="color:#8A9BB0; font-size:14px;">Заявок пока нет</p>
<?php else: ?>
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
                <tr style="background:#f5f8ff; text-align:left;">
                    <?php foreach (['№', 'Клиент', 'Продукция', 'Кол-во', 'Комментарий', 'Дата', 'Статус', ''] as $h): ?>
                        <th style="padding:8px 12px; font-weight:600; color:#8A9BB0; font-size:11px; text-transform:uppercase; border-bottom:2px solid #e0e8f0; white-space:nowrap;"><?= $h ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o):
                    $st  = $statuses[$o['status']] ?? $statuses['new'];
                    $qty = rtrim(rtrim(number_format((float)$o['quantity'], 3, '.', ''), '0'), '.') . ' ' . htmlspecialchars($o['unit']);
                ?>
                    <tr style="border-bottom:1px solid #e0e8f0;">
                        <td style="padding:8px 12px; color:#8A9BB0; font-weight:600;">#<?= $o['id'] ?></td>
                        <td style="padding:8px 12px; min-width:140px;">
                            <div style="font-weight:600; color:#1E2A3A;"><?= htmlspecialchars($o['last_name'] . ' ' . $o['first_name']) ?></div>
                            <div style="font-size:11px; color:#8A9BB0;"><?= htmlspecialchars($o['email']) ?></div>
                            <?php if ($o['phone']): ?>
                                <div style="font-size:11px; color:#8A9BB0;"><?= htmlspecialchars($o['phone']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding:8px 12px; font-weight:600; color:#1E2A3A; min-width:140px;"><?= htmlspecialchars($o['product']) ?></td>
                        <td style="padding:8px 12px; white-space:nowrap; color:#2C3E4F;"><?= $qty ?></td>
                        <td style="padding:8px 12px; color:#5A6874; min-width:120px; font-size:12px;">
                            <?= $o['comment'] ? htmlspecialchars(mb_strimwidth($o['comment'], 0, 60, '...')) : '<span style="color:#ccc;">—</span>' ?>
                        </td>
                        <td style="padding:8px 12px; color:#5A6874; white-space:nowrap;"><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
                        <td style="padding:8px 12px;">
                            <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:<?= $st[2] ?>; color:<?= $st[1] ?>; white-space:nowrap;">
                                <?= $st[0] ?>
                            </span>
                        </td>
                        <td style="padding:8px 12px;">
                            <form method="POST" action="?page=admin&section=orders" style="display:flex; gap:4px; align-items:center;">
                                <input type="hidden" name="admin_action" value="update_order_status">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" style="padding:4px 6px; border:1px solid #C8D0D8; border-radius:6px; font-size:12px; background:#fff; cursor:pointer;">
                                    <?php foreach ($statuses as $val => [$label, ,]): ?>
                                        <option value="<?= $val ?>" <?= $o['status'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" title="Сохранить статус"
                                        style="padding:4px 10px; background:#007AFF; color:#fff; border:none; border-radius:6px; font-size:13px; font-weight:700; cursor:pointer; line-height:1;">✓</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

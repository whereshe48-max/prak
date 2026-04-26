<?php
$rows = getDB()->query(
    "SELECT f.*, u.login AS user_login
     FROM feedback f LEFT JOIN users u ON f.user_id = u.id
     ORDER BY FIELD(f.status,'new','read','answered'), f.created_at DESC"
)->fetchAll();

$statuses = [
    'new'      => ['Новое',     '#007AFF', '#e7f0ff'],
    'read'     => ['Прочитано', '#fd7e14', '#fff3e0'],
    'answered' => ['Отвечено',  '#28a745', '#f0fff4'],
];
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">Обращения</h2>
    <span style="font-size:13px; color:#8A9BB0;">Всего: <?= count($rows) ?></span>
</div>

<?php if (empty($rows)): ?>
    <p style="color:#8A9BB0; font-size:14px;">Обращений пока нет</p>
<?php else: ?>
    <div style="display:flex; flex-direction:column; gap:12px;">
        <?php foreach ($rows as $fb):
            $st = $statuses[$fb['status']] ?? $statuses['new'];
        ?>
            <div style="background:#fff; border:1px solid #e0e8f0; border-radius:10px; padding:16px 20px; border-left:4px solid <?= $st[1] ?>;">
                <div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
                    <div>
                        <span style="font-size:15px; font-weight:700; color:#1E2A3A;"><?= htmlspecialchars($fb['name']) ?></span>
                        <span style="margin-left:12px; font-size:13px; color:#007AFF;"><?= htmlspecialchars($fb['email']) ?></span>
                        <?php if ($fb['phone']): ?>
                            <span style="margin-left:8px; font-size:13px; color:#5A6874;"><?= htmlspecialchars($fb['phone']) ?></span>
                        <?php endif; ?>
                        <?php if ($fb['user_login']): ?>
                            <span style="margin-left:8px; font-size:11px; color:#8A9BB0; background:#f5f5f5; padding:2px 8px; border-radius:20px;"><?= htmlspecialchars($fb['user_login']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:12px; color:#8A9BB0; white-space:nowrap;"><?= date('d.m.Y H:i', strtotime($fb['created_at'])) ?></span>
                        <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:<?= $st[2] ?>; color:<?= $st[1] ?>; white-space:nowrap;"><?= $st[0] ?></span>
                    </div>
                </div>

                <div style="font-size:14px; color:#2C3E4F; line-height:1.5; margin-bottom:12px; padding:10px 14px; background:#f9fbff; border-radius:6px;">
                    <?= nl2br(htmlspecialchars($fb['message'])) ?>
                </div>

                <form method="POST" action="?page=admin&section=feedback" style="display:flex; gap:6px; flex-wrap:wrap;">
                    <input type="hidden" name="admin_action" value="update_feedback_status">
                    <input type="hidden" name="feedback_id" value="<?= $fb['id'] ?>">
                    <?php foreach ($statuses as $val => [$label, $color, $bg]):
                        if ($val === $fb['status']) continue;
                    ?>
                        <button type="submit" name="status" value="<?= $val ?>"
                                style="padding:5px 14px; background:<?= $bg ?>; color:<?= $color ?>; border:1px solid <?= $color ?>; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                            → <?= $label ?>
                        </button>
                    <?php endforeach; ?>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

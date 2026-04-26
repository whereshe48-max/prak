<?php
$news_list = getDB()->query(
    "SELECT id, title, published, created_at FROM news ORDER BY created_at DESC"
)->fetchAll();
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">Новости</h2>
    <a href="?page=admin&section=news_edit"
       style="padding:8px 20px; background:#007AFF; color:#fff; border-radius:8px; font-weight:600; font-size:13px; text-decoration:none;">+ Добавить новость</a>
</div>

<?php if (!empty($_GET['saved'])): ?>
    <div style="color:#28a745; background:#f0fff4; padding:10px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">Новость сохранена.</div>
<?php endif; ?>

<?php if (!empty($_GET['deleted'])): ?>
    <div style="color:#dc3545; background:#fff3f3; padding:10px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">Новость удалена.</div>
<?php endif; ?>

<?php if (empty($news_list)): ?>
    <p style="color:#8A9BB0; font-size:14px;">Новостей пока нет</p>
<?php else: ?>
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#f5f8ff; text-align:left;">
                <?php foreach (['№', 'Заголовок', 'Дата', 'Статус', 'Действия'] as $h): ?>
                    <th style="padding:8px 12px; font-weight:600; color:#8A9BB0; font-size:11px; text-transform:uppercase; border-bottom:2px solid #e0e8f0;"><?= $h ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($news_list as $n): ?>
                <tr style="border-bottom:1px solid #e0e8f0;">
                    <td style="padding:10px 12px; color:#8A9BB0; width:48px;">#<?= $n['id'] ?></td>
                    <td style="padding:10px 12px; font-weight:600; color:#1E2A3A;">
                        <a href="?page=admin&section=news_edit&id=<?= $n['id'] ?>"
                           style="color:#1E2A3A; text-decoration:none;">
                            <?= htmlspecialchars(mb_strimwidth($n['title'], 0, 80, '...')) ?>
                        </a>
                    </td>
                    <td style="padding:10px 12px; color:#5A6874; white-space:nowrap;"><?= date('d.m.Y', strtotime($n['created_at'])) ?></td>
                    <td style="padding:10px 12px;">
                        <?php if ($n['published']): ?>
                            <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:#f0fff4; color:#28a745;">Опубликована</span>
                        <?php else: ?>
                            <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:#f5f5f5; color:#8A9BB0;">Скрыта</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:10px 12px;">
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            <!-- Редактировать -->
                            <a href="?page=admin&section=news_edit&id=<?= $n['id'] ?>"
                               style="padding:4px 12px; background:#e7f0ff; color:#007AFF; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none;">Ред.</a>

                            <!-- Публикация/Скрыть -->
                            <form method="POST" action="?page=admin&section=news" style="display:inline;">
                                <input type="hidden" name="admin_action" value="toggle_news">
                                <input type="hidden" name="news_id" value="<?= $n['id'] ?>">
                                <button type="submit"
                                        style="padding:4px 12px; background:<?= $n['published'] ? '#fff3e0' : '#f0fff4' ?>; color:<?= $n['published'] ? '#fd7e14' : '#28a745' ?>; border:none; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                                    <?= $n['published'] ? 'Скрыть' : 'Публ.' ?>
                                </button>
                            </form>

                            <!-- Удалить -->
                            <form method="POST" action="?page=admin&section=news" style="display:inline;"
                                  onsubmit="return confirm('Удалить новость «<?= htmlspecialchars(addslashes($n['title'])) ?>»?')">
                                <input type="hidden" name="admin_action" value="delete_news">
                                <input type="hidden" name="news_id" value="<?= $n['id'] ?>">
                                <button type="submit"
                                        style="padding:4px 12px; background:#fff3f3; color:#dc3545; border:none; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">Удал.</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
$news_id = (int)($_GET['id'] ?? 0);
$news    = null;

if ($news_id > 0) {
    $stmt = getDB()->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$news_id]);
    $news = $stmt->fetch();
    if (!$news) { $news_id = 0; }
}

// При ошибке сохранения используем POST-данные, иначе — данные из БД или пустые
$has_post_error = !empty($news_save_error);
$val_title     = $has_post_error ? ($_POST['title']     ?? '') : ($news['title']     ?? '');
$val_content   = $has_post_error ? ($_POST['content']   ?? '') : ($news['content']   ?? '');
$val_image     = $has_post_error ? ($_POST['image']     ?? '') : ($news['image']     ?? '');
$val_published = $has_post_error
    ? isset($_POST['published'])
    : ($news ? (bool)$news['published'] : true);
$val_date = $has_post_error
    ? ($_POST['published_date'] ?? '')
    : ($news['published_date'] ?? date('Y-m-d'));
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">
        <?= $news_id > 0 ? 'Редактировать новость' : 'Новая новость' ?>
    </h2>
    <a href="?page=admin&section=news" style="font-size:13px; color:#8A9BB0; text-decoration:none;">← К списку</a>
</div>

<?php if ($news_save_error): ?>
    <div style="color:#dc3545; background:#fff3f3; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
        <?= htmlspecialchars($news_save_error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="?page=admin&section=news_edit<?= $news_id > 0 ? '&id=' . $news_id : '' ?>"
      enctype="multipart/form-data" style="max-width:720px;">
    <input type="hidden" name="admin_action" value="save_news">
    <input type="hidden" name="news_id" value="<?= $news_id ?>">
    <input type="hidden" name="current_image" value="<?= htmlspecialchars($val_image) ?>">

    <div class="form-group">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Заголовок *</label>
        <input type="text" name="title" value="<?= htmlspecialchars($val_title) ?>" required
               style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
    </div>

    <div class="form-group">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Содержание *</label>
        <textarea name="content" required
                  style="width:100%; height:220px; padding:10px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; line-height:1.5; resize:vertical;"><?= htmlspecialchars($val_content) ?></textarea>
        <div style="font-size:11px; color:#8A9BB0; margin-top:4px;">Поддерживается перенос строк. HTML теги не обрабатываются.</div>
    </div>

    <div class="form-group">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Изображение</label>
        <?php if ($val_image): ?>
            <div style="margin-bottom:10px; display:flex; align-items:center; gap:12px;">
                <img src="<?= htmlspecialchars($val_image) ?>" alt="Текущее изображение"
                     style="max-width:160px; max-height:100px; object-fit:cover; border-radius:6px; border:1px solid #e0e8f0;">
                <span style="font-size:12px; color:#8A9BB0;">Текущее изображение.<br>Выберите новый файл, чтобы заменить.</span>
            </div>
        <?php endif; ?>
        <input type="file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp"
               style="display:block; padding:6px 0; font-family:inherit; font-size:14px; cursor:pointer;">
        <div style="font-size:11px; color:#8A9BB0; margin-top:4px;">Допустимые форматы: JPG, PNG, GIF, WEBP. Максимальный размер зависит от настроек сервера.</div>
    </div>

    <div class="form-group">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Дата новости</label>
        <input type="date" name="published_date" value="<?= htmlspecialchars($val_date) ?>"
               style="padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; cursor:pointer;">
    </div>

    <div class="form-group" style="display:flex; align-items:center; gap:10px;">
        <input type="checkbox" name="published" id="published" value="1" <?= $val_published ? 'checked' : '' ?>
               style="width:16px; height:16px; cursor:pointer;">
        <label for="published" style="font-size:14px; font-weight:600; color:#1E2A3A; cursor:pointer;">Опубликовать</label>
    </div>

    <?php if ($news_id > 0 && $news): ?>
        <div style="font-size:12px; color:#8A9BB0; margin-bottom:16px;">
            Создана: <?= date('d.m.Y H:i', strtotime($news['created_at'])) ?>
            &nbsp;·&nbsp;
            Обновлена: <?= date('d.m.Y H:i', strtotime($news['updated_at'])) ?>
        </div>
    <?php endif; ?>

    <div style="display:flex; gap:12px;">
        <button type="submit" class="login-btn" style="width:200px;">Сохранить</button>
        <a href="?page=admin&section=news"
           style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Отмена</a>
        <?php if ($news_id > 0): ?>
            <a href="?page=news" target="_blank"
               style="padding:10px 24px; background:#f5f8ff; color:#007AFF; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Просмотр ↗</a>
        <?php endif; ?>
    </div>
</form>

<?php
$pdo     = getDB();
$news_id = (int)($_GET['id'] ?? 0);

// Детальная страница новости
if ($news_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND published = 1");
    $stmt->execute([$news_id]);
    $item = $stmt->fetch();

    if (!$item) {
        echo '<p style="color:#dc3545;">Новость не найдена или снята с публикации.</p>';
        echo '<a href="?page=news" style="color:#007AFF; font-weight:600;">← Все новости</a>';
        return;
    }
    ?>
    <div style="margin-bottom:16px;">
        <a href="?page=news" style="font-size:13px; color:#007AFF; font-weight:600; text-decoration:none;">← Все новости</a>
    </div>

    <div style="font-size:12px; color:#007AFF; font-weight:600; margin-bottom:8px;">
        <?= $item['published_date'] ? date('d.m.Y', strtotime($item['published_date'])) : date('d.m.Y', strtotime($item['created_at'])) ?>
    </div>

    <h1 style="font-size:22px; font-weight:700; color:#1E2A3A; line-height:1.3; margin-bottom:20px;">
        <?= htmlspecialchars($item['title']) ?>
    </h1>

    <?php if ($item['image']): ?>
        <img src="<?= htmlspecialchars($item['image']) ?>"
             style="width:100%; max-height:360px; object-fit:cover; border-radius:10px; margin-bottom:20px;">
    <?php endif; ?>

    <div style="font-size:15px; color:#2C3E4F; line-height:1.7;">
        <?= nl2br(htmlspecialchars($item['content'])) ?>
    </div>
    <?php
    return;
}

// Список новостей
$per_page   = 8;
$current_pg = max(1, (int)($_GET['p'] ?? 1));
$offset     = ($current_pg - 1) * $per_page;

$total = (int)$pdo->query("SELECT COUNT(*) FROM news WHERE published = 1")->fetchColumn();
$pages = (int)ceil($total / $per_page);

$stmt = $pdo->prepare(
    "SELECT id, title, content, image, created_at, published_date FROM news
     WHERE published = 1 ORDER BY COALESCE(published_date, DATE(created_at)) DESC LIMIT ? OFFSET ?"
);
$stmt->execute([$per_page, $offset]);
$news_list = $stmt->fetchAll();
?>

<h1 style="margin-bottom:20px;">Новости</h1>

<div style="display:flex; flex-wrap:wrap; gap:20px; margin-bottom:24px;">
    <?php foreach ($news_list as $item): ?>
        <a href="?page=news&id=<?= $item['id'] ?>" style="text-decoration:none; color:inherit; display:block; width:270px;">
            <div style="background:#fff; border:1px solid #e0e8f0; border-radius:12px; overflow:hidden;
                        transition:box-shadow 0.2s, transform 0.2s;"
                 onmouseover="this.style.boxShadow='0 6px 20px rgba(0,122,255,0.15)'; this.style.transform='translateY(-2px)'"
                 onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                <?php if ($item['image']): ?>
                    <img src="<?= htmlspecialchars($item['image']) ?>"
                         style="width:100%; height:160px; object-fit:cover; display:block;">
                <?php else: ?>
                    <div style="width:100%; height:100px; background:#e7f0ff; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:28px; opacity:0.4;">📰</span>
                    </div>
                <?php endif; ?>
                <div style="padding:14px 16px;">
                    <div style="font-size:11px; color:#007AFF; font-weight:600; margin-bottom:6px;">
                        <?= $item['published_date'] ? date('d.m.Y', strtotime($item['published_date'])) : date('d.m.Y', strtotime($item['created_at'])) ?>
                    </div>
                    <div style="font-size:14px; font-weight:600; color:#1E2A3A; line-height:1.4; margin-bottom:8px;">
                        <?= htmlspecialchars($item['title']) ?>
                    </div>
                    <div style="font-size:12px; color:#8A9BB0; line-height:1.4;">
                        <?= htmlspecialchars(mb_strimwidth(strip_tags($item['content']), 0, 80, '...')) ?>
                    </div>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
    <div style="display:flex; gap:8px; align-items:center;">
        <?php if ($current_pg > 1): ?>
            <a href="?page=news&p=<?= $current_pg - 1 ?>"
               style="padding:6px 14px; border-radius:8px; background:#e0e8f0; color:#1E2A3A; font-weight:600; text-decoration:none;">←</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="?page=news&p=<?= $i ?>"
               style="padding:6px 14px; border-radius:8px; font-weight:600; text-decoration:none;
                      background:<?= $i === $current_pg ? '#007AFF' : '#e0e8f0' ?>;
                      color:<?= $i === $current_pg ? '#fff' : '#1E2A3A' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_pg < $pages): ?>
            <a href="?page=news&p=<?= $current_pg + 1 ?>"
               style="padding:6px 14px; border-radius:8px; background:#e0e8f0; color:#1E2A3A; font-weight:600; text-decoration:none;">→</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

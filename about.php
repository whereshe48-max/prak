<?php
$stmt = getDB()->prepare(
    "SELECT id, title, content, created_at FROM news
     WHERE published = 1 ORDER BY created_at DESC LIMIT 4"
);
$stmt->execute();
$latest_news = $stmt->fetchAll();
?>

<style>
/* ── Новости в левой колонке ─────────────────────────────── */
.about-news-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #8A9BB0;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e0e8f0;
}
.about-news-item {
    padding: 12px 0;
    border-bottom: 1px solid #eef2f7;
    text-decoration: none;
    color: inherit;
    display: block;
    transition: background 0.15s;
    border-radius: 6px;
    padding-left: 8px;
    margin-left: -8px;
    margin-right: -8px;
    padding-right: 8px;
}
.about-news-item:hover {
    background: #f0f5ff;
}
.about-news-item:last-of-type {
    border-bottom: none;
}
.about-news-date {
    font-size: 12px;
    font-weight: 600;
    color: #007AFF;
    margin-bottom: 4px;
}
.about-news-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E2A3A;
    line-height: 1.35;
    margin-bottom: 4px;
}
.about-news-desc {
    font-size: 12px;
    color: #8A9BB0;
    line-height: 1.45;
}
.about-all-news {
    display: inline-block;
    margin-top: 14px;
    font-size: 13px;
    font-weight: 600;
    color: #007AFF;
    text-decoration: none;
}
.about-all-news:hover { text-decoration: underline; }
</style>

<div class="two-columns">
    <div class="left-col">
        <div class="about-news-label">Последние новости</div>

        <?php if ($latest_news): ?>
            <?php foreach ($latest_news as $n): ?>
                <a href="?page=news&id=<?= $n['id'] ?>" class="about-news-item">
                    <div class="about-news-date"><?= date('d.m.Y', strtotime($n['created_at'])) ?></div>
                    <div class="about-news-title"><?= htmlspecialchars($n['title']) ?></div>
                    <div class="about-news-desc"><?= htmlspecialchars(mb_strimwidth(strip_tags($n['content']), 0, 85, '...')) ?></div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="font-size:13px; color:#8A9BB0; padding:12px 0;">Новости пока не опубликованы.</p>
        <?php endif; ?>

        <a href="?page=news" class="about-all-news">Все новости →</a>
    </div>

    <div class="right-col">
        <div class="lead-text">Акционерное общество «Каменск — Уральский металлургический завод» — Лидер федерального рейтинга лучших российских производителей алюминиевого проката</div>
        <div class="description">Ведущая российская многопрофильная компания, выпускающая 70 тыс. наименований продукции из 150 алюминиевых и магниевых сплавов, с богатой 80-летней историей успешной деятельности.</div>
        <div class="production-title">ПРОИЗВОДСТВЕННАЯ ПЛОЩАДКА КУМЗ</div>
        <ul class="production-list">
            <li>Прокатное производство</li>
            <li>Прессовое производство</li>
            <li>Кузнечное производство</li>
            <li>Литейное производство</li>
            <li>Механическая обработка</li>
            <li>Инструментальное производство</li>
        </ul>
    </div>
</div>

<?php
require_admin();
$section = $_GET['section'] ?? 'index';
$allowed_sections = ['index', 'orders', 'feedback', 'news', 'news_edit', 'vacancies', 'vacancies_edit'];
if (!in_array($section, $allowed_sections)) $section = 'index';

$nav_items = [
    'index'     => 'Дашборд',
    'orders'    => 'Заказы',
    'feedback'  => 'Обращения',
    'news'      => 'Новости',
    'vacancies' => 'Вакансии',
];
?>
<div style="display:flex; gap:8px; margin-bottom:24px; border-bottom:2px solid #e0e8f0; padding-bottom:12px; flex-wrap:wrap; align-items:center;">
    <span style="font-size:12px; font-weight:700; color:#fd7e14; background:#fff3e0; padding:4px 12px; border-radius:20px; flex-shrink:0;">ADMIN</span>
    <?php foreach ($nav_items as $sec => $label):
        $active = ($section === $sec)
               || ($section === 'news_edit'      && $sec === 'news')
               || ($section === 'vacancies_edit' && $sec === 'vacancies');
    ?>
        <a href="?page=admin&section=<?= $sec ?>"
           style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;
                  background:<?= $active ? '#007AFF' : '#e0e8f0' ?>;
                  color:<?= $active ? '#fff' : '#1E2A3A' ?>;">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
    <a href="?page=cabinet" style="margin-left:auto; padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#e0e8f0; color:#1E2A3A;">← Профиль</a>
</div>

<?php include __DIR__ . "/admin/{$section}.php"; ?>

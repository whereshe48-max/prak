<?php
$vac_id = (int)($_GET['id'] ?? 0);

// ── Детальная страница вакансии ────────────────────────────────────────────
if ($vac_id > 0):
    $stmt = getDB()->prepare("SELECT * FROM vacancies WHERE id = ? AND status = 'open'");
    $stmt->execute([$vac_id]);
    $vac = $stmt->fetch();

    if (!$vac): ?>
        <p style="color:#dc3545;">Вакансия не найдена или закрыта.</p>
        <a href="?page=vacancies" style="color:#007AFF; font-weight:600;">← Вакансии</a>
    <?php return; endif;

    $duties      = array_filter(array_map('trim', explode("\n", $vac['duties'])));
    $requirements = array_filter(array_map('trim', explode("\n", $vac['requirements'])));
    ?>

    <div style="margin-bottom:20px;">
        <a href="?page=vacancies" style="font-size:13px; color:#007AFF; font-weight:600; text-decoration:none;">← Все вакансии</a>
    </div>

    <h2 style="font-size:20px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">
        <?= htmlspecialchars($vac['title']) ?>
    </h2>

    <div style="max-width:640px; margin-bottom:24px;">
        <div style="display:grid; grid-template-columns:180px 1fr; border:1px solid #e0e8f0; border-radius:10px 10px 0 0; overflow:hidden;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Отдел</div>
            <div style="padding:14px 16px; font-size:14px; font-weight:600; color:#1E2A3A;"><?= htmlspecialchars($vac['dept']) ?></div>
        </div>
        <div style="display:grid; grid-template-columns:180px 1fr; border:1px solid #e0e8f0; border-top:none; border-radius:0 0 10px 10px; overflow:hidden;">
            <div style="background:#f5f8ff; padding:14px 16px; font-size:13px; font-weight:600; color:#8A9BB0;">Заработная плата</div>
            <div style="padding:14px 16px; font-size:14px; font-weight:700; color:#28a745;"><?= htmlspecialchars($vac['salary']) ?></div>
        </div>
    </div>

    <?php if (!empty($duties)): ?>
    <div style="max-width:640px; margin-bottom:20px;">
        <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:10px;">Должностные обязанности</h3>
        <ul style="padding-left:20px; display:flex; flex-direction:column; gap:6px;">
            <?php foreach ($duties as $d): ?>
                <li style="font-size:14px; color:#2C3E4F; line-height:1.6;"><?= htmlspecialchars($d) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if (!empty($requirements)): ?>
    <div style="max-width:640px; margin-bottom:28px;">
        <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:10px;">Требования</h3>
        <ul style="padding-left:20px; display:flex; flex-direction:column; gap:6px;">
            <?php foreach ($requirements as $r): ?>
                <li style="font-size:14px; color:#2C3E4F; line-height:1.6;"><?= htmlspecialchars($r) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div style="background:#e7f0ff; border-radius:10px; padding:16px 20px; max-width:640px; margin-bottom:28px;">
        <div style="font-size:14px; font-weight:700; color:#1E2A3A; margin-bottom:10px;">Контакты для отправки резюме</div>
        <div style="font-size:13px; color:#2C3E4F; line-height:2;">
            Резюме принимаются по e-mail или по адресу:<br>
            Отдел управления персоналом АО «КУМЗ» (ул. Южная, д. 6, второй этаж, кабинет 8)<br>
            📞 <a href="tel:+73439395276" style="color:#007AFF;">+7 (3439) 39-52-76</a><br>
            ✉️ <a href="mailto:SlobodchikovaAV@kumz.ru" style="color:#007AFF;">SlobodchikovaAV@kumz.ru</a>
        </div>
    </div>

    <a href="?page=vacancies"
       style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px;
              font-weight:600; font-size:14px; text-decoration:none; display:inline-block;">← Назад</a>

<?php endif; ?>

<!-- ── Список вакансий ──────────────────────────────────────────────────── -->
<?php
$vacancies = getDB()->query(
    "SELECT id, title, dept, salary FROM vacancies WHERE status = 'open' ORDER BY id ASC"
)->fetchAll();
?>

<p style="font-size:13px; color:#8A9BB0; margin-bottom:24px;">Открытые вакансии АО «КУМЗ»</p>

<?php if (empty($vacancies)): ?>
    <div style="text-align:center; padding:40px 0; color:#8A9BB0; font-size:15px;">
        В данный момент открытых вакансий нет.
    </div>
<?php else: ?>
    <div style="display:flex; flex-direction:column; gap:12px; max-width:760px;">
        <?php foreach ($vacancies as $vac): ?>
            <a href="?page=vacancies&id=<?= $vac['id'] ?>"
               style="background:#fff; border:1px solid #e0e8f0; border-radius:12px; padding:20px 24px;
                      text-decoration:none; display:block;
                      box-shadow:0 2px 8px rgba(0,0,0,0.04); transition:filter 0.15s, transform 0.15s, box-shadow 0.15s;"
               onmouseover="this.style.filter='brightness(0.94)'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.10)';"
               onmouseout="this.style.filter=''; this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                <div style="font-size:16px; font-weight:700; color:#1E2A3A; margin-bottom:5px;">
                    <?= htmlspecialchars($vac['title']) ?>
                </div>
                <div style="font-size:13px; color:#8A9BB0; margin-bottom:10px;">
                    <?= htmlspecialchars($vac['dept']) ?>
                </div>
                <div style="font-size:14px; font-weight:600; color:#28a745;">
                    <?= htmlspecialchars($vac['salary']) ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div style="margin-top:28px; background:#f5f8ff; border-radius:10px; padding:16px 20px; max-width:760px;">
    <div style="font-size:13px; font-weight:700; color:#1E2A3A; margin-bottom:8px;">Контакты для отправки резюме</div>
    <div style="font-size:13px; color:#2C3E4F; line-height:2;">
        Резюме принимаются по e-mail или по адресу:<br>
        Отдел управления персоналом АО «КУМЗ» (ул. Южная, д. 6, второй этаж, кабинет 8)<br>
        📞 <a href="tel:+73439395276" style="color:#007AFF;">+7 (3439) 39-52-76</a>&nbsp;&nbsp;
        ✉️ <a href="mailto:SlobodchikovaAV@kumz.ru" style="color:#007AFF;">SlobodchikovaAV@kumz.ru</a>
    </div>
</div>

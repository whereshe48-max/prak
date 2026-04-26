<?php
$vac_id = (int)($_GET['id'] ?? 0);
$vac    = null;

if ($vac_id > 0) {
    $stmt = getDB()->prepare("SELECT * FROM vacancies WHERE id = ?");
    $stmt->execute([$vac_id]);
    $vac = $stmt->fetch();
    if (!$vac) { $vac_id = 0; }
}

$has_err = !empty($vacancy_save_error);
$val = [
    'title'        => $has_err ? ($_POST['vac_title']        ?? '') : ($vac['title']        ?? ''),
    'dept'         => $has_err ? ($_POST['vac_dept']         ?? '') : ($vac['dept']         ?? ''),
    'salary'       => $has_err ? ($_POST['vac_salary']       ?? '') : ($vac['salary']       ?? ''),
    'duties'       => $has_err ? ($_POST['vac_duties']       ?? '') : ($vac['duties']       ?? ''),
    'requirements' => $has_err ? ($_POST['vac_requirements'] ?? '') : ($vac['requirements'] ?? ''),
];
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A;">
        <?= $vac_id > 0 ? 'Редактировать вакансию' : 'Новая вакансия' ?>
    </h2>
    <a href="?page=admin&section=vacancies" style="font-size:13px; color:#8A9BB0; text-decoration:none;">← К списку</a>
</div>

<?php if ($vacancy_save_error): ?>
    <div style="color:#dc3545; background:#fff3f3; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
        <?= htmlspecialchars($vacancy_save_error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="?page=admin&section=vacancies_edit<?= $vac_id > 0 ? '&id='.$vac_id : '' ?>"
      style="max-width:720px;">
    <input type="hidden" name="admin_action" value="save_vacancy">
    <input type="hidden" name="vacancy_id"   value="<?= $vac_id ?>">

    <div class="form-group" style="margin-bottom:16px;">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Название вакансии *</label>
        <input type="text" name="vac_title" value="<?= htmlspecialchars($val['title']) ?>" required
               style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 16px; margin-bottom:16px;">
        <div class="form-group">
            <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Отдел</label>
            <input type="text" name="vac_dept" value="<?= htmlspecialchars($val['dept']) ?>"
                   style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
        </div>
        <div class="form-group">
            <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Заработная плата</label>
            <input type="text" name="vac_salary" value="<?= htmlspecialchars($val['salary']) ?>"
                   placeholder="от 50 000 ₽ в месяц"
                   style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
        </div>
    </div>

    <div class="form-group" style="margin-bottom:16px;">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Должностные обязанности</label>
        <textarea name="vac_duties" rows="8"
                  style="width:100%; padding:10px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; line-height:1.6; resize:vertical;"><?= htmlspecialchars($val['duties']) ?></textarea>
        <div style="font-size:11px; color:#8A9BB0; margin-top:4px;">Каждый пункт — с новой строки.</div>
    </div>

    <div class="form-group" style="margin-bottom:24px;">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Требования</label>
        <textarea name="vac_requirements" rows="6"
                  style="width:100%; padding:10px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; line-height:1.6; resize:vertical;"><?= htmlspecialchars($val['requirements']) ?></textarea>
        <div style="font-size:11px; color:#8A9BB0; margin-top:4px;">Каждый пункт — с новой строки.</div>
    </div>

    <div style="display:flex; gap:12px;">
        <button type="submit" class="login-btn" style="width:200px;">Сохранить</button>
        <a href="?page=admin&section=vacancies"
           style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Отмена</a>
        <?php if ($vac_id > 0): ?>
            <a href="?page=vacancies&id=<?= $vac_id ?>" target="_blank"
               style="padding:10px 24px; background:#f5f8ff; color:#007AFF; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Просмотр ↗</a>
        <?php endif; ?>
    </div>
</form>

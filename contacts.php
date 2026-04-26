<h1>Контакты</h1>

<div style="background:#007AFF; border-radius:10px; padding:16px 24px; display:flex; gap:40px; margin-bottom:24px; color:#fff; font-weight:600;">
    <div><div style="font-size:12px; opacity:0.8; margin-bottom:4px;">E-MAIL</div>any@kumw.ru</div>
    <div><div style="font-size:12px; opacity:0.8; margin-bottom:4px;">АДРЕС</div>623405 Свердловская обл. г. Каменск-Уральский, ул. Заводская 5</div>
    <div><div style="font-size:12px; opacity:0.8; margin-bottom:4px;">ТЕЛЕФОН</div>+7 (3439) 39-53-00</div>
</div>

<div style="margin-bottom:24px;">
    <h3 style="font-size:16px; font-weight:600; margin-bottom:16px;">Контактные лица</h3>
    <div style="display:flex; flex-wrap:wrap; gap:12px;">
        <?php
        $contacts_list = [
            ['Приёмная генерального директора',            '+7 (3439) 39-51-16, +7 (3439) 39-50-18'],
            ['Приёмная коммерческого директора',           '+7 (3439) 39-50-68'],
            ['Приёмная директора по экономике и финансам', '+7 (3439) 39-51-72'],
            ['Дирекция по закупкам',                       '+7 (3439) 39-52-95'],
            ['Начальник транспортного отдела',             '+7 (3439) 39-54-59'],
            ['Начальник отдела продаж «Дистрибьюторы»',   '+7 (3439) 39-50-74'],
            ['Начальник отдела экспортных продаж',         '+7 (3439) 39-53-76'],
            ['Начальник бюро по социальной работе',        '+7 (3439) 39-51-37'],
            ['Пресс-служба',                               '+7 (3439) 39-50-73'],
        ];
        foreach ($contacts_list as $c): ?>
            <div style="background:#C8DEFF; border-radius:8px; padding:12px 16px; width:280px;">
                <div style="font-size:13px; font-weight:600; margin-bottom:6px;"><?= htmlspecialchars($c[0]) ?></div>
                <div style="font-size:13px; color:#2C3E4F;"><?= htmlspecialchars($c[1]) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div>
    <h3 style="font-size:16px; font-weight:600; margin-bottom:16px;">Обратная связь</h3>

    <?php if (!empty($feedback_sent)): ?>
        <div style="color:#28a745; background:#f0fff4; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
            Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.
        </div>
    <?php endif; ?>

    <?php if (!empty($feedback_error)): ?>
        <div style="color:#dc3545; background:#fff3f3; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
            <?= htmlspecialchars($feedback_error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="?page=contacts" style="max-width:680px;">
        <div class="form-group">
            <input type="text" name="fb_name"
                   value="<?= htmlspecialchars($_POST['fb_name'] ?? '') ?>"
                   placeholder="ФИО" required style="width:100%;">
        </div>
        <div class="form-group">
            <input type="email" name="fb_email"
                   value="<?= htmlspecialchars($_POST['fb_email'] ?? '') ?>"
                   placeholder="E-mail" required style="width:100%;">
        </div>
        <div class="form-group">
            <input type="tel" name="fb_phone"
                   value="<?= htmlspecialchars($_POST['fb_phone'] ?? '') ?>"
                   placeholder="+7 (___) ___-__-__" style="width:100%;"
                   pattern="[\+]?[\d\s\-\(\)]{7,20}"
                   oninvalid="this.setCustomValidity('Введите корректный номер телефона (только цифры, +, -, пробелы, скобки)')"
                   oninput="this.setCustomValidity('')">
        </div>
        <div class="form-group">
            <textarea name="fb_message" placeholder="Ваш комментарий" required
                      style="width:100%; height:100px; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; resize:vertical;"><?= htmlspecialchars($_POST['fb_message'] ?? '') ?></textarea>
        </div>
        <div class="form-group" style="display:flex; align-items:flex-start; gap:10px;">
            <input type="checkbox" name="fb_agree" id="fb_agree" required
                   style="width:16px; height:16px; margin-top:2px; flex-shrink:0; cursor:pointer;"
                   oninvalid="this.setCustomValidity('Пожалуйста, подтвердите согласие на обработку персональных данных')"
                   onchange="this.setCustomValidity('')">
            <label for="fb_agree" style="font-size:13px; color:#2C3E4F; line-height:1.5; cursor:pointer;">
                Согласен с политикой в отношении обработки персональных данных.
            </label>
        </div>
        <button type="submit" class="login-btn" style="width:200px;">Отправить</button>
    </form>
</div>

<?php if (!is_logged_in()): ?>
    <div style="color:#856404; background:#fff3cd; border:1px solid #ffc107; border-radius:8px; padding:14px 18px; font-size:14px; font-weight:600;">
        Оформление заказа возможно только после авторизации.
        <a href="?page=login" style="color:#007AFF; margin-left:8px;">Войти</a>
    </div>
<?php return; endif; ?>

<div style="display:flex; gap:8px; margin-bottom:24px; border-bottom:2px solid #e0e8f0; padding-bottom:12px; flex-wrap:wrap;">
    <?php foreach (['cabinet' => 'Профиль', 'settings' => 'Редактировать', 'order' => 'Оформить заказ', 'my_orders' => 'Мои заказы'] as $p => $label): ?>
        <a href="?page=<?= $p ?>"
           style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;
                  background:<?= $page === $p ? '#007AFF' : '#e0e8f0' ?>;
                  color:<?= $page === $p ? '#fff' : '#1E2A3A' ?>;">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
    <?php if (is_admin()): ?>
        <a href="?page=admin" style="padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#ffd700; color:#1E2A3A;">Панель администратора</a>
    <?php endif; ?>
    <a href="?page=logout" style="margin-left:auto; padding:8px 18px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none; background:#f8d7da; color:#842029;">Выйти</a>
</div>

<h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:6px;">Оформить заявку на продукцию</h2>
<p style="font-size:13px; color:#8A9BB0; margin-bottom:20px;">Заявка будет передана менеджеру. С вами свяжутся в течение одного рабочего дня.</p>

<?php if ($order_error): ?>
    <div style="color:#dc3545; background:#fff3f3; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
        <?= htmlspecialchars($order_error) ?>
    </div>
<?php endif; ?>

<?php
$product_options = [
    'Плиты и листы из алюминиевых сплавов',
    'Профили и прессованные изделия',
    'Поковки и штамповки',
    'Трубы и трубные заготовки',
    'Резка и черновая механическая обработка',
    'Специальные сплавы',
];
$post_products   = $_POST['product']  ?? [''];
$post_quantities = $_POST['quantity'] ?? [''];
$post_units      = $_POST['unit']     ?? ['т'];
$post_comment    = htmlspecialchars($_POST['comment'] ?? '');
if (!is_array($post_products))   $post_products   = [$post_products];
if (!is_array($post_quantities)) $post_quantities = [$post_quantities];
if (!is_array($post_units))      $post_units      = [$post_units];
$row_count = max(1, count($post_products));
?>

<datalist id="products-list">
    <?php foreach ($product_options as $opt): ?>
        <option value="<?= htmlspecialchars($opt) ?>">
    <?php endforeach; ?>
</datalist>

<form method="POST" action="?page=order" style="max-width:640px;" id="order-form">

    <div id="items-container">
        <?php for ($i = 0; $i < $row_count; $i++): ?>
            <div class="order-item" style="background:#f8faff; border:1px solid #e0e8f0; border-radius:10px; padding:16px; margin-bottom:12px; position:relative;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                    <span style="font-size:13px; font-weight:600; color:#007AFF;" class="item-number">Позиция <?= $i + 1 ?></span>
                    <?php if ($i > 0): ?>
                        <button type="button" onclick="removeItem(this)"
                                style="background:none; border:none; color:#dc3545; font-size:18px; cursor:pointer; line-height:1; padding:0 4px;" title="Удалить позицию">×</button>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>
                </div>

                <div class="form-group" style="margin-bottom:12px;">
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Вид продукции *</label>
                    <input type="text" name="product[]"
                           value="<?= htmlspecialchars($post_products[$i] ?? '') ?>"
                           list="products-list"
                           placeholder="Выберите или введите вид продукции"
                           required
                           style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
                </div>

                <div style="display:grid; grid-template-columns:2fr 1fr; gap:0 16px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Количество *</label>
                        <input type="number" name="quantity[]"
                               value="<?= htmlspecialchars($post_quantities[$i] ?? '') ?>"
                               min="0.001" step="0.001" placeholder="0.000" required
                               style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Ед. изм. *</label>
                        <select name="unit[]"
                                style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; background:#fff; font-size:14px; height:38px;">
                            <?php foreach (['т' => 'т (тонны)', 'кг' => 'кг', 'шт' => 'шт'] as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= ($post_units[$i] ?? 'т') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <button type="button" id="add-item-btn" onclick="addItem()"
            style="display:flex; align-items:center; gap:6px; background:#e7f0ff; border:none; color:#007AFF;
                   font-family:inherit; font-size:14px; font-weight:600; padding:10px 18px;
                   border-radius:8px; cursor:pointer; margin-bottom:20px;">
        <span style="font-size:18px; line-height:1;">+</span> Добавить позицию
    </button>

    <div class="form-group">
        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Комментарий к заявке</label>
        <textarea name="comment" placeholder="Марка сплава, ГОСТ, размеры, срок поставки и другие пожелания..."
                  style="width:100%; height:100px; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; resize:vertical;"><?= $post_comment ?></textarea>
    </div>

    <div style="background:#e7f0ff; border-radius:8px; padding:12px 16px; margin-bottom:20px; font-size:13px; color:#1E2A3A;">
        <strong>Контактные данные из профиля:</strong><br>
        <?= htmlspecialchars($_SESSION['last_name'] . ' ' . $_SESSION['first_name']) ?>
        — заявка будет привязана к вашему аккаунту.
    </div>

    <div style="display:flex; gap:12px;">
        <button type="submit" class="login-btn" style="width:220px;">Отправить заявку</button>
        <a href="?page=my_orders" style="padding:10px 24px; background:#e0e8f0; color:#1E2A3A; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">Мои заявки</a>
    </div>
</form>

<script>
function addItem() {
    var container = document.getElementById('items-container');
    var items = container.querySelectorAll('.order-item');
    var num = items.length + 1;

    var div = document.createElement('div');
    div.className = 'order-item';
    div.style.cssText = 'background:#f8faff; border:1px solid #e0e8f0; border-radius:10px; padding:16px; margin-bottom:12px; position:relative;';
    div.innerHTML =
        '<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">' +
            '<span style="font-size:13px; font-weight:600; color:#007AFF;" class="item-number">Позиция ' + num + '</span>' +
            '<button type="button" onclick="removeItem(this)" ' +
                    'style="background:none; border:none; color:#dc3545; font-size:18px; cursor:pointer; line-height:1; padding:0 4px;" title="Удалить позицию">×</button>' +
        '</div>' +
        '<div class="form-group" style="margin-bottom:12px;">' +
            '<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Вид продукции *</label>' +
            '<input type="text" name="product[]" list="products-list" placeholder="Выберите или введите вид продукции" required ' +
                   'style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">' +
        '</div>' +
        '<div style="display:grid; grid-template-columns:2fr 1fr; gap:0 16px;">' +
            '<div class="form-group" style="margin-bottom:0;">' +
                '<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Количество *</label>' +
                '<input type="number" name="quantity[]" min="0.001" step="0.001" placeholder="0.000" required ' +
                       'style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px;">' +
            '</div>' +
            '<div class="form-group" style="margin-bottom:0;">' +
                '<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px; color:#1E2A3A;">Ед. изм. *</label>' +
                '<select name="unit[]" style="width:100%; padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; background:#fff; font-size:14px; height:38px;">' +
                    '<option value="т">т (тонны)</option>' +
                    '<option value="кг">кг</option>' +
                    '<option value="шт">шт</option>' +
                '</select>' +
            '</div>' +
        '</div>';

    container.appendChild(div);
    renumberItems();
    div.querySelector('input[name="product[]"]').focus();
}

function removeItem(btn) {
    var item = btn.closest('.order-item');
    item.remove();
    renumberItems();
}

function renumberItems() {
    document.querySelectorAll('#items-container .order-item').forEach(function(item, idx) {
        var label = item.querySelector('.item-number');
        if (label) label.textContent = 'Позиция ' + (idx + 1);
        // Show/hide remove button on first row
        var removeBtn = item.querySelector('button[onclick="removeItem(this)"]');
        if (idx === 0 && removeBtn) removeBtn.remove();
        if (idx > 0 && !item.querySelector('button[onclick="removeItem(this)"]')) {
            var header = item.querySelector('div');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('onclick', 'removeItem(this)');
            btn.title = 'Удалить позицию';
            btn.style.cssText = 'background:none; border:none; color:#dc3545; font-size:18px; cursor:pointer; line-height:1; padding:0 4px;';
            btn.textContent = '×';
            header.appendChild(btn);
        }
    });
}
</script>

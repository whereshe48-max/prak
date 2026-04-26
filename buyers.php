<?php
$active_section = $_GET['section'] ?? 'products';
$allowed_sections = ['products', 'certificates', 'anodizing', 'shipbuilding', 'ribbed'];
if (!in_array($active_section, $allowed_sections)) $active_section = 'products';

$products_data = [
    ['Плиты',           'Д16',   '–',     '85',   '1200', '3000', 'ГОСТ 17232-2023',      1775, 2,  '601110'],
    ['Плиты',           'АМГ6',  '–',     '35',   '1200', '3000', 'ГОСТ 17232-2023',      1030, 3,  '601301'],
    ['Плиты',           'Д16',   '–',     '140',  '1200', '3000', 'ГОСТ 17232-2023',      1480, 1,  '602017'],
    ['Плиты',           'Д16',   '–',     '120',  '1200', '3000', 'ГОСТ 17232-2023',      2580, 2,  '602054'],
    ['Плиты',           'АМГ6',  '–',     '60',   '1200', '1850', 'ГОСТ 17232-2023',       365, 1,  '602145'],
    ['Плиты',           'Д16',   '–',     '22',   '1200', '3000', 'ГОСТ 17232-2023',       930, 4,  '601237'],
    ['Плиты',           'Д16',   '–',     '28',   '1200', '3000', 'ГОСТ 17232-2023',       305, 1,  '601650'],
    ['Плиты',           'Д16',   '–',     '200',  '1200', '1700', 'ГОСТ 17232-2023',      1255, 1,  '601106'],
    ['Плиты',           '6082',  'T651',  '180',  '1250', '2500', 'EN 485-1:2016',        1515, 1,  '604282'],
    ['Плиты',           '2024',  'T351',  '80',   '1500', '3000', 'ASTM B209-14',         1005, 1,  '601761'],
    ['Плиты',           '6061',  'T651',  '29',   '1270', '2750', 'ASTM B209-14',          550, 2,  '604209'],
    ['Плиты',           '2024',  'T351',  '23',   '1524', '3048', 'ASTM B209-14',         1240, 4,  '602462'],
    ['Плиты',           '7075',  'T7351', '9.53', '1500', '3000', 'ASTM B209/B209M-21',   736, 6,  '713323'],
    ['Листы',           '64430', 'O',     '3.15', '1200', '3600', 'IS 737:2024',          1964, 54, '898104'],
    ['Листы',           '64430', 'O',     '3.15', '1200', '3600', 'IS 737:2024',          1780, 49, '898102'],
    ['Листы',           'АМГ2',  'М',     '2',    '1500', '6000', 'ГОСТ 21631-2019',       243, 12, '445201'],
    ['Листы',           'АМГ3',  'М',     '3',    '1500', '4000', 'ГОСТ 21631-2019',       485, 8,  '445308'],
    ['Листы',           'АМГ5',  'М',     '4',    '1500', '4000', 'ГОСТ 21631-2019',       610, 6,  '445412'],
    ['Листы рифленые',  'АМГ2',  'М',     '3',    '1500', '6000', 'ГОСТ 21631-2019',       520, 10, '550412'],
    ['Листы рифленые',  'АМГ3',  'М',     '3',    '2000', '6000', 'ГОСТ 21631-2019',       820, 7,  '550601'],
    ['Ленты',           'АМГ2',  'М',     '1',    '1000', '–',    'ГОСТ 13726-97',         320, 5,  '771023'],
    ['Ленты',           'АД1',   'М',     '1.5',  '1200', '–',    'ГОСТ 13726-97',         410, 4,  '771108'],
    ['Пруток',          '2024',  'T4',    '80',   '–',    '3000', 'EN 754-2',              412, 6,  '556712'],
    ['Пруток',          'Д16',   'Т',     '50',   '–',    '4000', 'ГОСТ 21488-97',         280, 8,  '556840'],
];

$cert_list = [
    ['cert1.jpg', 'Сертификат на СМК на соответствие ГОСТ Р 58873-2020, ГОСТ Р ИСО 9001-2015'],
    ['cert2.png', 'Сертификат на СМК на соответствие ISO 9001'],
    ['cert3.jpg', 'Сертификат на производство авиационного материала'],
    ['cert4.jpg', 'Свидетельство о признании Российское классификационное общество (РКО)'],
    ['cert5.jpg', 'Сертификат на соответствие системы менеджмента в области охраны здоровья и безопасности труда ГОСТ Р ИСО 45001-2020'],
    ['cert6.jpg', 'Сертификат на соответствие системы экологического менеджмента ГОСТ Р ИСО 14001-2016'],
    ['cert7.jpg', 'Свидетельство о признании изготовителя РМРС'],
    ['cert8.png', 'Сертификат на производство'],
];
?>

<h1>Покупателям</h1>

<div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:28px;">
    <?php
    $tabs = [
        'products'     => 'Продукция в наличии',
        'certificates' => 'Сертификаты',
        'anodizing'    => 'Листы для анодирования',
        'shipbuilding' => 'Листы для судостроения',
        'ribbed'       => 'Рифленый лист для фургона',
    ];
    foreach ($tabs as $key => $label):
        $active = $active_section === $key;
    ?>
        <a href="?page=buyers&section=<?= $key ?>"
           style="padding:10px 20px; border-radius:40px; font-weight:600; font-size:14px; text-decoration:none;
                  background:<?= $active ? '#007AFF' : '#e0e8f0' ?>;
                  color:<?= $active ? '#fff' : '#1E2A3A' ?>;"><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
</div>

<?php if ($active_section === 'products'): ?>

    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:16px;">Продукция в наличии</h2>

    <div style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px; align-items:flex-end;">
        <div>
            <label style="display:block; font-size:12px; color:#8A9BB0; font-weight:600; margin-bottom:4px;">ВИД ПРОДУКЦИИ</label>
            <select id="filter-type" onchange="filterProducts()"
                    style="padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; background:#fff; min-width:180px; cursor:pointer;">
                <option value="">Все виды</option>
                <option>Плиты</option>
                <option>Листы</option>
                <option>Листы рифленые</option>
                <option>Ленты</option>
                <option>Пруток</option>
            </select>
        </div>
        <div>
            <label style="display:block; font-size:12px; color:#8A9BB0; font-weight:600; margin-bottom:4px;">СПЛАВ</label>
            <select id="filter-alloy" onchange="filterProducts()"
                    style="padding:8px 12px; border:1px solid #C8D0D8; border-radius:8px; font-family:inherit; font-size:14px; background:#fff; min-width:140px; cursor:pointer;">
                <option value="">Все сплавы</option>
                <option>Д16</option>
                <option>АМГ2</option>
                <option>АМГ3</option>
                <option>АМГ5</option>
                <option>АМГ6</option>
                <option>2024</option>
                <option>6061</option>
                <option>6082</option>
                <option>7075</option>
                <option>64430</option>
                <option>АД1</option>
            </select>
        </div>
        <button onclick="resetFilters()"
                style="padding:8px 18px; border:1px solid #C8D0D8; border-radius:8px; background:#fff; font-family:inherit; font-size:14px; color:#8A9BB0; cursor:pointer;">
            Сбросить
        </button>
        <div style="margin-left:auto;">
            <span id="prod-count" style="font-size:13px; color:#8A9BB0;"></span>
        </div>
    </div>

    <div style="overflow-x:auto; margin-bottom:24px;">
        <table id="prod-table" style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
                <tr style="background:#f0f5ff; color:#1E2A3A;">
                    <th style="padding:10px 12px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8;">Вид продукции</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8;">Сплав</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8;">Состояние</th>
                    <th style="padding:10px 12px; text-align:right; font-weight:600; border-bottom:2px solid #C8D0D8;">Толщина, мм</th>
                    <th style="padding:10px 12px; text-align:right; font-weight:600; border-bottom:2px solid #C8D0D8;">Ширина, мм</th>
                    <th style="padding:10px 12px; text-align:right; font-weight:600; border-bottom:2px solid #C8D0D8;">Длина, мм</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8;">Стандарт</th>
                    <th style="padding:10px 12px; text-align:right; font-weight:600; border-bottom:2px solid #C8D0D8;">Вес нетто, кг</th>
                    <th style="padding:10px 12px; text-align:right; font-weight:600; border-bottom:2px solid #C8D0D8;">Кол-во, шт</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8;">№ упаковки</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products_data as $i => $p): ?>
                    <tr class="prod-row"
                        data-type="<?= htmlspecialchars($p[0]) ?>"
                        data-alloy="<?= htmlspecialchars($p[1]) ?>"
                        style="background:<?= $i % 2 === 0 ? '#fff' : '#f8faff' ?>; border-bottom:1px solid #e8eef5;">
                        <td style="padding:9px 12px; font-weight:600; color:#1E2A3A;"><?= htmlspecialchars($p[0]) ?></td>
                        <td style="padding:9px 12px; color:#007AFF; font-weight:600;"><?= htmlspecialchars($p[1]) ?></td>
                        <td style="padding:9px 12px; color:#2C3E4F;"><?= htmlspecialchars($p[2]) ?></td>
                        <td style="padding:9px 12px; text-align:right; color:#2C3E4F;"><?= htmlspecialchars($p[3]) ?></td>
                        <td style="padding:9px 12px; text-align:right; color:#2C3E4F;"><?= htmlspecialchars($p[4]) ?></td>
                        <td style="padding:9px 12px; text-align:right; color:#2C3E4F;"><?= htmlspecialchars($p[5]) ?></td>
                        <td style="padding:9px 12px; color:#2C3E4F; white-space:nowrap;"><?= htmlspecialchars($p[6]) ?></td>
                        <td style="padding:9px 12px; text-align:right; color:#2C3E4F;"><?= number_format($p[7], 0, '.', ' ') ?></td>
                        <td style="padding:9px 12px; text-align:right; color:#2C3E4F;"><?= $p[8] ?></td>
                        <td style="padding:9px 12px; color:#8A9BB0; font-size:12px;"><?= htmlspecialchars($p[9]) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr id="no-results" style="display:none;">
                    <td colspan="10" style="padding:24px; text-align:center; color:#8A9BB0; font-style:italic;">
                        По выбранным фильтрам ничего не найдено
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
        <a href="?page=order" class="login-btn" style="width:220px; text-align:center; text-decoration:none;">
            Оформить заказ
        </a>
        <span style="font-size:13px; color:#8A9BB0;">Для уточнения наличия и цен свяжитесь с отделом продаж: <strong>+7 (3439) 39-53-00</strong></span>
    </div>

    <script>
    function filterProducts() {
        var type  = document.getElementById('filter-type').value;
        var alloy = document.getElementById('filter-alloy').value;
        var rows  = document.querySelectorAll('.prod-row');
        var visible = 0;
        rows.forEach(function(row) {
            var show = true;
            if (type  && row.dataset.type  !== type)  show = false;
            if (alloy && row.dataset.alloy !== alloy) show = false;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('no-results').style.display = visible === 0 ? '' : 'none';
        document.getElementById('prod-count').textContent = 'Показано: ' + visible + ' из ' + rows.length;
    }
    function resetFilters() {
        document.getElementById('filter-type').value  = '';
        document.getElementById('filter-alloy').value = '';
        filterProducts();
    }
    filterProducts();
    </script>

<?php elseif ($active_section === 'certificates'): ?>

    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:8px;">Сертификаты и декларации</h2>
    <p style="font-size:14px; color:#8A9BB0; margin-bottom:24px;">
        АО «КУМЗ» имеет сертификаты качества и соответствия на производство продукции из алюминиевых сплавов.
    </p>

    <div style="display:flex; flex-wrap:wrap; gap:20px;">
        <?php foreach ($cert_list as $c): ?>
            <div style="width:260px; background:#fff; border:1px solid #e0e8f0; border-radius:12px; overflow:hidden;
                        transition:box-shadow 0.2s;"
                 onmouseover="this.style.boxShadow='0 6px 20px rgba(0,122,255,0.12)'"
                 onmouseout="this.style.boxShadow='none'">
                <a href="/assets/images/certificates/<?= $c[0] ?>" target="_blank" style="display:block;">
                    <img src="/assets/images/certificates/<?= $c[0] ?>"
                         alt="<?= htmlspecialchars($c[1]) ?>"
                         style="width:100%; height:200px; object-fit:contain; padding:12px; box-sizing:border-box; background:#f8faff;">
                </a>
                <div style="padding:12px 14px; border-top:1px solid #e8eef5;">
                    <p style="font-size:12px; color:#2C3E4F; line-height:1.5; margin:0;"><?= htmlspecialchars($c[1]) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($active_section === 'anodizing'): ?>

    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:16px;">Листы для анодирования</h2>

    <div style="display:flex; gap:32px; flex-wrap:wrap; margin-bottom:28px;">
        <div style="flex:1; min-width:280px;">
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                Анодирование — специальная технология создания красивого и прочного износостойкого покрытия.
                Покрытие вырастает непосредственно из самого металла, что обеспечивает высокую адгезию и долговечность.
            </p>
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                АО «КУМЗ» производит листы из сплава <strong>5005А</strong> специально для анодирования
                по техническим условиям <strong>ТУ 1-804-610-2021</strong>. Производственный процесс
                обеспечивает постоянный цветовой тон от партии к партии, что позволяет получать
                единообразный внешний вид на больших площадях.
            </p>
            <p style="font-size:14px; color:#8A9BB0; line-height:1.7;">
                Применение: фасадные панели, спортивные сооружения, интерьеры станций метро.
            </p>
        </div>
        <div style="flex-shrink:0;">
            <img src="/assets/images/buyers/anodizing.png" alt="Листы для анодирования"
                 style="width:340px; max-width:100%; border-radius:12px; object-fit:cover;">
        </div>
    </div>

    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">Типоразмеры</h3>
    <div style="overflow-x:auto; margin-bottom:28px;">
        <table style="border-collapse:collapse; font-size:14px; min-width:500px;">
            <thead>
                <tr style="background:#f0f5ff;">
                    <th style="padding:10px 16px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Продукт</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Толщина, мм</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Ширина, мм</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Длина, мм</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 16px; font-weight:600; color:#2C3E4F;">Лист</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">0,5 – 4,0</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">1200 – 2000</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">2000 – 12000</td>
                </tr>
                <tr style="background:#f8faff; border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 16px; font-weight:600; color:#2C3E4F;">Лента</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">0,5 – 4,0</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">1200 – 2000</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">–</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">Реализованные объекты</h3>
    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
        <?php
        $projects = ['СКА Арена', 'Жилой комплекс «Береговой-2»', 'Жилой комплекс Clever Park',
                     'Станция метро «Пыхтино»', 'Стела «Казань — город трудовой доблести»'];
        foreach ($projects as $proj): ?>
            <span style="background:#e7f0ff; color:#007AFF; border-radius:20px; padding:6px 14px; font-size:13px; font-weight:600;">
                <?= htmlspecialchars($proj) ?>
            </span>
        <?php endforeach; ?>
    </div>

<?php elseif ($active_section === 'shipbuilding'): ?>

    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:16px;">Листы для судостроения</h2>

    <div style="display:flex; gap:32px; flex-wrap:wrap; margin-bottom:28px;">
        <div style="flex:1; min-width:280px;">
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                Листы из алюминиевого сплава <strong>5083 H111</strong> широко применяются при производстве
                катамаранов, лодок и быстроходных катеров. Производители самостоятельно изготавливают
                профили из листа методом гибки, а также формируют корпуса судов сложной формы.
            </p>
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                АО «КУМЗ» разработало материал <strong>5083КМ</strong> (КУМЗ Марин) по техническим условиям
                <strong>ТУ 1-804-643-2025</strong> специально для судостроения. Материал обладает
                улучшенными характеристиками пластичности и проходит испытание на изгиб.
            </p>
        </div>
        <div style="flex-shrink:0;">
            <img src="/assets/images/buyers/shipbuilding.png" alt="Листы для судостроения"
                 style="width:340px; max-width:100%; border-radius:12px; object-fit:cover;">
        </div>
    </div>

    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">Сравнение характеристик</h3>
    <div style="overflow-x:auto; margin-bottom:24px;">
        <table style="border-collapse:collapse; font-size:13px; min-width:620px; width:100%;">
            <thead>
                <tr style="background:#f0f5ff;">
                    <th style="padding:10px 14px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Материал</th>
                    <th style="padding:10px 14px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Толщина</th>
                    <th style="padding:10px 14px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Относительное удлинение при разрыве (мин.)</th>
                    <th style="padding:10px 14px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Испытание на изгиб</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 14px; color:#2C3E4F;">Стандартный 5083 H111 по EN 485</td>
                    <td style="padding:10px 14px; text-align:center; color:#2C3E4F;">3–6 мм</td>
                    <td style="padding:10px 14px; text-align:center; color:#2C3E4F;">15%</td>
                    <td style="padding:10px 14px; text-align:center; color:#8A9BB0;">По отдельному требованию</td>
                </tr>
                <tr style="background:#f0fff4; border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 14px; color:#1E2A3A; font-weight:600;">5083КМ H111 по ТУ 1-804-643-2025</td>
                    <td style="padding:10px 14px; text-align:center; color:#2C3E4F;">3–6 мм</td>
                    <td style="padding:10px 14px; text-align:center; color:#28a745; font-weight:600;">20%</td>
                    <td style="padding:10px 14px; text-align:center; color:#28a745; font-weight:600;">Входит в обязательный перечень</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">Номенклатура</h3>
    <div style="overflow-x:auto; margin-bottom:28px;">
        <table style="border-collapse:collapse; font-size:14px; min-width:480px;">
            <thead>
                <tr style="background:#f0f5ff;">
                    <th style="padding:10px 16px; text-align:left; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Продукт</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Толщина, мм</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Ширина, мм</th>
                    <th style="padding:10px 16px; text-align:center; font-weight:600; border-bottom:2px solid #C8D0D8; color:#1E2A3A;">Длина, мм</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 16px; font-weight:600; color:#2C3E4F;">Лист</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">1 – 8</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">1000 – 2000</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">2000 – 8000</td>
                </tr>
                <tr style="background:#f8faff; border-bottom:1px solid #e8eef5;">
                    <td style="padding:10px 16px; font-weight:600; color:#2C3E4F;">Рулон</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">1 – 5</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">300 – 2000</td>
                    <td style="padding:10px 16px; text-align:center; color:#2C3E4F;">–</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p style="font-size:13px; color:#8A9BB0; margin-bottom:24px;">* Другие размеры — по запросу.</p>

<?php elseif ($active_section === 'ribbed'): ?>

    <h2 style="font-size:18px; font-weight:700; color:#1E2A3A; margin-bottom:16px;">Широкий рифленый лист для пола изотермического фургона</h2>

    <div style="display:flex; gap:32px; flex-wrap:wrap; margin-bottom:28px;">
        <div style="flex:1; min-width:280px;">
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                Новый прокатный комплекс АО «КУМЗ» позволяет производить алюминиевые листы уникальных форматов.
                Крупногабаритный лист дает возможность <strong>сократить количество сварочных работ</strong>
                и оптимизировать раскрой деталей.
            </p>
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8; margin-bottom:16px;">
                Один крупноформатный лист заменяет <strong>8 листов</strong> стандартного размера, снижая
                трудоёмкость производства. На полу фургона исключаются швы, в которых скапливается грязь,
                что улучшает внешний вид и санитарные характеристики.
            </p>
            <p style="font-size:15px; color:#2C3E4F; line-height:1.8;">
                Более <strong>7&nbsp;000 изотермических полуприцепов</strong>, произведённых в России
                и странах СНГ, оснащены рифлёным листом производства АО «КУМЗ».
            </p>
        </div>
        <div style="flex-shrink:0;">
            <img src="/assets/images/buyers/ribbed_floor.png" alt="Рифленый лист для пола фургона"
                 style="width:340px; max-width:100%; border-radius:12px; object-fit:cover;">
        </div>
    </div>

    <h3 style="font-size:15px; font-weight:700; color:#1E2A3A; margin-bottom:16px;">Технические характеристики</h3>
    <div style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:28px;">
        <?php
        $specs = [
            ['Сплавы',          'АМГ2, АМГ3, 5083, 5086'],
            ['Толщина',         '3 мм'],
            ['Максимальная ширина',  '2 500 мм'],
            ['Максимальная длина',   '12 000 мм'],
            ['Применение',      'Пол изотермических полуприцепов'],
        ];
        foreach ($specs as $s): ?>
            <div style="background:#f0f5ff; border-radius:10px; padding:14px 18px; min-width:200px;">
                <div style="font-size:11px; color:#8A9BB0; font-weight:600; text-transform:uppercase; margin-bottom:6px;"><?= $s[0] ?></div>
                <div style="font-size:15px; font-weight:700; color:#1E2A3A;"><?= $s[1] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="background:#e7f0ff; border-left:4px solid #007AFF; border-radius:0 8px 8px 0; padding:14px 18px; margin-bottom:28px; max-width:680px;">
        <p style="font-size:14px; color:#2C3E4F; line-height:1.7; margin:0;">
            Материал: статья <em>«Симбиоз в промышленных масштабах»</em> опубликована 22.06.2020
            при поддержке ассоциации «Росспецмаш».
        </p>
    </div>

<?php endif; ?>

<?php
$active_section = $_GET['section'] ?? 'procurement';
$allowed_sections = ['procurement', 'contracts', 'regulations', 'faq', 'contacts'];
if (!in_array($active_section, $allowed_sections)) $active_section = 'procurement';

// Иконка и цвет по расширению файла
function doc_badge(string $ext): string {
    $map = [
        'pdf'  => ['PDF',  '#dc3545', '#fff3f3'],
        'docx' => ['DOCX', '#007AFF', '#e7f0ff'],
        'doc'  => ['DOC',  '#007AFF', '#e7f0ff'],
        'docm' => ['DOCM', '#6f42c1', '#f3eeff'],
        'xls'  => ['XLS',  '#28a745', '#f0fff4'],
        'xlsx' => ['XLSX', '#28a745', '#f0fff4'],
    ];
    $e = strtolower($ext);
    [$label, $color, $bg] = $map[$e] ?? ['FILE', '#8A9BB0', '#f5f5f5'];
    return "<span style=\"padding:2px 8px; border-radius:4px; font-size:11px; font-weight:700;
                          background:{$bg}; color:{$color}; letter-spacing:0.5px;\">{$label}</span>";
}

$tabs = [
    'procurement'  => 'Приобретение материалов',
    'contracts'    => 'Типовые формы договоров',
    'regulations'  => 'Регламенты и положения',
    'faq'          => 'FAQ',
    'contacts'     => 'Контакты снабжения',
];
?>

<h1>Поставщикам</h1>

<div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:28px;">
    <?php foreach ($tabs as $key => $label):
        $active = $active_section === $key;
    ?>
        <a href="?page=suppliers&section=<?= $key ?>"
           style="padding:10px 18px; border-radius:40px; font-weight:600; font-size:13px; text-decoration:none;
                  background:<?= $active ? '#007AFF' : '#e0e8f0' ?>;
                  color:<?= $active ? '#fff' : '#1E2A3A' ?>;"><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
</div>

<?php /* ─── Приобретение вспомогательных материалов ─────────────────────── */ ?>
<?php if ($active_section === 'procurement'): ?>

    <h2 style="font-size:17px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">
        Приобретение вспомогательных материалов и комплектующих
    </h2>
    <p style="font-size:14px; color:#2C3E4F; line-height:1.8; margin-bottom:20px; max-width:680px;">
        АО «КУМЗ» приобретает вспомогательные материалы, комплектующие и услуги у поставщиков на конкурентной основе.
        Для участия в закупочных процедурах необходимо ознакомиться с типовыми договорами и регламентами компании.
    </p>
    <p style="font-size:14px; color:#2C3E4F; line-height:1.8; margin-bottom:24px; max-width:680px;">
        По вопросам сотрудничества обращайтесь в дирекцию по закупкам:
        <strong>+7 (3439) 39-52-95</strong>, e-mail: <strong>NazarovNV@kumz.ru</strong>
    </p>

    <h3 style="font-size:14px; font-weight:700; color:#1E2A3A; margin-bottom:14px;">Документы</h3>
    <div style="display:flex; flex-direction:column; gap:8px; max-width:600px;">
        <?php
        $docs = [
            ['Типовой договор закупки', 'contract_procurement.docx', 'DOCX', '87 КБ'],
        ];
        foreach ($docs as $d): ?>
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;
                        background:#f8faff; border:1px solid #e0e8f0; border-radius:8px; padding:12px 16px;">
                <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                    <?= doc_badge(pathinfo($d[1], PATHINFO_EXTENSION)) ?>
                    <span style="font-size:14px; color:#1E2A3A; font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        <?= htmlspecialchars($d[0]) ?>
                    </span>
                    <span style="font-size:12px; color:#8A9BB0; white-space:nowrap;"><?= $d[3] ?></span>
                </div>
                <a href="/assets/docs/suppliers/<?= $d[1] ?>" download
                   style="flex-shrink:0; padding:7px 18px; background:#007AFF; color:#fff; border-radius:8px;
                          font-size:13px; font-weight:600; text-decoration:none; white-space:nowrap;">
                    Скачать
                </a>
            </div>
        <?php endforeach; ?>
    </div>

<?php /* ─── Типовые формы договоров ──────────────────────────────────────── */ ?>
<?php elseif ($active_section === 'contracts'): ?>

    <h2 style="font-size:17px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">Типовые формы договоров</h2>

    <?php
    $contract_groups = [
        'Прочие соглашения' => [
            ['Соглашение ЭДО',                  'agreement_edo.docx',              'DOCX', '38 КБ'],
            ['Соглашение NDA. Нерезидент',       'agreement_nda_nonresident.doc',   'DOC',  '132 КБ'],
            ['Соглашение NDA',                   'agreement_nda.docx',              'DOCX', '56 КБ'],
        ],
        'Типовые формы договора поставки' => [
            ['Договор поставки рамочный расходный',           'contract_supply_framework.docx',          'DOCX', '86 КБ'],
            ['Спецификация к договору поставки рамочный расходный', 'spec_supply_framework.docx',         'DOCX', '49 КБ'],
            ['Поставщикам лома',                              'suppliers_scrap.pdf',                     'PDF',  '1.3 МБ'],
        ],
        'Типовые формы договора оказания услуг' => [
            ['Договор оказания услуг пром. безопасность. Расходный', 'contract_industrial_safety.docx',  'DOCX', '50 КБ'],
            ['Договор оказания информационно-консультационных услуг. Рамочный', 'contract_consulting.docm', 'DOCM', '44 КБ'],
        ],
        'Типовые формы договора подряда' => [
            ['Договор подряда на выполнение ремонтных работ оборудования (с обеспечением)',    'contract_repair_with_security.docx',         'DOCX', '115 КБ'],
            ['Договор подряда на выполнение ремонтных работ оборудования (без обеспечения)',   'contract_repair_no_security.docx',           'DOCX', '109 КБ'],
            ['Договор общестроительного подряда (с обеспечением)',    'contract_construction_with_security.docx',   'DOCX', '108 КБ'],
            ['Договор общестроительного подряда (без обеспечения)',   'contract_construction_no_security.docx',     'DOCX', '107 КБ'],
        ],
    ];
    foreach ($contract_groups as $group_title => $docs): ?>
        <div style="margin-bottom:24px;">
            <h3 style="font-size:13px; font-weight:700; color:#8A9BB0; text-transform:uppercase;
                       letter-spacing:0.5px; margin-bottom:10px; padding-bottom:6px; border-bottom:2px solid #e0e8f0;">
                <?= htmlspecialchars($group_title) ?>
            </h3>
            <div style="display:flex; flex-direction:column; gap:8px; max-width:720px;">
                <?php foreach ($docs as $d): ?>
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;
                                background:#f8faff; border:1px solid #e0e8f0; border-radius:8px; padding:12px 16px;">
                        <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                            <?= doc_badge($d[2]) ?>
                            <span style="font-size:13px; color:#1E2A3A; font-weight:500; line-height:1.4;">
                                <?= htmlspecialchars($d[0]) ?>
                            </span>
                            <span style="font-size:12px; color:#8A9BB0; white-space:nowrap; flex-shrink:0;"><?= $d[3] ?></span>
                        </div>
                        <a href="/assets/docs/suppliers/<?= $d[1] ?>" download
                           style="flex-shrink:0; padding:7px 18px; background:#007AFF; color:#fff; border-radius:8px;
                                  font-size:13px; font-weight:600; text-decoration:none; white-space:nowrap;">
                            Скачать
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

<?php /* ─── Регламенты и положения ──────────────────────────────────────── */ ?>
<?php elseif ($active_section === 'regulations'): ?>

    <h2 style="font-size:17px; font-weight:700; color:#1E2A3A; margin-bottom:12px;">Регламенты и положения компании в области закупок</h2>
    <p style="font-size:14px; color:#2C3E4F; line-height:1.8; margin-bottom:20px; max-width:680px;">
        Документы, регулирующие закупочную деятельность АО «КУМЗ», предоставляются по запросу.
        Для получения актуальных регламентов и положений обратитесь в дирекцию по закупкам.
    </p>

    <div style="background:#e7f0ff; border-left:4px solid #007AFF; border-radius:0 8px 8px 0;
                padding:14px 18px; max-width:560px; margin-bottom:24px;">
        <p style="font-size:14px; color:#1E2A3A; line-height:1.7; margin:0;">
            <strong>Дирекция по закупкам</strong><br>
            Назаров Никита Владимирович<br>
            Телефон: <strong>+7 (3439) 39-52-95</strong><br>
            E-mail: <strong>NazarovNV@kumz.ru</strong>
        </p>
    </div>

    <a href="?page=suppliers&section=contacts"
       style="display:inline-flex; align-items:center; gap:8px; padding:10px 22px; background:#007AFF; color:#fff;
              border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">
        Контакты служб снабжения →
    </a>

<?php /* ─── FAQ ─────────────────────────────────────────────────────────── */ ?>
<?php elseif ($active_section === 'faq'): ?>

    <h2 style="font-size:17px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">Часто задаваемые вопросы</h2>

    <?php
    $faqs = [
        [
            'Какова минимальная партия металлургической продукции для размещения заказа?',
            'Минимальная партия изготавливаемой металлургической продукции — от 3 тонн в одном сортаменте и сплаве.',
        ],
        [
            'Какова минимальная партия готовой металлургической продукции при отгрузке со склада?',
            'По вопросам отгрузки готовой продукции со склада обращайтесь к менеджерам отдела продаж: +7 (3439) 39-53-00.',
        ],
        [
            'Как маркируется готовая продукция?',
            'Маркировка готовой продукции осуществляется в соответствии с требованиями ГОСТ и нормативной документации на конкретный вид продукции. Подробности уточняйте у менеджера.',
        ],
        [
            'Каковы условия поставки?',
            'Условия поставки определяются договором. Типовые формы договоров доступны в разделе «Типовые формы договоров». По индивидуальным условиям обращайтесь в коммерческий отдел.',
        ],
    ];
    foreach ($faqs as $i => $faq): ?>
        <div style="border:1px solid #e0e8f0; border-radius:10px; margin-bottom:10px; overflow:hidden;">
            <button onclick="toggleFaq(<?= $i ?>)"
                    style="width:100%; text-align:left; background:#f8faff; border:none; padding:14px 18px;
                           font-family:inherit; font-size:14px; font-weight:600; color:#1E2A3A;
                           cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
                <span><?= htmlspecialchars($faq[0]) ?></span>
                <span id="faq-arrow-<?= $i ?>" style="font-size:18px; color:#007AFF; flex-shrink:0; margin-left:12px; transition:transform 0.2s;">+</span>
            </button>
            <div id="faq-body-<?= $i ?>" style="display:none; padding:14px 18px; font-size:14px; color:#2C3E4F; line-height:1.8; border-top:1px solid #e0e8f0; background:#fff;">
                <?= htmlspecialchars($faq[1]) ?>
            </div>
        </div>
    <?php endforeach; ?>

    <script>
    function toggleFaq(i) {
        var body  = document.getElementById('faq-body-' + i);
        var arrow = document.getElementById('faq-arrow-' + i);
        var open  = body.style.display !== 'none';
        body.style.display  = open ? 'none' : 'block';
        arrow.textContent   = open ? '+' : '−';
    }
    </script>

<?php /* ─── Контакты служб снабжения ──────────────────────────────────── */ ?>
<?php elseif ($active_section === 'contacts'): ?>

    <h2 style="font-size:17px; font-weight:700; color:#1E2A3A; margin-bottom:20px;">Контакты служб снабжения</h2>

    <?php
    $departments = [
        [
            'title' => 'Дирекция по закупкам',
            'people' => [
                ['Назаров Никита Владимирович', 'Директор по закупкам', '+7 (3439) 39-52-95', 'NazarovNV@kumz.ru'],
            ],
        ],
        [
            'title' => 'Отдел материально-технического снабжения',
            'people' => [
                ['Черемисина Светлана Леонидовна', 'Начальник отдела', '+7 (3439) 39-50-23', 'CheremisinaSL@kumz.ru'],
                ['Стулова Наталья Вячеславовна',   'Упаковочные материалы, плёнка, бумага, мебель, канцтовары', '(3439) 39-52-32', 'StulovaNV@kumz.ru'],
                ['Головнева Марина Николаевна',    'Металлопродукция, трубопроводная арматура, стальная лента',  '(3439) 39-50-15', 'GolovnevaMN@kumz.ru'],
                ['Ивонина Ирина Юрьевна',          'Пилы, режущий инструмент, абразивы',                        '(3439) 39-52-27', 'IvoninaIY@kumz.ru'],
                ['Сулейманова Елена Геннадьевна',  'Сальники, сантехника, ж/д запчасти, кабельная продукция',   '(3439) 39-38-59', 'SuleymanovaEG@kumz.ru'],
                ['Головина Ирина Фасхетдиновна',   'Нестандартное оборудование, технологическая оснастка',      '(3439) 39-50-10', 'GolovinaIF@kumz.ru'],
                ['Сулимова Ольга Анатольевна',     'Огнеупоры, стройматериалы, пиломатериалы',                  '(3439) 39-54-53', 'SulimovaOA@kumz.ru'],
                ['Яковлева Ксения Николаевна',     'Смазочные материалы, нефтепродукты, флюсы, жидкий аргон',   '(3439) 39-51-69', 'YakovlevaKN@kumz.ru'],
                ['Албычева Марина Владимировна',   'Электротехническая продукция',                               '(3439) 39-50-62', 'AlbychevaMV@kumz.ru'],
                ['Бабарыкина Ольга Николаевна',    'Средства индивидуальной защиты, полиграфия',                 '(3439) 39-31-27', 'BabarykinaON@kumz.ru'],
                ['Сырямкина Юлия Андреевна',       'Подшипники, крепёж, сварочные материалы, химия',             '(3439) 39-31-25', 'SyryamkinaYA@kumz.ru'],
                ['Каморникова Надежда Сергеевна',  'Спецоснастка, бронзовые втулки, грузоподъёмное оборудование', '(3439) 39-51-21', 'KamornikovaNS@kumz.ru'],
            ],
        ],
        [
            'title' => 'Отдел снабжения шихтой и запасными частями',
            'people' => [
                ['Киселева Яна Валентиновна',          'Начальник отдела',                                    '(3439) 39-50-33', 'KiselevaYV@kumz.ru'],
                ['Кукарина Анастасия Владимировна',    'Первичный алюминий, порошки, лигатуры',               '(3439) 39-52-25', 'KukarinaAV@kumz.ru'],
                ['Бергер Марина Олеговна',             'Легирующие материалы, лигатуры, флюсы',               '(3439) 39-51-87', 'BergerMO@kumz.ru'],
                ['Ендовицкая Светлана Николаевна',     'Закупка лома, реализация шлаков',                     '(3439) 39-51-57', 'EndovitskayaSN@kumz.ru'],
                ['Хомутова София Станиславовна',       'Импортные запчасти, КИП, крановое оборудование',      '(3439) 39-50-22', 'HomutovaSS@kumz.ru'],
                ['Александрова Валерия Валерьевна',    'Теплоизоляционные материалы, ткани, графит',          '(3439) 39-50-27', 'AleksandrovaVV@kumz.ru'],
                ['Удиванов Александр Сергеевич',       'Электродвигатели, трансформаторы, пожарное оборудование', '(3439) 39-36-06', 'UdivanovAS@kumz.ru'],
                ['Бондаренко Юлия Андреевна',          'Каталожные запчасти, пневматика, гидравлика, вентиляторы', '(3439) 39-52-74', 'BondarenkoYA@kumz.ru'],
            ],
        ],
        [
            'title' => 'Отдел закупок комплексного оборудования, работ и услуг',
            'people' => [
                ['Фролова Екатерина Евгеньевна',       'Начальник отдела',                 '8-3439-395-351', 'FrolovaEE@kumz.ru'],
                ['Архипов Николай Валерьевич',         'Главный специалист',               '8-3439-395-343', 'ArhipovNV@kumw.ru'],
                ['Фатихова Елена Анатольевна',         'Оборудование, работы, услуги',     '8-3439-395-343', 'FatihovaEA@kumw.ru'],
                ['Кустова Лилия Сергеевна',            'Оборудование, работы, услуги',     '8-3439-395-138', 'KustovaLS@kumw.ru'],
                ['Колясникова Татьяна Николаевна',     'Оборудование, работы, услуги',     '8-3439-395-360', 'KolyasnikovaTN@kumz.ru'],
                ['Зейналов Фират',                     'Оборудование, работы, услуги',     '8-3439-395-360', 'ZeynalovF@kumz.ru'],
                ['Сологубова Екатерина Александровна', 'Оборудование, работы, услуги',     '8-3439-395-138', 'SologubovaEA@kumw.ru'],
            ],
        ],
    ];

    foreach ($departments as $dept): ?>
        <div style="margin-bottom:28px;">
            <h3 style="font-size:13px; font-weight:700; color:#8A9BB0; text-transform:uppercase;
                       letter-spacing:0.5px; margin-bottom:10px; padding-bottom:6px; border-bottom:2px solid #e0e8f0;">
                <?= htmlspecialchars($dept['title']) ?>
            </h3>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:13px;">
                    <thead>
                        <tr style="background:#f5f8ff;">
                            <th style="padding:9px 12px; text-align:left; font-weight:600; color:#1E2A3A; border-bottom:1px solid #e0e8f0;">ФИО</th>
                            <th style="padding:9px 12px; text-align:left; font-weight:600; color:#1E2A3A; border-bottom:1px solid #e0e8f0;">Направление</th>
                            <th style="padding:9px 12px; text-align:left; font-weight:600; color:#1E2A3A; border-bottom:1px solid #e0e8f0;">Телефон</th>
                            <th style="padding:9px 12px; text-align:left; font-weight:600; color:#1E2A3A; border-bottom:1px solid #e0e8f0;">E-mail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dept['people'] as $j => $p): ?>
                            <tr style="border-bottom:1px solid #e8eef5; background:<?= $j % 2 === 0 ? '#fff' : '#f8faff' ?>;">
                                <td style="padding:9px 12px; font-weight:600; color:#1E2A3A; white-space:nowrap;"><?= htmlspecialchars($p[0]) ?></td>
                                <td style="padding:9px 12px; color:#5A6874; line-height:1.4;"><?= htmlspecialchars($p[1]) ?></td>
                                <td style="padding:9px 12px; color:#2C3E4F; white-space:nowrap;"><?= htmlspecialchars($p[2]) ?></td>
                                <td style="padding:9px 12px;">
                                    <a href="mailto:<?= htmlspecialchars($p[3]) ?>"
                                       style="color:#007AFF; text-decoration:none; font-size:12px;"><?= htmlspecialchars($p[3]) ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>

<?php endif; ?>

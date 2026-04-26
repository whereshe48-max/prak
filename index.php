<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: text/html; charset=utf-8');

// Простая маршрутизация: определяем текущую страницу
$allowed_pages = [
    'home', 'about', 'products', 'disclosure',
    'suppliers', 'buyers', 'vacancies', 'news',
    'contacts', 'login', 'register', 'logout',
    'cabinet', 'settings', 'order', 'my_orders', 'admin',
];

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// --- Обработка форм до вывода HTML ---

// Выход
if ($page === 'logout') {
    session_destroy();
    header('Location: ?page=home');
    exit;
}


// Вход
$login_error = '';
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input    = trim($_POST['login'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if ($login_input && $password_input) {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login_input]);
        $user = $stmt->fetch();

        if ($user && password_verify($password_input, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['login']      = $user['login'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name']  = $user['last_name'];

            header('Location: ?page=cabinet');
            exit;
        } else {
            $login_error = 'Неверный логин или пароль';
        }
    } else {
        $login_error = 'Заполните все поля';
    }
}

// Регистрация
$register_errors = [];
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $last_name   = trim($_POST['surname'] ?? '');
    $first_name  = trim($_POST['name'] ?? '');
    $middle_name = trim($_POST['patronymic'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $login_reg   = trim($_POST['login'] ?? '');
    $password    = $_POST['password'] ?? '';
    $confirm     = $_POST['confirm_password'] ?? '';

    if (empty($last_name))                           $register_errors[] = 'Введите фамилию';
    if (empty($first_name))                          $register_errors[] = 'Введите имя';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $register_errors[] = 'Некорректный email';
    if (empty($login_reg))                           $register_errors[] = 'Введите логин';
    if (strlen($password) < 6)                       $register_errors[] = 'Пароль — не менее 6 символов';
    if (strlen($password) > 32)                      $register_errors[] = 'Пароль — не более 32 символов';
    if ($password !== $confirm)                      $register_errors[] = 'Пароли не совпадают';

    if (empty($register_errors)) {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
            $stmt->execute([$login_reg, $email]);
            if ($stmt->fetch()) {
                $register_errors[] = 'Логин или email уже занят';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare(
                    "INSERT INTO users (login, email, password, last_name, first_name, middle_name)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([$login_reg, $email, $hash, $last_name, $first_name, $middle_name]);
                header('Location: ?page=login&registered=1');
                exit;
            }
        } catch (PDOException $e) {
            $register_errors[] = 'Ошибка сервера. Попробуйте позже.';
        }
    }
}

// Действия администратора
$news_save_error    = '';
$vacancy_save_error = '';
if ($page === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in() || !is_admin()) { header('Location: ?page=home'); exit; }

    $admin_action = $_POST['admin_action'] ?? '';

    if ($admin_action === 'update_order_status') {
        $order_id   = (int)($_POST['order_id'] ?? 0);
        $new_status = $_POST['status'] ?? '';
        $valid      = ['new', 'processing', 'done', 'cancelled'];
        if ($order_id > 0 && in_array($new_status, $valid)) {
            getDB()->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$new_status, $order_id]);
        }
        header('Location: ?page=admin&section=orders');
        exit;
    }

    if ($admin_action === 'update_feedback_status') {
        $fb_id      = (int)($_POST['feedback_id'] ?? 0);
        $new_status = $_POST['status'] ?? '';
        $valid      = ['new', 'read', 'answered'];
        if ($fb_id > 0 && in_array($new_status, $valid)) {
            getDB()->prepare("UPDATE feedback SET status=? WHERE id=?")->execute([$new_status, $fb_id]);
        }
        header('Location: ?page=admin&section=feedback');
        exit;
    }

    if ($admin_action === 'save_news') {
        $news_id        = (int)($_POST['news_id'] ?? 0);
        $title          = trim($_POST['title'] ?? '');
        $content        = trim($_POST['content'] ?? '');
        $image          = trim($_POST['current_image'] ?? '');
        $published      = isset($_POST['published']) ? 1 : 0;
        $published_date = trim($_POST['published_date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $published_date)) {
            $published_date = date('Y-m-d');
        }

        if (empty($title) || empty($content)) {
            $news_save_error = 'Заполните заголовок и содержание';
        } else {
            // Обработка загруженного изображения
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $file        = $_FILES['image_file'];
                $allowed     = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (in_array($file['type'], $allowed) && in_array($ext, $allowed_ext)) {
                    $upload_dir = __DIR__ . '/assets/images/news/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $filename = uniqid('news_') . '.' . $ext;
                    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
                        $image = '/assets/images/news/' . $filename;
                    }
                } else {
                    $news_save_error = 'Допустимые форматы изображения: JPG, PNG, GIF, WEBP';
                }
            }

            if (empty($news_save_error)) {
                $pdo = getDB();
                if ($news_id > 0) {
                    $pdo->prepare("UPDATE news SET title=?, content=?, image=?, published=?, published_date=? WHERE id=?")
                        ->execute([$title, $content, $image, $published, $published_date, $news_id]);
                } else {
                    $pdo->prepare("INSERT INTO news (title, content, image, published, published_date) VALUES (?, ?, ?, ?, ?)")
                        ->execute([$title, $content, $image, $published, $published_date]);
                }
                header('Location: ?page=admin&section=news&saved=1');
                exit;
            }
        }
    }

    if ($admin_action === 'delete_news') {
        $news_id = (int)($_POST['news_id'] ?? 0);
        if ($news_id > 0) {
            getDB()->prepare("DELETE FROM news WHERE id=?")->execute([$news_id]);
        }
        header('Location: ?page=admin&section=news&deleted=1');
        exit;
    }

    if ($admin_action === 'toggle_news') {
        $news_id = (int)($_POST['news_id'] ?? 0);
        if ($news_id > 0) {
            getDB()->prepare("UPDATE news SET published = 1 - published WHERE id=?")->execute([$news_id]);
        }
        header('Location: ?page=admin&section=news');
        exit;
    }

    if ($admin_action === 'save_vacancy') {
        $vac_id  = (int)($_POST['vacancy_id'] ?? 0);
        $title   = trim($_POST['vac_title']        ?? '');
        $dept    = trim($_POST['vac_dept']         ?? '');
        $salary  = trim($_POST['vac_salary']       ?? '');
        $duties  = trim($_POST['vac_duties']       ?? '');
        $reqs    = trim($_POST['vac_requirements'] ?? '');

        if (empty($title)) {
            $vacancy_save_error = 'Введите название вакансии';
        } else {
            $pdo = getDB();
            if ($vac_id > 0) {
                $pdo->prepare("UPDATE vacancies SET title=?, dept=?, salary=?, duties=?, requirements=? WHERE id=?")
                    ->execute([$title, $dept, $salary, $duties, $reqs, $vac_id]);
            } else {
                $pdo->prepare("INSERT INTO vacancies (title, dept, salary, duties, requirements) VALUES (?,?,?,?,?)")
                    ->execute([$title, $dept, $salary, $duties, $reqs]);
            }
            header('Location: ?page=admin&section=vacancies&saved=1');
            exit;
        }
    }

    if ($admin_action === 'toggle_vacancy') {
        $vac_id = (int)($_POST['vacancy_id'] ?? 0);
        if ($vac_id > 0) {
            $pdo = getDB();
            $cur = $pdo->prepare("SELECT status FROM vacancies WHERE id=?");
            $cur->execute([$vac_id]);
            $row = $cur->fetch();
            $new = ($row && $row['status'] === 'open') ? 'closed' : 'open';
            $pdo->prepare("UPDATE vacancies SET status=? WHERE id=?")->execute([$new, $vac_id]);
        }
        header('Location: ?page=admin&section=vacancies');
        exit;
    }

    if ($admin_action === 'delete_vacancy') {
        $vac_id = (int)($_POST['vacancy_id'] ?? 0);
        if ($vac_id > 0) {
            getDB()->prepare("DELETE FROM vacancies WHERE id=?")->execute([$vac_id]);
        }
        header('Location: ?page=admin&section=vacancies&deleted=1');
        exit;
    }
}

// Обновление профиля
$settings_errors  = [];
$settings_success = false;
if ($page === 'settings' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) { header('Location: ?page=login'); exit; }

    $fn     = trim($_POST['first_name'] ?? '');
    $ln     = trim($_POST['last_name'] ?? '');
    $mn     = trim($_POST['middle_name'] ?? '');
    $em     = trim($_POST['email'] ?? '');
    $ph     = trim($_POST['phone'] ?? '');
    $cur_pw = $_POST['current_password'] ?? '';
    $new_pw = $_POST['new_password'] ?? '';
    $cnf_pw = $_POST['confirm_password'] ?? '';

    if (empty($fn))                                $settings_errors[] = 'Введите имя';
    if (empty($ln))                                $settings_errors[] = 'Введите фамилию';
    if (!filter_var($em, FILTER_VALIDATE_EMAIL))   $settings_errors[] = 'Некорректный email';
    if ($new_pw !== '' && strlen($new_pw) < 6)     $settings_errors[] = 'Новый пароль — не менее 6 символов';
    if ($new_pw !== '' && $new_pw !== $cnf_pw)     $settings_errors[] = 'Новые пароли не совпадают';
    if ($new_pw !== '' && $cur_pw === '')           $settings_errors[] = 'Введите текущий пароль';

    if (empty($settings_errors)) {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$em, $_SESSION['user_id']]);
            if ($stmt->fetch()) {
                $settings_errors[] = 'Этот email уже используется другим аккаунтом';
            } else {
                if ($new_pw !== '') {
                    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                    $stmt->execute([$_SESSION['user_id']]);
                    $cur_hash = $stmt->fetchColumn();
                    if (!password_verify($cur_pw, $cur_hash)) {
                        $settings_errors[] = 'Неверный текущий пароль';
                    }
                }
                if (empty($settings_errors)) {
                    if ($new_pw !== '') {
                        $hash = password_hash($new_pw, PASSWORD_BCRYPT);
                        $stmt = $pdo->prepare(
                            "UPDATE users SET first_name=?, last_name=?, middle_name=?, email=?, phone=?, password=? WHERE id=?"
                        );
                        $stmt->execute([$fn, $ln, $mn, $em, $ph, $hash, $_SESSION['user_id']]);
                    } else {
                        $stmt = $pdo->prepare(
                            "UPDATE users SET first_name=?, last_name=?, middle_name=?, email=?, phone=? WHERE id=?"
                        );
                        $stmt->execute([$fn, $ln, $mn, $em, $ph, $_SESSION['user_id']]);
                    }
                    $_SESSION['first_name'] = $fn;
                    $_SESSION['last_name']  = $ln;
                    $settings_success = true;
                }
            }
        } catch (PDOException $e) {
            $settings_errors[] = 'Ошибка сервера. Попробуйте позже.';
        }
    }
}

// Оформление заказа
$order_error   = '';
$order_success = false;
if ($page === 'order' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) { header('Location: ?page=login'); exit; }

    $products  = array_map('trim', (array)($_POST['product']  ?? []));
    $quantities = (array)($_POST['quantity'] ?? []);
    $units      = (array)($_POST['unit']     ?? []);
    $comment    = trim($_POST['comment'] ?? '');
    $valid_units = ['т', 'кг', 'шт'];

    // Отфильтровать пустые строки (незаполненные позиции)
    $items = [];
    foreach ($products as $i => $prod) {
        if ($prod === '') continue;
        $qty_raw = $quantities[$i] ?? '';
        $qty_num = (float)$qty_raw;
        $unit    = $units[$i] ?? 'т';
        if ($qty_raw === '' || $qty_num <= 0) {
            $order_error = 'Укажите количество для позиции ' . (count($items) + 1 + (count($items) < $i ? 1 : 0));
            break;
        }
        if (!in_array($unit, $valid_units)) {
            $order_error = 'Некорректная единица измерения';
            break;
        }
        $items[] = [$prod, $qty_num, $unit];
    }

    if (!$order_error && empty($items)) {
        $order_error = 'Добавьте хотя бы одну позицию';
    }

    if (!$order_error) {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare(
                "INSERT INTO orders (user_id, product, quantity, unit, comment) VALUES (?, ?, ?, ?, ?)"
            );
            foreach ($items as $item) {
                $stmt->execute([$_SESSION['user_id'], $item[0], $item[1], $item[2], $comment]);
            }
            header('Location: ?page=my_orders&ordered=1');
            exit;
        } catch (PDOException $e) {
            $order_error = 'Ошибка сервера. Попробуйте позже.';
        }
    }
}

// Обратная связь
$feedback_sent  = false;
$feedback_error = '';
if ($page === 'contacts' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $fb_name    = trim($_POST['fb_name'] ?? '');
    $fb_email   = trim($_POST['fb_email'] ?? '');
    $fb_phone   = trim($_POST['fb_phone'] ?? '');
    $fb_message = trim($_POST['fb_message'] ?? '');

    if (empty($fb_name) || empty($fb_email) || empty($fb_message)) {
        $feedback_error = 'Заполните обязательные поля: ФИО, E-mail, Комментарий';
    } elseif (!filter_var($fb_email, FILTER_VALIDATE_EMAIL)) {
        $feedback_error = 'Некорректный email';
    } elseif ($fb_phone !== '' && !preg_match('/^[\+]?[\d\s\-\(\)]{7,20}$/', $fb_phone)) {
        $feedback_error = 'Введите корректный номер телефона';
    } elseif (empty($_POST['fb_agree'])) {
        $feedback_error = 'Пожалуйста, подтвердите согласие на обработку персональных данных';
    } else {
        try {
            $user_id = is_logged_in() ? $_SESSION['user_id'] : null;
            $stmt = getDB()->prepare(
                "INSERT INTO feedback (user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$user_id, $fb_name, $fb_email, $fb_phone, $fb_message]);
            $feedback_sent = true;
            $_POST = [];
        } catch (PDOException $e) {
            $feedback_error = 'Ошибка сервера. Попробуйте позже.';
        }
    }
}

// --- Конец обработки форм ---

// Подключаем контент (статические страницы)
require_once 'content.php';

// Названия страниц для меню
$page_titles = [
    'home'       => 'Главная',
    'about'      => 'О компании',
    'products'   => 'Продукция',
    'disclosure' => 'Раскрытие информации',
    'suppliers'  => 'Поставщикам',
    'buyers'     => 'Покупателям',
    'vacancies'  => 'Вакансии',
    'news'       => 'Новости',
    'contacts'   => 'Контакты',
    'login'      => 'Вход',
    'register'   => 'Регистрация',
    'cabinet'    => 'Личный кабинет',
    'settings'   => 'Настройки профиля',
    'order'      => 'Оформить заказ',
    'my_orders'  => 'Мои заказы',
    'admin'      => 'Администрирование',
    'logout'     => '',
];

$current_title = $page_titles[$page] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>КУМЗ - Корпоративный портал | <?php echo $current_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Jost:wght@900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #FCFCFC;
        }
        .app {
            width: 1440px;
            height: 900px;
            position: relative;
            background: #FCFCFC;
            overflow: hidden;
            margin: 0 auto;
        }
        .blue-bg {
            width: 1440px;
            height: 650px;
            left: 0px;
            top: 117px;
            position: absolute;
            background: #007AFF;
            z-index: 1;
        }
        .menu-item {
            cursor: pointer;
        }
        .menu-item a {
            text-decoration: none;
            color: inherit;
        }
        .menu-item.active a {
            text-decoration: underline;
        }
        /* Контентные блоки */
        .content-block {
            position: absolute;
            top: 232px;
            left: 72px;
            width: 1296px;
            background: #FCFCFC;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            z-index: 10;
            max-height: 550px;
            overflow-y: auto;
            padding: 20px 30px;
        }
        /* Главная - особый случай */
        .home-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: none;
            box-shadow: none;
            z-index: 5;
        }
        .home-content .banner {
            width: 1296px;
            height: 519px;
            left: 72px;
            top: 232px;
            position: absolute;
            border-radius: 10px;
            object-fit: cover;
        }
        .home-content .white-box {
            width: 800px;
            height: 178px;
            left: 889px;
            top: 547px;
            position: absolute;
            background: white;
            border-radius: 50px;
            z-index: 6;
        }
        .home-content .text-box {
            width: 497px;
            height: 95px;
            left: 912px;
            top: 588px;
            position: absolute;
            color: black;
            font-size: 20px;
            font-family: Inter;
            font-weight: 600;
            z-index: 6;
        }
        .two-columns {
            display: flex;
            gap: 40px;
        }
        .left-col {
            flex: 1;
        }
        .right-col {
            flex: 1.5;
        }
        .news-item {
            margin-bottom: 28px;
        }
        .news-date {
            font-weight: 600;
            color: #007AFF;
            font-size: 16px;
            margin-bottom: 6px;
        }
        .news-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 6px;
            color: #1E2A3A;
        }
        .news-desc {
            font-size: 14px;
            color: #5A6874;
            line-height: 1.4;
        }
        .lead-text {
            font-size: 20px;
            font-weight: 700;
            color: #1E2A3A;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        .description {
            font-size: 16px;
            color: #2C3E4F;
            line-height: 1.5;
            margin-bottom: 30px;
        }
        .production-title {
            font-size: 22px;
            font-weight: 700;
            color: #007AFF;
            margin: 30px 0 20px 0;
        }
        .production-list {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            list-style: none;
            margin-bottom: 20px;
        }
        .production-list li {
            background: #007AFF;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 500;
            font-size: 15px;
            color: white;
        }
        .product-category {
            margin-bottom: 40px;
        }
        .product-category h3 {
            font-size: 24px;
            font-weight: 700;
            color: #007AFF;
            margin-bottom: 16px;
            font-family: 'Jost', sans-serif;
            border-left: 4px solid #007AFF;
            padding-left: 16px;
        }
        .product-category p {
            font-size: 15px;
            color: #2C3E4F;
            line-height: 1.5;
            margin-bottom: 12px;
        }
        .product-category ul {
            list-style: none;
            padding-left: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .product-category li {
            font-size: 16px;
            font-weight: 500;
            color: #1E2A3A;
            background: #EFF3F8;
            padding: 6px 16px;
            border-radius: 30px;
            display: inline-block;
        }
        .two-sub {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }
        .sub-col {
            flex: 1;
        }
        .sub-col h4 {
            font-size: 18px;
            font-weight: 600;
            color: #007AFF;
            margin-bottom: 8px;
        }
        .sub-col ul {
            flex-direction: column;
            gap: 8px;
        }
        .sub-col li {
            background: none;
            padding: 0;
            border-radius: 0;
            font-weight: 500;
            position: relative;
            padding-left: 18px;
        }
        .sub-col li::before {
            content: "•";
            color: #007AFF;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        .info-block {
            margin-bottom: 30px;
        }
        .info-block h2 {
            font-size: 22px;
            font-weight: 700;
            color: #007AFF;
            margin-bottom: 16px;
            font-family: 'Jost', sans-serif;
            border-left: 4px solid #007AFF;
            padding-left: 16px;
        }
        .suppliers-list {
            list-style: none;
            margin-bottom: 30px;
        }
        .suppliers-list li {
            font-size: 18px;
            font-weight: 500;
            color: #000000;
            margin-bottom: 20px;
            padding-left: 24px;
            position: relative;
        }
        .suppliers-list li::before {
            content: "•";
            color: #007AFF;
            font-size: 22px;
            position: absolute;
            left: 0;
            top: -2px;
        }
        .buyer-button {
            display: block;
            width: fit-content;
            min-width: 260px;
            background: #007AFF;
            color: white;
            font-size: 18px;
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 40px;
            margin-bottom: 16px;
            cursor: pointer;
            text-align: center;
            border: none;
        }
        .buyer-button:hover {
            background: #005FCC;
        }
        .vacancy-block {
            margin-bottom: 40px;
        }
        .vacancy-block h2 {
            font-size: 24px;
            color: #007AFF;
            border-left: 4px solid #007AFF;
            padding-left: 16px;
            margin-bottom: 20px;
        }
        .salary {
            font-weight: 700;
            margin-top: 10px;
        }
        .contacts-list {
            list-style: none;
            margin-bottom: 30px;
        }
        .contacts-list li {
            margin-bottom: 20px;
        }
        .phone {
            color: #007AFF;
            margin-left: 20px;
        }
        .login-form, .register-form {
            max-width: 400px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .form-group input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #C8D0D8;
            border-radius: 8px;
            font-family: inherit;
        }
        .login-btn, .register-btn {
            background: #007AFF;
            color: white;
            font-size: 16px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 40px;
            border: none;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .footer-bar {
            position: absolute;
            left: 0;
            width: 1440px;
            top: 750px;
            background: #FCFCFC;
            z-index: 20;
        }
        .footer-inner {
            display: flex;
            align-items: flex-start;
            padding: 22px 72px;
            gap: 40px;
        }
        .footer-link {
            font-size: 13px;
            color: #1E2A3A;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s;
        }
        .footer-link:hover { color: #007AFF; }
        .footer-social-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #007AFF;
            text-decoration: none;
            font-weight: 500;
        }
        .footer-social-btn:hover { opacity: 0.75; }
        a {
            text-decoration: none;
            color: inherit;
        }
        .header-link {
            z-index: 30;
            position: absolute;
        }

        /* ── О компании: полноценная прокрутка страницы ──── */
        .app[data-page="about"] {
            overflow: visible;
        }
        .app[data-page="about"] .content-block {
            max-height: none;
            overflow: visible;
        }
        /* Главная: высота с учётом синего фона и футера */
        .app[data-page="home"] {
            height: 1060px;
        }
        /* Синий фон симметричен: 115px сверху баннера (232-117) и 115px снизу (751+115=866, 866-117=749) */
        .app[data-page="home"] .blue-bg {
            height: 749px;
        }
        /* Футер после синего фона */
        .app[data-page="home"] .footer-bar {
            top: 880px;
        }
        .white-button {
            width: 340px;
            height: 38px;
            left: 60px;
            top: 170px;
            position: absolute;
            background: white;
            border-radius: 50px;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            color: black;
            font-size: 20px;
            font-family: Inter;
            font-weight: 600;
        }
        .menu-line {
            width: 1440px;
            height: 0px;
            left: 0px;
            top: 171px;
            position: absolute;
            outline: 1px white solid;
            outline-offset: -0.50px;
            z-index: 20;
        }
    </style>
</head>
<body>
<div class="app" data-page="<?= htmlspecialchars($page) ?>">
    <div class="blue-bg"></div>

    <!-- Хедер -->
    <?php include 'header.php'; ?>

    <div class="menu-line"></div>

    <!-- Заголовок страницы между меню и контентом (тест на products) -->
    <?php
    $breadcrumb_pages = ['products', 'disclosure', 'suppliers', 'buyers', 'vacancies', 'news', 'contacts'];
    if (in_array($page, $breadcrumb_pages) && !isset($_GET['id'])):
    ?>
    <div style="position:absolute; top:178px; left:72px; z-index:15; font-family:Inter;">
        <div style="font-size:12px; color:rgba(255,255,255,0.7); margin-bottom:4px;">
            <a href="?page=home" style="color:rgba(255,255,255,0.7); text-decoration:none;">Главная</a>
            <span style="margin:0 6px;">›</span>
            <span style="color:#fff;"><?= htmlspecialchars($page_titles[$page]) ?></span>
        </div>
        <div style="font-size:22px; font-weight:700; color:#fff; line-height:1;">
            <?= htmlspecialchars($page_titles[$page]) ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Основной контент -->
    <?php
    $dynamic_pages = ['login', 'register', 'cabinet', 'contacts', 'news', 'settings', 'order', 'my_orders', 'admin', 'buyers', 'suppliers', 'about', 'vacancies'];
    if ($page === 'home') {
        echo '<div class="home-content">';
        echo '<img class="banner" src="assets/images/im-2.png" alt="Баннер">';
        echo '<div class="white-box"></div>';
        echo '<div class="text-box">КУМЗ — производитель более 70 тысяч видов продукции из алюминия и магниевых сплавов для аэрокосмической, нефтегазовой, атомной, судостроительной и транспортной отраслей.</div>';
        echo '</div>';
    } elseif (in_array($page, $dynamic_pages)) {
        echo '<div class="content-block">';
        include __DIR__ . "/pages/{$page}.php";
        echo '</div>';
    } else {
        echo '<div class="content-block">';
        echo $content[$page];
        echo '</div>';
    }
    ?>

    <!-- Футер -->
    <?php include 'footer.php'; ?>
</div>

<script>
var page = '<?php echo $page; ?>';

document.addEventListener('DOMContentLoaded', function () {
    // Подсказка для незалогиненных при клике на "Оформить заказ"
    <?php if (!is_logged_in()): ?>
    document.querySelectorAll('a[href*="page=order"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var old = document.getElementById('order-tip');
            if (old) { old.remove(); return; }
            var tip = document.createElement('div');
            tip.id = 'order-tip';
            tip.innerHTML = 'Оформление заказа возможно только после <a href="?page=login" style="color:#007AFF;">авторизации</a> / <a href="?page=register" style="color:#007AFF;">регистрации</a>';
            tip.style.cssText = 'position:fixed;background:#fff;border:1px solid #d0d7e2;border-radius:6px;padding:9px 14px;font-size:13px;color:#1E2A3A;box-shadow:0 3px 10px rgba(0,0,0,0.15);z-index:9999;max-width:280px;line-height:1.5;';
            document.body.appendChild(tip);
            var r = link.getBoundingClientRect();
            tip.style.top  = (r.bottom + 6) + 'px';
            tip.style.left = r.left + 'px';
            function close(ev) { if (!tip.contains(ev.target) && ev.target !== link) { tip.remove(); document.removeEventListener('click', close); } }
            setTimeout(function() { document.addEventListener('click', close); }, 0);
            setTimeout(function() { if (tip.parentNode) { tip.remove(); } }, 4000);
        });
    });
    <?php endif; ?>

    // Подсветка активного пункта меню
    document.querySelectorAll('.menu-item').forEach(function(item) {
        var link = item.querySelector('a');
        if (link && link.getAttribute('data-page') === page) {
            item.classList.add('active');
        }
    });
});

// Расчёт высоты после полной загрузки страницы (включая картинки)
window.addEventListener('load', function () {
    // Единый макет для всех страниц кроме главной
    if (page === 'home') return;

    var app = document.querySelector('.app');
    if (!app) return;
    var cb = app.querySelector('.content-block');
    var bg = app.querySelector('.blue-bg');

    // Снимаем ограничения скролла с блока контента
    app.style.overflow     = 'visible';
    cb.style.maxHeight     = 'none';
    cb.style.overflow      = 'visible';
    cb.style.paddingBottom = '40px';

    // Реальная высота содержимого
    var contentBottom = cb.offsetTop + cb.scrollHeight;

    var blueExtra = 50;   // синий выступает ниже белого блока
    var footerGap = 40;   // зазор от синего до футера
    var footerH   = 150;  // высота футера

    // Растягиваем .app под весь контент + футер
    app.style.height = (contentBottom + blueExtra + footerGap + footerH) + 'px';

    // Синий фон заканчивается чуть ниже белого блока
    if (bg) {
        bg.style.height = (contentBottom - 117 + blueExtra) + 'px';
    }

    // Позиционируем футер под контентом
    var fBase = contentBottom + blueExtra + footerGap;
    var fBar  = app.querySelector('.footer-bar');
    if (fBar) fBar.style.top = fBase + 'px';
});
</script>
</body>
</html>
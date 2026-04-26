# Инструкция по запуску КУМЗ локально на Windows

---

## Способ 1 — OpenServer

### 1. Установка OpenServer
Скачай и установи **OpenServer Panel** (версия 6.x) с официального сайта.
При установке выбери компоненты: **Apache 2.4**, **PHP 8.3**, **MySQL 8.0**.

### 2. Копирование файлов проекта
Скопируй папку `pk` в корень сайтов OpenServer:
```
C:\OpenServer\domains\localhost\
```
Итоговая структура:
```
C:\OpenServer\domains\localhost\index.php
C:\OpenServer\domains\localhost\db.php
C:\OpenServer\domains\localhost\pages\
...
```

### 3. Настройка подключения к БД
Открой файл `db.php` и замени строку с хостом:
```php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
```

### 4. Создание базы данных
Запусти OpenServer → открой **phpMyAdmin** (в меню панели).
В phpMyAdmin:
- Создай базу `kumz_db` с кодировкой `utf8mb4_unicode_ci`
- Создай пользователя `kumz_user` с паролем `kumz_password` и правами на `kumz_db`
- Перейди в базу `kumz_db` → вкладка **SQL** → вставь и выполни содержимое файла `schema.sql`

### 5. Создание администратора
В phpMyAdmin → база `kumz_db` → вкладка **SQL**:
```sql
INSERT INTO users (login, email, password, last_name, first_name, role)
VALUES ('admin', 'admin@kumz.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Главный', 'Администратор', 'admin');
```
> Пароль: `password` (тестовый). Смени после входа через настройки профиля.

### 6. Запуск
Запусти OpenServer → перейди в браузере на:
```
http://localhost/
```

---

## Способ 2 — Docker Desktop

### 1. Установка Docker Desktop
Скачай и установи **Docker Desktop for Windows**.
После установки убедись что Docker запущен (иконка в трее).

> На Windows 10/11 требуется включённый **WSL 2** — Docker Desktop предложит установить его автоматически.

### 2. Копирование файлов
Скопируй папку проекта `project_kumz` на свой компьютер. Итоговая структура:
```
project_kumz/
├── Dockerfile
├── docker-compose.prod.yml
└── pk/
    ├── index.php
    ├── db.php
    ├── schema.sql
    └── ...
```

### 3. Запуск
Открой **PowerShell** или **CMD**, перейди в папку проекта и выполни:
```powershell
cd C:\путь\до\project_kumz
docker compose -f docker-compose.prod.yml up -d
```
Docker автоматически:
- Скачает образы PHP+Apache и MySQL
- Создаст базу данных и выполнит `schema.sql`
- Запустит оба контейнера

Первый запуск занимает 2–5 минут (скачивание образов).

### 4. Создание администратора
После запуска выполни в том же PowerShell:
```powershell
docker compose -f docker-compose.prod.yml exec web php -r "
  $h = password_hash('admin123', PASSWORD_BCRYPT);
  $p = new PDO('mysql:host=db;dbname=kumz_db;charset=utf8mb4','kumz_user','kumz_password');
  $p->prepare('INSERT INTO users (login,email,password,last_name,first_name,role) VALUES (?,?,?,?,?,?)')->execute(['admin','admin@kumz.ru',$h,'Главный','Администратор','admin']);
  echo 'OK';
"
```

### 5. Открытие сайта
```
http://localhost/
```

### Управление контейнерами
```powershell
# Остановить
docker compose -f docker-compose.prod.yml down

# Запустить снова (данные БД сохраняются)
docker compose -f docker-compose.prod.yml up -d

# Посмотреть логи
docker compose -f docker-compose.prod.yml logs -f
```

---

## Данные для входа

| | |
|---|---|
| Логин администратора | `admin` |
| Пароль (Docker) | `admin123` |
| Пароль (OpenServer) | `password` |
| Адрес сайта | `http://localhost/` |
| Панель администратора | `http://localhost/?page=admin` |

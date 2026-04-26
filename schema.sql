-- Схема БД для сайта КУМЗ
-- Запустить один раз: mysql -u root -p kumz_db < schema.sql
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS kumz_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kumz_db;

-- Пользователи
CREATE TABLE IF NOT EXISTS users (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    login      VARCHAR(100) UNIQUE NOT NULL,
    email      VARCHAR(255) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    last_name  VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100) DEFAULT '',
    phone      VARCHAR(30) DEFAULT '',
    role       ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT NOW()
);

-- Заказы продукции
CREATE TABLE IF NOT EXISTS orders (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    user_id    INT NOT NULL,
    product    VARCHAR(255) NOT NULL,
    quantity   DECIMAL(10,2) NOT NULL,
    unit       VARCHAR(20) NOT NULL DEFAULT 'т',
    comment    TEXT,
    status     ENUM('new', 'processing', 'done', 'cancelled') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT NOW(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Обратная связь
CREATE TABLE IF NOT EXISTS feedback (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    user_id    INT DEFAULT NULL,
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    phone      VARCHAR(30) DEFAULT '',
    message    TEXT NOT NULL,
    status     ENUM('new', 'read', 'answered') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT NOW(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Новости
CREATE TABLE IF NOT EXISTS news (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    title      VARCHAR(500) NOT NULL,
    content    TEXT NOT NULL,
    image      VARCHAR(500) DEFAULT '',
    published  TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT NOW(),
    updated_at DATETIME NOT NULL DEFAULT NOW() ON UPDATE NOW()
);

-- Тестовые новости (первоначальные данные)
INSERT INTO news (title, content, published, created_at) VALUES
('КУМЗ и УрФУ. Совместные инновационные проекты', 'Каменск-Уральский металлургический завод и Уральский федеральный университет подписали соглашение о совместных инновационных проектах в области металлургии и материаловедения.', 1, '2026-03-02'),
('5083КМ. Новые материалы по уникальной технологии', 'КУМЗ освоил производство сплава 5083КМ по уникальной технологии, обеспечивающей повышенные характеристики прочности и коррозионной стойкости.', 1, '2025-12-01'),
('Почётная грамота Президента РФ', 'Коллектив АО «КУМЗ» удостоен Почётной грамоты Президента Российской Федерации за значительный вклад в развитие отечественной промышленности.', 1, '2025-10-29'),
('Фестиваль «Радуга» в Казани', 'Сотрудники КУМЗ приняли участие во всероссийском фестивале «Радуга» в Казани, представив культурную программу предприятия.', 1, '2025-10-15'),
('Промышленная выставка «Металл-Экспо 2025»', 'КУМЗ принял участие в международной промышленной выставке «Металл-Экспо 2025», представив новейшие разработки в области алюминиевого проката.', 1, '2025-11-10'),
('Иннопром-2025', 'На выставке Иннопром-2025 КУМЗ представил перспективные разработки для авиационной и судостроительной отраслей.', 1, '2025-07-08');

-- Первый администратор (пароль: admin123 — сменить после первого входа!)
-- Хеш генерируется скриптом create_admin.php

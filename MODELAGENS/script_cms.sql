CREATE DATABASE IF NOT EXISTS cms_sintricom;
USE cms_sintricom;

-- =====================
-- USUÁRIOS (LOGIN ADMIN)
-- =====================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    NAME VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    PASSWORD VARCHAR(255),
    ROLE ENUM('admin','editor') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- CATEGORIAS
-- =====================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    NAME VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- POSTS / NOTÍCIAS
-- =====================
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255),
    content TEXT,
    image VARCHAR(255),
    category_id INT,
    STATUS ENUM('published','draft') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =====================
-- PÁGINAS (INSTITUCIONAL)
-- =====================
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- BANNERS / SLIDES
-- =====================
CREATE TABLE banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    DESCRIPTION TEXT,
    image VARCHAR(255),
    link VARCHAR(255),
    STATUS ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- POPUPS
-- =====================
CREATE TABLE popups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    start_date DATETIME,
    end_date DATETIME,
    STATUS ENUM('active','inactive') DEFAULT 'active'
);

-- =====================
-- GALERIAS
-- =====================
CREATE TABLE galleries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- IMAGENS DA GALERIA
-- =====================
CREATE TABLE gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gallery_id INT,
    image VARCHAR(255),
    caption VARCHAR(255),

    FOREIGN KEY (gallery_id) REFERENCES galleries(id) ON DELETE CASCADE
);

-- =====================
-- VÍDEOS
-- =====================
CREATE TABLE videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    embed TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- CONFIGURAÇÕES DO SITE
-- =====================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(255),
    logo VARCHAR(255),
    email VARCHAR(150),
    phone VARCHAR(50)
);


INSERT INTO users (NAME, email, PASSWORD)
VALUES (
    'Admin',
    'admin@admin.com',
    '$2y$10$e0NRuZ5ZlY9wQ0YyXk9m0eQK8xKj7yPzZ3rR7kXJ8ZkYwYd6QG9y2' -- 123456
);
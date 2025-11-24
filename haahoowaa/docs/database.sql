-- ============================================================================
-- HAAHOOWAA CMS - DATABASE SCHEMA
-- ============================================================================
-- Version: 1.0.0
-- Description: Complete database schema for Haahoowaa CMS
-- Features: Multilingual, SEO-friendly, Modular
-- ============================================================================

-- Create database
CREATE DATABASE IF NOT EXISTS haahoowaa_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE haahoowaa_cms;

-- ============================================================================
-- I18N TABLES (Multilingual System)
-- ============================================================================

-- Languages table
CREATE TABLE IF NOT EXISTS languages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(5) UNIQUE NOT NULL COMMENT 'Language code: es, fr, en, ar',
    name VARCHAR(100) NOT NULL COMMENT 'Language name in English',
    native_name VARCHAR(100) NOT NULL COMMENT 'Language name in native language',
    is_default TINYINT(1) DEFAULT 0 COMMENT '1 = default language',
    is_active TINYINT(1) DEFAULT 1 COMMENT '1 = active, 0 = disabled',
    direction VARCHAR(3) DEFAULT 'ltr' COMMENT 'ltr or rtl',
    flag_icon VARCHAR(50) COMMENT 'Flag icon filename',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_is_default (is_default),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Translations table
CREATE TABLE IF NOT EXISTS translations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lang_code VARCHAR(5) NOT NULL,
    key_name VARCHAR(255) NOT NULL COMMENT 'Translation key',
    value TEXT NOT NULL COMMENT 'Translated text',
    category VARCHAR(50) DEFAULT 'frontend' COMMENT 'frontend, backend, emails',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_translation (lang_code, key_name),
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_lang (lang_code),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- PAGES MODULE
-- ============================================================================

-- Pages main table
CREATE TABLE IF NOT EXISTS pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    template VARCHAR(100) DEFAULT 'single' COMMENT 'Template to use',
    is_published TINYINT(1) DEFAULT 1,
    featured_image VARCHAR(255),
    author_id INT,
    views INT DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_published (is_published),
    INDEX idx_author (author_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pages i18n table (multilingual content)
CREATE TABLE IF NOT EXISTS pages_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    page_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL COMMENT 'SEO-friendly URL slug',
    content LONGTEXT,
    excerpt TEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_page_lang (page_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_lang (lang_code),
    FULLTEXT idx_content (title, content, excerpt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- PRODUCTS MODULE
-- ============================================================================

-- Products main table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sku VARCHAR(100) UNIQUE,
    price DECIMAL(10,2) DEFAULT 0.00,
    old_price DECIMAL(10,2),
    currency VARCHAR(3) DEFAULT 'USD',
    stock_quantity INT DEFAULT 0,
    is_published TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    featured_image VARCHAR(255),
    gallery TEXT COMMENT 'JSON array of images',
    views INT DEFAULT 0,
    sales_count INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    reviews_count INT DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sku (sku),
    INDEX idx_published (is_published),
    INDEX idx_featured (is_featured),
    INDEX idx_price (price),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products i18n table
CREATE TABLE IF NOT EXISTS products_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    short_description TEXT,
    description LONGTEXT,
    specifications TEXT COMMENT 'JSON array of specifications',
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_product_lang (product_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_lang (lang_code),
    FULLTEXT idx_content (name, short_description, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product categories
CREATE TABLE IF NOT EXISTS product_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT DEFAULT NULL,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES product_categories(id) ON DELETE SET NULL,
    INDEX idx_parent (parent_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product categories i18n
CREATE TABLE IF NOT EXISTS product_categories_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description TEXT,
    UNIQUE KEY unique_category_lang (category_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (category_id) REFERENCES product_categories(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product-Category relationship
CREATE TABLE IF NOT EXISTS product_category_relations (
    product_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (product_id, category_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES product_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SHOPS MODULE
-- ============================================================================

-- Shops main table
CREATE TABLE IF NOT EXISTS shops (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255),
    phone VARCHAR(50),
    website VARCHAR(255),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    opening_hours TEXT COMMENT 'JSON array of opening hours',
    featured_image VARCHAR(255),
    gallery TEXT COMMENT 'JSON array of images',
    is_published TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    reviews_count INT DEFAULT 0,
    views INT DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_published (is_published),
    INDEX idx_featured (is_featured),
    INDEX idx_location (latitude, longitude),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Shops i18n table
CREATE TABLE IF NOT EXISTS shops_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    shop_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100),
    short_description TEXT,
    description LONGTEXT,
    services TEXT COMMENT 'JSON array of services',
    meta_title VARCHAR(255),
    meta_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_shop_lang (shop_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_city (city),
    INDEX idx_country (country),
    FULLTEXT idx_content (name, address, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEO TABLES
-- ============================================================================

-- Redirects table (301/302)
CREATE TABLE IF NOT EXISTS redirects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    old_url VARCHAR(255) UNIQUE NOT NULL,
    new_url VARCHAR(255) NOT NULL,
    http_code INT DEFAULT 301 COMMENT '301 permanent, 302 temporary',
    hits INT DEFAULT 0 COMMENT 'Number of times redirect was used',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_old_url (old_url),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TAGS SYSTEM
-- ============================================================================

-- Tags table
CREATE TABLE IF NOT EXISTS tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tags i18n
CREATE TABLE IF NOT EXISTS tags_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tag_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    UNIQUE KEY unique_tag_lang (tag_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Taggable relationship (polymorphic)
CREATE TABLE IF NOT EXISTS taggables (
    tag_id INT NOT NULL,
    taggable_id INT NOT NULL,
    taggable_type VARCHAR(50) NOT NULL COMMENT 'page, product, shop',
    PRIMARY KEY (tag_id, taggable_id, taggable_type),
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
    INDEX idx_taggable (taggable_id, taggable_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- AI USAGE TRACKING (Optional)
-- ============================================================================

-- AI usage log
CREATE TABLE IF NOT EXISTS ai_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) COMMENT 'generate_description, translate, etc',
    prompt_tokens INT DEFAULT 0,
    completion_tokens INT DEFAULT 0,
    total_tokens INT DEFAULT 0,
    cost DECIMAL(10,6) DEFAULT 0.000000,
    model VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SETTINGS TABLE
-- ============================================================================

-- Settings key-value store
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    `key` VARCHAR(100) UNIQUE NOT NULL,
    value TEXT,
    type VARCHAR(20) DEFAULT 'string' COMMENT 'string, int, bool, json',
    category VARCHAR(50) DEFAULT 'general',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (`key`),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INSERT DEFAULT DATA
-- ============================================================================

-- Insert default languages
INSERT INTO languages (code, name, native_name, is_default, direction, flag_icon) VALUES
('en', 'English', 'English', 1, 'ltr', 'en.png'),
('es', 'Spanish', 'Español', 0, 'ltr', 'es.png'),
('fr', 'French', 'Français', 0, 'ltr', 'fr.png'),
('ar', 'Arabic', 'العربية', 0, 'rtl', 'ar.png')
ON DUPLICATE KEY UPDATE name=name;

-- Insert sample translations (only a few, rest will be in i18n/translations.php)
INSERT INTO translations (lang_code, key_name, value, category) VALUES
('en', 'home', 'Home', 'frontend'),
('en', 'products', 'Products', 'frontend'),
('en', 'shops', 'Shops', 'frontend'),
('es', 'home', 'Inicio', 'frontend'),
('es', 'products', 'Productos', 'frontend'),
('es', 'shops', 'Tiendas', 'frontend'),
('fr', 'home', 'Accueil', 'frontend'),
('fr', 'products', 'Produits', 'frontend'),
('fr', 'shops', 'Boutiques', 'frontend')
ON DUPLICATE KEY UPDATE value=value;

-- Insert default settings
INSERT INTO settings (`key`, value, type, category) VALUES
('site_name', 'Haahoowaa CMS', 'string', 'general'),
('site_description', 'A professional modular CMS', 'string', 'general'),
('items_per_page', '12', 'int', 'general'),
('cache_enabled', '1', 'bool', 'performance'),
('ai_enabled', '0', 'bool', 'ai')
ON DUPLICATE KEY UPDATE value=value;

-- ============================================================================
-- SAMPLE DATA (Optional - for testing)
-- ============================================================================

-- Sample page
INSERT INTO pages (template, is_published, author_id) VALUES
('home', 1, 1);

SET @page_id = LAST_INSERT_ID();

INSERT INTO pages_i18n (page_id, lang_code, title, slug, content, meta_title, meta_description) VALUES
(@page_id, 'en', 'Welcome to Haahoowaa CMS', 'home', '<h2>Welcome</h2><p>This is a professional multilingual CMS built with PHP.</p>', 'Welcome to Haahoowaa CMS', 'A professional multilingual CMS'),
(@page_id, 'es', 'Bienvenido a Haahoowaa CMS', 'inicio', '<h2>Bienvenido</h2><p>Este es un CMS multilingüe profesional construido con PHP.</p>', 'Bienvenido a Haahoowaa CMS', 'Un CMS multilingüe profesional'),
(@page_id, 'fr', 'Bienvenue à Haahoowaa CMS', 'accueil', '<h2>Bienvenue</h2><p>Ceci est un CMS multilingue professionnel construit avec PHP.</p>', 'Bienvenue à Haahoowaa CMS', 'Un CMS multilingue professionnel');

-- ============================================================================
-- INDEXES OPTIMIZATION
-- ============================================================================

-- Additional composite indexes for performance
ALTER TABLE pages_i18n ADD INDEX idx_published_lang (lang_code, slug);
ALTER TABLE products_i18n ADD INDEX idx_published_lang (lang_code, slug);
ALTER TABLE shops_i18n ADD INDEX idx_published_lang (lang_code, slug);

-- ============================================================================
-- END OF SCHEMA
-- ============================================================================

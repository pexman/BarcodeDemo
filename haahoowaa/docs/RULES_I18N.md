# RULES_I18N.md

## Reglas del Sistema Multilingüe de Haahoowaa CMS

### 1. ARQUITECTURA I18N

#### 1.1 Componentes principales
- **Base de datos**: Tablas `languages` y `translations`
- **Archivos config**: `/i18n/languages.php`, `/i18n/translations.php`
- **Detección de idioma**: Router analiza primer segmento de URL
- **Fallback**: Si idioma no existe, usar idioma por defecto

#### 1.2 Flujo de trabajo
```
1. Router detecta idioma en URL: /es/productos
2. Bootstrap carga idioma: setLanguage('es')
3. Sistema carga traducciones de ese idioma
4. Templates usan {{t:key}} para traducciones
5. Modelos cargan contenido de tablas _i18n
```

### 2. BASE DE DATOS

#### 2.1 Tabla: languages
```sql
CREATE TABLE languages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(5) UNIQUE NOT NULL,      -- 'es', 'fr', 'ar', 'en'
    name VARCHAR(100) NOT NULL,            -- 'Español', 'Français'
    native_name VARCHAR(100) NOT NULL,     -- 'Español', 'Français'
    is_default TINYINT(1) DEFAULT 0,       -- 1 para idioma por defecto
    is_active TINYINT(1) DEFAULT 1,        -- 0 para deshabilitar
    direction VARCHAR(3) DEFAULT 'ltr',    -- 'ltr' o 'rtl'
    flag_icon VARCHAR(50),                 -- 'es.png'
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 2.2 Tabla: translations
```sql
CREATE TABLE translations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lang_code VARCHAR(5) NOT NULL,         -- 'es', 'fr', 'en'
    key_name VARCHAR(255) NOT NULL,        -- 'welcome_message'
    value TEXT NOT NULL,                   -- 'Bienvenido al CMS'
    category VARCHAR(50),                  -- 'frontend', 'backend', 'emails'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_translation (lang_code, key_name),
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE
);
```

#### 2.3 Tablas i18n por módulo
Cada módulo con contenido multilingüe necesita tabla `{module}_i18n`:

**Ejemplo: pages_i18n**
```sql
CREATE TABLE pages_i18n (
    id INT PRIMARY KEY AUTO_INCREMENT,
    page_id INT NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    slug VARCHAR(255) NOT NULL,            -- slug único por idioma
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_page_lang (page_id, lang_code),
    UNIQUE KEY unique_slug_lang (slug, lang_code),
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
    FOREIGN KEY (lang_code) REFERENCES languages(code) ON DELETE CASCADE
);
```

### 3. ESTRUCTURA DE URLs

#### 3.1 Formato estándar
```
/{lang}/{module}/{slug}
```

#### 3.2 Ejemplos por idioma
```
/es/productos/zapatos-rojos       ← Español
/fr/produits/chaussures-rouges    ← Francés
/ar/منتجات/احذية-حمراء           ← Árabe
/en/products/red-shoes            ← Inglés
```

#### 3.3 Home page
```
/                    ← Idioma por defecto
/es                  ← Home en español
/fr                  ← Home en francés
/en                  ← Home en inglés
```

#### 3.4 Sin idioma en URL
Si la URL no contiene idioma: `/productos/zapatos-rojos`
→ Redirigir a: `/{default_lang}/productos/zapatos-rojos`

### 4. DETECCIÓN DE IDIOMA

#### 4.1 Prioridades (en orden)
1. **URL explícita**: `/fr/produits` → francés
2. **Sesión**: Si usuario ya eligió idioma previamente
3. **Cookie**: `lang=es`
4. **Accept-Language header**: Del navegador
5. **Idioma por defecto**: Definido en config

#### 4.2 Implementación en Router
```php
// Router.php
public function detectLanguage($url) {
    $segments = explode('/', trim($url, '/'));
    $langCode = $segments[0] ?? null;

    // Verificar si es código de idioma válido
    if ($this->isValidLanguage($langCode)) {
        return $langCode;
    }

    // Fallback a detección automática
    return $this->autoDetectLanguage();
}
```

### 5. FUNCIÓN DE TRADUCCIÓN t()

#### 5.1 Uso básico
```php
// En PHP
echo t('welcome_message');
// Output: "Bienvenido al CMS" (si lang = 'es')

// En templates
{{t:welcome_message}}
```

#### 5.2 Traducciones con parámetros
```php
// Definición
'welcome_user' => 'Bienvenido, {username}!'

// Uso
echo t('welcome_user', ['username' => 'Juan']);
// Output: "Bienvenido, Juan!"
```

#### 5.3 Traducciones plurales
```php
// Definición
'items_count' => '{count} items|{count} item|{count} items'

// Uso
echo t_plural('items_count', 0);  // "0 items"
echo t_plural('items_count', 1);  // "1 item"
echo t_plural('items_count', 5);  // "5 items"
```

#### 5.4 Fallback
Si una traducción no existe:
1. Buscar en idioma por defecto
2. Si no existe, retornar la key: `[welcome_message]`
3. Logging del error para corrección

### 6. ADMINISTRACIÓN DE IDIOMAS

#### 6.1 Añadir nuevo idioma
```php
// 1. Insertar en DB
INSERT INTO languages (code, name, native_name, is_default)
VALUES ('de', 'German', 'Deutsch', 0);

// 2. Añadir traducciones base
INSERT INTO translations (lang_code, key_name, value)
VALUES ('de', 'welcome_message', 'Willkommen im CMS');

// 3. Añadir en config
// /i18n/languages.php
$languages = [
    'es' => ['name' => 'Español', 'flag' => 'es.png'],
    'fr' => ['name' => 'Français', 'flag' => 'fr.png'],
    'en' => ['name' => 'English', 'flag' => 'en.png'],
    'de' => ['name' => 'Deutsch', 'flag' => 'de.png'], // NUEVO
];
```

#### 6.2 Deshabilitar idioma
```sql
UPDATE languages SET is_active = 0 WHERE code = 'de';
```

### 7. SELECTOR DE IDIOMA

#### 7.1 HTML en template
```html
<div class="language-selector">
    {{loop:languages}}
        <a href="{{url}}" class="{{active_class}}" hreflang="{{code}}">
            <img src="{{asset:images/flags/{{icon}}}}" alt="{{name}}">
            {{native_name}}
        </a>
    {{endloop}}
</div>
```

#### 7.2 Datos desde Controller
```php
// En cualquier Controller
$this->data['languages'] = $this->getAvailableLanguages();
```

### 8. HREFLANG TAGS

#### 8.1 Generación automática
```html
<!-- En layout.html -->
{{loop:hreflang}}
    <link rel="alternate" hreflang="{{code}}" href="{{url}}">
{{endloop}}
```

#### 8.2 Ejemplo output
```html
<link rel="alternate" hreflang="es" href="https://site.com/es/productos/zapatos">
<link rel="alternate" hreflang="fr" href="https://site.com/fr/produits/chaussures">
<link rel="alternate" hreflang="en" href="https://site.com/en/products/shoes">
<link rel="alternate" hreflang="x-default" href="https://site.com/en/products/shoes">
```

### 9. RTL (Right-to-Left) SUPPORT

#### 9.1 Idiomas RTL
- Árabe (ar)
- Hebreo (he)
- Persa (fa)
- Urdu (ur)

#### 9.2 Implementación
```html
<!-- layout.html -->
<html lang="{{lang}}" dir="{{direction}}">

<!-- CSS -->
<link rel="stylesheet" href="{{asset:css/style.css}}">
{{if:rtl}}
    <link rel="stylesheet" href="{{asset:css/rtl.css}}">
{{endif}}
```

#### 9.3 CSS RTL
```css
/* rtl.css */
[dir="rtl"] .container {
    direction: rtl;
    text-align: right;
}

[dir="rtl"] .menu {
    float: right;
}
```

### 10. CACHE DE TRADUCCIONES

#### 10.1 Estrategia
- Cargar todas las traducciones del idioma actual en memoria
- Cachear en `/storage/cache/i18n/{lang_code}.cache`
- Invalidar cache al actualizar translations en DB

#### 10.2 Implementación
```php
// i18n/Translations.php
public function loadTranslations($langCode) {
    $cacheFile = STORAGE_PATH . "cache/i18n/{$langCode}.cache";

    if (file_exists($cacheFile) && !$this->cacheExpired($cacheFile)) {
        return unserialize(file_get_contents($cacheFile));
    }

    // Cargar desde DB
    $translations = $this->db->query("SELECT key_name, value FROM translations WHERE lang_code = ?", [$langCode]);

    // Guardar en cache
    file_put_contents($cacheFile, serialize($translations));

    return $translations;
}
```

### 11. BACKEND MULTILINGÜE

#### 11.1 Administración de contenido
El backend debe permitir:
- Editar contenido en múltiples idiomas simultáneamente
- Ver qué traducciones faltan
- Copiar contenido de un idioma a otro
- Gestionar traducciones del sistema

#### 11.2 Interface
```html
<!-- Tabs por idioma -->
<div class="lang-tabs">
    <button data-lang="es">🇪🇸 Español</button>
    <button data-lang="fr">🇫🇷 Français</button>
    <button data-lang="en">🇬🇧 English</button>
</div>

<!-- Contenido por idioma -->
<div class="lang-content" data-lang="es">
    <input name="title_es" placeholder="Título en español">
    <textarea name="content_es"></textarea>
</div>
```

### 12. FORMATO DE FECHAS Y NÚMEROS

#### 12.1 Fechas según idioma
```php
// Español: 24/11/2025
// Inglés: 11/24/2025
// Francés: 24/11/2025

function formatDate($date, $langCode) {
    $formats = [
        'es' => 'd/m/Y',
        'en' => 'm/d/Y',
        'fr' => 'd/m/Y',
    ];
    return date($formats[$langCode], strtotime($date));
}
```

#### 12.2 Números y moneda
```php
// Español: 1.234,56 €
// Inglés: 1,234.56 $
// Francés: 1 234,56 €

function formatPrice($price, $langCode) {
    $formats = [
        'es' => ['decimals' => ',', 'thousands' => '.', 'symbol' => '€'],
        'en' => ['decimals' => '.', 'thousands' => ',', 'symbol' => '$'],
    ];
    // Implementación...
}
```

### 13. MIGRACIONES Y TRADUCCIONES

#### 13.1 Al añadir nueva key
```sql
-- Añadir en TODOS los idiomas activos
INSERT INTO translations (lang_code, key_name, value) VALUES
('es', 'new_feature', 'Nueva funcionalidad'),
('fr', 'new_feature', 'Nouvelle fonctionnalité'),
('en', 'new_feature', 'New feature');
```

### 14. TESTING

#### 14.1 Tests necesarios
- Detección correcta de idioma en URLs
- Fallback a idioma por defecto
- Carga correcta de traducciones
- RTL funcional
- Slugs únicos por idioma
- Hreflang tags correctos

---

**Versión**: 1.0
**Fecha**: 2025-11-24
**Mantenedor**: Haahoowaa Team

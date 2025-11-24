# RULES_SEO.md

## Reglas del Sistema SEO de Haahoowaa CMS

### 1. ARQUITECTURA SEO

#### 1.1 Componentes principales
- **Slugs**: URLs amigables generadas automáticamente
- **Meta tags**: Title, description, keywords por página e idioma
- **Sitemap**: Generación dinámica XML
- **Robots.txt**: Control de crawlers
- **Canonical URLs**: Evitar contenido duplicado
- **OpenGraph**: Integración con redes sociales
- **Schema.org**: Structured data (JSON-LD)

#### 1.2 Ubicación de archivos
```
/seo/
    SEO.php           ← Clase principal SEO
    Slug.php          ← Generación de slugs
    Sitemap.php       ← Generación de sitemap.xml
    Schema.php        ← JSON-LD structured data
```

### 2. SISTEMA DE SLUGS

#### 2.1 Generación automática
```php
// Input: "Zapatos Rojos para Mujer"
// Output: "zapatos-rojos-para-mujer"

public function generateSlug($text, $langCode) {
    // 1. Convertir a minúsculas
    // 2. Transliterar caracteres especiales: á→a, ñ→n
    // 3. Eliminar caracteres no alfanuméricos
    // 4. Reemplazar espacios por guiones
    // 5. Eliminar guiones múltiples
    // 6. Verificar unicidad en BD
    // 7. Si existe, añadir sufijo: zapatos-rojos-para-mujer-2
}
```

#### 2.2 Slugs multilingües
Cada idioma tiene su propio slug:
```
pages_i18n:
    page_id: 1, lang: 'es', slug: 'zapatos-rojos'
    page_id: 1, lang: 'fr', slug: 'chaussures-rouges'
    page_id: 1, lang: 'en', slug: 'red-shoes'
```

#### 2.3 Reglas de slug
- Solo caracteres: a-z, 0-9, guiones
- No puede empezar ni terminar con guión
- Máximo 255 caracteres
- Único por idioma y módulo
- Permanent redirect (301) si se cambia

### 3. META TAGS

#### 3.1 Meta tags obligatorios
```html
<title>{{seo:meta_title}}</title>
<meta name="description" content="{{seo:meta_description}}">
<meta name="robots" content="{{seo:robots}}">
<link rel="canonical" href="{{seo:canonical}}">
```

#### 3.2 Almacenamiento en BD
```sql
-- En tablas _i18n
meta_title VARCHAR(255)           -- Máx 60 caracteres recomendado
meta_description TEXT              -- Máx 160 caracteres recomendado
meta_keywords VARCHAR(255)         -- Opcional, poco relevante hoy
```

#### 3.3 Generación automática
Si no hay meta tags definidos:
```php
// Meta title automático
$metaTitle = $title . ' | ' . SITE_NAME;

// Meta description automática
$metaDescription = substr(strip_tags($content), 0, 160) . '...';
```

#### 3.4 Longitud recomendada
- **Meta title**: 50-60 caracteres
- **Meta description**: 150-160 caracteres
- Avisar en backend si se exceden límites

### 4. OPENGRAPH (FACEBOOK, TWITTER)

#### 4.1 Tags básicos
```html
<!-- OpenGraph -->
<meta property="og:title" content="{{seo:meta_title}}">
<meta property="og:description" content="{{seo:meta_description}}">
<meta property="og:image" content="{{seo:og_image}}">
<meta property="og:url" content="{{seo:canonical}}">
<meta property="og:type" content="{{seo:og_type}}">
<meta property="og:locale" content="{{seo:og_locale}}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{seo:meta_title}}">
<meta name="twitter:description" content="{{seo:meta_description}}">
<meta name="twitter:image" content="{{seo:og_image}}">
```

#### 4.2 Imagen por defecto
Si no hay imagen específica, usar imagen por defecto:
- Tamaño recomendado: 1200x630px
- Ubicación: `/public/assets/images/og-default.jpg`

#### 4.3 OG types
```
article    → Para posts/páginas
product    → Para productos
website    → Para home/páginas generales
```

### 5. STRUCTURED DATA (SCHEMA.ORG)

#### 5.1 Formato JSON-LD
```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "{{schema:type}}",
    "name": "{{schema:name}}",
    "description": "{{schema:description}}",
    "image": "{{schema:image}}",
    "url": "{{schema:url}}"
}
</script>
```

#### 5.2 Tipos de schema por módulo
```
Pages     → Article, WebPage
Products  → Product, Offer
Shops     → LocalBusiness, Store
```

#### 5.3 Ejemplo: Product
```json
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Zapatos Rojos",
    "image": "https://site.com/uploads/zapatos.jpg",
    "description": "Zapatos rojos de alta calidad",
    "sku": "PROD-001",
    "brand": {
        "@type": "Brand",
        "name": "MarcaX"
    },
    "offers": {
        "@type": "Offer",
        "price": "99.99",
        "priceCurrency": "EUR",
        "availability": "https://schema.org/InStock"
    }
}
```

### 6. SITEMAP.XML

#### 6.1 Generación dinámica
URL: `https://site.com/sitemap.xml`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">

    <url>
        <loc>https://site.com/es/productos/zapatos-rojos</loc>
        <lastmod>2025-11-24</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>

        <!-- Alternativas multilingües -->
        <xhtml:link rel="alternate" hreflang="es" href="https://site.com/es/productos/zapatos-rojos"/>
        <xhtml:link rel="alternate" hreflang="fr" href="https://site.com/fr/produits/chaussures-rouges"/>
        <xhtml:link rel="alternate" hreflang="en" href="https://site.com/en/products/red-shoes"/>
    </url>

</urlset>
```

#### 6.2 Prioridades recomendadas
```
Home        → 1.0
Categories  → 0.8
Products    → 0.7
Pages       → 0.6
```

#### 6.3 Changefreq
```
Home        → daily
Products    → weekly
Pages       → monthly
```

#### 6.4 Exclusiones
No incluir en sitemap:
- Páginas de admin/backend
- Páginas duplicadas
- Páginas con noindex
- URLs con parámetros

#### 6.5 Sitemap index
Si hay muchas URLs (>10,000), dividir:
```xml
<!-- sitemap_index.xml -->
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <sitemap>
        <loc>https://site.com/sitemap_pages.xml</loc>
        <lastmod>2025-11-24</lastmod>
    </sitemap>
    <sitemap>
        <loc>https://site.com/sitemap_products.xml</loc>
        <lastmod>2025-11-24</lastmod>
    </sitemap>
</sitemapindex>
```

### 7. ROBOTS.TXT

#### 7.1 Generación dinámica
URL: `https://site.com/robots.txt`

```
User-agent: *
Allow: /

# Bloquear directorios sensibles
Disallow: /admin/
Disallow: /config/
Disallow: /core/
Disallow: /modules/

# Permitir assets
Allow: /assets/

# Sitemap
Sitemap: https://site.com/sitemap.xml

# Crawl delay (opcional)
Crawl-delay: 10
```

#### 7.2 Configuración por bot
```
User-agent: Googlebot
Crawl-delay: 5

User-agent: Bingbot
Crawl-delay: 10

User-agent: BadBot
Disallow: /
```

### 8. CANONICAL URLS

#### 8.1 Objetivo
Evitar contenido duplicado causado por:
- Parámetros de URL: `?sort=price&page=1`
- Trailing slashes: `/productos/` vs `/productos`
- Protocolo: `http://` vs `https://`
- Subdominios: `www.` vs sin `www.`

#### 8.2 Implementación
```html
<link rel="canonical" href="{{seo:canonical}}">
```

```php
// SEO.php
public function getCanonicalUrl() {
    return BASE_URL . '/' . $this->lang . '/' . $this->module . '/' . $this->slug;
}
```

### 9. URL LIMPIAS (.htaccess)

#### 9.1 Configuración Apache
```apache
# /public/.htaccess

RewriteEngine On

# Forzar HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]

# Forzar www (o sin www)
RewriteCond %{HTTP_HOST} !^www\.
RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]

# Eliminar trailing slash
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)/$ /$1 [R=301,L]

# Redireccionar todo a index.php
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

### 10. BREADCRUMBS

#### 10.1 HTML semántico
```html
<nav aria-label="breadcrumb">
    <ol class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a itemprop="item" href="/">
                <span itemprop="name">{{t:home}}</span>
            </a>
            <meta itemprop="position" content="1" />
        </li>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a itemprop="item" href="/productos">
                <span itemprop="name">{{t:products}}</span>
            </a>
            <meta itemprop="position" content="2" />
        </li>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <span itemprop="name">{{current_page}}</span>
            <meta itemprop="position" content="3" />
        </li>
    </ol>
</nav>
```

### 11. REDIRECTS (301)

#### 11.1 Tabla de redirects
```sql
CREATE TABLE redirects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    old_url VARCHAR(255) UNIQUE NOT NULL,
    new_url VARCHAR(255) NOT NULL,
    http_code INT DEFAULT 301,           -- 301 o 302
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 11.2 Implementación
```php
// Router.php - antes de procesar ruta
public function checkRedirects($url) {
    $redirect = $this->db->query("SELECT new_url, http_code FROM redirects WHERE old_url = ?", [$url]);

    if ($redirect) {
        header("Location: " . $redirect['new_url'], true, $redirect['http_code']);
        exit;
    }
}
```

### 12. PERFORMANCE SEO

#### 12.1 Core Web Vitals
- **LCP** (Largest Contentful Paint): < 2.5s
- **FID** (First Input Delay): < 100ms
- **CLS** (Cumulative Layout Shift): < 0.1

#### 12.2 Optimizaciones
- Minificar CSS/JS
- Comprimir imágenes (WebP)
- Lazy loading
- CDN para assets
- Cache HTTP headers
- GZIP compression

### 13. INTEGRACIÓN CON IA (OPCIONAL)

#### 13.1 Generar meta tags con IA
```php
// Desde backend
$ai = new AI();
$metaTitle = $ai->generateMetaTitle($content, $langCode);
$metaDescription = $ai->generateMetaDescription($content, $langCode);
$slug = $ai->generateSlug($title, $langCode);
```

#### 13.2 Optimizar contenido para SEO
```php
$aiSuggestions = $ai->analyzeSEO([
    'title' => $title,
    'content' => $content,
    'keywords' => $keywords
]);
// Retorna: keyword density, sugerencias de mejora, etc.
```

### 14. ANALYTICS Y TRACKING

#### 14.1 Google Analytics 4
```html
<!-- En layout.html -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ga_id}}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ga_id}}');
</script>
```

#### 14.2 Google Tag Manager
```html
<!-- Head -->
<script>(function(w,d,s,l,i){...})(window,document,'script','dataLayer','{{gtm_id}}');</script>

<!-- Body -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{gtm_id}}"></iframe></noscript>
```

### 15. HERRAMIENTAS DE TESTING

#### 15.1 Comandos útiles
```bash
# Test sitemap
curl https://site.com/sitemap.xml

# Test robots.txt
curl https://site.com/robots.txt

# Test structured data
# https://validator.schema.org/

# Test OpenGraph
# https://www.opengraph.xyz/
```

#### 15.2 Google Search Console
- Enviar sitemap
- Verificar indexación
- Revisar errores de crawl
- Monitorear Core Web Vitals

---

**Versión**: 1.0
**Fecha**: 2025-11-24
**Mantenedor**: Haahoowaa Team

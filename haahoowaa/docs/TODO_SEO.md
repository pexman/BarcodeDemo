# TODO_SEO.md

## STEP 4: Sistema SEO Completo

### 4.1 Clase SEO Base
- [ ] Crear /seo/SEO.php
  - [ ] Método setMetaTitle($title)
  - [ ] Método setMetaDescription($description)
  - [ ] Método setMetaKeywords($keywords)
  - [ ] Método setCanonical($url)
  - [ ] Método setOgTags($data)
  - [ ] Método setTwitterCard($data)
  - [ ] Método setRobots($value) // index,follow / noindex,nofollow
  - [ ] Método getMetaTags() // retorna array de todos los meta tags
  - [ ] Método render() // retorna HTML de todos los meta tags

### 4.2 Clase Slug
- [ ] Crear /seo/Slug.php
  - [ ] Método generate($text, $langCode)
    - [ ] Convertir a minúsculas
    - [ ] Transliterar: á→a, é→e, ñ→n, etc.
    - [ ] Eliminar caracteres especiales
    - [ ] Reemplazar espacios por guiones
    - [ ] Eliminar guiones múltiples
    - [ ] Trim de guiones al inicio/final

  - [ ] Método ensureUnique($slug, $table, $langCode, $excludeId = null)
    - [ ] Verificar si slug ya existe
    - [ ] Si existe, añadir sufijo: -2, -3, etc.
    - [ ] Retornar slug único

  - [ ] Método validateSlug($slug)
    - [ ] Solo a-z, 0-9, guiones
    - [ ] No empieza/termina con guión
    - [ ] Máx 255 caracteres

### 4.3 Meta Tags en Base de Datos
- [ ] Añadir campos a tablas _i18n
  - [ ] meta_title VARCHAR(255)
  - [ ] meta_description TEXT
  - [ ] meta_keywords VARCHAR(255)
  - [ ] og_image VARCHAR(255)

- [ ] Validación en backend
  - [ ] Meta title: 50-60 caracteres recomendado
  - [ ] Meta description: 150-160 caracteres recomendado
  - [ ] Avisar si se exceden límites

### 4.4 Generación Automática de Meta Tags
- [ ] Si no hay meta_title definido
  - [ ] Usar título de la página + nombre del sitio
  - [ ] Formato: "{title} | {site_name}"

- [ ] Si no hay meta_description definida
  - [ ] Extraer primeros 160 caracteres del contenido
  - [ ] Eliminar HTML tags
  - [ ] Añadir "..." al final

### 4.5 OpenGraph Tags
- [ ] Implementar en SEO.php
  - [ ] og:title
  - [ ] og:description
  - [ ] og:image (1200x630px recomendado)
  - [ ] og:url (canonical)
  - [ ] og:type (article, product, website)
  - [ ] og:locale (es_ES, fr_FR, en_US)
  - [ ] og:site_name

- [ ] Imagen por defecto
  - [ ] /public/assets/images/og-default.jpg
  - [ ] Si contenido no tiene imagen, usar esta

### 4.6 Twitter Card
- [ ] Implementar en SEO.php
  - [ ] twitter:card (summary_large_image)
  - [ ] twitter:title
  - [ ] twitter:description
  - [ ] twitter:image
  - [ ] twitter:site (@username)

### 4.7 Structured Data (Schema.org)
- [ ] Crear /seo/Schema.php
  - [ ] Método generateArticle($data)
  - [ ] Método generateProduct($data)
  - [ ] Método generateLocalBusiness($data)
  - [ ] Método generateBreadcrumb($items)
  - [ ] Método render() // JSON-LD

- [ ] Implementar por módulo
  - [ ] Pages → Article schema
  - [ ] Products → Product + Offer schema
  - [ ] Shops → LocalBusiness schema

### 4.8 Breadcrumbs
- [ ] Crear método en Controller base: getBreadcrumbs()
  - [ ] Retornar array: [{name, url}, ...]
  - [ ] Incluir Home siempre

- [ ] Template para breadcrumbs
  - [ ] HTML semántico con microdata
  - [ ] Schema.org BreadcrumbList

- [ ] Integración automática
  - [ ] En layout.html
  - [ ] Generar automáticamente según URL

### 4.9 Sitemap.xml
- [ ] Crear /seo/Sitemap.php
  - [ ] Método generate()
  - [ ] Método addUrl($url, $lastmod, $changefreq, $priority)
  - [ ] Método render() // XML

- [ ] Ruta: /sitemap.xml
  - [ ] Controller para servir sitemap
  - [ ] Content-Type: application/xml

- [ ] Generación dinámica
  - [ ] Recorrer todos los módulos
  - [ ] Obtener todas las URLs públicas
  - [ ] Para cada URL, generar entrada con:
    - [ ] loc (URL completa)
    - [ ] lastmod (fecha actualización)
    - [ ] changefreq (daily, weekly, monthly)
    - [ ] priority (0.0-1.0)
    - [ ] xhtml:link para alternativas de idioma

- [ ] Prioridades por defecto
  - [ ] Home: 1.0
  - [ ] Categorías: 0.8
  - [ ] Productos: 0.7
  - [ ] Páginas: 0.6

- [ ] Exclusiones
  - [ ] Backend/admin
  - [ ] Páginas con noindex
  - [ ] Páginas duplicadas

- [ ] Sitemap index (si >10,000 URLs)
  - [ ] sitemap_index.xml
  - [ ] sitemap_pages.xml
  - [ ] sitemap_products.xml
  - [ ] sitemap_shops.xml

- [ ] Cache
  - [ ] Cachear sitemap por 24 horas
  - [ ] Regenerar al crear/actualizar contenido

### 4.10 Robots.txt
- [ ] Ruta: /robots.txt
  - [ ] Controller para servir robots.txt
  - [ ] Content-Type: text/plain

- [ ] Contenido por defecto
  ```
  User-agent: *
  Allow: /
  Disallow: /admin/
  Disallow: /config/
  Disallow: /core/
  Sitemap: https://site.com/sitemap.xml
  ```

- [ ] Configuración por bot
  - [ ] Crawl-delay configurable
  - [ ] Bloquear bots específicos

- [ ] Dinámico desde config
  - [ ] Poder editar desde backend

### 4.11 Canonical URLs
- [ ] Implementar en SEO.php
  - [ ] Generar canonical URL automáticamente
  - [ ] Formato: https://site.com/{lang}/{module}/{slug}

- [ ] Casos especiales
  - [ ] Paginación: canonical a página 1
  - [ ] Parámetros de búsqueda: canonical sin params
  - [ ] Trailing slash: normalizar

- [ ] En templates
  - [ ] <link rel="canonical" href="{{seo:canonical}}">

### 4.12 Hreflang Tags (integración con i18n)
- [ ] Método en SEO.php: getHreflangTags()
  - [ ] Para cada idioma activo
  - [ ] Generar URL traducida
  - [ ] Incluir x-default (idioma por defecto)

- [ ] En layout.html
  ```html
  {{loop:hreflang}}
  <link rel="alternate" hreflang="{{code}}" href="{{url}}">
  {{endloop}}
  ```

### 4.13 URL Limpias
- [ ] .htaccess en /public/
  - [ ] Forzar HTTPS
  - [ ] Forzar www (o sin www)
  - [ ] Eliminar trailing slash
  - [ ] Redireccionar todo a index.php

- [ ] Configuración en config
  - [ ] FORCE_HTTPS = true/false
  - [ ] FORCE_WWW = true/false/null

### 4.14 Tabla de Redirects
- [ ] Crear tabla `redirects`
  - [ ] id, old_url, new_url, http_code, created_at

- [ ] Implementar en Router.php
  - [ ] Antes de procesar ruta, verificar redirects
  - [ ] Si existe, hacer redirect 301 o 302

- [ ] Interface de backend
  - [ ] Añadir redirect
  - [ ] Editar redirect
  - [ ] Eliminar redirect
  - [ ] Importar redirects (CSV)

- [ ] Redirect automático al cambiar slug
  - [ ] Detectar cambio de slug
  - [ ] Crear redirect 301 de slug antiguo a nuevo

### 4.15 Performance SEO
- [ ] Optimización de imágenes
  - [ ] Compresión automática al subir
  - [ ] Generar WebP
  - [ ] Lazy loading

- [ ] Minificación
  - [ ] CSS minificado en producción
  - [ ] JS minificado en producción

- [ ] Headers HTTP
  - [ ] Cache-Control
  - [ ] ETag
  - [ ] Expires

- [ ] GZIP Compression
  - [ ] Habilitar en .htaccess

### 4.16 Integración con IA (Opcional)
- [ ] Generar meta title con IA
  - [ ] Botón en backend: "Generar Meta Title"
  - [ ] Usar contenido actual
  - [ ] Respetar límite de 60 caracteres

- [ ] Generar meta description con IA
  - [ ] Botón en backend: "Generar Meta Description"
  - [ ] Usar contenido actual
  - [ ] Respetar límite de 160 caracteres

- [ ] Sugerir keywords con IA
  - [ ] Analizar contenido
  - [ ] Sugerir keywords relevantes

- [ ] Análisis SEO con IA
  - [ ] Keyword density
  - [ ] Readability score
  - [ ] Sugerencias de mejora

### 4.17 Analytics
- [ ] Integración Google Analytics 4
  - [ ] Configurar GA_ID en config
  - [ ] Snippet en layout.html

- [ ] Integración Google Tag Manager
  - [ ] Configurar GTM_ID en config
  - [ ] Snippets en <head> y <body>

- [ ] Configuración desde backend
  - [ ] Activar/desactivar
  - [ ] Editar IDs

### 4.18 Google Search Console
- [ ] Meta tag de verificación
  - [ ] Configurar en backend
  - [ ] Añadir a <head>

- [ ] Envío automático de sitemap
  - [ ] Documentar proceso
  - [ ] Script de verificación

### 4.19 Testing SEO
- [ ] Tests de generación de slugs
- [ ] Tests de meta tags
- [ ] Tests de sitemap
- [ ] Tests de robots.txt
- [ ] Tests de canonical
- [ ] Tests de hreflang
- [ ] Tests de redirects
- [ ] Tests de structured data

- [ ] Herramientas de validación
  - [ ] Google Rich Results Test
  - [ ] Schema.org Validator
  - [ ] OpenGraph Debugger
  - [ ] Twitter Card Validator

### 4.20 Documentación
- [ ] Guía de SEO del CMS
- [ ] Best practices para contenido
- [ ] Cómo crear slugs efectivos
- [ ] Cómo escribir meta descriptions
- [ ] Guía de structured data
- [ ] Checklist de SEO por página

---

**Estado**: Pendiente STEP 3
**Prioridad**: Alta
**Última actualización**: 2025-11-24

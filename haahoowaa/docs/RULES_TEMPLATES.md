# RULES_TEMPLATES.md

## Reglas del Sistema de Templates de Haahoowaa CMS

### 1. ARQUITECTURA DE TEMPLATES

#### 1.1 Estructura de un tema
```
/templates/{theme_name}/
    layout.html              ← Layout principal
    header.html              ← Header parcial
    footer.html              ← Footer parcial
    sidebar.html             ← Sidebar parcial (opcional)
    pages/
        home.html            ← Vista home
        single.html          ← Vista página individual
    products/
        list.html            ← Lista de productos
        detail.html          ← Detalle de producto
    shops/
        shop_detail.html     ← Detalle de tienda
    theme.json               ← Configuración del tema
```

#### 1.2 Principios fundamentales
- Templates son archivos **HTML puros** (.html)
- **NO contienen código PHP**
- Usan sistema de placeholders
- Son completamente intercambiables
- Soportan herencia y composición

### 2. SISTEMA DE PLACEHOLDERS

#### 2.1 Variables simples
```html
{{title}}
{{content}}
{{price}}
{{author}}
```

**Uso en Controller**:
```php
$this->data['title'] = 'Mi título';
$this->view->render('pages/home', $this->data);
```

#### 2.2 Loops (Bucles)
```html
{{loop:products}}
    <div class="product">
        <h3>{{name}}</h3>
        <p>{{description}}</p>
        <span>{{price}}</span>
    </div>
{{endloop}}
```

**Uso en Controller**:
```php
$this->data['products'] = [
    ['name' => 'Product 1', 'description' => 'Desc 1', 'price' => '100€'],
    ['name' => 'Product 2', 'description' => 'Desc 2', 'price' => '200€']
];
```

#### 2.3 Includes (Parciales)
```html
{{include:header}}
<main>
    {{content}}
</main>
{{include:footer}}
```

Carga automáticamente `header.html` y `footer.html` del mismo tema.

#### 2.4 Traducciones
```html
<h1>{{t:welcome_message}}</h1>
<p>{{t:site_description}}</p>
```

Busca la traducción en `/i18n/translations.php` según el idioma actual.

#### 2.5 Condicionales
```html
{{if:user_logged}}
    <a href="/logout">{{t:logout}}</a>
{{else}}
    <a href="/login">{{t:login}}</a>
{{endif}}
```

**Uso en Controller**:
```php
$this->data['user_logged'] = true; // o false
```

#### 2.6 SEO Placeholders
```html
<title>{{seo:meta_title}}</title>
<meta name="description" content="{{seo:meta_description}}">
<link rel="canonical" href="{{seo:canonical}}">
```

Integrado automáticamente con el módulo SEO.

#### 2.7 Assets (CSS/JS/Images)
```html
<link rel="stylesheet" href="{{asset:css/style.css}}">
<script src="{{asset:js/main.js}}"></script>
<img src="{{asset:images/logo.png}}" alt="Logo">
```

Genera URLs absolutas hacia `/public/assets/`.

### 3. LAYOUT SYSTEM

#### 3.1 Layout principal (layout.html)
```html
<!DOCTYPE html>
<html lang="{{lang}}">
<head>
    <meta charset="UTF-8">
    <title>{{seo:meta_title}}</title>
    <meta name="description" content="{{seo:meta_description}}">
    {{include:head_meta}}
    <link rel="stylesheet" href="{{asset:css/style.css}}">
</head>
<body>
    {{include:header}}

    <main class="container">
        {{content}}
    </main>

    {{include:footer}}

    <script src="{{asset:js/main.js}}"></script>
</body>
</html>
```

#### 3.2 Content injection
El placeholder `{{content}}` se reemplaza con el contenido del template específico:
- `pages/home.html` → se inyecta en `{{content}}`
- `products/detail.html` → se inyecta en `{{content}}`

### 4. THEME CONFIGURATION (theme.json)

```json
{
    "name": "Default Theme",
    "version": "1.0.0",
    "author": "Haahoowaa Team",
    "description": "Theme por defecto del CMS",
    "screenshot": "screenshot.png",
    "supports": {
        "modules": ["pages", "products", "shops"],
        "widgets": true,
        "custom_css": true
    },
    "assets": {
        "css": ["css/style.css", "css/responsive.css"],
        "js": ["js/main.js"]
    }
}
```

### 5. MOTOR DE TEMPLATES (View.php)

#### 5.1 Orden de procesamiento
1. Cargar `layout.html`
2. Cargar template específico (ej: `pages/home.html`)
3. Procesar `{{include:...}}`
4. Procesar `{{loop:...}}`
5. Procesar `{{if:...}}`
6. Procesar `{{t:...}}`
7. Procesar `{{seo:...}}`
8. Procesar `{{asset:...}}`
9. Procesar variables simples `{{variable}}`
10. Retornar HTML final

#### 5.2 Cache
- Templates compilados se guardan en `/storage/cache/templates/`
- Nombre: `{theme}_{template}_{lang}.cache`
- Invalidación: al modificar archivo .html o cada 1 hora
- Configurable en `/config/config.php`

### 6. CREACIÓN DE NUEVO TEMA

#### Pasos:
1. Crear `/templates/{new_theme}/`
2. Copiar estructura mínima:
   - `layout.html`
   - `header.html`
   - `footer.html`
3. Crear carpetas de módulos: `pages/`, `products/`, `shops/`
4. Crear `theme.json`
5. Activar en `/config/config.php`: `'theme' => 'new_theme'`

### 7. IMPORTACIÓN DE TEMPLATES EXTERNOS

#### Proceso (STEP 5 del roadmap):
1. Subir archivo HTML estático
2. Analizar estructura:
   - Detectar `<header>`, `<footer>`, `<main>`
   - Extraer CSS y JS
3. Convertir a estructura del CMS:
   - `<main>` → `{{content}}`
   - Links → `{{asset:...}}`
   - Textos → `{{t:...}}`
4. Generar theme.json automáticamente
5. Guardar en `/templates/{imported_theme}/`

### 8. WIDGETS (Opcional)

#### Implementación futura:
```html
{{widget:latest_products:limit=5}}
{{widget:social_share}}
{{widget:newsletter_form}}
```

### 9. RESPONSIVE DESIGN

#### Reglas:
- Todos los temas deben ser mobile-first
- Breakpoints recomendados:
  - Mobile: < 768px
  - Tablet: 768px - 1024px
  - Desktop: > 1024px
- Usar CSS Grid y Flexbox
- Optimizar imágenes con `srcset`

### 10. ACCESIBILIDAD

#### Requisitos:
- Usar etiquetas semánticas HTML5
- `alt` en todas las imágenes
- ARIA labels cuando sea necesario
- Contraste de color adecuado (WCAG AA)
- Navegación por teclado funcional

### 11. PERFORMANCE

#### Optimizaciones:
- Minificar CSS y JS en producción
- Lazy loading de imágenes
- Critical CSS inline
- Defer/async en scripts
- CDN para assets estáticos

### 12. SEGURIDAD EN TEMPLATES

#### Reglas críticas:
- Escapar TODAS las variables de usuario con `htmlspecialchars()`
- NO permitir ejecución de PHP en templates
- Validar includes para evitar path traversal
- Sanitizar nombres de archivos en `{{asset:...}}`

### 13. DEBUGGING

#### Modo desarrollo:
```html
{{debug:data}}          ← Muestra todo el array $data
{{debug:loop:products}} ← Muestra contenido del loop
```

Solo funciona si `DEBUG_MODE = true` en config.

### 14. VARIABLES GLOBALES DISPONIBLES

Siempre disponibles en todos los templates:
```
{{lang}}                 ← Código de idioma actual (es, fr, en...)
{{current_url}}          ← URL actual
{{base_url}}             ← URL base del sitio
{{theme_url}}            ← URL del tema actual
{{site_name}}            ← Nombre del sitio
{{current_year}}         ← Año actual
```

---

**Versión**: 1.0
**Fecha**: 2025-11-24
**Mantenedor**: Haahoowaa Team

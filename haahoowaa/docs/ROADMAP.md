# HAAHOOWAA CMS - ROADMAP COMPLETO

## Información del Proyecto

**Nombre**: Haahoowaa CMS
**Versión**: 1.0.0
**Tecnologías**: PHP, HTML, CSS, JavaScript, MySQL
**Características**: Modular, Multilingüe, SEO-friendly, Extensible
**Fecha de inicio**: 2025-11-24

---

## Arquitectura del Sistema

### Estructura de Directorios

```
haahoowaa/
├── public/                    ← ÚNICO directorio público
│   ├── index.php             ← Punto de entrada único
│   ├── .htaccess             ← Configuración Apache
│   └── assets/               ← CSS, JS, imágenes
│       ├── css/
│       ├── js/
│       └── images/
│
├── core/                      ← Núcleo del sistema (PRIVADO)
│   ├── Bootstrap.php         ← Inicialización del sistema
│   ├── Router.php            ← Enrutador de URLs
│   ├── Controller.php        ← Clase base de controladores
│   ├── Model.php             ← Clase base de modelos
│   └── View.php              ← Motor de templates
│
├── modules/                   ← Módulos funcionales (PRIVADO)
│   ├── pages/                ← Módulo de páginas
│   │   ├── PagesController.php
│   │   └── PagesModel.php
│   ├── products/             ← Módulo de productos
│   │   ├── ProductsController.php
│   │   └── ProductsModel.php
│   └── shops/                ← Módulo de tiendas
│       ├── ShopsController.php
│       └── ShopsModel.php
│
├── templates/                 ← Temas visuales (PRIVADO)
│   └── default/              ← Tema por defecto
│       ├── theme.json        ← Configuración del tema
│       ├── layout.html       ← Layout principal
│       ├── header.html       ← Header
│       ├── footer.html       ← Footer
│       ├── pages/            ← Templates de páginas
│       ├── products/         ← Templates de productos
│       └── shops/            ← Templates de tiendas
│
├── i18n/                      ← Internacionalización (PRIVADO)
│   ├── I18n.php              ← Sistema multilingüe
│   └── translations.php      ← Traducciones fallback
│
├── seo/                       ← SEO (PRIVADO)
│   ├── SEO.php               ← Gestión de meta tags
│   ├── Slug.php              ← Generador de slugs
│   └── Sitemap.php           ← Generador de sitemap
│
├── ai/                        ← Integración IA (PRIVADO, OPCIONAL)
│   └── AI.php                ← Cliente OpenAI
│
├── config/                    ← Configuración (PRIVADO)
│   ├── config.php            ← Configuración general
│   ├── database.php          ← Configuración de BD
│   └── routes.php            ← Rutas personalizadas
│
├── storage/                   ← Almacenamiento (PRIVADO)
│   ├── uploads/              ← Archivos subidos
│   ├── cache/                ← Cache del sistema
│   └── logs/                 ← Logs de errores
│
└── docs/                      ← Documentación (PRIVADO)
    ├── ROADMAP.md            ← Este archivo
    ├── RULES_*.md            ← Reglas del sistema
    ├── TODO_*.md             ← Listas de tareas
    └── database.sql          ← Schema de BD
```

### Flujo de Ejecución

```
1. Usuario accede: https://site.com/es/productos/zapatos-rojos

2. Apache .htaccess → Redirige a index.php?url=es/productos/zapatos-rojos

3. index.php → Carga Bootstrap.php

4. Bootstrap.php:
   - Define constantes de rutas
   - Carga configuración
   - Configura manejo de errores
   - Inicia sesión
   - Registra autoloader
   - Inicializa Router

5. Router.php:
   - Parsea URL: lang=es, module=productos, action=zapatos-rojos
   - Verifica idioma válido
   - Instancia ProductsController
   - Ejecuta método view('zapatos-rojos')

6. ProductsController:
   - Llama a ProductsModel::getBySlug('zapatos-rojos', 'es')
   - Prepara datos para la vista
   - Configura SEO
   - Llama a View::render('products/detail', $data)

7. View.php:
   - Carga layout.html
   - Carga products/detail.html
   - Procesa placeholders ({{variable}}, {{loop}}, {{t:}}, etc.)
   - Inyecta contenido en layout
   - Retorna HTML final

8. Usuario recibe página HTML renderizada
```

---

## Sistema de Placeholders del Template Engine

### Variables Simples
```html
{{title}}           → Reemplazado por $data['title']
{{content}}         → Reemplazado por $data['content']
{{price}}           → Reemplazado por $data['price']
```

### Loops
```html
{{loop:products}}
    <div>{{name}} - {{price}}</div>
{{endloop}}
```

### Condicionales
```html
{{if:user_logged}}
    <a href="/logout">Logout</a>
{{else}}
    <a href="/login">Login</a>
{{endif}}
```

### Includes
```html
{{include:header}}    → Incluye header.html
{{include:footer}}    → Incluye footer.html
```

### Traducciones
```html
{{t:welcome_message}}  → Traducción según idioma actual
```

### SEO
```html
{{seo:meta_title}}
{{seo:meta_description}}
{{seo:canonical}}
```

### Assets
```html
{{asset:css/style.css}}      → /public/assets/css/style.css
{{asset:images/logo.png}}    → /public/assets/images/logo.png
```

---

## Base de Datos

### Tablas Principales

#### Multilingüe
- `languages`: Idiomas disponibles
- `translations`: Traducciones del sistema

#### Páginas
- `pages`: Datos principales de páginas
- `pages_i18n`: Contenido multilingüe de páginas

#### Productos
- `products`: Datos principales de productos
- `products_i18n`: Contenido multilingüe de productos
- `product_categories`: Categorías de productos
- `product_categories_i18n`: Categorías multilingües

#### Tiendas
- `shops`: Datos principales de tiendas
- `shops_i18n`: Contenido multilingüe de tiendas

#### SEO
- `redirects`: Redirecciones 301/302

#### Tags
- `tags`: Tags/etiquetas
- `tags_i18n`: Tags multilingües
- `taggables`: Relación polimórfica

#### Otros
- `ai_usage`: Log de uso de IA (opcional)
- `settings`: Configuración key-value

Ver `docs/database.sql` para el schema completo.

---

## ROADMAP DE DESARROLLO

### ✅ STEP 1: Core + Template Engine (COMPLETADO)

**Estado**: ✅ **COMPLETADO**

**Archivos creados**:
- ✅ `/core/Bootstrap.php` - Inicialización del sistema
- ✅ `/core/Router.php` - Enrutador de URLs
- ✅ `/core/Controller.php` - Clase base de controladores
- ✅ `/core/Model.php` - Clase base de modelos
- ✅ `/core/View.php` - Motor de templates
- ✅ `/config/config.php` - Configuración general
- ✅ `/config/database.php` - Configuración de BD
- ✅ `/config/routes.php` - Rutas personalizadas
- ✅ `/public/index.php` - Punto de entrada
- ✅ `/public/.htaccess` - Configuración Apache
- ✅ `/templates/default/layout.html` - Layout principal
- ✅ `/templates/default/header.html` - Header
- ✅ `/templates/default/footer.html` - Footer
- ✅ `/templates/default/pages/home.html` - Home page
- ✅ `/templates/default/pages/single.html` - Página individual
- ✅ `/templates/default/products/list.html` - Lista de productos
- ✅ `/templates/default/products/detail.html` - Detalle de producto
- ✅ `/templates/default/shops/shop_detail.html` - Detalle de tienda
- ✅ `/modules/pages/PagesController.php` - Controlador de ejemplo
- ✅ `/modules/pages/PagesModel.php` - Modelo de ejemplo
- ✅ `/docs/database.sql` - Schema completo de BD
- ✅ Estructura completa de carpetas

**Características implementadas**:
- ✅ Autoloader de clases
- ✅ Router con detección de idioma
- ✅ Controladores base con métodos helper
- ✅ Modelos base con CRUD
- ✅ Motor de templates con placeholders básicos
- ✅ Sistema de configuración
- ✅ Manejo de errores
- ✅ URLs limpias con .htaccess

**Próximos pasos**: Completar STEP 2

---

### 🔄 STEP 2: Router + Sistema de Módulos (EN DESARROLLO)

**Estado**: 🔄 **PENDIENTE**

**Objetivos**:
1. Completar implementación del Router
2. Crear módulos funcionales completos
3. Implementar sistema de rutas avanzado

**Tareas**:

#### 2.1 Router Avanzado
- [ ] Implementar rutas personalizadas desde `routes.php`
- [ ] Implementar wildcards en rutas (`:id`, `:slug`)
- [ ] Implementar 404 handler personalizado
- [ ] Implementar middleware system (autenticación, permisos)
- [ ] Mejorar detección de idioma con cookies

#### 2.2 Módulo Pages (Completo)
- [ ] Implementar método `getAll()` en PagesModel
- [ ] Implementar método `search()` en PagesModel
- [ ] Crear vista `pages/list.html`
- [ ] Implementar paginación
- [ ] Implementar búsqueda
- [ ] Implementar categorías de páginas

#### 2.3 Módulo Products (Completo)
- [ ] Crear ProductsController completo
- [ ] Crear ProductsModel completo
- [ ] Implementar lista de productos con filtros
- [ ] Implementar detalle de producto
- [ ] Implementar búsqueda de productos
- [ ] Implementar categorías
- [ ] Implementar reviews/reseñas

#### 2.4 Módulo Shops (Completo)
- [ ] Crear ShopsController completo
- [ ] Crear ShopsModel completo
- [ ] Implementar lista de tiendas
- [ ] Implementar detalle de tienda
- [ ] Implementar búsqueda por ubicación (geolocalización)
- [ ] Integrar con Google Maps

**Duración estimada**: 2-3 semanas

---

### 🔜 STEP 3: Sistema Multilingüe Completo

**Estado**: 🔜 **NO INICIADO**

**Objetivos**:
1. Sistema i18n completo con base de datos
2. Gestión de idiomas desde backend
3. Traducción de todo el contenido

**Tareas principales**:
- [ ] Migrar traducciones a base de datos
- [ ] Implementar función `t()` con parámetros
- [ ] Implementar sistema de pluralización
- [ ] Implementar detección automática de idioma
- [ ] Crear backend para gestión de idiomas
- [ ] Crear backend para gestión de traducciones
- [ ] Implementar selector de idioma en frontend
- [ ] Implementar hreflang tags
- [ ] Implementar soporte RTL (árabe, hebreo)
- [ ] Implementar cache de traducciones
- [ ] Implementar formato de fechas por idioma
- [ ] Implementar formato de números/moneda por idioma

**Duración estimada**: 2-3 semanas

Ver `docs/TODO_I18N.md` para lista completa.

---

### 🔜 STEP 4: SEO Completo

**Estado**: 🔜 **NO INICIADO**

**Objetivos**:
1. Sistema SEO profesional
2. Generación de sitemaps
3. Meta tags automáticos

**Tareas principales**:
- [ ] Completar clase SEO.php
- [ ] Implementar generador de slugs automático
- [ ] Implementar unicidad de slugs por idioma
- [ ] Implementar generación de meta tags automáticos
- [ ] Implementar OpenGraph tags
- [ ] Implementar Twitter Cards
- [ ] Implementar Structured Data (Schema.org)
- [ ] Implementar generador de sitemap.xml dinámico
- [ ] Implementar sitemap index para sitios grandes
- [ ] Implementar robots.txt dinámico
- [ ] Implementar canonical URLs
- [ ] Implementar breadcrumbs con schema
- [ ] Implementar sistema de redirects 301/302
- [ ] Integrar Google Analytics
- [ ] Integrar Google Tag Manager

**Duración estimada**: 2-3 semanas

Ver `docs/TODO_SEO.md` para lista completa.

---

### 🔜 STEP 5: Importación de Templates Externos

**Estado**: 🔜 **NO INICIADO**

**Objetivos**:
1. Permitir importar HTML estático
2. Convertir a formato del CMS automáticamente
3. Gestión de temas desde backend

**Tareas principales**:
- [ ] Crear TemplateImporter.php
- [ ] Implementar análisis de HTML externo
- [ ] Implementar conversión a placeholders
- [ ] Implementar extracción de assets
- [ ] Implementar generación de theme.json
- [ ] Crear backend de gestión de temas
- [ ] Implementar editor de templates
- [ ] Implementar sistema de widgets
- [ ] Implementar áreas de widgets
- [ ] Implementar custom CSS/JS por tema
- [ ] Implementar opciones de tema configurables
- [ ] Implementar child themes

**Duración estimada**: 3-4 semanas

Ver `docs/TODO_TEMPLATES.md` para lista completa.

---

### 🔜 STEP 6: Integración con IA (OPCIONAL)

**Estado**: 🔜 **NO INICIADO**

**Objetivos**:
1. Integrar OpenAI API
2. Generación de contenido con IA
3. Optimización SEO con IA

**Tareas principales**:
- [ ] Crear OpenAIClient.php
- [ ] Implementar generación de descripciones
- [ ] Implementar generación de meta tags SEO
- [ ] Implementar generación de slugs
- [ ] Implementar traducción con IA
- [ ] Implementar mejora de textos
- [ ] Implementar sugerencia de keywords
- [ ] Implementar moderación de contenido
- [ ] Crear interface en backend
- [ ] Crear JavaScript para AJAX
- [ ] Implementar sistema de cache
- [ ] Implementar rate limiting
- [ ] Implementar monitoreo de uso y costos
- [ ] Implementar soporte multi-provider

**Duración estimada**: 2-3 semanas

Ver `docs/TODO_AI.md` para lista completa.

---

## INSTALACIÓN Y CONFIGURACIÓN

### Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior / MariaDB 10.2+
- Apache 2.4+ con mod_rewrite
- Extensiones PHP: PDO, pdo_mysql, mbstring, json

### Instalación Paso a Paso

1. **Clonar/Descargar el proyecto**
   ```bash
   git clone https://github.com/tuusuario/haahoowaa-cms.git
   cd haahoowaa-cms
   ```

2. **Configurar base de datos**
   ```bash
   mysql -u root -p < docs/database.sql
   ```

3. **Configurar archivo de configuración**
   ```bash
   cp .env.example .env
   nano .env
   ```

   Editar valores:
   ```
   DB_HOST=localhost
   DB_DATABASE=haahoowaa_cms
   DB_USERNAME=root
   DB_PASSWORD=tu_password
   ```

4. **Configurar config/database.php**
   ```php
   'host' => 'localhost',
   'database' => 'haahoowaa_cms',
   'username' => 'root',
   'password' => 'tu_password',
   ```

5. **Configurar config/config.php**
   ```php
   'base_url' => 'http://localhost/haahoowaa/public',
   'debug' => true, // false en producción
   ```

6. **Configurar Apache VirtualHost** (Recomendado)
   ```apache
   <VirtualHost *:80>
       ServerName haahoowaa.local
       DocumentRoot "/ruta/a/haahoowaa/public"

       <Directory "/ruta/a/haahoowaa/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

7. **Establecer permisos**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 storage/cache/
   chmod -R 755 storage/logs/
   chmod -R 755 storage/uploads/
   ```

8. **Acceder al sitio**
   ```
   http://haahoowaa.local
   o
   http://localhost/haahoowaa/public
   ```

---

## TESTING

### Verificaciones Iniciales

1. **Verificar que el sitio carga**:
   - Acceder a `http://haahoowaa.local`
   - Debe mostrar la home page

2. **Verificar URLs limpias**:
   - `http://haahoowaa.local/en/pages` → debe cargar
   - `http://haahoowaa.local/es/pages` → debe cargar en español

3. **Verificar templates**:
   - Ver fuente HTML
   - Verificar que placeholders están reemplazados

4. **Verificar errores**:
   - Revisar `/storage/logs/` para errores

---

## PRÓXIMOS PASOS INMEDIATOS

### Para continuar con STEP 2:

1. **Completar ProductsController y ProductsModel**
   - Implementar todos los métodos
   - Conectar con base de datos

2. **Completar ShopsController y ShopsModel**
   - Implementar todos los métodos
   - Integrar geolocalización

3. **Crear CSS básico**
   - `/public/assets/css/style.css`
   - `/public/assets/css/responsive.css`

4. **Crear JavaScript básico**
   - `/public/assets/js/main.js`
   - Selector de idioma
   - Mobile menu

5. **Poblar base de datos con datos de prueba**
   - Crear script `docs/sample_data.sql`
   - Insertar páginas, productos, tiendas

---

## CONTRIBUCIÓN

### Guía de Estilo de Código

- **PHP**: PSR-12
- **HTML**: Indentación 4 espacios
- **CSS**: BEM methodology
- **JavaScript**: ES6+

### Convenciones de Commits

```
feat: Nueva funcionalidad
fix: Corrección de bug
docs: Cambios en documentación
style: Formato, punto y coma faltante, etc.
refactor: Refactorización de código
test: Añadir tests
chore: Tareas de mantenimiento
```

---

## LICENCIA

MIT License - Ver archivo LICENSE

---

## CONTACTO

Para preguntas, issues o contribuciones:
- GitHub Issues: https://github.com/tuusuario/haahoowaa-cms/issues
- Email: support@haahoowaa.com

---

**Última actualización**: 2025-11-24
**Versión**: 1.0.0
**Estado**: STEP 1 Completado - Listo para STEP 2

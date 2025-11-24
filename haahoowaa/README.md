# 🚀 HAAHOOWAA CMS

Un CMS profesional, modular y multilingüe construido con **PHP puro**, sin frameworks pesados.

## Características Principales

- ✅ **Modular**: Arquitectura basada en módulos extensibles
- ✅ **Multilingüe**: Soporte completo para múltiples idiomas (i18n)
- ✅ **SEO-Friendly**: URLs limpias, meta tags, sitemap, structured data
- ✅ **Sistema de Templates**: Motor de templates potente con placeholders
- ✅ **Seguro**: Prepared statements, XSS protection, CSRF tokens
- ✅ **Extensible**: Fácil de extender con nuevos módulos
- 🔄 **Integración IA**: Soporte opcional para OpenAI/ChatGPT

## Stack Tecnológico

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Servidor Web**: Apache 2.4+ (con mod_rewrite)

## Instalación Rápida

### 1. Requisitos Previos

```bash
# Verificar versión de PHP
php -v   # Debe ser 7.4 o superior

# Verificar extensiones necesarias
php -m | grep -E 'pdo|pdo_mysql|mbstring|json'
```

### 2. Clonar Repositorio

```bash
git clone https://github.com/tuusuario/haahoowaa-cms.git
cd haahoowaa-cms
```

### 3. Configurar Base de Datos

```bash
# Crear base de datos e importar schema
mysql -u root -p < docs/database.sql
```

### 4. Configurar Variables de Entorno

```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Editar con tus credenciales
nano .env
```

```env
DB_HOST=localhost
DB_DATABASE=haahoowaa_cms
DB_USERNAME=root
DB_PASSWORD=tu_password

APP_DEBUG=true
APP_URL=http://localhost
```

### 5. Configurar Apache

```apache
<VirtualHost *:80>
    ServerName haahoowaa.local
    DocumentRoot "/ruta/completa/a/haahoowaa/public"

    <Directory "/ruta/completa/a/haahoowaa/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Añadir a `/etc/hosts`:
```
127.0.0.1 haahoowaa.local
```

### 6. Establecer Permisos

```bash
chmod -R 755 storage/
```

### 7. Acceder al Sitio

```
http://haahoowaa.local
```

## Estructura del Proyecto

```
haahoowaa/
├── public/              ← ÚNICO directorio público
│   ├── index.php       ← Punto de entrada
│   ├── .htaccess       ← Configuración Apache
│   └── assets/         ← CSS, JS, imágenes
│
├── core/                ← Núcleo del sistema
│   ├── Bootstrap.php   ← Inicialización
│   ├── Router.php      ← Enrutador
│   ├── Controller.php  ← Controlador base
│   ├── Model.php       ← Modelo base
│   └── View.php        ← Motor de templates
│
├── modules/             ← Módulos funcionales
│   ├── pages/          ← Páginas
│   ├── products/       ← Productos
│   └── shops/          ← Tiendas
│
├── templates/           ← Temas visuales
│   └── default/        ← Tema por defecto
│
├── i18n/                ← Sistema multilingüe
├── seo/                 ← Sistema SEO
├── ai/                  ← Integración IA (opcional)
├── config/              ← Configuración
├── storage/             ← Almacenamiento
└── docs/                ← Documentación
```

## Configuración Básica

### config/config.php

```php
return [
    'site_name' => 'Mi Sitio Web',
    'base_url' => 'http://haahoowaa.local',
    'debug' => true,  // false en producción
    'default_lang' => 'en',
    'theme' => 'default',
];
```

### config/database.php

```php
return [
    'host' => 'localhost',
    'database' => 'haahoowaa_cms',
    'username' => 'root',
    'password' => 'tu_password',
    'charset' => 'utf8mb4',
];
```

## Uso Básico

### Crear una Nueva Página

```php
// modules/pages/PagesController.php
public function about() {
    $this->data['title'] = 'About Us';
    $this->data['content'] = 'This is our about page.';

    // SEO
    $seo = new SEO();
    $seo->setMetaTitle('About Us - My Site');
    $seo->setMetaDescription('Learn more about us');

    $this->data = array_merge($this->data, $seo->getDataForTemplate());

    $this->render('pages/single', $this->data);
}
```

### Crear un Template

```html
<!-- templates/default/pages/about.html -->
<section class="about-section">
    <h1>{{title}}</h1>
    <div class="content">
        {{content}}
    </div>
</section>
```

### Sistema de Placeholders

```html
{{variable}}                     → Variable simple
{{loop:items}}...{{endloop}}     → Bucle
{{include:header}}               → Include parcial
{{t:translation_key}}            → Traducción
{{if:condition}}...{{endif}}     → Condicional
{{seo:meta_title}}               → SEO meta
{{asset:css/style.css}}          → Assets
```

## URLs

### Formato

```
/{lang}/{module}/{action}/{params}
```

### Ejemplos

```
/en/pages                  → PagesController::index()
/es/products               → ProductsController::index()
/fr/products/red-shoes     → ProductsController::view('red-shoes')
/ar/shops/shop-1           → ShopsController::view('shop-1')
```

## Roadmap de Desarrollo

- ✅ **STEP 1**: Core + Template Engine (Completado)
- 🔄 **STEP 2**: Router + Sistema de Módulos (En desarrollo)
- 🔜 **STEP 3**: Sistema Multilingüe Completo
- 🔜 **STEP 4**: SEO Completo
- 🔜 **STEP 5**: Importación de Templates Externos
- 🔜 **STEP 6**: Integración con IA (Opcional)

Ver `docs/ROADMAP.md` para detalles completos.

## Documentación

- **ROADMAP.md** - Plan de desarrollo completo
- **RULES_CORE.md** - Reglas del núcleo del sistema
- **RULES_TEMPLATES.md** - Reglas del sistema de templates
- **RULES_I18N.md** - Reglas del sistema multilingüe
- **RULES_SEO.md** - Reglas del sistema SEO
- **RULES_AI.md** - Reglas de integración con IA
- **TODO_*.md** - Listas de tareas por módulo
- **database.sql** - Schema completo de la base de datos

## Testing

```bash
# Verificar que el sitio carga
curl http://haahoowaa.local

# Verificar URLs limpias
curl http://haahoowaa.local/en/pages
curl http://haahoowaa.local/es/pages

# Ver logs de errores
tail -f storage/logs/error_$(date +%Y-%m-%d).log
```

## Contribuir

1. Fork el repositorio
2. Crear branch: `git checkout -b feature/nueva-funcionalidad`
3. Commit cambios: `git commit -m 'feat: añadir nueva funcionalidad'`
4. Push: `git push origin feature/nueva-funcionalidad`
5. Crear Pull Request

### Convenciones de Commits

- `feat`: Nueva funcionalidad
- `fix`: Corrección de bug
- `docs`: Cambios en documentación
- `style`: Formato de código
- `refactor`: Refactorización
- `test`: Añadir tests
- `chore`: Tareas de mantenimiento

## Problemas Comunes

### "Page not found" en todas las URLs

**Solución**: Verificar que mod_rewrite esté habilitado
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Los templates no se cargan

**Solución**: Verificar rutas en `config/config.php`
```php
'base_url' => 'http://haahoowaa.local', // Sin trailing slash
```

### Errores de base de datos

**Solución**: Verificar credenciales en `config/database.php`

### Permisos denegados en storage/

**Solución**: Establecer permisos correctos
```bash
chmod -R 755 storage/
```

## Seguridad

- ✅ Prepared statements en todas las queries SQL
- ✅ Protección XSS en templates
- ✅ CSRF tokens en formularios
- ✅ Validación de inputs
- ✅ Sanitización de outputs
- ✅ Directorio `/public/` único punto de acceso

## Performance

- ✅ Cache de templates compilados
- ✅ Cache de traducciones
- ✅ Lazy loading de módulos
- ✅ GZIP compression
- ✅ Optimización de queries SQL

## Licencia

MIT License

## Soporte

- **Issues**: https://github.com/tuusuario/haahoowaa-cms/issues
- **Email**: support@haahoowaa.com
- **Documentación**: Ver `/docs/`

---

**Versión**: 1.0.0
**Estado**: STEP 1 Completado
**Última actualización**: 2025-11-24

Desarrollado con ❤️ por el equipo Haahoowaa

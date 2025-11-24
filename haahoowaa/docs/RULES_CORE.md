# RULES_CORE.md

## Reglas fundamentales del Core de Haahoowaa CMS

### 1. ARQUITECTURA GENERAL

#### 1.1 Principio de Separación
- **Core** (`/core/`): No debe contener lógica de negocio específica
- **Modules** (`/modules/`): Contienen toda la lógica de negocio
- **Templates** (`/templates/`): Solo presentación, sin lógica PHP
- **Public** (`/public/`): Único directorio accesible públicamente

#### 1.2 Flujo de Ejecución
```
1. public/index.php → punto de entrada único
2. core/Bootstrap.php → inicializa el sistema
3. core/Router.php → analiza URL y determina módulo/acción
4. modules/{module}/{Module}Controller.php → ejecuta lógica
5. core/View.php → renderiza template con datos
```

### 2. BOOTSTRAP.PHP

#### Responsabilidades:
- Definir constantes de rutas absolutas
- Cargar configuración desde `/config/`
- Inicializar conexión a base de datos
- Establecer manejo de errores y excepciones
- Iniciar sesión si es necesario
- Cargar autoloader de clases
- Inicializar Router

#### Constantes obligatorias:
```php
ROOT_PATH      // /home/user/haahoowaa/
CORE_PATH      // ROOT_PATH . 'core/'
MODULES_PATH   // ROOT_PATH . 'modules/'
TEMPLATES_PATH // ROOT_PATH . 'templates/'
CONFIG_PATH    // ROOT_PATH . 'config/'
I18N_PATH      // ROOT_PATH . 'i18n/'
SEO_PATH       // ROOT_PATH . 'seo/'
AI_PATH        // ROOT_PATH . 'ai/'
STORAGE_PATH   // ROOT_PATH . 'storage/'
PUBLIC_PATH    // ROOT_PATH . 'public/'
```

### 3. ROUTER.PHP

#### Responsabilidades:
- Parsear URL limpia: `/es/productos/zapatos-rojos`
- Detectar idioma (primer segmento): `es`, `fr`, `ar`, `en`
- Identificar módulo (segundo segmento): `productos`
- Identificar acción/slug (resto): `zapatos-rojos`
- Cargar configuración de rutas desde `/config/routes.php`
- Instanciar el controlador correcto
- Ejecutar el método del controlador

#### Formato de URL:
```
/{lang}/{module}/{action}/{params...}
```

#### Rutas especiales:
- `/` → home (idioma por defecto)
- `/{lang}` → home en idioma específico
- `/{lang}/{module}` → list del módulo
- `/{lang}/{module}/{slug}` → detalle del módulo

### 4. CONTROLLER.PHP (Base)

#### Clase base abstracta:
```php
abstract class Controller {
    protected $view;
    protected $model;
    protected $lang;
    protected $data = [];

    abstract public function index();
}
```

#### Responsabilidades:
- Recibir parámetros del Router
- Validar entrada de usuario
- Llamar al Model para datos
- Preparar datos para View
- Llamar a View::render()

#### Reglas:
- NO debe contener HTML
- NO debe hacer echo/print directamente
- Debe usar $this->view->render()
- Debe validar todos los inputs
- Debe manejar errores con try/catch

### 5. MODEL.PHP (Base)

#### Clase base abstracta:
```php
abstract class Model {
    protected $db;
    protected $table;

    public function find($id);
    public function findAll();
    public function save($data);
    public function delete($id);
}
```

#### Responsabilidades:
- Conectar con base de datos
- Ejecutar consultas SQL
- Retornar datos como arrays/objetos
- NO renderizar HTML
- Manejar relaciones i18n

#### Reglas:
- Usar prepared statements SIEMPRE
- Sanitizar inputs
- Retornar false/null en caso de error
- Logging de errores SQL

### 6. VIEW.PHP (Template Engine)

#### Responsabilidades:
- Cargar template desde `/templates/{theme}/`
- Reemplazar placeholders:
  - `{{variable}}` → valor simple
  - `{{loop:items}}...{{endloop}}` → bucles
  - `{{include:header}}` → incluir parciales
  - `{{t:key}}` → traducción
  - `{{if:condition}}...{{endif}}` → condicionales
- Renderizar HTML final
- Cachear templates compilados

#### Placeholders soportados:
```
{{title}}                      → Variable simple
{{loop:products}}...{{endloop}} → Loop sobre array
{{include:header}}              → Include de parcial
{{t:welcome_message}}           → Traducción
{{if:user_logged}}...{{endif}}  → Condicional
{{seo:meta_title}}              → SEO meta
```

#### Reglas:
- NO ejecutar PHP dentro de templates
- Templates son archivos .html puros
- Sistema de herencia con layout.html
- Cache automático en `/storage/cache/`

### 7. AUTOLOADER

#### Implementación:
```php
spl_autoload_register(function($class) {
    // 1. Buscar en /core/
    // 2. Buscar en /modules/{module}/
    // 3. Buscar en /i18n/, /seo/, /ai/
});
```

### 8. SEGURIDAD

#### Reglas críticas:
- `.htaccess` en `/public/` redirecciona todo a `index.php`
- Directorios fuera de `/public/` NO son accesibles vía web
- Validar y sanitizar TODOS los inputs
- Usar prepared statements en SQL
- Proteger contra XSS: `htmlspecialchars()` en outputs
- Proteger contra CSRF: tokens en formularios
- Sanitizar file uploads
- Rate limiting en formularios

### 9. ERROR HANDLING

#### Niveles:
- **Development**: Mostrar errores completos
- **Production**: Logging + página de error genérica

#### Log location:
- `/storage/logs/error_YYYY-MM-DD.log`

### 10. PERFORMANCE

#### Optimizaciones:
- Cache de templates compilados
- Cache de traducciones
- Cache de configuración
- Lazy loading de módulos
- Database query optimization
- CDN para assets

### 11. EXTENSIBILIDAD

#### Cómo añadir un módulo:
1. Crear `/modules/{newmodule}/`
2. Crear `{NewModule}Controller.php`
3. Crear `{NewModule}Model.php`
4. Crear tablas SQL necesarias
5. Añadir rutas en `/config/routes.php`
6. Crear templates en `/templates/default/{newmodule}/`

### 12. TESTING

#### Requerimientos:
- Unit tests para cada clase del Core
- Integration tests para flujo completo
- Security tests para inputs maliciosos

---

**Versión**: 1.0
**Fecha**: 2025-11-24
**Mantenedor**: Haahoowaa Team

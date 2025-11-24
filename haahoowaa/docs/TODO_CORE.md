# TODO_CORE.md

## STEP 1: Core Básico + Template Engine ✓

### 1.1 Bootstrap.php
- [x] Definir constantes de rutas absolutas
- [x] Cargar archivo de configuración
- [x] Implementar autoloader con spl_autoload_register
- [x] Inicializar manejo de errores
- [x] Cargar Router y procesar request

### 1.2 Router.php
- [x] Parsear URL limpia
- [x] Detectar idioma del primer segmento
- [x] Identificar módulo del segundo segmento
- [x] Identificar acción/slug del resto
- [ ] Cargar configuración de rutas desde /config/routes.php
- [ ] Implementar sistema de rutas personalizadas
- [ ] Implementar 404 handler
- [ ] Instanciar controlador correcto
- [ ] Ejecutar método del controlador
- [ ] Manejar excepciones de routing

### 1.3 Controller.php (Base)
- [x] Crear clase abstracta base
- [x] Definir propiedades protegidas: $view, $model, $lang, $data
- [x] Método abstracto index()
- [ ] Implementar método render()
- [ ] Implementar método redirect()
- [ ] Implementar método json() para APIs
- [ ] Implementar validación de inputs
- [ ] Manejo de errores con try/catch

### 1.4 Model.php (Base)
- [x] Crear clase abstracta base
- [x] Inyección de conexión DB
- [x] Definir métodos CRUD básicos: find(), findAll(), save(), delete()
- [ ] Implementar prepared statements
- [ ] Implementar paginación
- [ ] Implementar búsqueda
- [ ] Implementar ordenamiento
- [ ] Manejo de errores SQL
- [ ] Logging de queries en modo debug

### 1.5 View.php (Template Engine)
- [x] Cargar template desde /templates/{theme}/
- [x] Implementar reemplazo de {{variable}}
- [ ] Implementar {{loop:array}}...{{endloop}}
- [ ] Implementar {{include:partial}}
- [ ] Implementar {{if:condition}}...{{else}}...{{endif}}
- [ ] Implementar {{t:translation_key}}
- [ ] Implementar {{seo:meta}}
- [ ] Implementar {{asset:path}}
- [ ] Sistema de herencia con layout.html
- [ ] Cache de templates compilados en /storage/cache/
- [ ] Invalidación de cache automática

### 1.6 Database.php
- [ ] Crear clase para conexión PDO
- [ ] Implementar singleton pattern
- [ ] Implementar método query()
- [ ] Implementar método execute()
- [ ] Implementar método transaction()
- [ ] Manejo de errores de conexión
- [ ] Logging de queries

---

## STEP 2: Router + Sistema de Módulos

### 2.1 Módulo Pages
- [ ] Crear PagesController.php
  - [ ] Método index() para lista de páginas
  - [ ] Método view($slug) para página individual
  - [ ] Método create() (backend)
  - [ ] Método edit($id) (backend)
  - [ ] Método delete($id) (backend)

- [ ] Crear PagesModel.php
  - [ ] Método getAll()
  - [ ] Método getBySlug($slug, $lang)
  - [ ] Método getById($id)
  - [ ] Método create($data)
  - [ ] Método update($id, $data)
  - [ ] Método delete($id)

- [ ] Crear templates
  - [ ] templates/default/pages/home.html
  - [ ] templates/default/pages/single.html

### 2.2 Módulo Products
- [ ] Crear ProductsController.php
  - [ ] Método index() para lista de productos
  - [ ] Método view($slug) para producto individual
  - [ ] Método search() para búsqueda
  - [ ] Método category($slug) para categoría

- [ ] Crear ProductsModel.php
  - [ ] Método getAll($filters)
  - [ ] Método getBySlug($slug, $lang)
  - [ ] Método getByCategory($categoryId)
  - [ ] Método search($query)
  - [ ] CRUD completo

- [ ] Crear templates
  - [ ] templates/default/products/list.html
  - [ ] templates/default/products/detail.html

### 2.3 Módulo Shops
- [ ] Crear ShopsController.php
  - [ ] Método index() para lista de tiendas
  - [ ] Método view($slug) para tienda individual
  - [ ] Método nearby($lat, $lng) para tiendas cercanas

- [ ] Crear ShopsModel.php
  - [ ] Método getAll()
  - [ ] Método getBySlug($slug, $lang)
  - [ ] Método getNearby($lat, $lng, $radius)
  - [ ] CRUD completo

- [ ] Crear templates
  - [ ] templates/default/shops/list.html
  - [ ] templates/default/shops/detail.html

### 2.4 Configuración de Rutas
- [ ] Crear /config/routes.php
- [ ] Definir rutas por defecto
- [ ] Definir rutas personalizadas
- [ ] Implementar route aliases
- [ ] Documentar formato de rutas

---

## STEP 3: Multilingüe Completo (Ver TODO_I18N.md)

---

## STEP 4: SEO Completo (Ver TODO_SEO.md)

---

## STEP 5: Importación de Templates (Ver TODO_TEMPLATES.md)

---

## STEP 6: Integración IA (Ver TODO_AI.md)

---

## CORE IMPROVEMENTS (Futuro)

### Performance
- [ ] Implementar cache de configuración
- [ ] Implementar cache de rutas
- [ ] Lazy loading de módulos
- [ ] Optimización de queries N+1
- [ ] CDN integration

### Security
- [ ] Implementar CSRF protection
- [ ] Implementar XSS protection en templates
- [ ] Implementar SQL injection protection
- [ ] Rate limiting para APIs
- [ ] File upload validation
- [ ] Input sanitization global
- [ ] Security headers (CSP, X-Frame-Options, etc.)

### Testing
- [ ] Unit tests para Bootstrap
- [ ] Unit tests para Router
- [ ] Unit tests para View engine
- [ ] Integration tests flujo completo
- [ ] Security tests
- [ ] Performance tests

### Developer Experience
- [ ] CLI para generar módulos
- [ ] CLI para generar migraciones
- [ ] Hot reload en desarrollo
- [ ] Debug toolbar
- [ ] Logging mejorado
- [ ] Documentación de API

### Features Avanzadas
- [ ] Sistema de plugins
- [ ] Sistema de hooks/filters
- [ ] Event dispatcher
- [ ] Queue system
- [ ] Cron jobs
- [ ] WebSockets support
- [ ] GraphQL API
- [ ] REST API completo

---

**Última actualización**: 2025-11-24
**Responsable**: Haahoowaa Dev Team

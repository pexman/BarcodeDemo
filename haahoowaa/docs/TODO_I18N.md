# TODO_I18N.md

## STEP 3: Sistema Multilingüe Completo

### 3.1 Base de Datos
- [ ] Crear tabla `languages`
  - [ ] Campos: id, code, name, native_name, is_default, is_active, direction, flag_icon, sort_order
  - [ ] Insertar idiomas por defecto: es, fr, en, ar

- [ ] Crear tabla `translations`
  - [ ] Campos: id, lang_code, key_name, value, category
  - [ ] Índice único: (lang_code, key_name)
  - [ ] Foreign key a languages

- [ ] Crear tablas i18n por módulo
  - [ ] pages_i18n (page_id, lang_code, title, content, slug, meta_title, meta_description)
  - [ ] products_i18n (product_id, lang_code, name, description, slug, meta_title, meta_description)
  - [ ] shops_i18n (shop_id, lang_code, name, description, slug, meta_title, meta_description)

- [ ] Insertar traducciones base del sistema
  - [ ] Frontend: welcome_message, menu items, buttons
  - [ ] Backend: admin interface
  - [ ] Validations: error messages
  - [ ] Emails: templates

### 3.2 Archivos de Configuración
- [ ] Crear /i18n/languages.php
  - [ ] Array de idiomas disponibles
  - [ ] Configuración por idioma (name, flag, direction)

- [ ] Crear /i18n/translations.php (fallback si DB no disponible)
  - [ ] Traducciones básicas del sistema
  - [ ] Estructura: $translations['es']['key'] = 'valor'

### 3.3 Clase I18n
- [ ] Crear /i18n/I18n.php
  - [ ] Método setLanguage($langCode)
  - [ ] Método getLanguage()
  - [ ] Método getAvailableLanguages()
  - [ ] Método getDefaultLanguage()
  - [ ] Método isValidLanguage($langCode)
  - [ ] Método getDirection($langCode) // ltr or rtl

### 3.4 Función de Traducción t()
- [ ] Implementar función global t($key, $params = [])
  - [ ] Buscar en cache primero
  - [ ] Si no existe, buscar en DB
  - [ ] Si no existe, buscar en idioma por defecto
  - [ ] Si no existe, retornar [$key]
  - [ ] Reemplazar parámetros: {username} → valor
  - [ ] Logging de keys faltantes

- [ ] Implementar t_plural($key, $count)
  - [ ] Soporte de plurales: 0 items | 1 item | n items

### 3.5 Integración con Router
- [ ] Detectar idioma del primer segmento de URL
  - [ ] /es/productos → lang = 'es'
  - [ ] /fr/produits → lang = 'fr'
  - [ ] Si no hay idioma, usar detección automática

- [ ] Implementar detección automática
  - [ ] 1. Sesión (si usuario ya eligió)
  - [ ] 2. Cookie 'lang'
  - [ ] 3. Accept-Language header
  - [ ] 4. Idioma por defecto

- [ ] Redirigir URLs sin idioma
  - [ ] /productos → /{default_lang}/productos

### 3.6 Integración con Models
- [ ] Modificar modelos para cargar contenido i18n
  - [ ] Método getBySlug($slug, $lang)
  - [ ] JOIN automático con tabla _i18n
  - [ ] Fallback a idioma por defecto si traducción no existe

### 3.7 Integración con View
- [ ] Implementar placeholder {{t:key}}
  - [ ] Parsear en View.php
  - [ ] Reemplazar con traducción del idioma actual

- [ ] Implementar placeholder {{t:key:param1=value}}
  - [ ] Soporte de parámetros en traducciones

- [ ] Variables globales disponibles
  - [ ] {{lang}} → código de idioma actual
  - [ ] {{lang_name}} → nombre del idioma
  - [ ] {{direction}} → ltr o rtl

### 3.8 Selector de Idioma
- [ ] Crear componente de selector de idioma
  - [ ] HTML con loop de idiomas disponibles
  - [ ] Flags de cada idioma
  - [ ] URL actual traducida a cada idioma

- [ ] Crear método en Controller base: getLanguageSelectorData()
  - [ ] Retornar array de idiomas con URLs traducidas

- [ ] CSS para selector
  - [ ] Dropdown
  - [ ] Flags
  - [ ] Responsive

### 3.9 Hreflang Tags
- [ ] Generar hreflang tags automáticamente
  - [ ] En layout.html
  - [ ] Loop sobre idiomas disponibles
  - [ ] Generar URL traducida para cada idioma
  - [ ] Incluir x-default

- [ ] Método en SEO.php: getHreflangTags()

### 3.10 RTL Support
- [ ] CSS para RTL
  - [ ] Crear /public/assets/css/rtl.css
  - [ ] Invertir float, margin, padding
  - [ ] Text-align: right

- [ ] Detección automática de RTL
  - [ ] En View.php, añadir clase 'rtl' al body
  - [ ] Cargar rtl.css si es necesario

- [ ] Test con idioma árabe (ar)

### 3.11 Backend Multilingüe
- [ ] Interface para gestionar idiomas
  - [ ] Lista de idiomas
  - [ ] Activar/desactivar idiomas
  - [ ] Establecer idioma por defecto
  - [ ] Añadir nuevo idioma

- [ ] Interface para gestionar traducciones
  - [ ] Lista de claves de traducción
  - [ ] Editar traducción por idioma
  - [ ] Buscar traducciones faltantes
  - [ ] Importar/exportar traducciones (CSV/JSON)

- [ ] Interface para contenido multilingüe
  - [ ] Tabs por idioma
  - [ ] Editar contenido en múltiples idiomas
  - [ ] Ver qué traducciones faltan
  - [ ] Copiar contenido de un idioma a otro

### 3.12 Cache de Traducciones
- [ ] Implementar cache en /storage/cache/i18n/
  - [ ] Un archivo por idioma: es.cache, fr.cache
  - [ ] Serializar array de traducciones
  - [ ] TTL: 1 hora o hasta actualizar DB

- [ ] Invalidación de cache
  - [ ] Al actualizar traducción en backend
  - [ ] Al añadir nuevo idioma
  - [ ] Botón manual "Clear cache"

### 3.13 Formato de Fechas y Números
- [ ] Crear clase DateFormatter
  - [ ] Método format($date, $format, $langCode)
  - [ ] Formatos por idioma: d/m/Y vs m/d/Y

- [ ] Crear clase NumberFormatter
  - [ ] Método formatPrice($price, $currency, $langCode)
  - [ ] Separadores decimales y miles según idioma

- [ ] Integración con templates
  - [ ] {{date:created_at:format}}
  - [ ] {{price:amount:currency}}

### 3.14 Migraciones de Contenido
- [ ] Script para traducir contenido existente
  - [ ] Detectar contenido sin traducciones
  - [ ] Copiar contenido a otros idiomas (manual o con IA)
  - [ ] Reportar progreso

### 3.15 Testing
- [ ] Tests de detección de idioma
- [ ] Tests de función t()
- [ ] Tests de fallback a idioma por defecto
- [ ] Tests de RTL
- [ ] Tests de hreflang tags
- [ ] Tests de slugs únicos por idioma
- [ ] Tests de cache

### 3.16 Documentación
- [ ] Guía para añadir nuevo idioma
- [ ] Guía para crear traducciones
- [ ] Guía para contenido multilingüe
- [ ] Ejemplos de uso de t()
- [ ] Best practices

---

**Estado**: Pendiente STEP 2
**Prioridad**: Alta
**Última actualización**: 2025-11-24

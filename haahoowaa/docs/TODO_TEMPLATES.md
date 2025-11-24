# TODO_TEMPLATES.md

## STEP 5: Importación y Gestión de Templates

### 5.1 Template Importer
- [ ] Crear /core/TemplateImporter.php
  - [ ] Método importHTML($htmlFile)
  - [ ] Método analyze($html) // Analizar estructura
  - [ ] Método extract($html) // Extraer componentes
  - [ ] Método convert($html) // Convertir a formato CMS
  - [ ] Método save($themeName) // Guardar en /templates/

### 5.2 Análisis de HTML Externo
- [ ] Detectar estructura del HTML
  - [ ] Identificar <header>, <footer>, <main>
  - [ ] Identificar <nav>, <aside>, sidebars
  - [ ] Identificar secciones reutilizables

- [ ] Extraer assets
  - [ ] CSS files (link rel="stylesheet")
  - [ ] JS files (script src)
  - [ ] Imágenes (img src)
  - [ ] Fonts (@font-face, link preload)
  - [ ] Descargar y guardar en /public/assets/

- [ ] Analizar selectores CSS
  - [ ] Detectar clases más usadas
  - [ ] Identificar framework CSS (Bootstrap, Tailwind, etc.)

### 5.3 Conversión a Formato CMS
- [ ] Convertir estructura HTML
  - [ ] <header> → header.html
  - [ ] <footer> → footer.html
  - [ ] <main> → layout.html con {{content}}
  - [ ] Secciones → parciales

- [ ] Convertir links de navegación
  - [ ] <a href="/about">About</a> → <a href="{{base_url}}/{{lang}}/about">{{t:about}}</a>

- [ ] Convertir textos estáticos
  - [ ] Identificar textos candidatos a traducción
  - [ ] Reemplazar por {{t:key}}
  - [ ] Generar archivo de traducciones

- [ ] Convertir assets
  - [ ] src="/images/logo.png" → src="{{asset:images/logo.png}}"
  - [ ] href="/css/style.css" → href="{{asset:css/style.css}}"

- [ ] Convertir contenido dinámico
  - [ ] Detectar listas repetitivas → {{loop:items}}
  - [ ] Detectar condicionales → {{if:condition}}

### 5.4 Generación de theme.json
- [ ] Crear automáticamente
  - [ ] name: del nombre del archivo o input
  - [ ] version: 1.0.0
  - [ ] author: "Imported"
  - [ ] description: "Imported theme"
  - [ ] supports: detectar módulos necesarios
  - [ ] assets: listar CSS y JS encontrados

### 5.5 Interface de Importación (Backend)
- [ ] Página de importación
  - [ ] Upload de archivo .zip o .html
  - [ ] Preview del HTML original
  - [ ] Configuración de importación
    - [ ] Nombre del tema
    - [ ] Autor
    - [ ] Qué componentes importar (header, footer, etc.)

- [ ] Preview del resultado
  - [ ] Mostrar estructura generada
  - [ ] Mostrar archivos que se crearán
  - [ ] Mostrar warnings si hay problemas

- [ ] Confirmación e instalación
  - [ ] Botón "Importar"
  - [ ] Progress bar
  - [ ] Resultado: éxito o errores

### 5.6 Gestión de Temas
- [ ] Backend para gestionar temas
  - [ ] Lista de temas instalados
  - [ ] Preview de cada tema (screenshot)
  - [ ] Activar tema (botón)
  - [ ] Editar tema (editor de archivos)
  - [ ] Eliminar tema
  - [ ] Exportar tema (.zip)

- [ ] Editor de templates
  - [ ] Syntax highlighting para HTML
  - [ ] Autocompletado de placeholders
  - [ ] Preview en tiempo real
  - [ ] Guardar cambios

### 5.7 Sistema de Widgets
- [ ] Crear /core/Widget.php
  - [ ] Clase base para widgets
  - [ ] Método render()
  - [ ] Configuración de widget

- [ ] Widgets por defecto
  - [ ] Latest posts/products
  - [ ] Social media links
  - [ ] Newsletter signup
  - [ ] Search box
  - [ ] Language selector
  - [ ] Breadcrumbs

- [ ] Implementar en templates
  - [ ] {{widget:latest_products:limit=5}}
  - [ ] {{widget:social_share}}

- [ ] Backend para gestionar widgets
  - [ ] Drag & drop en áreas de widgets
  - [ ] Configuración por widget
  - [ ] Activar/desactivar

### 5.8 Áreas de Widgets
- [ ] Definir en theme.json
  ```json
  "widget_areas": {
      "sidebar": "Sidebar derecho",
      "footer_1": "Footer columna 1",
      "footer_2": "Footer columna 2"
  }
  ```

- [ ] Implementar en templates
  - [ ] {{widget_area:sidebar}}

- [ ] Tabla en DB: widget_areas
  - [ ] id, area_name, widget_type, widget_config, sort_order

### 5.9 Custom CSS/JS por Tema
- [ ] Backend para editar CSS personalizado
  - [ ] Editor con syntax highlighting
  - [ ] Guardar en /templates/{theme}/custom.css

- [ ] Backend para editar JS personalizado
  - [ ] Editor con syntax highlighting
  - [ ] Guardar en /templates/{theme}/custom.js

- [ ] Auto-include en layout
  - [ ] Si existe custom.css, cargarlo
  - [ ] Si existe custom.js, cargarlo

### 5.10 Opciones de Tema
- [ ] Definir en theme.json
  ```json
  "options": {
      "primary_color": {"type": "color", "default": "#007bff"},
      "font_family": {"type": "select", "options": ["Arial", "Roboto"], "default": "Arial"},
      "show_breadcrumbs": {"type": "boolean", "default": true}
  }
  ```

- [ ] Backend para editar opciones
  - [ ] Formulario generado automáticamente
  - [ ] Color picker
  - [ ] Select dropdown
  - [ ] Checkbox
  - [ ] Guardar en DB: theme_options

- [ ] Acceso en templates
  - [ ] {{theme:primary_color}}
  - [ ] {{theme:font_family}}
  - [ ] {{if:theme:show_breadcrumbs}}

### 5.11 Responsive Design
- [ ] Verificar responsive al importar
  - [ ] Detectar viewport meta tag
  - [ ] Detectar media queries
  - [ ] Warning si no es responsive

- [ ] Test en múltiples dispositivos
  - [ ] Mobile (< 768px)
  - [ ] Tablet (768-1024px)
  - [ ] Desktop (> 1024px)

### 5.12 Compatibilidad con Frameworks CSS
- [ ] Detectar framework usado
  - [ ] Bootstrap (clases: container, row, col-*)
  - [ ] Tailwind (utility classes)
  - [ ] Foundation
  - [ ] Bulma
  - [ ] Custom

- [ ] Mantener compatibilidad
  - [ ] No reescribir clases CSS
  - [ ] Integrar placeholders sin romper diseño

### 5.13 Template Marketplace (Futuro)
- [ ] Repositorio de temas
  - [ ] Gratuitos
  - [ ] Premium

- [ ] Instalación con un click
  - [ ] Desde backend: "Browse templates"
  - [ ] Preview
  - [ ] Botón "Install"
  - [ ] Descargar e instalar automáticamente

### 5.14 Child Themes
- [ ] Soporte de temas hijo
  - [ ] Heredar de tema padre
  - [ ] Override solo archivos necesarios
  - [ ] theme.json con "parent": "default"

- [ ] Implementación
  - [ ] Buscar archivo primero en child theme
  - [ ] Si no existe, buscar en parent theme

### 5.15 Template Versioning
- [ ] Control de versiones de temas
  - [ ] Guardar versión anterior al actualizar
  - [ ] Rollback si algo falla
  - [ ] Historial de cambios

### 5.16 Template Testing
- [ ] Tests de importación
  - [ ] HTML válido
  - [ ] Assets descargados correctamente
  - [ ] Conversión de placeholders
  - [ ] theme.json válido

- [ ] Tests de rendering
  - [ ] Todos los placeholders reemplazados
  - [ ] No hay errores 404 en assets
  - [ ] Layout correcto

- [ ] Tests de compatibilidad
  - [ ] Funciona en todos los módulos
  - [ ] Responsive

### 5.17 Documentación
- [ ] Guía de creación de temas
  - [ ] Estructura de archivos
  - [ ] Placeholders disponibles
  - [ ] theme.json schema
  - [ ] Best practices

- [ ] Guía de importación
  - [ ] Cómo preparar HTML para importar
  - [ ] Qué puede fallar
  - [ ] Solución de problemas

- [ ] Ejemplos
  - [ ] Tema básico
  - [ ] Tema con widgets
  - [ ] Tema con opciones
  - [ ] Child theme

---

**Estado**: Pendiente STEP 4
**Prioridad**: Media
**Última actualización**: 2025-11-24

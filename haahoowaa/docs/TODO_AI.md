# TODO_AI.md

## STEP 6: Integración con IA (ChatGPT/OpenAI)

### 6.1 Configuración Base
- [ ] Crear /config/ai.php
  - [ ] enabled: true/false
  - [ ] provider: 'openai', 'anthropic', 'local'
  - [ ] api_key: desde .env
  - [ ] model: 'gpt-4-turbo-preview'
  - [ ] max_tokens: 1000
  - [ ] temperature: 0.7
  - [ ] timeout: 30
  - [ ] cache_enabled: true
  - [ ] cache_ttl: 3600

- [ ] Archivo .env
  - [ ] OPENAI_API_KEY=sk-...
  - [ ] AI_ENABLED=true
  - [ ] AI_MODEL=gpt-4-turbo-preview

- [ ] Validación de configuración
  - [ ] Verificar que API key existe
  - [ ] Test de conexión con API
  - [ ] Logging de errores

### 6.2 Cliente OpenAI
- [ ] Crear /ai/OpenAIClient.php
  - [ ] Método connect()
  - [ ] Método complete($prompt, $options)
  - [ ] Método chat($messages, $options)
  - [ ] Método embed($text) // embeddings
  - [ ] Método moderate($text) // moderación de contenido
  - [ ] Manejo de errores
  - [ ] Retry logic con exponential backoff
  - [ ] Rate limiting

- [ ] Tests de integración
  - [ ] Test de conexión
  - [ ] Test de completion
  - [ ] Test de manejo de errores

### 6.3 Clase AI Principal
- [ ] Crear /ai/AI.php
  - [ ] Constructor: cargar config, inicializar cliente
  - [ ] Método isEnabled()
  - [ ] Método generateText($prompt, $options)
  - [ ] Método generateProductDescription($data, $lang)
  - [ ] Método generateMetaTitle($content, $lang, $options)
  - [ ] Método generateMetaDescription($content, $lang, $options)
  - [ ] Método generateSlug($text, $lang)
  - [ ] Método translate($text, $fromLang, $toLang)
  - [ ] Método improveText($text, $options)
  - [ ] Método suggestKeywords($content, $lang, $count)
  - [ ] Método generateArticle($topic, $options)
  - [ ] Método moderateContent($text)
  - [ ] Método categorize($text, $categories)
  - [ ] Método analyzeSentiment($text)

### 6.4 Prompt Templates
- [ ] Crear /ai/PromptTemplates.php
  - [ ] productDescription($data, $lang)
  - [ ] metaTitle($content, $keywords, $maxLength)
  - [ ] metaDescription($content, $keywords, $maxLength)
  - [ ] slugGeneration($text, $lang)
  - [ ] translation($text, $fromLang, $toLang)
  - [ ] contentImprovement($text, $style, $tone)
  - [ ] keywordSuggestion($content, $lang, $count)
  - [ ] articleGeneration($topic, $keywords, $length)
  - [ ] contentModeration($text)

- [ ] Optimización de prompts
  - [ ] Claros y específicos
  - [ ] Incluir ejemplos (few-shot)
  - [ ] Especificar formato de salida
  - [ ] Límites de longitud
  - [ ] Tono y estilo

### 6.5 Cache de IA
- [ ] Crear /ai/AICache.php
  - [ ] Método get($key)
  - [ ] Método set($key, $value, $ttl)
  - [ ] Método delete($key)
  - [ ] Método clear()
  - [ ] Método exists($key)

- [ ] Estructura de cache
  - [ ] Directorio: /storage/cache/ai/
  - [ ] Archivos: {hash}.cache
  - [ ] Metadata: timestamp, prompt, response

- [ ] Invalidación
  - [ ] Por TTL (1 hora por defecto)
  - [ ] Manual desde backend
  - [ ] Automática al cambiar configuración

### 6.6 Backend - Interface de Usuario
- [ ] Botones de IA en formularios
  - [ ] "🤖 Generar descripción"
  - [ ] "🤖 Generar meta title"
  - [ ] "🤖 Generar meta description"
  - [ ] "✨ Mejorar texto"
  - [ ] "🌍 Traducir"

- [ ] Estilos CSS
  - [ ] Botones con icono de IA
  - [ ] Loading spinner
  - [ ] Animaciones

- [ ] Tooltips
  - [ ] Explicar qué hace cada botón
  - [ ] Shortcuts de teclado

### 6.7 JavaScript Frontend
- [ ] Crear /public/assets/js/ai-assistant.js
  - [ ] Event listeners en botones
  - [ ] AJAX requests a API
  - [ ] Manejo de loading states
  - [ ] Inserción de contenido generado
  - [ ] Manejo de errores
  - [ ] Undo/redo
  - [ ] Preview antes de insertar

- [ ] Features avanzados
  - [ ] Auto-save durante generación
  - [ ] Historial de generaciones
  - [ ] Comparar versiones

### 6.8 API Endpoints
- [ ] Crear /modules/api/AIController.php
  - [ ] POST /api/ai/generate
    - [ ] Validar autenticación
    - [ ] Validar input
    - [ ] Rate limiting
    - [ ] Llamar a AI::generateText()
    - [ ] Retornar JSON

  - [ ] POST /api/ai/translate
  - [ ] POST /api/ai/improve
  - [ ] POST /api/ai/moderate
  - [ ] GET /api/ai/status // verificar si está habilitado

- [ ] Seguridad
  - [ ] Autenticación requerida
  - [ ] CSRF token
  - [ ] Rate limiting por usuario
  - [ ] Validación de inputs
  - [ ] Sanitización de outputs

### 6.9 Generación de Contenido por Módulo

#### 6.9.1 Products
- [ ] Generar descripción de producto
  - [ ] Input: nombre, categoría, características, precio
  - [ ] Output: descripción persuasiva 100-150 palabras

- [ ] Generar variaciones de descripción
  - [ ] Formal, casual, técnico
  - [ ] Corta, media, larga

- [ ] Generar especificaciones técnicas
  - [ ] Estructurado en bullets
  - [ ] Destacar features clave

#### 6.9.2 Pages
- [ ] Generar contenido de página
  - [ ] Input: tema, keywords, longitud
  - [ ] Output: artículo completo con secciones

- [ ] Generar secciones específicas
  - [ ] Introducción
  - [ ] Conclusión
  - [ ] Call to action

#### 6.9.3 Shops
- [ ] Generar descripción de tienda
  - [ ] Input: nombre, ubicación, tipo
  - [ ] Output: descripción atractiva

### 6.10 SEO con IA
- [ ] Análisis SEO automático
  - [ ] Keyword density
  - [ ] Readability score
  - [ ] Sugerencias de mejora

- [ ] Optimización de títulos
  - [ ] Generar variaciones
  - [ ] A/B testing de títulos

- [ ] Optimización de meta descriptions
  - [ ] Incluir keywords naturalmente
  - [ ] Call to action

- [ ] Sugerencia de keywords relacionadas
  - [ ] Long-tail keywords
  - [ ] LSI keywords

### 6.11 Traducción con IA
- [ ] Traducir contenido completo
  - [ ] Mantener formato HTML
  - [ ] Preservar placeholders del CMS
  - [ ] Adaptar culturalmente

- [ ] Traducir por bloques
  - [ ] Solo título
  - [ ] Solo descripción
  - [ ] Solo meta tags

- [ ] Verificación de traducciones
  - [ ] Comparar con traducción automática
  - [ ] Sugerir correcciones

### 6.12 Moderación de Contenido
- [ ] Detectar contenido inapropiado
  - [ ] Spam
  - [ ] Lenguaje ofensivo
  - [ ] Contenido sexual
  - [ ] Violencia

- [ ] Clasificación de comentarios
  - [ ] Aprobar automáticamente
  - [ ] Revisar manualmente
  - [ ] Rechazar automáticamente

### 6.13 Categorización Automática
- [ ] Sugerir categoría para producto
  - [ ] Basado en nombre y descripción
  - [ ] Confianza del modelo

- [ ] Sugerir tags
  - [ ] Extraer keywords principales
  - [ ] Relacionar con tags existentes

### 6.14 Análisis de Sentimiento
- [ ] Analizar reviews/comentarios
  - [ ] Positivo, negativo, neutral
  - [ ] Score numérico

- [ ] Dashboard de sentimiento
  - [ ] Gráfico de tendencias
  - [ ] Alertas de sentiment negativo

### 6.15 Límites y Monitoreo

#### 6.15.1 Rate Limiting
- [ ] Límite por usuario
  - [ ] 10 requests por minuto
  - [ ] 100 requests por hora
  - [ ] 500 requests por día

- [ ] Tabla: ai_rate_limits
  - [ ] user_id, request_count, window_start

#### 6.15.2 Monitoreo de Uso
- [ ] Tabla: ai_usage
  - [ ] id, user_id, action, tokens_used, cost, created_at

- [ ] Dashboard de uso
  - [ ] Total de requests
  - [ ] Tokens usados
  - [ ] Costo estimado
  - [ ] Top usuarios

- [ ] Alertas
  - [ ] Límite de costo mensual alcanzado
  - [ ] Uso anormal detectado

### 6.16 Costos y Facturación
- [ ] Calcular costo por request
  - [ ] Precio por token según modelo
  - [ ] Input tokens vs output tokens

- [ ] Reportes de costos
  - [ ] Por usuario
  - [ ] Por módulo
  - [ ] Por acción
  - [ ] Histórico mensual

- [ ] Límites de gasto
  - [ ] Límite mensual global
  - [ ] Límite por usuario
  - [ ] Deshabilitar IA si se excede

### 6.17 Fallback y Error Handling
- [ ] Si API falla
  - [ ] Mostrar mensaje de error amigable
  - [ ] Usar cache si disponible
  - [ ] Logging del error
  - [ ] Notificar a admin

- [ ] Si API está lenta
  - [ ] Timeout después de 30s
  - [ ] Cancelar request
  - [ ] Permitir reintentar

- [ ] Si API key es inválida
  - [ ] Deshabilitar IA temporalmente
  - [ ] Notificar a admin inmediatamente

### 6.18 Alternativas a OpenAI
- [ ] Implementar AIFactory
  - [ ] Crear cliente según provider
  - [ ] Interface común para todos

- [ ] Soporte Anthropic (Claude)
  - [ ] Crear AnthropicClient.php
  - [ ] Adaptar prompts

- [ ] Soporte Local (Ollama)
  - [ ] Crear LocalLLMClient.php
  - [ ] Configurar endpoint local

- [ ] Configuración multi-provider
  - [ ] Fallback a provider alternativo
  - [ ] Load balancing

### 6.19 Testing
- [ ] Unit tests
  - [ ] AI class methods
  - [ ] Prompt generation
  - [ ] Cache functionality

- [ ] Integration tests
  - [ ] API calls con mocks
  - [ ] Rate limiting
  - [ ] Cost calculation

- [ ] E2E tests
  - [ ] Generar descripción desde backend
  - [ ] Traducir contenido
  - [ ] Moderar comentario

### 6.20 Documentación
- [ ] Guía de configuración
  - [ ] Obtener API key
  - [ ] Configurar .env
  - [ ] Verificar funcionamiento

- [ ] Guía de uso
  - [ ] Cómo generar contenido
  - [ ] Mejores prompts
  - [ ] Limitaciones

- [ ] Referencia de API
  - [ ] Endpoints disponibles
  - [ ] Parámetros
  - [ ] Ejemplos

- [ ] Best practices
  - [ ] Cuándo usar IA
  - [ ] Cómo revisar contenido generado
  - [ ] Optimización de costos

---

**Estado**: Pendiente STEP 5
**Prioridad**: Baja (Opcional)
**Última actualización**: 2025-11-24

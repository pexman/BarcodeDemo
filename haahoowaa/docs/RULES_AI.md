# RULES_AI.md

## Reglas de Integración IA (ChatGPT/OpenAI) en Haahoowaa CMS

### 1. ARQUITECTURA IA

#### 1.1 Principios fundamentales
- **Opcional**: El CMS funciona completamente sin IA
- **Modular**: Integración desacoplada del core
- **API-based**: Usa API externa (OpenAI, otros)
- **Configurable**: API key y modelo configurables
- **Fallback**: Si API falla, el sistema sigue funcionando

#### 1.2 Ubicación de archivos
```
/ai/
    AI.php                  ← Clase principal de integración
    OpenAIClient.php        ← Cliente específico para OpenAI
    PromptTemplates.php     ← Templates de prompts
    AICache.php             ← Cache de respuestas IA
```

### 2. CONFIGURACIÓN

#### 2.1 Config file
```php
// /config/ai.php
return [
    'enabled' => true,                      // Activar/desactivar IA
    'provider' => 'openai',                 // openai, anthropic, local...
    'api_key' => getenv('OPENAI_API_KEY'), // Desde .env
    'model' => 'gpt-4-turbo-preview',      // Modelo a usar
    'max_tokens' => 1000,                   // Límite de tokens
    'temperature' => 0.7,                   // Creatividad (0-1)
    'timeout' => 30,                        // Timeout en segundos
    'cache_enabled' => true,                // Cache de respuestas
    'cache_ttl' => 3600,                    // TTL en segundos (1 hora)
];
```

#### 2.2 Variables de entorno (.env)
```
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxx
AI_ENABLED=true
AI_MODEL=gpt-4-turbo-preview
```

### 3. FUNCIONALIDADES IA

#### 3.1 Generar descripción de producto
```php
// Uso desde backend
$ai = new AI();
$description = $ai->generateProductDescription([
    'name' => 'Zapatos Rojos',
    'category' => 'Calzado',
    'price' => '99.99 EUR',
    'features' => ['Cuero genuino', 'Suela de goma', 'Talla 40']
], 'es');

// Output:
// "Descubre nuestros elegantes zapatos rojos fabricados en cuero genuino..."
```

#### 3.2 Generar meta title SEO
```php
$metaTitle = $ai->generateMetaTitle($content, $langCode, [
    'max_length' => 60,
    'include_brand' => true,
    'keywords' => ['zapatos', 'rojos', 'mujer']
]);

// Output: "Zapatos Rojos para Mujer | Calidad Premium - MarcaX"
```

#### 3.3 Generar meta description SEO
```php
$metaDescription = $ai->generateMetaDescription($content, $langCode, [
    'max_length' => 160,
    'keywords' => ['zapatos rojos', 'mujer', 'cuero']
]);

// Output: "Compra zapatos rojos de cuero para mujer. Diseño elegante, máxima comodidad..."
```

#### 3.4 Generar slug SEO-friendly
```php
$slug = $ai->generateSlug('Zapatos Rojos para Mujer 2025', 'es');

// Output: "zapatos-rojos-mujer-2025"
```

#### 3.5 Traducir texto
```php
$translated = $ai->translate('Welcome to our store', 'en', 'es');

// Output: "Bienvenido a nuestra tienda"
```

#### 3.6 Mejorar texto
```php
$improved = $ai->improveText($originalText, [
    'style' => 'professional',  // casual, professional, technical
    'length' => 'medium',        // short, medium, long
    'tone' => 'friendly'         // friendly, formal, persuasive
]);
```

#### 3.7 Sugerir keywords
```php
$keywords = $ai->suggestKeywords($content, $langCode, [
    'count' => 10,
    'include_long_tail' => true
]);

// Output: ['zapatos rojos', 'calzado mujer', 'zapatos cuero', ...]
```

#### 3.8 Generar contenido completo
```php
$fullContent = $ai->generateArticle([
    'topic' => 'Cómo elegir zapatos de calidad',
    'keywords' => ['zapatos', 'calidad', 'cuero'],
    'length' => 'long',          // short: ~300 words, medium: ~600, long: ~1200
    'sections' => 5,
    'lang' => 'es'
]);
```

### 4. CLASE AI.php

#### 4.1 Estructura básica
```php
class AI {
    private $config;
    private $client;
    private $cache;

    public function __construct() {
        $this->config = require CONFIG_PATH . 'ai.php';

        if ($this->config['enabled']) {
            $this->client = new OpenAIClient($this->config);
            $this->cache = new AICache();
        }
    }

    public function isEnabled(): bool {
        return $this->config['enabled'] && !empty($this->config['api_key']);
    }

    public function generateText($prompt, $options = []): ?string {
        if (!$this->isEnabled()) {
            return null;
        }

        // Check cache
        $cacheKey = md5($prompt . serialize($options));
        if ($cached = $this->cache->get($cacheKey)) {
            return $cached;
        }

        // Call API
        try {
            $response = $this->client->complete($prompt, $options);
            $this->cache->set($cacheKey, $response);
            return $response;
        } catch (Exception $e) {
            error_log("AI Error: " . $e->getMessage());
            return null;
        }
    }
}
```

### 5. PROMPT TEMPLATES

#### 5.1 Estructura de prompts
```php
// /ai/PromptTemplates.php
class PromptTemplates {
    public static function productDescription($data, $lang): string {
        return "
You are a professional copywriter specializing in e-commerce.

Generate a compelling product description in {$lang} language for the following product:

Name: {$data['name']}
Category: {$data['category']}
Price: {$data['price']}
Features: " . implode(', ', $data['features']) . "

Requirements:
- Length: 100-150 words
- Tone: Persuasive and professional
- Include benefits, not just features
- Call to action at the end
- Natural language, no marketing fluff

Description:";
    }

    public static function metaTitle($content, $keywords, $maxLength): string {
        return "
Generate an SEO-optimized meta title (max {$maxLength} characters) for the following content.

Content: {$content}
Keywords: " . implode(', ', $keywords) . "

Requirements:
- Include main keyword at the beginning
- Be compelling and click-worthy
- Stay under {$maxLength} characters
- Natural language

Meta Title:";
    }

    public static function metaDescription($content, $keywords, $maxLength): string {
        return "
Generate an SEO-optimized meta description (max {$maxLength} characters) for the following content.

Content: {$content}
Keywords: " . implode(', ', $keywords) . "

Requirements:
- Include main keywords naturally
- Be descriptive and compelling
- Include a call to action
- Stay under {$maxLength} characters

Meta Description:";
    }
}
```

### 6. CACHE DE IA

#### 6.1 Razones para cache
- Reducir costos de API
- Mejorar velocidad de respuesta
- Backup si API está caída
- Historial de generaciones

#### 6.2 Implementación
```php
// /ai/AICache.php
class AICache {
    private $cacheDir;

    public function __construct() {
        $this->cacheDir = STORAGE_PATH . 'cache/ai/';
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    public function get($key): ?string {
        $file = $this->cacheDir . $key . '.cache';

        if (!file_exists($file)) {
            return null;
        }

        $data = unserialize(file_get_contents($file));

        // Check TTL
        if (time() - $data['timestamp'] > $this->getTTL()) {
            unlink($file);
            return null;
        }

        return $data['content'];
    }

    public function set($key, $content): void {
        $file = $this->cacheDir . $key . '.cache';
        $data = [
            'content' => $content,
            'timestamp' => time()
        ];
        file_put_contents($file, serialize($data));
    }
}
```

### 7. INTEGRACIÓN EN BACKEND

#### 7.1 Interface de usuario
```html
<!-- En formulario de creación de producto -->
<div class="ai-assistant">
    <label>Descripción del Producto</label>
    <textarea id="product-description" name="description"></textarea>

    <button type="button" class="btn-ai" data-action="generate-description">
        🤖 Generar con IA
    </button>

    <button type="button" class="btn-ai" data-action="improve-text">
        ✨ Mejorar texto
    </button>
</div>

<div class="ai-assistant">
    <label>Meta Title SEO</label>
    <input type="text" id="meta-title" name="meta_title">

    <button type="button" class="btn-ai" data-action="generate-meta-title">
        🤖 Generar Meta Title
    </button>
</div>
```

#### 7.2 JavaScript AJAX
```javascript
// /public/assets/js/ai-assistant.js
document.querySelectorAll('.btn-ai').forEach(btn => {
    btn.addEventListener('click', async function() {
        const action = this.dataset.action;
        const data = collectFormData();

        btn.disabled = true;
        btn.textContent = '⏳ Generando...';

        try {
            const response = await fetch('/api/ai/generate', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action, data})
            });

            const result = await response.json();

            if (result.success) {
                insertGeneratedContent(action, result.content);
            } else {
                alert('Error: ' + result.error);
            }
        } catch (error) {
            alert('Error al conectar con IA');
        } finally {
            btn.disabled = false;
            btn.textContent = '🤖 Generar con IA';
        }
    });
});
```

### 8. API ENDPOINT

#### 8.1 Ruta
```
POST /api/ai/generate
```

#### 8.2 Controller
```php
// /modules/api/AIController.php
class AIController extends Controller {
    public function generate() {
        // Validar autenticación
        if (!$this->isAuthenticated()) {
            return $this->jsonError('Unauthorized', 401);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'];
        $data = $input['data'];

        $ai = new AI();

        if (!$ai->isEnabled()) {
            return $this->jsonError('IA no está habilitada', 400);
        }

        try {
            switch ($action) {
                case 'generate-description':
                    $result = $ai->generateProductDescription($data);
                    break;

                case 'generate-meta-title':
                    $result = $ai->generateMetaTitle($data['content'], $data['lang']);
                    break;

                // ... otros casos
            }

            return $this->jsonSuccess(['content' => $result]);

        } catch (Exception $e) {
            return $this->jsonError('Error al generar contenido: ' . $e->getMessage());
        }
    }
}
```

### 9. LÍMITES Y COSTOS

#### 9.1 Rate limiting
```php
// Limitar llamadas por usuario
$rateLimiter = new RateLimiter();
if (!$rateLimiter->allow($userId, 'ai_generation', 10, 60)) {
    return $this->jsonError('Demasiadas solicitudes. Espera 1 minuto.');
}
```

#### 9.2 Monitoreo de costos
```sql
CREATE TABLE ai_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(50),
    tokens_used INT,
    cost DECIMAL(10,6),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

```php
// Registrar uso
$ai->logUsage([
    'user_id' => $userId,
    'action' => 'generate_description',
    'tokens_used' => $tokensUsed,
    'cost' => $cost
]);
```

### 10. ALTERNATIVAS A OPENAI

#### 10.1 Providers soportados
- **OpenAI**: GPT-4, GPT-3.5
- **Anthropic**: Claude
- **Local**: LLaMA, Mistral (con Ollama)
- **Otros**: Cohere, AI21, etc.

#### 10.2 Implementación multi-provider
```php
// /ai/AIFactory.php
class AIFactory {
    public static function create($provider) {
        switch ($provider) {
            case 'openai':
                return new OpenAIClient();
            case 'anthropic':
                return new AnthropicClient();
            case 'local':
                return new LocalLLMClient();
            default:
                throw new Exception("Provider no soportado: {$provider}");
        }
    }
}
```

### 11. SEGURIDAD

#### 11.1 Protección de API key
- **NUNCA** incluir en código fuente
- Usar variables de entorno (.env)
- Rotar claves periódicamente
- Restringir permisos de API (solo completions)

#### 11.2 Validación de input
```php
// Sanitizar antes de enviar a IA
$content = strip_tags($content);
$content = substr($content, 0, 5000); // Limitar longitud
```

#### 11.3 Validación de output
```php
// Validar respuesta de IA
$generated = $ai->generateText($prompt);
if (strlen($generated) < 10 || strlen($generated) > 5000) {
    throw new Exception('Respuesta de IA inválida');
}
```

### 12. TESTING

#### 12.1 Modo mock
```php
// En tests, usar mock en vez de API real
if (defined('TESTING_MODE')) {
    return new MockAIClient();
}
```

#### 12.2 Fixtures
```php
// /tests/fixtures/ai_responses.php
return [
    'product_description' => 'Esta es una descripción de prueba...',
    'meta_title' => 'Título SEO de prueba',
];
```

### 13. CASOS DE USO AVANZADOS

#### 13.1 Moderación de contenido
```php
$ai->moderateContent($userComment); // Detectar spam, contenido ofensivo
```

#### 13.2 Categorización automática
```php
$category = $ai->categorizeProduct($productName, $description);
```

#### 13.3 Respuestas automáticas
```php
$response = $ai->generateCustomerResponse($customerQuestion, $context);
```

#### 13.4 Análisis de sentimiento
```php
$sentiment = $ai->analyzeSentiment($review); // positive, negative, neutral
```

---

**Versión**: 1.0
**Fecha**: 2025-11-24
**Mantenedor**: Haahoowaa Team

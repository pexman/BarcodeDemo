<?php
/**
 * View.php
 *
 * Motor de templates para Haahoowaa CMS
 * Responsable de:
 * - Cargar templates desde /templates/{theme}/
 * - Reemplazar placeholders
 * - Renderizar HTML final
 * - Cachear templates compilados
 *
 * Placeholders soportados:
 * - {{variable}}                     → Variable simple
 * - {{loop:items}}...{{endloop}}     → Bucle
 * - {{include:header}}               → Include parcial
 * - {{t:key}}                        → Traducción
 * - {{if:condition}}...{{endif}}     → Condicional
 * - {{seo:meta}}                     → SEO meta
 * - {{asset:path}}                   → Assets
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class View {

    private $theme;
    private $templatePath;
    private $cacheEnabled;
    private $cacheDir;

    public function __construct() {
        $this->theme = THEME ?? 'default';
        $this->templatePath = TEMPLATES_PATH . $this->theme . '/';
        $this->cacheEnabled = $GLOBALS['config']['cache_templates'] ?? true;
        $this->cacheDir = CACHE_PATH . 'templates/';

        // Crear directorio de cache si no existe
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Renderiza un template con datos
     *
     * @param string $template Ruta del template (ej: 'pages/home')
     * @param array $data Datos para el template
     * @param string $lang Idioma actual
     */
    public function render($template, $data = [], $lang = 'en') {
        // Cargar layout principal
        $layoutPath = $this->templatePath . 'layout.html';

        if (!file_exists($layoutPath)) {
            die("Error: Layout template not found at $layoutPath");
        }

        $layout = file_get_contents($layoutPath);

        // Cargar template específico
        $templatePath = $this->templatePath . $template . '.html';

        if (!file_exists($templatePath)) {
            die("Error: Template not found at $templatePath");
        }

        $content = file_get_contents($templatePath);

        // Procesar template específico
        $content = $this->process($content, $data, $lang);

        // Inyectar contenido en layout
        $data['content'] = $content;
        $layout = $this->process($layout, $data, $lang);

        // Mostrar resultado
        echo $layout;
    }

    /**
     * Procesa template y reemplaza placeholders
     *
     * @param string $template Contenido del template
     * @param array $data Datos
     * @param string $lang Idioma
     * @return string Template procesado
     */
    private function process($template, $data, $lang) {
        // 1. Procesar includes
        $template = $this->processIncludes($template);

        // 2. Procesar loops
        $template = $this->processLoops($template, $data);

        // 3. Procesar condicionales
        $template = $this->processConditionals($template, $data);

        // 4. Procesar traducciones
        $template = $this->processTranslations($template, $lang);

        // 5. Procesar assets
        $template = $this->processAssets($template);

        // 6. Procesar SEO placeholders
        $template = $this->processSeo($template, $data);

        // 7. Procesar variables simples
        $template = $this->processVariables($template, $data);

        return $template;
    }

    /**
     * Procesa {{include:partial}}
     */
    private function processIncludes($template) {
        return preg_replace_callback('/\{\{include:(.+?)\}\}/', function($matches) {
            $partialName = trim($matches[1]);
            $partialPath = $this->templatePath . $partialName . '.html';

            if (file_exists($partialPath)) {
                return file_get_contents($partialPath);
            }

            if (DEBUG_MODE) {
                return "<!-- Partial not found: $partialName -->";
            }

            return '';
        }, $template);
    }

    /**
     * Procesa {{loop:items}}...{{endloop}}
     */
    private function processLoops($template, $data) {
        return preg_replace_callback('/\{\{loop:(.+?)\}\}(.*?)\{\{endloop\}\}/s', function($matches) use ($data) {
            $arrayName = trim($matches[1]);
            $loopContent = $matches[2];
            $output = '';

            if (isset($data[$arrayName]) && is_array($data[$arrayName])) {
                foreach ($data[$arrayName] as $item) {
                    $itemOutput = $loopContent;

                    // Reemplazar variables del item
                    foreach ($item as $key => $value) {
                        if (is_scalar($value)) {
                            $itemOutput = str_replace('{{' . $key . '}}', $value, $itemOutput);
                        }
                    }

                    $output .= $itemOutput;
                }
            }

            return $output;
        }, $template);
    }

    /**
     * Procesa {{if:condition}}...{{else}}...{{endif}}
     */
    private function processConditionals($template, $data) {
        // Con else
        $template = preg_replace_callback('/\{\{if:(.+?)\}\}(.*?)\{\{else\}\}(.*?)\{\{endif\}\}/s', function($matches) use ($data) {
            $condition = trim($matches[1]);
            $trueContent = $matches[2];
            $falseContent = $matches[3];

            // Evaluar condición simple
            $value = $data[$condition] ?? false;

            return $value ? $trueContent : $falseContent;
        }, $template);

        // Sin else
        $template = preg_replace_callback('/\{\{if:(.+?)\}\}(.*?)\{\{endif\}\}/s', function($matches) use ($data) {
            $condition = trim($matches[1]);
            $content = $matches[2];

            $value = $data[$condition] ?? false;

            return $value ? $content : '';
        }, $template);

        return $template;
    }

    /**
     * Procesa {{t:translation_key}}
     */
    private function processTranslations($template, $lang) {
        return preg_replace_callback('/\{\{t:(.+?)\}\}/', function($matches) use ($lang) {
            $key = trim($matches[1]);

            // Por ahora, retornar la key
            // TODO: Implementar sistema de traducciones en STEP 3
            return "[$key]";
        }, $template);
    }

    /**
     * Procesa {{asset:path}}
     */
    private function processAssets($template) {
        return preg_replace_callback('/\{\{asset:(.+?)\}\}/', function($matches) {
            $assetPath = trim($matches[1]);
            return BASE_URL . '/assets/' . $assetPath;
        }, $template);
    }

    /**
     * Procesa {{seo:meta_title}}, etc.
     */
    private function processSeo($template, $data) {
        // Por ahora, usar valores del array $data con prefijo seo_
        // TODO: Integrar con clase SEO en STEP 4
        return preg_replace_callback('/\{\{seo:(.+?)\}\}/', function($matches) use ($data) {
            $seoField = trim($matches[1]);
            $key = 'seo_' . $seoField;

            return $data[$key] ?? '';
        }, $template);
    }

    /**
     * Procesa {{variable}}
     */
    private function processVariables($template, $data) {
        foreach ($data as $key => $value) {
            if (is_scalar($value)) {
                $template = str_replace('{{' . $key . '}}', $value, $template);
            }
        }

        // Limpiar placeholders no reemplazados
        if (!DEBUG_MODE) {
            $template = preg_replace('/\{\{.+?\}\}/', '', $template);
        }

        return $template;
    }

    /**
     * Cachea template compilado
     */
    private function cacheTemplate($cacheKey, $content) {
        if (!$this->cacheEnabled) {
            return;
        }

        $cacheFile = $this->cacheDir . $cacheKey . '.cache';
        file_put_contents($cacheFile, $content);
    }

    /**
     * Obtiene template desde cache
     */
    private function getCachedTemplate($cacheKey) {
        if (!$this->cacheEnabled) {
            return null;
        }

        $cacheFile = $this->cacheDir . $cacheKey . '.cache';

        if (file_exists($cacheFile)) {
            // Verificar si cache es válido (1 hora)
            $cacheTime = filemtime($cacheFile);
            $cacheTTL = 3600; // 1 hora

            if (time() - $cacheTime < $cacheTTL) {
                return file_get_contents($cacheFile);
            }
        }

        return null;
    }

    /**
     * Limpia cache de templates
     */
    public function clearCache() {
        $files = glob($this->cacheDir . '*.cache');

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}

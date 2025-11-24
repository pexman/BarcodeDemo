<?php
/**
 * Router.php
 *
 * Router del sistema Haahoowaa CMS
 * Responsable de:
 * - Parsear URL limpia
 * - Detectar idioma
 * - Identificar módulo y acción
 * - Instanciar controlador correcto
 * - Ejecutar método del controlador
 *
 * Formato de URL: /{lang}/{module}/{action}/{params...}
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class Router {

    private $url;
    private $lang;
    private $module;
    private $action;
    private $params = [];
    private $routes = [];

    public function __construct() {
        // Obtener URL de la request
        $this->url = $this->getUrl();

        // Cargar rutas personalizadas
        $this->loadRoutes();
    }

    /**
     * Obtiene y limpia la URL de la request
     */
    private function getUrl() {
        if (isset($_GET['url'])) {
            return rtrim($_GET['url'], '/');
        }
        return '';
    }

    /**
     * Carga configuración de rutas desde /config/routes.php
     */
    private function loadRoutes() {
        $routesFile = CONFIG_PATH . 'routes.php';
        if (file_exists($routesFile)) {
            $this->routes = require $routesFile;
        }
    }

    /**
     * Despacha la request al controlador correcto
     */
    public function dispatch() {
        // Parsear URL
        $this->parseUrl();

        // Verificar si existe el módulo
        $modulePath = MODULES_PATH . $this->module;
        if (!is_dir($modulePath)) {
            $this->error404("Module '{$this->module}' not found");
            return;
        }

        // Construir nombre del controlador
        $controllerName = ucfirst($this->module) . 'Controller';
        $controllerFile = $modulePath . '/' . $controllerName . '.php';

        // Verificar si existe el controlador
        if (!file_exists($controllerFile)) {
            $this->error404("Controller '{$controllerName}' not found");
            return;
        }

        // Cargar controlador
        require_once $controllerFile;

        // Verificar si la clase existe
        if (!class_exists($controllerName)) {
            $this->error404("Controller class '{$controllerName}' not found");
            return;
        }

        // Instanciar controlador
        $controller = new $controllerName();

        // Pasar datos al controlador
        $controller->lang = $this->lang;
        $controller->module = $this->module;
        $controller->action = $this->action;
        $controller->params = $this->params;

        // Verificar si el método existe
        if (!method_exists($controller, $this->action)) {
            $this->error404("Action '{$this->action}' not found in controller '{$controllerName}'");
            return;
        }

        // Ejecutar método del controlador
        try {
            call_user_func_array([$controller, $this->action], $this->params);
        } catch (Exception $e) {
            error_log("Controller error: " . $e->getMessage());
            $this->error500("An error occurred while executing the action");
        }
    }

    /**
     * Parsea la URL y extrae idioma, módulo, acción y parámetros
     */
    private function parseUrl() {
        // Dividir URL en segmentos
        $segments = $this->url ? explode('/', $this->url) : [];

        // Detectar idioma (primer segmento)
        if (!empty($segments) && $this->isValidLanguage($segments[0])) {
            $this->lang = array_shift($segments);
        } else {
            // Usar idioma por defecto
            $this->lang = $this->detectLanguage();

            // Redirigir a URL con idioma si no está presente
            // (comentado por ahora para evitar loops en desarrollo)
            // header("Location: " . BASE_URL . '/' . $this->lang . '/' . $this->url);
            // exit;
        }

        // Guardar idioma en sesión
        $_SESSION['lang'] = $this->lang;

        // Detectar módulo (segundo segmento)
        if (!empty($segments)) {
            $this->module = array_shift($segments);
        } else {
            // Home page
            $this->module = 'pages';
            $this->action = 'home';
            return;
        }

        // Detectar acción (tercer segmento)
        if (!empty($segments)) {
            $this->action = array_shift($segments);
        } else {
            // Acción por defecto
            $this->action = 'index';
        }

        // Resto de segmentos son parámetros
        $this->params = $segments;
    }

    /**
     * Verifica si un código de idioma es válido
     */
    private function isValidLanguage($langCode) {
        // Lista de idiomas soportados (debería venir de config o DB)
        $supportedLanguages = ['en', 'es', 'fr', 'ar', 'de', 'it', 'pt'];

        return in_array($langCode, $supportedLanguages);
    }

    /**
     * Detecta idioma automáticamente
     * Prioridad: Sesión > Cookie > Accept-Language > Default
     */
    private function detectLanguage() {
        // 1. Sesión
        if (isset($_SESSION['lang']) && $this->isValidLanguage($_SESSION['lang'])) {
            return $_SESSION['lang'];
        }

        // 2. Cookie
        if (isset($_COOKIE['lang']) && $this->isValidLanguage($_COOKIE['lang'])) {
            return $_COOKIE['lang'];
        }

        // 3. Accept-Language header
        if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $browserLang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
            if ($this->isValidLanguage($browserLang)) {
                return $browserLang;
            }
        }

        // 4. Idioma por defecto
        return DEFAULT_LANG;
    }

    /**
     * Maneja error 404
     */
    private function error404($message = "Page not found") {
        http_response_code(404);

        if (DEBUG_MODE) {
            echo "<h1>404 Not Found</h1>";
            echo "<p>$message</p>";
            echo "<pre>URL: {$this->url}</pre>";
            echo "<pre>Module: {$this->module}</pre>";
            echo "<pre>Action: {$this->action}</pre>";
        } else {
            // En producción, renderizar página 404 personalizada
            // TODO: Crear template 404.html
            echo "<h1>404 - Page Not Found</h1>";
            echo "<p>The page you are looking for does not exist.</p>";
        }
    }

    /**
     * Maneja error 500
     */
    private function error500($message = "Internal Server Error") {
        http_response_code(500);

        if (DEBUG_MODE) {
            echo "<h1>500 Internal Server Error</h1>";
            echo "<p>$message</p>";
        } else {
            echo "<h1>500 - Internal Server Error</h1>";
            echo "<p>An error occurred. Please try again later.</p>";
        }
    }

    /**
     * Genera URL limpia
     */
    public static function url($module, $action = 'index', $params = [], $lang = null) {
        $lang = $lang ?? $_SESSION['lang'] ?? DEFAULT_LANG;

        $url = BASE_URL . '/' . $lang . '/' . $module;

        if ($action !== 'index') {
            $url .= '/' . $action;
        }

        if (!empty($params)) {
            $url .= '/' . implode('/', $params);
        }

        return $url;
    }
}

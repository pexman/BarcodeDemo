<?php
/**
 * Bootstrap.php
 *
 * Punto de inicialización del sistema Haahoowaa CMS
 * Responsable de:
 * - Definir constantes de rutas
 * - Cargar configuración
 * - Inicializar autoloader
 * - Configurar manejo de errores
 * - Inicializar Router
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class Bootstrap {

    /**
     * Inicializa el sistema completo
     */
    public static function init() {
        // 1. Definir constantes de rutas
        self::defineConstants();

        // 2. Cargar configuración
        self::loadConfiguration();

        // 3. Configurar manejo de errores
        self::setupErrorHandling();

        // 4. Iniciar sesión
        self::startSession();

        // 5. Registrar autoloader
        self::registerAutoloader();

        // 6. Inicializar Router y procesar request
        self::route();
    }

    /**
     * Define constantes de rutas absolutas
     */
    private static function defineConstants() {
        // Ruta raíz del proyecto (un nivel arriba de /core/)
        define('ROOT_PATH', dirname(__DIR__) . '/');

        // Rutas de directorios principales
        define('CORE_PATH', ROOT_PATH . 'core/');
        define('MODULES_PATH', ROOT_PATH . 'modules/');
        define('TEMPLATES_PATH', ROOT_PATH . 'templates/');
        define('CONFIG_PATH', ROOT_PATH . 'config/');
        define('I18N_PATH', ROOT_PATH . 'i18n/');
        define('SEO_PATH', ROOT_PATH . 'seo/');
        define('AI_PATH', ROOT_PATH . 'ai/');
        define('STORAGE_PATH', ROOT_PATH . 'storage/');
        define('PUBLIC_PATH', ROOT_PATH . 'public/');

        // Subdirectorios de storage
        define('UPLOADS_PATH', STORAGE_PATH . 'uploads/');
        define('CACHE_PATH', STORAGE_PATH . 'cache/');
        define('LOGS_PATH', STORAGE_PATH . 'logs/');
    }

    /**
     * Carga archivos de configuración
     */
    private static function loadConfiguration() {
        // Cargar configuración principal
        if (file_exists(CONFIG_PATH . 'config.php')) {
            $config = require CONFIG_PATH . 'config.php';

            // Definir constantes de configuración
            define('DEBUG_MODE', $config['debug'] ?? false);
            define('SITE_NAME', $config['site_name'] ?? 'Haahoowaa CMS');
            define('BASE_URL', $config['base_url'] ?? 'http://localhost');
            define('DEFAULT_LANG', $config['default_lang'] ?? 'en');
            define('THEME', $config['theme'] ?? 'default');

            // Guardar config completo como variable global
            $GLOBALS['config'] = $config;
        } else {
            die('Error: Configuration file not found at ' . CONFIG_PATH . 'config.php');
        }

        // Cargar configuración de base de datos
        if (file_exists(CONFIG_PATH . 'database.php')) {
            $dbConfig = require CONFIG_PATH . 'database.php';
            $GLOBALS['db_config'] = $dbConfig;
        }
    }

    /**
     * Configura manejo de errores y excepciones
     */
    private static function setupErrorHandling() {
        if (DEBUG_MODE) {
            // Modo desarrollo: mostrar todos los errores
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
        } else {
            // Modo producción: ocultar errores, solo logging
            error_reporting(0);
            ini_set('display_errors', 0);
            ini_set('log_errors', 1);
            ini_set('error_log', LOGS_PATH . 'error_' . date('Y-m-d') . '.log');
        }

        // Handler personalizado de errores
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            $message = "Error [$errno]: $errstr in $errfile on line $errline";
            error_log($message);

            if (DEBUG_MODE) {
                echo "<pre>$message</pre>";
            }
        });

        // Handler personalizado de excepciones
        set_exception_handler(function($exception) {
            $message = "Exception: " . $exception->getMessage() .
                       " in " . $exception->getFile() .
                       " on line " . $exception->getLine();
            error_log($message);

            if (DEBUG_MODE) {
                echo "<pre>$message</pre>";
                echo "<pre>" . $exception->getTraceAsString() . "</pre>";
            } else {
                // En producción, mostrar página de error genérica
                http_response_code(500);
                echo "An error occurred. Please try again later.";
            }
        });
    }

    /**
     * Inicia sesión PHP
     */
    private static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Registra autoloader para carga automática de clases
     */
    private static function registerAutoloader() {
        spl_autoload_register(function($className) {
            // Lista de directorios donde buscar clases
            $directories = [
                CORE_PATH,
                MODULES_PATH,
                I18N_PATH,
                SEO_PATH,
                AI_PATH,
            ];

            // Buscar archivo de clase
            foreach ($directories as $directory) {
                $file = $directory . $className . '.php';

                if (file_exists($file)) {
                    require_once $file;
                    return;
                }

                // Buscar recursivamente en subdirectorios de módulos
                if ($directory === MODULES_PATH) {
                    $moduleDirs = glob(MODULES_PATH . '*', GLOB_ONLYDIR);
                    foreach ($moduleDirs as $moduleDir) {
                        $file = $moduleDir . '/' . $className . '.php';
                        if (file_exists($file)) {
                            require_once $file;
                            return;
                        }
                    }
                }
            }

            // Si no se encuentra la clase, logging
            if (DEBUG_MODE) {
                error_log("Class not found: $className");
            }
        });
    }

    /**
     * Inicializa Router y procesa la request
     */
    private static function route() {
        try {
            $router = new Router();
            $router->dispatch();
        } catch (Exception $e) {
            error_log("Routing error: " . $e->getMessage());

            if (DEBUG_MODE) {
                echo "<pre>Routing Error: " . $e->getMessage() . "</pre>";
            } else {
                http_response_code(500);
                echo "An error occurred while processing your request.";
            }
        }
    }
}

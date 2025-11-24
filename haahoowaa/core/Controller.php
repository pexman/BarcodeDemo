<?php
/**
 * Controller.php
 *
 * Clase base abstracta para todos los controladores
 * Proporciona funcionalidad común a todos los controladores
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

abstract class Controller {

    /**
     * @var View Motor de vistas
     */
    protected $view;

    /**
     * @var Model|null Modelo asociado
     */
    protected $model;

    /**
     * @var string Idioma actual
     */
    public $lang;

    /**
     * @var string Módulo actual
     */
    public $module;

    /**
     * @var string Acción actual
     */
    public $action;

    /**
     * @var array Parámetros de la URL
     */
    public $params = [];

    /**
     * @var array Datos a pasar a la vista
     */
    protected $data = [];

    /**
     * Constructor
     */
    public function __construct() {
        // Inicializar motor de vistas
        $this->view = new View();

        // Cargar modelo si existe
        $this->loadModel();

        // Datos globales disponibles en todas las vistas
        $this->initGlobalData();
    }

    /**
     * Carga el modelo asociado al controlador
     * Convención: ProductsController → ProductsModel
     */
    protected function loadModel() {
        $modelName = str_replace('Controller', 'Model', get_class($this));
        $modelFile = MODULES_PATH . $this->getModuleName() . '/' . $modelName . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;

            if (class_exists($modelName)) {
                $this->model = new $modelName();
            }
        }
    }

    /**
     * Obtiene el nombre del módulo desde el nombre de la clase
     */
    private function getModuleName() {
        $className = get_class($this);
        return strtolower(str_replace('Controller', '', $className));
    }

    /**
     * Inicializa datos globales disponibles en todas las vistas
     */
    protected function initGlobalData() {
        $this->data = [
            'lang' => $this->lang ?? DEFAULT_LANG,
            'base_url' => BASE_URL,
            'site_name' => SITE_NAME,
            'current_year' => date('Y'),
            'current_url' => $_SERVER['REQUEST_URI'] ?? '',
        ];
    }

    /**
     * Renderiza una vista
     *
     * @param string $template Nombre del template (ej: 'pages/home')
     * @param array $data Datos adicionales
     */
    protected function render($template, $data = []) {
        // Combinar datos globales con datos específicos
        $allData = array_merge($this->data, $data);

        // Renderizar vista
        $this->view->render($template, $allData, $this->lang);
    }

    /**
     * Redirige a otra URL
     *
     * @param string $url URL de destino
     * @param int $statusCode Código HTTP (301, 302, etc.)
     */
    protected function redirect($url, $statusCode = 302) {
        header("Location: $url", true, $statusCode);
        exit;
    }

    /**
     * Retorna respuesta JSON
     *
     * @param mixed $data Datos a retornar
     * @param int $statusCode Código HTTP
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Retorna respuesta JSON de éxito
     *
     * @param mixed $data Datos
     * @param string $message Mensaje
     */
    protected function jsonSuccess($data = [], $message = 'Success') {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Retorna respuesta JSON de error
     *
     * @param string $message Mensaje de error
     * @param int $statusCode Código HTTP
     */
    protected function jsonError($message = 'Error', $statusCode = 400) {
        $this->json([
            'success' => false,
            'error' => $message
        ], $statusCode);
    }

    /**
     * Valida datos de entrada
     *
     * @param array $data Datos a validar
     * @param array $rules Reglas de validación
     * @return bool|array True si válido, array de errores si no
     */
    protected function validate($data, $rules) {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $rulesArray = explode('|', $fieldRules);

            foreach ($rulesArray as $rule) {
                // Required
                if ($rule === 'required' && empty($data[$field])) {
                    $errors[$field][] = "$field is required";
                }

                // Email
                if ($rule === 'email' && !empty($data[$field])) {
                    if (!filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                        $errors[$field][] = "$field must be a valid email";
                    }
                }

                // Min length
                if (strpos($rule, 'min:') === 0) {
                    $min = (int) substr($rule, 4);
                    if (!empty($data[$field]) && strlen($data[$field]) < $min) {
                        $errors[$field][] = "$field must be at least $min characters";
                    }
                }

                // Max length
                if (strpos($rule, 'max:') === 0) {
                    $max = (int) substr($rule, 4);
                    if (!empty($data[$field]) && strlen($data[$field]) > $max) {
                        $errors[$field][] = "$field must be at most $max characters";
                    }
                }

                // Numeric
                if ($rule === 'numeric' && !empty($data[$field])) {
                    if (!is_numeric($data[$field])) {
                        $errors[$field][] = "$field must be numeric";
                    }
                }
            }
        }

        return empty($errors) ? true : $errors;
    }

    /**
     * Sanitiza string para prevenir XSS
     *
     * @param string $string String a sanitizar
     * @return string String sanitizado
     */
    protected function sanitize($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Verifica si la request es POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Verifica si la request es GET
     */
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    /**
     * Verifica si la request es AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Obtiene valor de POST con sanitización opcional
     */
    protected function post($key, $default = null, $sanitize = true) {
        $value = $_POST[$key] ?? $default;
        return $sanitize && is_string($value) ? $this->sanitize($value) : $value;
    }

    /**
     * Obtiene valor de GET con sanitización opcional
     */
    protected function get($key, $default = null, $sanitize = true) {
        $value = $_GET[$key] ?? $default;
        return $sanitize && is_string($value) ? $this->sanitize($value) : $value;
    }

    /**
     * Método abstracto index - debe ser implementado por controladores hijos
     */
    abstract public function index();
}

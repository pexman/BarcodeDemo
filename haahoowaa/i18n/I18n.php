<?php
/**
 * I18n.php
 *
 * Sistema de internacionalización (i18n) para Haahoowaa CMS
 * Gestiona idiomas y traducciones
 *
 * NOTA: Implementación completa en STEP 3
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class I18n {

    private static $currentLang;
    private static $defaultLang;
    private static $translations = [];

    /**
     * Inicializa el sistema i18n
     */
    public static function init($lang = null) {
        self::$defaultLang = DEFAULT_LANG ?? 'en';
        self::$currentLang = $lang ?? self::$defaultLang;

        // Cargar traducciones
        self::loadTranslations(self::$currentLang);
    }

    /**
     * Establece el idioma actual
     */
    public static function setLanguage($lang) {
        self::$currentLang = $lang;
        self::loadTranslations($lang);
    }

    /**
     * Obtiene el idioma actual
     */
    public static function getLanguage() {
        return self::$currentLang;
    }

    /**
     * Carga traducciones desde archivo o base de datos
     */
    private static function loadTranslations($lang) {
        // TODO: Implementar carga desde base de datos en STEP 3

        // Por ahora, cargar desde archivo de ejemplo
        $translationsFile = I18N_PATH . 'translations.php';

        if (file_exists($translationsFile)) {
            $translations = require $translationsFile;
            self::$translations = $translations[$lang] ?? [];
        }
    }

    /**
     * Traduce una clave
     */
    public static function translate($key, $params = []) {
        $translation = self::$translations[$key] ?? "[$key]";

        // Reemplazar parámetros
        if (!empty($params)) {
            foreach ($params as $param => $value) {
                $translation = str_replace('{' . $param . '}', $value, $translation);
            }
        }

        return $translation;
    }

    /**
     * Verifica si un código de idioma es válido
     */
    public static function isValidLanguage($langCode) {
        // TODO: Verificar contra base de datos en STEP 3
        $supportedLanguages = ['en', 'es', 'fr', 'ar', 'de', 'it', 'pt'];
        return in_array($langCode, $supportedLanguages);
    }
}

/**
 * Función helper para traducciones
 */
if (!function_exists('t')) {
    function t($key, $params = []) {
        return I18n::translate($key, $params);
    }
}

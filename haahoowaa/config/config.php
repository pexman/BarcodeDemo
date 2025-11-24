<?php
/**
 * config.php
 *
 * Configuración principal del CMS Haahoowaa
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

return [
    /**
     * Información básica del sitio
     */
    'site_name' => 'Haahoowaa CMS',
    'site_description' => 'A professional modular CMS',
    'site_keywords' => 'cms, php, multilingual, seo',

    /**
     * URL base del sitio (sin trailing slash)
     */
    'base_url' => 'http://localhost',

    /**
     * Modo debug
     * true = mostrar errores, false = ocultar y solo log
     */
    'debug' => true,

    /**
     * Idioma por defecto
     */
    'default_lang' => 'en',

    /**
     * Tema activo
     */
    'theme' => 'default',

    /**
     * Zona horaria
     */
    'timezone' => 'UTC',

    /**
     * Cache
     */
    'cache_templates' => true,
    'cache_translations' => true,
    'cache_ttl' => 3600, // 1 hora en segundos

    /**
     * Paginación
     */
    'items_per_page' => 12,
    'pages_per_page' => 10,
    'products_per_page' => 12,

    /**
     * Uploads
     */
    'upload_max_size' => 5242880, // 5MB en bytes
    'upload_allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'],

    /**
     * SEO
     */
    'seo' => [
        'auto_meta_description' => true,
        'meta_description_length' => 160,
        'meta_title_separator' => ' | ',
        'default_og_image' => '/assets/images/og-default.jpg',
    ],

    /**
     * Seguridad
     */
    'security' => [
        'csrf_protection' => true,
        'xss_protection' => true,
        'force_https' => false,
        'force_www' => null, // true = con www, false = sin www, null = no forzar
    ],

    /**
     * Sesión
     */
    'session' => [
        'name' => 'haahoowaa_session',
        'lifetime' => 7200, // 2 horas
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
    ],

    /**
     * Email (para notificaciones)
     */
    'email' => [
        'from_address' => 'noreply@haahoowaa.com',
        'from_name' => 'Haahoowaa CMS',
        'smtp_host' => '',
        'smtp_port' => 587,
        'smtp_username' => '',
        'smtp_password' => '',
        'smtp_encryption' => 'tls',
    ],

    /**
     * Analytics
     */
    'analytics' => [
        'google_analytics_id' => '', // GA4: G-XXXXXXXXXX
        'google_tag_manager_id' => '', // GTM-XXXXXXX
    ],

    /**
     * Configuración de módulos
     */
    'modules' => [
        'pages' => [
            'enabled' => true,
        ],
        'products' => [
            'enabled' => true,
        ],
        'shops' => [
            'enabled' => true,
        ],
    ],
];

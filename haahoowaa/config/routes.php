<?php
/**
 * routes.php
 *
 * Configuración de rutas personalizadas para Haahoowaa CMS
 *
 * Formato:
 * 'url_pattern' => [
 *     'module' => 'nombre_modulo',
 *     'action' => 'nombre_accion',
 *     'params' => ['param1', 'param2']
 * ]
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

return [
    /**
     * Ruta de home
     */
    '' => [
        'module' => 'pages',
        'action' => 'home',
    ],

    /**
     * Rutas especiales
     */
    'sitemap.xml' => [
        'module' => 'seo',
        'action' => 'sitemap',
    ],

    'robots.txt' => [
        'module' => 'seo',
        'action' => 'robots',
    ],

    /**
     * Rutas de API
     */
    'api/ai/generate' => [
        'module' => 'api',
        'action' => 'aiGenerate',
    ],

    /**
     * Rutas de módulos (ejemplos)
     */
    // 'tienda/:slug' => [
    //     'module' => 'shops',
    //     'action' => 'view',
    // ],

    // 'producto/:slug' => [
    //     'module' => 'products',
    //     'action' => 'view',
    // ],

    /**
     * Aliases de rutas
     */
    // 'about' => 'pages/about',
    // 'contact' => 'pages/contact',
];

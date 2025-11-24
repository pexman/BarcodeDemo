<?php
/**
 * database.php
 *
 * Configuración de base de datos para Haahoowaa CMS
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

return [
    /**
     * Driver de base de datos
     * Opciones: mysql, pgsql, sqlite
     */
    'driver' => 'mysql',

    /**
     * Host del servidor de base de datos
     */
    'host' => 'localhost',

    /**
     * Puerto del servidor
     */
    'port' => 3306,

    /**
     * Nombre de la base de datos
     */
    'database' => 'haahoowaa_cms',

    /**
     * Usuario de la base de datos
     */
    'username' => 'root',

    /**
     * Contraseña de la base de datos
     */
    'password' => '',

    /**
     * Charset
     */
    'charset' => 'utf8mb4',

    /**
     * Collation
     */
    'collation' => 'utf8mb4_unicode_ci',

    /**
     * Prefijo de tablas (opcional)
     */
    'prefix' => '',

    /**
     * Opciones PDO adicionales
     */
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];

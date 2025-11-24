<?php
/**
 * index.php
 *
 * Punto de entrada único para Haahoowaa CMS
 * Todas las requests HTTP son redirigidas aquí por .htaccess
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

// ============================================================================
// 1. Cargar Bootstrap
// ============================================================================

// Ruta al Bootstrap (un nivel arriba de /public/)
require_once __DIR__ . '/../core/Bootstrap.php';

// ============================================================================
// 2. Inicializar el sistema
// ============================================================================

Bootstrap::init();

// ============================================================================
// FIN
// ============================================================================
// El Bootstrap se encarga de:
// - Definir constantes
// - Cargar configuración
// - Configurar errores
// - Iniciar sesión
// - Registrar autoloader
// - Ejecutar Router
// - Renderizar respuesta
// ============================================================================

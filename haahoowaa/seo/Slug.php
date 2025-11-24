<?php
/**
 * Slug.php
 *
 * Generador de slugs SEO-friendly para Haahoowaa CMS
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class Slug {

    /**
     * Genera un slug desde texto
     *
     * @param string $text Texto a convertir
     * @param string $lang Idioma (para transliteración específica)
     * @return string Slug generado
     */
    public static function generate($text, $lang = 'en') {
        // 1. Convertir a minúsculas
        $slug = mb_strtolower($text, 'UTF-8');

        // 2. Transliterar caracteres especiales
        $slug = self::transliterate($slug, $lang);

        // 3. Eliminar caracteres no alfanuméricos (excepto guiones y espacios)
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);

        // 4. Reemplazar espacios y múltiples guiones por un solo guión
        $slug = preg_replace('/[\s-]+/', '-', $slug);

        // 5. Eliminar guiones al inicio y final
        $slug = trim($slug, '-');

        // 6. Limitar longitud
        $slug = substr($slug, 0, 255);

        return $slug;
    }

    /**
     * Transliteración de caracteres especiales
     */
    private static function transliterate($text, $lang) {
        $replacements = [
            // Español
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ñ' => 'n', 'ü' => 'u',

            // Francés
            'à' => 'a', 'â' => 'a', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u',
            'ç' => 'c', 'œ' => 'oe', 'æ' => 'ae',

            // Alemán
            'ä' => 'ae', 'ö' => 'oe', 'ß' => 'ss',

            // Portugués
            'ã' => 'a', 'õ' => 'o', 'ç' => 'c',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }

    /**
     * Verifica si un slug es válido
     */
    public static function validate($slug) {
        // Solo letras minúsculas, números y guiones
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
            return false;
        }

        // No puede empezar o terminar con guión
        if (strpos($slug, '-') === 0 || strrpos($slug, '-') === strlen($slug) - 1) {
            return false;
        }

        // Longitud válida
        if (strlen($slug) < 1 || strlen($slug) > 255) {
            return false;
        }

        return true;
    }

    /**
     * Asegura que el slug sea único en la base de datos
     *
     * @param string $slug Slug propuesto
     * @param string $table Tabla donde verificar
     * @param string $langCode Código de idioma
     * @param int|null $excludeId ID a excluir (para ediciones)
     * @return string Slug único
     */
    public static function ensureUnique($slug, $table, $langCode, $excludeId = null) {
        // TODO: Implementar verificación en base de datos en STEP 4

        // Por ahora, retornar el slug tal cual
        return $slug;
    }
}

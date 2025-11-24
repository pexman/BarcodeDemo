<?php
/**
 * SEO.php
 *
 * Sistema de SEO para Haahoowaa CMS
 * Gestiona meta tags, slugs, sitemap, robots, etc.
 *
 * NOTA: Implementación completa en STEP 4
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class SEO {

    private $metaTitle;
    private $metaDescription;
    private $metaKeywords;
    private $canonical;
    private $ogImage;
    private $robots = 'index, follow';

    /**
     * Establece meta title
     */
    public function setMetaTitle($title) {
        $this->metaTitle = $title;
    }

    /**
     * Establece meta description
     */
    public function setMetaDescription($description) {
        $this->metaDescription = $description;
    }

    /**
     * Establece meta keywords
     */
    public function setMetaKeywords($keywords) {
        $this->metaKeywords = $keywords;
    }

    /**
     * Establece canonical URL
     */
    public function setCanonical($url) {
        $this->canonical = $url;
    }

    /**
     * Establece imagen OpenGraph
     */
    public function setOgImage($imageUrl) {
        $this->ogImage = $imageUrl;
    }

    /**
     * Establece directiva robots
     */
    public function setRobots($robots) {
        $this->robots = $robots;
    }

    /**
     * Obtiene meta title
     */
    public function getMetaTitle() {
        return $this->metaTitle ?? SITE_NAME;
    }

    /**
     * Obtiene meta description
     */
    public function getMetaDescription() {
        return $this->metaDescription ?? '';
    }

    /**
     * Obtiene canonical URL
     */
    public function getCanonical() {
        if ($this->canonical) {
            return $this->canonical;
        }

        // Por defecto, usar URL actual
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $_SERVER['REQUEST_URI'] ?? '';

        return $protocol . '://' . $host . $uri;
    }

    /**
     * Obtiene imagen OpenGraph
     */
    public function getOgImage() {
        return $this->ogImage ?? BASE_URL . '/assets/images/og-default.jpg';
    }

    /**
     * Genera array de datos SEO para templates
     */
    public function getDataForTemplate() {
        return [
            'seo_meta_title' => $this->getMetaTitle(),
            'seo_meta_description' => $this->getMetaDescription(),
            'seo_meta_keywords' => $this->metaKeywords ?? '',
            'seo_canonical' => $this->getCanonical(),
            'seo_og_image' => $this->getOgImage(),
            'seo_robots' => $this->robots,
        ];
    }
}

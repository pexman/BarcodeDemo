<?php
/**
 * PagesController.php
 *
 * Controlador para el módulo de páginas
 * Maneja páginas estáticas y dinámicas del sitio
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class PagesController extends Controller {

    /**
     * Página de inicio (home)
     */
    public function home() {
        // Preparar datos para la vista
        $this->data['title'] = 'Welcome to ' . SITE_NAME;
        $this->data['hero_subtitle'] = 'A professional multilingual CMS';

        // Datos de ejemplo para productos destacados
        $this->data['products'] = [
            [
                'name' => 'Product 1',
                'price' => '$99.99',
                'image' => BASE_URL . '/assets/images/product1.jpg',
                'url' => Router::url('products', 'view', ['product-1'], $this->lang)
            ],
            [
                'name' => 'Product 2',
                'price' => '$149.99',
                'image' => BASE_URL . '/assets/images/product2.jpg',
                'url' => Router::url('products', 'view', ['product-2'], $this->lang)
            ],
        ];

        // SEO
        $seo = new SEO();
        $seo->setMetaTitle('Welcome to ' . SITE_NAME);
        $seo->setMetaDescription('A professional multilingual CMS built with PHP');
        $seo->setCanonical(BASE_URL . '/' . $this->lang);

        // Añadir datos SEO a la vista
        $this->data = array_merge($this->data, $seo->getDataForTemplate());

        // Renderizar vista
        $this->render('pages/home', $this->data);
    }

    /**
     * Lista de páginas
     */
    public function index() {
        // TODO: Obtener páginas desde el modelo

        $this->data['title'] = 'Pages';

        // SEO
        $seo = new SEO();
        $seo->setMetaTitle('Pages - ' . SITE_NAME);
        $seo->setMetaDescription('Browse all pages');

        $this->data = array_merge($this->data, $seo->getDataForTemplate());

        // Renderizar vista
        $this->render('pages/list', $this->data);
    }

    /**
     * Vista individual de página
     */
    public function view($slug = null) {
        if (!$slug) {
            // Redirigir a home si no hay slug
            $this->redirect(Router::url('pages', 'home', [], $this->lang));
            return;
        }

        // TODO: Obtener página desde el modelo usando $slug y $this->lang

        // Datos de ejemplo
        $this->data['title'] = ucfirst(str_replace('-', ' ', $slug));
        $this->data['slug'] = $slug;
        $this->data['content'] = '<p>This is the content for: ' . $slug . '</p>';
        $this->data['show_breadcrumbs'] = true;
        $this->data['show_sidebar'] = false;

        // SEO
        $seo = new SEO();
        $seo->setMetaTitle($this->data['title'] . ' - ' . SITE_NAME);
        $seo->setMetaDescription('Read about ' . $this->data['title']);

        $this->data = array_merge($this->data, $seo->getDataForTemplate());

        // Renderizar vista
        $this->render('pages/single', $this->data);
    }
}

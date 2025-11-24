<?php
/**
 * PagesModel.php
 *
 * Modelo para el módulo de páginas
 * Maneja acceso a datos de páginas
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

class PagesModel extends Model {

    protected $table = 'pages';
    protected $tableI18n = 'pages_i18n';

    /**
     * Obtiene página por slug e idioma
     *
     * @param string $slug Slug de la página
     * @param string $lang Código de idioma
     * @return array|false Datos de la página o false
     */
    public function getBySlug($slug, $lang) {
        return $this->findBySlug($slug, $lang);
    }

    /**
     * Obtiene todas las páginas publicadas
     *
     * @param string $lang Código de idioma
     * @return array Lista de páginas
     */
    public function getPublished($lang) {
        $sql = "SELECT p.*, pi.*
                FROM {$this->table} p
                INNER JOIN {$this->tableI18n} pi ON p.id = pi.page_id
                WHERE p.is_published = 1 AND pi.lang_code = ?
                ORDER BY p.sort_order ASC, p.created_at DESC";

        $stmt = $this->query($sql, [$lang]);
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Obtiene páginas recientes
     *
     * @param string $lang Código de idioma
     * @param int $limit Límite de resultados
     * @return array
     */
    public function getRecent($lang, $limit = 5) {
        $sql = "SELECT p.*, pi.*
                FROM {$this->table} p
                INNER JOIN {$this->tableI18n} pi ON p.id = pi.page_id
                WHERE p.is_published = 1 AND pi.lang_code = ?
                ORDER BY p.created_at DESC
                LIMIT ?";

        $stmt = $this->query($sql, [$lang, $limit]);
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Incrementa contador de vistas
     *
     * @param int $id ID de la página
     */
    public function incrementViews($id) {
        $sql = "UPDATE {$this->table} SET views = views + 1 WHERE id = ?";
        $this->query($sql, [$id]);
    }

    /**
     * Crea una nueva página
     *
     * @param array $pageData Datos de la página principal
     * @param array $i18nData Datos multilingües [lang => [title, slug, content...]]
     * @return int|false ID de la página creada o false
     */
    public function createPage($pageData, $i18nData) {
        try {
            $this->beginTransaction();

            // Insertar página principal
            $pageId = $this->insert($pageData);

            if (!$pageId) {
                $this->rollback();
                return false;
            }

            // Insertar traducciones
            foreach ($i18nData as $lang => $data) {
                $data['page_id'] = $pageId;
                $data['lang_code'] = $lang;

                $sql = "INSERT INTO {$this->tableI18n}
                        (page_id, lang_code, title, slug, content, excerpt, meta_title, meta_description)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $this->query($sql, [
                    $pageId,
                    $lang,
                    $data['title'],
                    $data['slug'],
                    $data['content'] ?? '',
                    $data['excerpt'] ?? '',
                    $data['meta_title'] ?? '',
                    $data['meta_description'] ?? ''
                ]);
            }

            $this->commit();
            return $pageId;

        } catch (Exception $e) {
            $this->rollback();
            error_log("Error creating page: " . $e->getMessage());
            return false;
        }
    }
}

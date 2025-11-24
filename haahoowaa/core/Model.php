<?php
/**
 * Model.php
 *
 * Clase base abstracta para todos los modelos
 * Proporciona funcionalidad común de acceso a datos
 *
 * @package HaahooowaaCMS
 * @version 1.0.0
 */

abstract class Model {

    /**
     * @var PDO Conexión a base de datos
     */
    protected $db;

    /**
     * @var string Nombre de la tabla principal
     */
    protected $table;

    /**
     * @var string Tabla de traducciones (i18n)
     */
    protected $tableI18n;

    /**
     * @var string Clave primaria
     */
    protected $primaryKey = 'id';

    /**
     * Constructor
     */
    public function __construct() {
        $this->db = $this->getConnection();
    }

    /**
     * Obtiene conexión a la base de datos (singleton)
     */
    protected function getConnection() {
        static $connection = null;

        if ($connection === null) {
            try {
                $dbConfig = $GLOBALS['db_config'] ?? null;

                if (!$dbConfig) {
                    throw new Exception("Database configuration not found");
                }

                $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['database']};charset=utf8mb4";

                $connection = new PDO(
                    $dsn,
                    $dbConfig['username'],
                    $dbConfig['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log("Database connection error: " . $e->getMessage());

                if (DEBUG_MODE) {
                    die("Database connection failed: " . $e->getMessage());
                } else {
                    die("Database connection failed. Please try again later.");
                }
            }
        }

        return $connection;
    }

    /**
     * Ejecuta query SQL con prepared statements
     *
     * @param string $sql Query SQL
     * @param array $params Parámetros
     * @return PDOStatement
     */
    protected function query($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage() . " | SQL: $sql");

            if (DEBUG_MODE) {
                throw $e;
            }

            return false;
        }
    }

    /**
     * Encuentra registro por ID
     *
     * @param int $id ID del registro
     * @param string|null $lang Idioma (para tablas i18n)
     * @return array|false
     */
    public function find($id, $lang = null) {
        if ($lang && $this->tableI18n) {
            // Con traducción
            $sql = "SELECT t.*, ti.*
                    FROM {$this->table} t
                    LEFT JOIN {$this->tableI18n} ti ON t.{$this->primaryKey} = ti.{$this->table}_id
                    WHERE t.{$this->primaryKey} = ? AND ti.lang_code = ?";
            $stmt = $this->query($sql, [$id, $lang]);
        } else {
            // Sin traducción
            $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
            $stmt = $this->query($sql, [$id]);
        }

        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Encuentra todos los registros
     *
     * @param string|null $lang Idioma
     * @param array $options Opciones (limit, offset, orderBy)
     * @return array
     */
    public function findAll($lang = null, $options = []) {
        $limit = $options['limit'] ?? 100;
        $offset = $options['offset'] ?? 0;
        $orderBy = $options['orderBy'] ?? $this->primaryKey;
        $orderDir = $options['orderDir'] ?? 'DESC';

        if ($lang && $this->tableI18n) {
            // Con traducción
            $sql = "SELECT t.*, ti.*
                    FROM {$this->table} t
                    LEFT JOIN {$this->tableI18n} ti ON t.{$this->primaryKey} = ti.{$this->table}_id
                    WHERE ti.lang_code = ?
                    ORDER BY $orderBy $orderDir
                    LIMIT ? OFFSET ?";
            $stmt = $this->query($sql, [$lang, $limit, $offset]);
        } else {
            // Sin traducción
            $sql = "SELECT * FROM {$this->table}
                    ORDER BY $orderBy $orderDir
                    LIMIT ? OFFSET ?";
            $stmt = $this->query($sql, [$limit, $offset]);
        }

        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Encuentra registro por slug
     *
     * @param string $slug Slug
     * @param string $lang Idioma
     * @return array|false
     */
    public function findBySlug($slug, $lang) {
        if (!$this->tableI18n) {
            return false;
        }

        $sql = "SELECT t.*, ti.*
                FROM {$this->table} t
                INNER JOIN {$this->tableI18n} ti ON t.{$this->primaryKey} = ti.{$this->table}_id
                WHERE ti.slug = ? AND ti.lang_code = ?";

        $stmt = $this->query($sql, [$slug, $lang]);
        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Inserta nuevo registro
     *
     * @param array $data Datos a insertar
     * @return int|false ID insertado o false
     */
    public function insert($data) {
        $fields = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($fields), '?');

        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ")
                VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = $this->query($sql, $values);

        return $stmt ? $this->db->lastInsertId() : false;
    }

    /**
     * Actualiza registro
     *
     * @param int $id ID del registro
     * @param array $data Datos a actualizar
     * @return bool
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];

        foreach ($data as $field => $value) {
            $fields[] = "$field = ?";
            $values[] = $value;
        }

        $values[] = $id;

        $sql = "UPDATE {$this->table}
                SET " . implode(', ', $fields) . "
                WHERE {$this->primaryKey} = ?";

        $stmt = $this->query($sql, $values);

        return $stmt !== false;
    }

    /**
     * Elimina registro
     *
     * @param int $id ID del registro
     * @return bool
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->query($sql, [$id]);

        return $stmt !== false;
    }

    /**
     * Cuenta registros
     *
     * @param string|null $where Condición WHERE
     * @param array $params Parámetros
     * @return int
     */
    public function count($where = null, $params = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";

        if ($where) {
            $sql .= " WHERE $where";
        }

        $stmt = $this->query($sql, $params);

        if ($stmt) {
            $result = $stmt->fetch();
            return (int) $result['total'];
        }

        return 0;
    }

    /**
     * Inicia transacción
     */
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }

    /**
     * Confirma transacción
     */
    public function commit() {
        return $this->db->commit();
    }

    /**
     * Revierte transacción
     */
    public function rollback() {
        return $this->db->rollBack();
    }

    /**
     * Sanitiza valor para SQL
     * (Aunque usamos prepared statements, puede ser útil en casos especiales)
     */
    protected function escape($value) {
        return $this->db->quote($value);
    }
}

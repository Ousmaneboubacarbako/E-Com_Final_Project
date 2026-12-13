<?php
namespace Core;

use PDO;
use PDOException;

/**
 * Database Class
 * Handles database connections and queries
 */
class Database
{
    private static $instance = null;
    private $connection;
    private $tablePrefix = '';

    private function __construct()
    {
        $config = include APP_PATH . '/config/database.php';
        $tablePrefix = $config['table_prefix'] ?? '';
        if (!is_string($tablePrefix) || preg_match('/\A[A-Za-z0-9_]*\z/', $tablePrefix) !== 1) {
            throw new \InvalidArgumentException('Database table prefix must contain only letters, numbers, and underscores.');
        }
        $this->tablePrefix = $tablePrefix;
        
        try {
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
            $this->connection = new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Get singleton instance
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Return a safely quoted table name with the configured prefix.
     */
    public function tableName($table)
    {
        if (!is_string($table) || preg_match('/\A[A-Za-z0-9_]+\z/', $table) !== 1) {
            throw new \InvalidArgumentException('Invalid database table name.');
        }

        return '`' . $this->tablePrefix . $table . '`';
    }

    /**
     * Execute a query
     */
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }

    /**
     * Fetch all rows
     */
    public function fetchAll($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Fetch single row
     */
    public function fetch($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Insert and return last insert ID
     */
    public function insert($sql, $params = [])
    {
        $this->query($sql, $params);
        return $this->connection->lastInsertId();
    }

    /**
     * Begin transaction
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit()
    {
        return $this->connection->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback()
    {
        return $this->connection->rollBack();
    }
}

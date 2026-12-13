<?php
namespace Core;

/**
 * Base Model Class
 * All models extend this class
 */
class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find all records
     */
    public function all($orderBy = null, $limit = null)
    {
        $table = $this->tableName();
        $sql = "SELECT * FROM {$table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        return $this->db->fetchAll($sql);
    }

    /**
     * Find record by ID
     */
    public function find($id)
    {
        $table = $this->tableName();
        $sql = "SELECT * FROM {$table} WHERE {$this->primaryKey} = ? LIMIT 1";
        return $this->db->fetch($sql, [$id]);
    }

    /**
     * Find record by column
     */
    public function findBy($column, $value)
    {
        $table = $this->tableName();
        $sql = "SELECT * FROM {$table} WHERE {$column} = ? LIMIT 1";
        return $this->db->fetch($sql, [$value]);
    }

    /**
     * Find all records by column
     */
    public function where($column, $value, $orderBy = null)
    {
        $table = $this->tableName();
        $sql = "SELECT * FROM {$table} WHERE {$column} = ?";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }

        return $this->db->fetchAll($sql, [$value]);
    }

    /**
     * Create new record
     */
    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $table = $this->tableName();
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        return $this->db->insert($sql, array_values($data));
    }

    /**
     * Update record
     */
    public function update($id, $data)
    {
        $table = $this->tableName();
        $fields = [];
        foreach (array_keys($data) as $key) {
            $fields[] = "{$key} = ?";
        }
        $fields = implode(', ', $fields);
        
        $sql = "UPDATE {$table} SET {$fields} WHERE {$this->primaryKey} = ?";
        
        $values = array_values($data);
        $values[] = $id;
        
        $this->db->query($sql, $values);
        return true;
    }

    /**
     * Delete record
     */
    public function delete($id)
    {
        $table = $this->tableName();
        $sql = "DELETE FROM {$table} WHERE {$this->primaryKey} = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Count records
     */
    public function count($where = null, $params = [])
    {
        $table = $this->tableName();
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }

        $result = $this->db->fetch($sql, $params);
        return $result['count'] ?? 0;
    }

    /**
     * Paginate records
     */
    public function paginate($page = 1, $perPage = 12, $where = null, $params = [])
    {
        $offset = ($page - 1) * $perPage;
        $table = $this->tableName();
        $sql = "SELECT * FROM {$table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";

        return $this->db->fetchAll($sql, $params);
    }

    protected function tableName($table = null)
    {
        return $this->db->tableName($table === null ? $this->table : $table);
    }
}

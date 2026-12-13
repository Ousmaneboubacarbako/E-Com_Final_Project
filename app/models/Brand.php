<?php
namespace Models;

use Core\Model;

/**
 * Brand Model
 */
class Brand extends Model
{
    protected $table = 'brands';

    /**
     * Get brand by slug
     */
    public function findBySlug($slug)
    {
        return $this->findBy('slug', $slug);
    }

    /**
     * Get all active brands
     */
    public function getActive()
    {
        return $this->where('is_active', 1, 'name ASC');
    }

    /**
     * Get brand with product count
     */
    public function getAllWithCount()
    {
        $brandsTable = $this->tableName();
        $productsTable = $this->tableName('products');
        $sql = "SELECT b.*, COUNT(p.id) as product_count
                FROM {$brandsTable} b
                LEFT JOIN {$productsTable} p ON b.id = p.brand_id
                GROUP BY b.id
                ORDER BY b.name ASC";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Create slug from name
     */
    public function createSlug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }

    /**
     * Check if slug exists
     */
    public function slugExists($slug, $excludeId = null)
    {
        $table = $this->tableName();
        $sql = "SELECT id FROM {$table} WHERE slug = ?";
        $params = [$slug];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return $result !== false;
    }
}

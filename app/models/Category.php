<?php
namespace Models;

use Core\Model;

/**
 * Category Model
 */
class Category extends Model
{
    protected $table = 'categories';

    /**
     * Get all categories with product count
     */
    public function getAllWithCount()
    {
        $categoriesTable = $this->tableName();
        $productsTable = $this->tableName('products');
        $sql = "SELECT c.*, COUNT(p.id) as product_count
                FROM {$categoriesTable} c
                LEFT JOIN {$productsTable} p ON c.id = p.category_id
                    AND p.image_url IS NOT NULL
                    AND TRIM(p.image_url) <> ''
                GROUP BY c.id
                ORDER BY c.display_order ASC, c.name ASC";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Get category by slug
     */
    public function findBySlug($slug)
    {
        return $this->findBy('slug', $slug);
    }

    public function countProducts($categoryId)
    {
        $productsTable = $this->tableName('products');
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$productsTable}
             WHERE category_id = ?
               AND image_url IS NOT NULL
               AND TRIM(image_url) <> ''",
            [$categoryId]
        );

        return (int)($result['count'] ?? 0);
    }

    /**
     * Get category with products
     */
    public function getWithProducts($id, $limit = null)
    {
        $productsTable = $this->tableName('products');
        $variantsTable = $this->tableName('product_variants');
        $category = $this->find($id);
        
        if (!$category) {
            return null;
        }

        $sql = "SELECT p.*, pv.id as variant_id, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE p.category_id = ?
                  AND p.image_url IS NOT NULL
                  AND TRIM(p.image_url) <> ''
                ORDER BY p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        $category['products'] = $this->db->fetchAll($sql, [$id]);
        
        return $category;
    }
}

<?php
namespace Models;

use Core\Model;

/**
 * Product Model
 */
class Product extends Model
{
    protected $table = 'products';

    /**
     * Get product with category
     */
    public function getWithCategory($id, $variantId = null)
    {
        $productsTable = $this->tableName();
        $categoriesTable = $this->tableName('categories');
        $variantsTable = $this->tableName('product_variants');
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, 
                       pv.id as variant_id, pv.sku, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$categoriesTable} c ON p.category_id = c.id
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE p.id = ?";
        $params = [$id];

        if ($variantId !== null) {
            $sql .= " AND pv.id = ?";
            $params[] = $variantId;
        }

        $sql .= " LIMIT 1";
        
        return $this->db->fetch($sql, $params);
    }

    /**
     * Get product by slug
     */
    public function findBySlug($slug)
    {
        $productsTable = $this->tableName();
        $categoriesTable = $this->tableName('categories');
        $variantsTable = $this->tableName('product_variants');
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug,
                       pv.id as variant_id, pv.sku, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$categoriesTable} c ON p.category_id = c.id
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE p.slug = ?
                LIMIT 1";
        
        return $this->db->fetch($sql, [$slug]);
    }

    /**
     * Get a product and the exact selected variant for cart operations
     */
    public function getCartDetails($productId, $variantId)
    {
        $productsTable = $this->tableName();
        $variantsTable = $this->tableName('product_variants');
        $sql = "SELECT p.id, p.name, p.image_url,
                       pv.id as variant_id, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                INNER JOIN {$variantsTable} pv ON pv.product_id = p.id
                WHERE p.id = ? AND pv.id = ?
                LIMIT 1";

        return $this->db->fetch($sql, [$productId, $variantId]);
    }

    /**
     * Get all products with pagination
     */
    public function getAllWithPagination($page = 1, $perPage = 12, $categoryId = null, $search = null)
    {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $productsTable = $this->tableName();
        $categoriesTable = $this->tableName('categories');
        $variantsTable = $this->tableName('product_variants');
        
        $sql = "SELECT p.*, c.name as category_name, 
                       pv.id as variant_id, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$categoriesTable} c ON p.category_id = c.id
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE p.image_url IS NOT NULL
                  AND TRIM(p.image_url) <> ''";
        
        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }
        
        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        $sql .= " ORDER BY p.created_at DESC LIMIT {$perPage} OFFSET {$offset}";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get featured products
     */
    public function getFeatured($limit = 5)
    {
        $productsTable = $this->tableName();
        $categoriesTable = $this->tableName('categories');
        $variantsTable = $this->tableName('product_variants');
        $sql = "SELECT p.*, c.name as category_name, 
                       pv.id as variant_id, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$categoriesTable} c ON p.category_id = c.id
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE p.is_featured = 1
                  AND p.image_url IS NOT NULL
                  AND TRIM(p.image_url) <> ''
                ORDER BY p.created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }

    /**
     * Get products by category
     */
    public function getByCategory($categoryId, $limit = null)
    {
        $productsTable = $this->tableName();
        $variantsTable = $this->tableName('product_variants');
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

        return $this->db->fetchAll($sql, [$categoryId]);
    }

    /**
     * Search products
     */
    public function search($query, $limit = 20)
    {
        $searchTerm = "%{$query}%";
        $productsTable = $this->tableName();
        $categoriesTable = $this->tableName('categories');
        $variantsTable = $this->tableName('product_variants');
        
        $sql = "SELECT p.*, c.name as category_name, 
                       pv.id as variant_id, pv.price, pv.stock_quantity
                FROM {$productsTable} p
                LEFT JOIN {$categoriesTable} c ON p.category_id = c.id
                LEFT JOIN {$variantsTable} pv ON p.id = pv.product_id
                WHERE (p.name LIKE ? OR p.description LIKE ?)
                  AND p.image_url IS NOT NULL
                  AND TRIM(p.image_url) <> ''
                ORDER BY p.name ASC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $limit]);
    }

    /**
     * Count products
     */
    public function countAll($categoryId = null, $search = null)
    {
        $params = [];
        $productsTable = $this->tableName();
        $sql = "SELECT COUNT(*) as count FROM {$productsTable}
                WHERE image_url IS NOT NULL
                  AND TRIM(image_url) <> ''";
        
        if ($categoryId) {
            $sql .= " AND category_id = ?";
            $params[] = $categoryId;
        }
        
        if ($search) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $result = $this->db->fetch($sql, $params);
        return $result['count'] ?? 0;
    }

    public function createVariant($data)
    {
        $variantsTable = $this->tableName('product_variants');
        return $this->db->insert(
            "INSERT INTO {$variantsTable} (product_id, sku, price, stock_quantity) VALUES (?, ?, ?, ?)",
            [
                $data['product_id'],
                $data['sku'],
                $data['price'],
                $data['stock_quantity']
            ]
        );
    }

    public function updateVariant($id, $price, $stockQuantity)
    {
        $variantsTable = $this->tableName('product_variants');
        return $this->db->query(
            "UPDATE {$variantsTable} SET price = ?, stock_quantity = ? WHERE id = ?",
            [$price, $stockQuantity, $id]
        );
    }

    public function getLowStockVariants($threshold = 5, $limit = 10)
    {
        $limit = max(1, (int)$limit);
        $productsTable = $this->tableName();
        $variantsTable = $this->tableName('product_variants');

        return $this->db->fetchAll(
            "SELECT pv.id AS variant_id, pv.sku, pv.stock_quantity, pv.price,
                    p.id AS product_id, p.name AS product_name
             FROM {$variantsTable} pv
             INNER JOIN {$productsTable} p ON p.id = pv.product_id
             WHERE pv.stock_quantity <= ?
             ORDER BY pv.stock_quantity ASC, p.name ASC
             LIMIT {$limit}",
            [(int)$threshold]
        );
    }

    public function countLowStockVariants($threshold = 5)
    {
        $variantsTable = $this->tableName('product_variants');
        $result = $this->db->fetch(
            "SELECT COUNT(*) AS variant_count
             FROM {$variantsTable}
             WHERE stock_quantity <= ?",
            [(int)$threshold]
        );

        return (int)($result['variant_count'] ?? 0);
    }
}

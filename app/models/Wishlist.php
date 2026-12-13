<?php
namespace Models;

use Core\Model;

/**
 * Customer wishlist model
 */
class Wishlist extends Model
{
    protected $table = 'wishlist';

    public function contains($userId, $productId)
    {
        $table = $this->tableName();
        return (bool)$this->db->fetch(
            "SELECT 1 FROM {$table} WHERE user_id = ? AND product_id = ? LIMIT 1",
            [$userId, $productId]
        );
    }

    public function add($userId, $productId)
    {
        $table = $this->tableName();
        $this->db->query(
            "INSERT IGNORE INTO {$table} (user_id, product_id) VALUES (?, ?)",
            [$userId, $productId]
        );
    }

    public function remove($userId, $productId)
    {
        $table = $this->tableName();
        $this->db->query(
            "DELETE FROM {$table} WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );
    }

    public function getForCustomer($userId)
    {
        $table = $this->tableName();
        $productsTable = $this->tableName('products');
        $variantsTable = $this->tableName('product_variants');
        return $this->db->fetchAll(
            "SELECT p.*, pv.id AS variant_id, pv.price, pv.stock_quantity
             FROM {$table} w
             INNER JOIN {$productsTable} p ON p.id = w.product_id
             LEFT JOIN {$variantsTable} pv ON pv.id = (
                 SELECT MIN(pv2.id)
                 FROM {$variantsTable} pv2
                 WHERE pv2.product_id = p.id
             )
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC",
            [$userId]
        );
    }
}

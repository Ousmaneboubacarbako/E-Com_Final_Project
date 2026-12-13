<?php
namespace Models;

use Core\Model;

/**
 * Product review model
 */
class Review extends Model
{
    protected $table = 'reviews';

    public function getSummary($productId)
    {
        $reviewsTable = $this->tableName();
        return $this->db->fetch(
            "SELECT COUNT(*) AS review_count, COALESCE(ROUND(AVG(rating), 1), 0) AS average_rating
             FROM {$reviewsTable}
             WHERE product_id = ?",
            [$productId]
        );
    }

    public function getForProduct($productId, $limit = 50)
    {
        $reviewsTable = $this->tableName();
        $usersTable = $this->tableName('users');
        return $this->db->fetchAll(
            "SELECT r.*, u.name AS customer_name
             FROM {$reviewsTable} r
             INNER JOIN {$usersTable} u ON u.id = r.user_id
             WHERE r.product_id = ?
             ORDER BY r.updated_at DESC
             LIMIT " . (int)$limit,
            [$productId]
        );
    }

    public function getForCustomer($userId, $productId)
    {
        $table = $this->tableName();
        return $this->db->fetch(
            "SELECT * FROM {$table} WHERE user_id = ? AND product_id = ? LIMIT 1",
            [$userId, $productId]
        );
    }

    public function hasVerifiedPurchase($userId, $productId)
    {
        $ordersTable = $this->tableName('orders');
        $orderItemsTable = $this->tableName('order_items');
        $result = $this->db->fetch(
            "SELECT COUNT(*) AS purchase_count
             FROM {$ordersTable} o
             INNER JOIN {$orderItemsTable} oi ON oi.order_id = o.id
             WHERE o.user_id = ?
               AND oi.product_id = ?
               AND o.payment_status = 'paid'",
            [$userId, $productId]
        );

        return (int)($result['purchase_count'] ?? 0) > 0;
    }

    public function saveForCustomer($userId, $productId, $rating, $review)
    {
        $table = $this->tableName();
        $this->db->query(
            "INSERT INTO {$table} (user_id, product_id, rating, review)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating),
                                     review = VALUES(review),
                                     updated_at = CURRENT_TIMESTAMP",
            [$userId, $productId, $rating, $review]
        );
    }
}

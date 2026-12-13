<?php
namespace Models;

use Core\Model;

/**
 * Order Model
 */
class Order extends Model
{
    protected $table = 'orders';

    /**
     * Create order with items
     */
    public function createOrder($orderData, $items)
    {
        if (
            empty($orderData['payment_reference']) ||
            ($orderData['payment_status'] ?? '') !== 'paid'
        ) {
            return false;
        }

        $existingOrder = $this->findBy('payment_reference', $orderData['payment_reference']);
        if ($existingOrder) {
            return $existingOrder['id'];
        }

        $orderItemsTable = $this->tableName('order_items');
        $variantsTable = $this->tableName('product_variants');
        $this->db->beginTransaction();

        try {
            // Create order
            $orderData['created_at'] = date('Y-m-d H:i:s');
            $orderId = $this->create($orderData);

            // Create order items
            foreach ($items as $item) {
                $this->db->query(
                    "INSERT INTO {$orderItemsTable} (order_id, product_id, variant_id, quantity, price, subtotal) 
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [
                        $orderId,
                        $item['product_id'],
                        $item['variant_id'],
                        $item['quantity'],
                        $item['price'],
                        $item['subtotal']
                    ]
                );

                $stockUpdate = $this->db->query(
                    "UPDATE {$variantsTable}
                     SET stock_quantity = stock_quantity - ?
                     WHERE id = ? AND stock_quantity >= ?",
                    [$item['quantity'], $item['variant_id'], $item['quantity']]
                );

                if ($stockUpdate->rowCount() !== 1) {
                    throw new \RuntimeException('Insufficient stock while saving paid order.');
                }
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollback();
            error_log('Could not save paid order: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get order with items
     */
    public function getWithItems($id)
    {
        $orderItemsTable = $this->tableName('order_items');
        $productsTable = $this->tableName('products');
        $order = $this->find($id);
        
        if (!$order) {
            return null;
        }

        $sql = "SELECT oi.*, p.name as product_name, p.slug as product_slug
                FROM {$orderItemsTable} oi
                LEFT JOIN {$productsTable} p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
        
        $order['items'] = $this->db->fetchAll($sql, [$id]);
        
        return $order;
    }

    /**
     * Get user orders
     */
    public function getUserOrders($userId, $limit = null)
    {
        $ordersTable = $this->tableName();
        $sql = "SELECT * FROM {$ordersTable} WHERE user_id = ? ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        return $this->db->fetchAll($sql, [$userId]);
    }

    /**
     * Update order status
     */
    public function updateStatus($id, $status)
    {
        return $this->update($id, [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Cancel a user's pending order and restore variant stock
     */
    public function cancelPendingForUser($id, $userId)
    {
        $orderItemsTable = $this->tableName('order_items');
        $variantsTable = $this->tableName('product_variants');
        $ordersTable = $this->tableName();
        $order = $this->find($id);

        if (!$order || (int)$order['user_id'] !== (int)$userId || $order['status'] !== 'pending') {
            return false;
        }

        $this->db->beginTransaction();

        try {
            $items = $this->db->fetchAll(
                "SELECT variant_id, quantity FROM {$orderItemsTable} WHERE order_id = ?",
                [$id]
            );

            foreach ($items as $item) {
                $this->db->query(
                    "UPDATE {$variantsTable}
                     SET stock_quantity = stock_quantity + ?
                     WHERE id = ?",
                    [$item['quantity'], $item['variant_id']]
                );
            }

            $this->db->query(
                "UPDATE {$ordersTable}
                 SET status = 'cancelled', updated_at = ?
                 WHERE id = ? AND user_id = ? AND status = 'pending'",
                [date('Y-m-d H:i:s'), $id, $userId]
            );

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    /**
     * Get orders by status
     */
    public function getByStatus($status)
    {
        return $this->where('status', $status, 'created_at DESC');
    }

    /**
     * Get verified sales totals grouped by currency for a date range.
     */
    public function getPaidSalesByPeriod($startDate, $endDate)
    {
        $ordersTable = $this->tableName();
        return $this->db->fetchAll(
            "SELECT currency, COUNT(*) AS order_count, SUM(total_amount) AS revenue
             FROM {$ordersTable}
             WHERE payment_status = 'paid'
               AND status <> 'cancelled'
               AND created_at >= ?
               AND created_at < ?
             GROUP BY currency
             ORDER BY currency",
            [$startDate, $endDate]
        );
    }
}

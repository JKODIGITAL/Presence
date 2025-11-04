<?php
/**
 * Order Model
 */

namespace IndicatorSales\Models;

use PDO;

class Order {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Create new order
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO orders (customer_id, product_id, order_number, payment_method,
                              payment_id, amount, currency, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['customer_id'],
            $data['product_id'],
            $data['order_number'],
            $data['payment_method'],
            $data['payment_id'] ?? null,
            $data['amount'],
            $data['currency'] ?? 'BRL',
            $data['status'] ?? 'pending'
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update order
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];

        $allowedFields = ['payment_id', 'status', 'amount', 'currency'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE orders SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Get order by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT o.*, c.name as customer_name, c.email as customer_email,
                   p.name as product_name, p.duration_days
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN products p ON o.product_id = p.id
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get order by order number
     */
    public function getByOrderNumber($orderNumber) {
        $stmt = $this->db->prepare("
            SELECT o.*, c.name as customer_name, c.email as customer_email,
                   p.name as product_name, p.duration_days
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN products p ON o.product_id = p.id
            WHERE o.order_number = ?
        ");
        $stmt->execute([$orderNumber]);
        return $stmt->fetch();
    }

    /**
     * Get orders by customer ID
     */
    public function getByCustomerId($customerId) {
        $stmt = $this->db->prepare("
            SELECT o.*, p.name as product_name, p.duration_days
            FROM orders o
            LEFT JOIN products p ON o.product_id = p.id
            WHERE o.customer_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all orders with pagination
     */
    public function getAll($limit = 50, $offset = 0, $status = null) {
        $sql = "
            SELECT o.*, c.name as customer_name, c.email as customer_email,
                   p.name as product_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN products p ON o.product_id = p.id
        ";

        $params = [];

        if ($status) {
            $sql .= " WHERE o.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get order statistics
     */
    public function getStatistics() {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_orders,
                SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_revenue
            FROM orders
        ");

        return $stmt->fetch();
    }
}

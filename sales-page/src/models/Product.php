<?php
/**
 * Product Model
 */

namespace IndicatorSales\Models;

use PDO;

class Product {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get product by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if ($product && $product['features']) {
            $product['features'] = json_decode($product['features'], true);
        }

        return $product;
    }

    /**
     * Get all active products
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY price ASC");
        $products = $stmt->fetchAll();

        foreach ($products as &$product) {
            if ($product['features']) {
                $product['features'] = json_decode($product['features'], true);
            }
        }

        return $products;
    }

    /**
     * Create product
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, description, price, duration_days, features, is_active)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $features = is_array($data['features']) ? json_encode($data['features']) : $data['features'];

        $stmt->execute([
            $data['name'],
            $data['description'] ?? '',
            $data['price'],
            $data['duration_days'] ?? 30,
            $features,
            $data['is_active'] ?? 1
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update product
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];

        $allowedFields = ['name', 'description', 'price', 'duration_days', 'features', 'is_active'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                if ($key === 'features' && is_array($value)) {
                    $value = json_encode($value);
                }
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE products SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Delete product (soft delete by setting is_active = 0)
     */
    public function delete($id) {
        $stmt = $this->db->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

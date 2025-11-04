<?php
/**
 * Customer Model
 */

namespace IndicatorSales\Models;

use PDO;

class Customer {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Create or get existing customer by email
     */
    public function createOrGet($email, $name, $phone = null) {
        // Check if customer exists
        $stmt = $this->db->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update customer info
            $this->update($existing['id'], ['name' => $name, 'phone' => $phone]);
            return $existing['id'];
        }

        // Create new customer
        return $this->create(['email' => $email, 'name' => $name, 'phone' => $phone]);
    }

    /**
     * Create new customer
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO customers (email, name, phone, created_at)
            VALUES (?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['email'],
            $data['name'],
            $data['phone'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update customer
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];

        foreach ($data as $key => $value) {
            if (in_array($key, ['email', 'name', 'phone'])) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE customers SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Get customer by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get customer by email
     */
    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Get all customers
     */
    public function getAll($limit = 100, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT * FROM customers
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }
}

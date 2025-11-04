<?php
/**
 * License Model
 */

namespace IndicatorSales\Models;

use PDO;

class License {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Create new license
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO licenses (order_id, customer_id, product_id, indicator_code,
                                license_key, status, expires_at, activated_at, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['order_id'],
            $data['customer_id'],
            $data['product_id'],
            $data['indicator_code'] ?? '',
            $data['license_key'],
            $data['status'] ?? 'pending',
            $data['expires_at'],
            $data['activated_at'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update license
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];

        $allowedFields = ['indicator_code', 'status', 'expires_at', 'activated_at'];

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
        $sql = "UPDATE licenses SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Get license by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT l.*, o.order_number, c.name as customer_name, c.email as customer_email,
                   p.name as product_name
            FROM licenses l
            LEFT JOIN orders o ON l.order_id = o.id
            LEFT JOIN customers c ON l.customer_id = c.id
            LEFT JOIN products p ON l.product_id = p.id
            WHERE l.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get license by license key
     */
    public function getByLicenseKey($licenseKey) {
        $stmt = $this->db->prepare("
            SELECT l.*, o.order_number, c.name as customer_name, c.email as customer_email,
                   p.name as product_name
            FROM licenses l
            LEFT JOIN orders o ON l.order_id = o.id
            LEFT JOIN customers c ON l.customer_id = c.id
            LEFT JOIN products p ON l.product_id = p.id
            WHERE l.license_key = ?
        ");
        $stmt->execute([$licenseKey]);
        return $stmt->fetch();
    }

    /**
     * Get license by order ID
     */
    public function getByOrderId($orderId) {
        $stmt = $this->db->prepare("
            SELECT l.*, o.order_number, c.name as customer_name, c.email as customer_email,
                   p.name as product_name
            FROM licenses l
            LEFT JOIN orders o ON l.order_id = o.id
            LEFT JOIN customers c ON l.customer_id = c.id
            LEFT JOIN products p ON l.product_id = p.id
            WHERE l.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }

    /**
     * Get licenses by customer ID
     */
    public function getByCustomerId($customerId) {
        $stmt = $this->db->prepare("
            SELECT l.*, o.order_number, p.name as product_name
            FROM licenses l
            LEFT JOIN orders o ON l.order_id = o.id
            LEFT JOIN products p ON l.product_id = p.id
            WHERE l.customer_id = ?
            ORDER BY l.created_at DESC
        ");
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all licenses with pagination
     */
    public function getAll($limit = 50, $offset = 0, $status = null) {
        $sql = "
            SELECT l.*, o.order_number, c.name as customer_name, c.email as customer_email,
                   p.name as product_name
            FROM licenses l
            LEFT JOIN orders o ON l.order_id = o.id
            LEFT JOIN customers c ON l.customer_id = c.id
            LEFT JOIN products p ON l.product_id = p.id
        ";

        $params = [];

        if ($status) {
            $sql .= " WHERE l.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY l.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Log license activation
     */
    public function logActivation($licenseId, $indicatorCode) {
        $stmt = $this->db->prepare("
            INSERT INTO license_activations (license_id, indicator_code, ip_address, user_agent, activated_at)
            VALUES (?, ?, ?, ?, NOW())
        ");

        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        return $stmt->execute([
            $licenseId,
            $indicatorCode,
            $ipAddress,
            $userAgent
        ]);
    }

    /**
     * Get activation history for a license
     */
    public function getActivationHistory($licenseId) {
        $stmt = $this->db->prepare("
            SELECT * FROM license_activations
            WHERE license_id = ?
            ORDER BY activated_at DESC
        ");
        $stmt->execute([$licenseId]);
        return $stmt->fetchAll();
    }

    /**
     * Revoke license
     */
    public function revoke($id) {
        return $this->update($id, ['status' => 'revoked']);
    }

    /**
     * Check and update expired licenses
     */
    public function updateExpiredLicenses() {
        $stmt = $this->db->prepare("
            UPDATE licenses
            SET status = 'expired', updated_at = NOW()
            WHERE status = 'active'
            AND expires_at < NOW()
        ");

        return $stmt->execute();
    }

    /**
     * Get license statistics
     */
    public function getStatistics() {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) as total_licenses,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_licenses,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_licenses,
                SUM(CASE WHEN status = 'expired' THEN 1 ELSE 0 END) as expired_licenses,
                SUM(CASE WHEN status = 'revoked' THEN 1 ELSE 0 END) as revoked_licenses
            FROM licenses
        ");

        return $stmt->fetch();
    }
}

<?php
/**
 * License Controller
 * Handles license generation, activation and validation
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/License.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';

use IndicatorSales\Config\Database;
use IndicatorSales\Models\License;
use IndicatorSales\Models\Order;
use IndicatorSales\Models\Product;

class LicenseController {
    private $config;
    private $db;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/config.php';
        $this->db = Database::getConnection();
    }

    /**
     * Generate license for completed order
     */
    public function generateLicenseForOrder($orderId) {
        $orderModel = new Order($this->db);
        $order = $orderModel->getById($orderId);

        if (!$order || $order['status'] !== 'completed') {
            throw new Exception('Invalid order or order not completed');
        }

        // Get product to determine license duration
        $productModel = new Product($this->db);
        $product = $productModel->getById($order['product_id']);

        // Generate license key
        $licenseKey = $this->generateLicenseKey();

        // Calculate expiration date
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . $product['duration_days'] . ' days'));

        // Create license
        $licenseModel = new License($this->db);
        $licenseId = $licenseModel->create([
            'order_id' => $orderId,
            'customer_id' => $order['customer_id'],
            'product_id' => $order['product_id'],
            'indicator_code' => '', // Will be filled when customer submits
            'license_key' => $licenseKey,
            'status' => 'pending',
            'expires_at' => $expiresAt
        ]);

        // Send email to customer (optional)
        $this->sendLicenseEmail($order, $licenseKey);

        return $licenseKey;
    }

    /**
     * Activate license with indicator code
     */
    public function activateLicense($orderNumber, $indicatorCode) {
        header('Content-Type: application/json');

        try {
            // Find order
            $orderModel = new Order($this->db);
            $order = $orderModel->getByOrderNumber($orderNumber);

            if (!$order) {
                throw new Exception('Order not found');
            }

            // Get license
            $licenseModel = new License($this->db);
            $license = $licenseModel->getByOrderId($order['id']);

            if (!$license) {
                throw new Exception('License not found for this order');
            }

            // Update license with indicator code
            $licenseModel->update($license['id'], [
                'indicator_code' => $indicatorCode,
                'status' => 'active',
                'activated_at' => date('Y-m-d H:i:s')
            ]);

            // Log activation
            $licenseModel->logActivation($license['id'], $indicatorCode);

            echo json_encode([
                'success' => true,
                'license_key' => $license['license_key'],
                'expires_at' => $license['expires_at'],
                'message' => 'License activated successfully'
            ]);

        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Validate license
     */
    public function validateLicense($licenseKey, $indicatorCode) {
        header('Content-Type: application/json');

        try {
            $licenseModel = new License($this->db);
            $license = $licenseModel->getByLicenseKey($licenseKey);

            if (!$license) {
                throw new Exception('License not found');
            }

            // Check if license matches indicator code
            if ($license['indicator_code'] !== $indicatorCode) {
                throw new Exception('License does not match indicator code');
            }

            // Check status
            if ($license['status'] === 'revoked') {
                throw new Exception('License has been revoked');
            }

            // Check expiration
            if ($license['status'] === 'expired' || strtotime($license['expires_at']) < time()) {
                // Update status to expired
                $licenseModel->update($license['id'], ['status' => 'expired']);

                throw new Exception('License has expired');
            }

            // License is valid
            echo json_encode([
                'success' => true,
                'valid' => true,
                'expires_at' => $license['expires_at'],
                'days_remaining' => ceil((strtotime($license['expires_at']) - time()) / 86400)
            ]);

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'valid' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Generate unique license key
     */
    private function generateLicenseKey() {
        $config = $this->config['license'];
        $prefix = $config['prefix'];
        $separator = $config['separator'];
        $segments = $config['segments'];
        $segmentLength = $config['key_length'] / $segments;

        $key = $prefix . $separator;
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        for ($i = 0; $i < $segments; $i++) {
            for ($j = 0; $j < $segmentLength; $j++) {
                $key .= $characters[random_int(0, strlen($characters) - 1)];
            }
            if ($i < $segments - 1) {
                $key .= $separator;
            }
        }

        // Ensure uniqueness
        $licenseModel = new License($this->db);
        if ($licenseModel->getByLicenseKey($key)) {
            return $this->generateLicenseKey(); // Recursive retry
        }

        return $key;
    }

    /**
     * Send license email to customer
     */
    private function sendLicenseEmail($order, $licenseKey) {
        // Get customer details
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$order['customer_id']]);
        $customer = $stmt->fetch();

        // Email configuration
        $to = $customer['email'];
        $subject = 'Your Indicator License - Order #' . $order['order_number'];

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                .content { background: #f9fafb; padding: 30px; }
                .license-box { background: white; border: 2px solid #6366f1; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center; }
                .license-key { font-size: 24px; font-weight: bold; color: #6366f1; letter-spacing: 2px; }
                .button { display: inline-block; background: #6366f1; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 Thank You for Your Purchase!</h1>
                </div>
                <div class='content'>
                    <h2>Hello {$customer['name']},</h2>
                    <p>Your payment has been confirmed! Here's your license information:</p>

                    <div class='license-box'>
                        <p><strong>Order Number:</strong> {$order['order_number']}</p>
                        <p><strong>Your License Key:</strong></p>
                        <div class='license-key'>{$licenseKey}</div>
                    </div>

                    <h3>Next Steps:</h3>
                    <ol>
                        <li>Go to the license activation page</li>
                        <li>Enter your order number: <strong>{$order['order_number']}</strong></li>
                        <li>Enter your indicator code</li>
                        <li>Receive your activated license!</li>
                    </ol>

                    <a href='{$this->config['app']['url']}/activate.php' class='button'>Activate License Now</a>

                    <p><strong>Need Help?</strong><br>
                    Contact our support team 24/7 at support@example.com</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2025 Indicator Premium PHP. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        // Headers for HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$this->config['email']['from_name']} <{$this->config['email']['from_address']}>" . "\r\n";

        // Send email (in production, use a proper email service like SendGrid, Mailgun, etc.)
        @mail($to, $subject, $message, $headers);
    }
}

// Handle API requests
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new LicenseController();
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    switch ($action) {
        case 'activate':
            $orderNumber = $_POST['order_number'] ?? '';
            $indicatorCode = $_POST['indicator_code'] ?? '';
            $controller->activateLicense($orderNumber, $indicatorCode);
            break;

        case 'validate':
            $licenseKey = $_POST['license_key'] ?? $_GET['license_key'] ?? '';
            $indicatorCode = $_POST['indicator_code'] ?? $_GET['indicator_code'] ?? '';
            $controller->validateLicense($licenseKey, $indicatorCode);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}

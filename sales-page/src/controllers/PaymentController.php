<?php
/**
 * Payment Controller
 * Handles Stripe and Mercado Pago payment processing
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Product.php';

use IndicatorSales\Config\Database;
use IndicatorSales\Models\Order;
use IndicatorSales\Models\Customer;
use IndicatorSales\Models\Product;

header('Content-Type: application/json');

class PaymentController {
    private $config;
    private $db;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/config.php';
        $this->db = Database::getConnection();
    }

    public function handleRequest() {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        try {
            switch ($action) {
                case 'create_stripe_session':
                    return $this->createStripeSession($input);

                case 'create_mercadopago_preference':
                    return $this->createMercadoPagoPreference($input);

                case 'stripe_webhook':
                    return $this->handleStripeWebhook();

                case 'mercadopago_webhook':
                    return $this->handleMercadoPagoWebhook();

                default:
                    throw new Exception('Invalid action');
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create Stripe Checkout Session
     */
    private function createStripeSession($data) {
        require_once __DIR__ . '/../../vendor/autoload.php'; // Stripe SDK

        \Stripe\Stripe::setApiKey($this->config['stripe']['secret_key']);

        $productId = $data['product_id'];
        $amount = $data['amount'];
        $customer = $data['customer'];

        // Get product details
        $productModel = new Product($this->db);
        $product = $productModel->getById($productId);

        if (!$product) {
            throw new Exception('Product not found');
        }

        // Create or get customer
        $customerModel = new Customer($this->db);
        $customerId = $customerModel->createOrGet($customer['email'], $customer['name'], $customer['phone'] ?? null);

        // Create order
        $orderModel = new Order($this->db);
        $orderNumber = $this->generateOrderNumber();

        $orderId = $orderModel->create([
            'customer_id' => $customerId,
            'product_id' => $productId,
            'order_number' => $orderNumber,
            'payment_method' => 'stripe',
            'amount' => $amount,
            'currency' => 'brl',
            'status' => 'pending'
        ]);

        // Create Stripe Checkout Session
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'brl',
                    'product_data' => [
                        'name' => $product['name'],
                        'description' => $product['description'],
                    ],
                    'unit_amount' => $amount * 100, // Stripe uses cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $this->config['app']['url'] . '/success.php?order=' . $orderNumber,
            'cancel_url' => $this->config['app']['url'] . '/index.php',
            'client_reference_id' => $orderNumber,
            'customer_email' => $customer['email'],
            'metadata' => [
                'order_id' => $orderId,
                'order_number' => $orderNumber,
            ]
        ]);

        // Update order with payment ID
        $orderModel->update($orderId, ['payment_id' => $session->id]);

        echo json_encode([
            'success' => true,
            'checkout_url' => $session->url,
            'order_number' => $orderNumber
        ]);
    }

    /**
     * Create Mercado Pago Preference
     */
    private function createMercadoPagoPreference($data) {
        require_once __DIR__ . '/../../vendor/autoload.php'; // MercadoPago SDK

        $productId = $data['product_id'];
        $amount = $data['amount'];
        $customer = $data['customer'];

        // Get product details
        $productModel = new Product($this->db);
        $product = $productModel->getById($productId);

        if (!$product) {
            throw new Exception('Product not found');
        }

        // Create or get customer
        $customerModel = new Customer($this->db);
        $customerId = $customerModel->createOrGet($customer['email'], $customer['name'], $customer['phone'] ?? null);

        // Create order
        $orderModel = new Order($this->db);
        $orderNumber = $this->generateOrderNumber();

        $orderId = $orderModel->create([
            'customer_id' => $customerId,
            'product_id' => $productId,
            'order_number' => $orderNumber,
            'payment_method' => 'mercadopago',
            'amount' => $amount,
            'currency' => 'brl',
            'status' => 'pending'
        ]);

        // Initialize MercadoPago
        MercadoPago\SDK::setAccessToken($this->config['mercadopago']['access_token']);

        // Create preference
        $preference = new MercadoPago\Preference();

        $item = new MercadoPago\Item();
        $item->title = $product['name'];
        $item->description = $product['description'];
        $item->quantity = 1;
        $item->unit_price = (float)$amount;

        $preference->items = array($item);

        $payer = new MercadoPago\Payer();
        $payer->email = $customer['email'];
        $payer->name = $customer['name'];
        if (!empty($customer['phone'])) {
            $payer->phone = ['area_code' => '', 'number' => $customer['phone']];
        }

        $preference->payer = $payer;

        $preference->external_reference = $orderNumber;
        $preference->back_urls = [
            'success' => $this->config['app']['url'] . '/success.php?order=' . $orderNumber,
            'failure' => $this->config['app']['url'] . '/index.php?payment=failed',
            'pending' => $this->config['app']['url'] . '/pending.php?order=' . $orderNumber
        ];

        $preference->auto_return = 'approved';
        $preference->notification_url = $this->config['app']['url'] . '/webhook-mercadopago.php';

        $preference->save();

        // Update order with payment ID
        $orderModel->update($orderId, ['payment_id' => $preference->id]);

        echo json_encode([
            'success' => true,
            'init_point' => $preference->init_point,
            'order_number' => $orderNumber
        ]);
    }

    /**
     * Handle Stripe Webhook
     */
    private function handleStripeWebhook() {
        require_once __DIR__ . '/../../vendor/autoload.php';

        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $endpoint_secret = $this->config['stripe']['webhook_secret'];

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sig_header, $endpoint_secret
            );
        } catch (\Exception $e) {
            http_response_code(400);
            exit();
        }

        // Handle the event
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleSuccessfulPayment($session->metadata->order_id, 'stripe');
                break;

            case 'payment_intent.payment_failed':
                $session = $event->data->object;
                $this->handleFailedPayment($session->metadata->order_id);
                break;
        }

        http_response_code(200);
    }

    /**
     * Handle MercadoPago Webhook
     */
    private function handleMercadoPagoWebhook() {
        require_once __DIR__ . '/../../vendor/autoload.php';

        MercadoPago\SDK::setAccessToken($this->config['mercadopago']['access_token']);

        $data = json_decode(file_get_contents('php://input'), true);

        if ($data['type'] === 'payment') {
            $payment = MercadoPago\Payment::find_by_id($data['data']['id']);

            if ($payment->status === 'approved') {
                // Find order by external_reference
                $orderModel = new Order($this->db);
                $order = $orderModel->getByOrderNumber($payment->external_reference);

                if ($order) {
                    $this->handleSuccessfulPayment($order['id'], 'mercadopago');
                }
            }
        }

        http_response_code(200);
    }

    /**
     * Handle successful payment
     */
    private function handleSuccessfulPayment($orderId, $paymentMethod) {
        $orderModel = new Order($this->db);
        $orderModel->update($orderId, ['status' => 'completed']);

        // Generate license (will be done in LicenseController)
        require_once __DIR__ . '/LicenseController.php';
        $licenseController = new LicenseController();
        $licenseController->generateLicenseForOrder($orderId);
    }

    /**
     * Handle failed payment
     */
    private function handleFailedPayment($orderId) {
        $orderModel = new Order($this->db);
        $orderModel->update($orderId, ['status' => 'failed']);
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber() {
        return 'ORD-' . strtoupper(bin2hex(random_bytes(8)));
    }
}

// Handle request if called directly
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new PaymentController();
    $controller->handleRequest();
}

<?php
session_start();

// Simple authentication check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../src/config/Database.php';
require_once __DIR__ . '/../../src/models/Order.php';
require_once __DIR__ . '/../../src/models/License.php';
require_once __DIR__ . '/../../src/models/Customer.php';

use IndicatorSales\Config\Database;
use IndicatorSales\Models\Order;
use IndicatorSales\Models\License;
use IndicatorSales\Models\Customer;

$db = Database::getConnection();
$orderModel = new Order($db);
$licenseModel = new License($db);

// Get statistics
$orderStats = $orderModel->getStatistics();
$licenseStats = $licenseModel->getStatistics();

// Update expired licenses
$licenseModel->updateExpiredLicenses();

// Get recent orders and licenses
$recentOrders = $orderModel->getAll(10);
$recentLicenses = $licenseModel->getAll(10);

$config = require __DIR__ . '/../../src/config/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= htmlspecialchars($config['app']['name']) ?></title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: var(--bg-light);
        }

        .admin-header {
            background: white;
            box-shadow: var(--shadow);
            padding: 1rem 0;
            margin-bottom: 2rem;
        }

        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-nav h1 {
            font-size: 1.5rem;
            color: var(--text-dark);
        }

        .admin-nav .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: var(--shadow);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-card-icon.blue {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .stat-card-icon.green {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .stat-card-icon.yellow {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-card-icon.red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .stat-card-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .stat-card-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .section {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .section-header h2 {
            font-size: 1.5rem;
            color: var(--text-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 1rem;
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        tr:hover {
            background: var(--bg-light);
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-completed, .status-active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-expired, .status-revoked {
            background: #f3f4f6;
            color: #4b5563;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container admin-nav">
            <h1><i class="fas fa-chart-line"></i> Admin Dashboard</h1>
            <div class="user-info">
                <span>Bem-vindo, <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></strong></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= number_format($orderStats['total_orders']) ?></div>
                        <div class="stat-card-label">Total de Pedidos</div>
                    </div>
                    <div class="stat-card-icon blue">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= number_format($orderStats['completed_orders']) ?></div>
                        <div class="stat-card-label">Pedidos Concluídos</div>
                    </div>
                    <div class="stat-card-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value">R$ <?= number_format($orderStats['total_revenue'], 2, ',', '.') ?></div>
                        <div class="stat-card-label">Receita Total</div>
                    </div>
                    <div class="stat-card-icon green">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= number_format($licenseStats['active_licenses']) ?></div>
                        <div class="stat-card-label">Licenças Ativas</div>
                    </div>
                    <div class="stat-card-icon blue">
                        <i class="fas fa-key"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-shopping-bag"></i> Pedidos Recentes</h2>
                <a href="orders.php" class="btn btn-primary btn-sm">Ver Todos</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Valor</th>
                        <th>Pagamento</th>
                        <th>Status</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                        <td>
                            <?= htmlspecialchars($order['customer_name']) ?><br>
                            <small><?= htmlspecialchars($order['customer_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($order['product_name']) ?></td>
                        <td>R$ <?= number_format($order['amount'], 2, ',', '.') ?></td>
                        <td><?= ucfirst($order['payment_method']) ?></td>
                        <td>
                            <span class="status-badge status-<?= $order['status'] ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Licenses -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-key"></i> Licenças Recentes</h2>
                <a href="licenses.php" class="btn btn-primary btn-sm">Ver Todas</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Licença</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Código Indicador</th>
                        <th>Status</th>
                        <th>Expira Em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLicenses as $license): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($license['license_key']) ?></code></td>
                        <td>
                            <?= htmlspecialchars($license['customer_name']) ?><br>
                            <small><?= htmlspecialchars($license['customer_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($license['product_name']) ?></td>
                        <td>
                            <?php if ($license['indicator_code']): ?>
                                <code><?= htmlspecialchars($license['indicator_code']) ?></code>
                            <?php else: ?>
                                <em>Não definido</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?= $license['status'] ?>">
                                <?= ucfirst($license['status']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($license['expires_at'])) ?></td>
                        <td>
                            <div class="action-buttons">
                                <?php if ($license['status'] === 'active'): ?>
                                <button class="btn btn-secondary btn-sm" onclick="revokeLicense(<?= $license['id'] ?>)">
                                    <i class="fas fa-ban"></i> Revogar
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function revokeLicense(licenseId) {
            if (!confirm('Tem certeza que deseja revogar esta licença?')) {
                return;
            }

            // Implementation for revoking license
            alert('Funcionalidade de revogação será implementada');
        }
    </script>
</body>
</html>

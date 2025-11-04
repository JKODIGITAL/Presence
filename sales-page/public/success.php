<?php
session_start();
$config = require __DIR__ . '/../src/config/config.php';
$orderNumber = $_GET['order'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Confirmado - <?= htmlspecialchars($config['app']['name']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .success-container {
            max-width: 700px;
            margin: 80px auto;
            padding: 3rem;
            text-align: center;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            animation: scaleIn 0.5s ease-out;
        }

        .success-icon i {
            font-size: 3rem;
            color: white;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        .success-card {
            background: white;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .success-card h1 {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .success-card p {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 2rem;
        }

        .order-info {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 0.5rem;
            margin: 2rem 0;
        }

        .order-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            margin: 1rem 0;
            letter-spacing: 1px;
        }

        .next-steps {
            text-align: left;
            margin: 2rem 0;
        }

        .next-steps h3 {
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .step-item {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: var(--bg-light);
            border-radius: 0.5rem;
        }

        .step-number {
            width: 35px;
            height: 35px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-content h4 {
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .step-content p {
            font-size: 0.95rem;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <div class="success-card">
            <h1>🎉 Pagamento Confirmado!</h1>
            <p>Obrigado pela sua compra. Seu pagamento foi processado com sucesso.</p>

            <div class="order-info">
                <p><strong>Número do Pedido</strong></p>
                <div class="order-number"><?= htmlspecialchars($orderNumber) ?></div>
                <p style="font-size: 0.9rem; color: var(--text-light); margin-top: 1rem;">
                    Guarde este número para ativar sua licença
                </p>
            </div>

            <div class="next-steps">
                <h3><i class="fas fa-list-check"></i> Próximos Passos</h3>

                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Verifique Seu Email</h4>
                        <p>Enviamos uma confirmação com todos os detalhes do seu pedido e instruções de ativação.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Obtenha o Código do Indicador</h4>
                        <p>Acesse seu indicador e copie o código único que ele gera.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Ative Sua Licença</h4>
                        <p>Use o número do pedido acima e o código do indicador na página de ativação.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Comece a Operar</h4>
                        <p>Insira a licença recebida no seu indicador e aproveite todos os recursos premium!</p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
                <a href="activate.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-key"></i> Ativar Licença Agora
                </a>
                <a href="index.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-home"></i> Voltar ao Início
                </a>
            </div>

            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 2px solid var(--border-color);">
                <p style="color: var(--text-light); font-size: 0.9rem;">
                    <i class="fas fa-headset"></i> Precisa de ajuda? Entre em contato com nosso suporte 24/7<br>
                    <a href="mailto:suporte@example.com" style="color: var(--primary-color);">suporte@example.com</a>
                </p>
            </div>
        </div>
    </div>

    <footer class="footer" style="margin-top: 4rem;">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 Indicador Premium PHP. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>

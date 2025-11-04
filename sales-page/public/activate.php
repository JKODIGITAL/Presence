<?php
session_start();
$config = require __DIR__ . '/../src/config/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ativar Licença - <?= htmlspecialchars($config['app']['name']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .activate-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 3rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .activate-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .activate-header i {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .activate-header h1 {
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .activate-header p {
            color: var(--text-light);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .form-group input {
            width: 100%;
            padding: 0.875rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .form-group small {
            display: block;
            margin-top: 0.5rem;
            color: var(--text-light);
            font-size: 0.875rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }

        .license-result {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 0.5rem;
            margin-top: 2rem;
            text-align: center;
        }

        .license-key-display {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            letter-spacing: 2px;
            padding: 1rem;
            background: white;
            border-radius: 0.5rem;
            margin: 1rem 0;
            word-break: break-all;
        }

        .copy-button {
            margin-top: 1rem;
        }

        .steps-guide {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-top: 2rem;
        }

        .steps-guide h3 {
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .steps-guide ol {
            margin-left: 1.5rem;
            color: var(--text-light);
        }

        .steps-guide li {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Simple Header -->
    <header class="header">
        <nav class="nav container">
            <a href="index.php" class="nav-logo">
                <i class="fas fa-chart-line"></i>
                <span>Indicador Premium</span>
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </nav>
    </header>

    <div class="activate-container">
        <div class="activate-header">
            <i class="fas fa-key"></i>
            <h1>Ativar Sua Licença</h1>
            <p>Insira os dados abaixo para ativar sua licença</p>
        </div>

        <div id="activation-form">
            <form id="activateForm" onsubmit="handleActivation(event)">
                <div class="form-group">
                    <label for="order_number">
                        <i class="fas fa-receipt"></i> Número do Pedido
                    </label>
                    <input
                        type="text"
                        id="order_number"
                        name="order_number"
                        placeholder="ORD-XXXXXXXXXX"
                        required
                    >
                    <small>Você recebeu este número por email após a compra</small>
                </div>

                <div class="form-group">
                    <label for="indicator_code">
                        <i class="fas fa-code"></i> Código do Indicador
                    </label>
                    <input
                        type="text"
                        id="indicator_code"
                        name="indicator_code"
                        placeholder="Digite o código do seu indicador"
                        required
                    >
                    <small>O código único do seu indicador instalado</small>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-unlock"></i> Ativar Licença
                </button>
            </form>
        </div>

        <div id="activation-result" style="display: none;"></div>

        <!-- Steps Guide -->
        <div class="steps-guide">
            <h3><i class="fas fa-info-circle"></i> Como Ativar</h3>
            <ol>
                <li>Verifique seu email para encontrar o número do pedido (ORD-...)</li>
                <li>Obtenha o código único do seu indicador instalado</li>
                <li>Preencha os campos acima e clique em "Ativar Licença"</li>
                <li>Copie a licença gerada e insira no seu indicador</li>
            </ol>
        </div>
    </div>

    <script>
        async function handleActivation(event) {
            event.preventDefault();

            const form = event.target;
            const formData = new FormData(form);
            const data = {
                action: 'activate',
                order_number: formData.get('order_number'),
                indicator_code: formData.get('indicator_code')
            };

            // Show loading
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ativando...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('../src/controllers/LicenseController.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data)
                });

                const result = await response.json();

                if (result.success) {
                    showSuccess(result);
                } else {
                    showError(result.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Erro ao processar ativação. Tente novamente.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }

        function showSuccess(result) {
            const formDiv = document.getElementById('activation-form');
            const resultDiv = document.getElementById('activation-result');

            formDiv.style.display = 'none';
            resultDiv.style.display = 'block';

            const expiresDate = new Date(result.expires_at);
            const formattedDate = expiresDate.toLocaleDateString('pt-BR');

            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <strong>Licença Ativada com Sucesso!</strong>
                </div>

                <div class="license-result">
                    <h3>Sua Licença</h3>
                    <div class="license-key-display" id="licenseKey">${result.license_key}</div>

                    <button class="btn btn-primary copy-button" onclick="copyLicense()">
                        <i class="fas fa-copy"></i> Copiar Licença
                    </button>

                    <div style="margin-top: 2rem; color: var(--text-light);">
                        <p><strong>Válida até:</strong> ${formattedDate}</p>
                        <p>${result.message}</p>
                    </div>
                </div>

                <div class="alert alert-info" style="margin-top: 2rem;">
                    <strong>Próximos passos:</strong><br>
                    1. Copie a licença acima<br>
                    2. Cole no campo de licença do seu indicador<br>
                    3. Aproveite todos os recursos premium!
                </div>

                <button class="btn btn-secondary btn-block" onclick="resetForm()">
                    <i class="fas fa-redo"></i> Ativar Outra Licença
                </button>
            `;
        }

        function showError(message) {
            const resultDiv = document.getElementById('activation-result');
            resultDiv.style.display = 'block';

            resultDiv.innerHTML = `
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <strong>Erro:</strong> ${message}
                </div>
            `;

            setTimeout(() => {
                resultDiv.style.display = 'none';
            }, 5000);
        }

        function copyLicense() {
            const licenseKey = document.getElementById('licenseKey').textContent;
            navigator.clipboard.writeText(licenseKey).then(() => {
                const button = event.target.closest('button');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Copiado!';
                button.style.background = '#10b981';

                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.background = '';
                }, 2000);
            });
        }

        function resetForm() {
            document.getElementById('activation-form').style.display = 'block';
            document.getElementById('activation-result').style.display = 'none';
            document.getElementById('activateForm').reset();

            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-unlock"></i> Ativar Licença';
            submitBtn.disabled = false;
        }
    </script>

    <footer class="footer" style="margin-top: 4rem;">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 Indicador Premium PHP. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>

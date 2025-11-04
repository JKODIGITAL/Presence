<?php
session_start();
require_once __DIR__ . '/../src/config/config.php';
$config = require __DIR__ . '/../src/config/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['app']['name']) ?> - Indicador Profissional</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav container">
            <div class="nav-logo">
                <i class="fas fa-chart-line"></i>
                <span>Indicador Premium</span>
            </div>
            <ul class="nav-menu">
                <li><a href="#features">Recursos</a></li>
                <li><a href="#pricing">Preços</a></li>
                <li><a href="#how-it-works">Como Funciona</a></li>
                <li><a href="#testimonials">Depoimentos</a></li>
            </ul>
            <a href="#pricing" class="btn btn-primary">Começar Agora</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    O Indicador Mais Avançado<br>
                    <span class="gradient-text">Para Seus Trades</span>
                </h1>
                <p class="hero-description">
                    Análise técnica profissional em tempo real. Sinais precisos,
                    múltiplos timeframes e suporte completo para suas operações.
                </p>
                <div class="hero-cta">
                    <a href="#pricing" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i> Começar Agora
                    </a>
                    <a href="#how-it-works" class="btn btn-secondary btn-lg">
                        <i class="fas fa-play-circle"></i> Ver Como Funciona
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">5,000+</span>
                        <span class="stat-label">Traders Ativos</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Satisfação</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Suporte</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Recursos Exclusivos</h2>
                <p>Tudo que você precisa para operar com confiança</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Sinais em Tempo Real</h3>
                    <p>Receba alertas instantâneos de oportunidades de entrada e saída baseados em análise técnica avançada.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Análise Inteligente</h3>
                    <p>Algoritmos proprietários analisam múltiplos indicadores técnicos simultaneamente.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Multi-Timeframe</h3>
                    <p>Opere em qualquer período: scalping, day trade ou swing trade com a mesma precisão.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Gerenciamento de Risco</h3>
                    <p>Cálculo automático de stop loss e take profit para proteger seu capital.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Alertas Personalizados</h3>
                    <p>Configure notificações por email, SMS ou telegram para nunca perder uma oportunidade.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Suporte Premium</h3>
                    <p>Equipe especializada disponível 24/7 para te ajudar em qualquer dúvida.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="pricing">
        <div class="container">
            <div class="section-header">
                <h2>Escolha Seu Plano</h2>
                <p>Investimento acessível com retorno garantido</p>
            </div>
            <div class="pricing-grid">
                <!-- Monthly Plan -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Mensal</h3>
                        <div class="price">
                            <span class="currency">R$</span>
                            <span class="amount">97</span>
                            <span class="period">/mês</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Sinais em tempo real</li>
                        <li><i class="fas fa-check"></i> Análise multi-timeframe</li>
                        <li><i class="fas fa-check"></i> Alertas personalizados</li>
                        <li><i class="fas fa-check"></i> Suporte 24/7</li>
                        <li><i class="fas fa-check"></i> Atualizações gratuitas</li>
                        <li><i class="fas fa-check"></i> 1 licença ativa</li>
                    </ul>
                    <button class="btn btn-primary btn-block" onclick="initiatePurchase(1, 97)">
                        Assinar Agora
                    </button>
                </div>

                <!-- Quarterly Plan (Popular) -->
                <div class="pricing-card pricing-card-popular">
                    <div class="popular-badge">Mais Popular</div>
                    <div class="pricing-header">
                        <h3>Trimestral</h3>
                        <div class="price">
                            <span class="currency">R$</span>
                            <span class="amount">247</span>
                            <span class="period">/3 meses</span>
                        </div>
                        <div class="savings">Economize 15%</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Sinais em tempo real</li>
                        <li><i class="fas fa-check"></i> Análise multi-timeframe</li>
                        <li><i class="fas fa-check"></i> Alertas personalizados</li>
                        <li><i class="fas fa-check"></i> Suporte prioritário</li>
                        <li><i class="fas fa-check"></i> Atualizações gratuitas</li>
                        <li><i class="fas fa-check"></i> 2 licenças ativas</li>
                        <li><i class="fas fa-check"></i> <strong>Bônus: Estratégias exclusivas</strong></li>
                    </ul>
                    <button class="btn btn-primary btn-block" onclick="initiatePurchase(2, 247)">
                        Assinar Agora
                    </button>
                </div>

                <!-- Annual Plan -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Anual</h3>
                        <div class="price">
                            <span class="currency">R$</span>
                            <span class="amount">797</span>
                            <span class="period">/ano</span>
                        </div>
                        <div class="savings">Economize 31%</div>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Todos os recursos premium</li>
                        <li><i class="fas fa-check"></i> Análise multi-timeframe</li>
                        <li><i class="fas fa-check"></i> Alertas ilimitados</li>
                        <li><i class="fas fa-check"></i> Suporte VIP dedicado</li>
                        <li><i class="fas fa-check"></i> Atualizações vitalícias</li>
                        <li><i class="fas fa-check"></i> 5 licenças ativas</li>
                        <li><i class="fas fa-check"></i> <strong>Bônus: Curso completo</strong></li>
                        <li><i class="fas fa-check"></i> <strong>Consultoria individual</strong></li>
                    </ul>
                    <button class="btn btn-primary btn-block" onclick="initiatePurchase(3, 797)">
                        Assinar Agora
                    </button>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="payment-methods">
                <p>Formas de pagamento aceitas:</p>
                <div class="payment-icons">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" height="30">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/3f/Mercado_Pago_logo.svg" alt="Mercado Pago" height="30">
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>Como Funciona</h2>
                <p>3 passos simples para começar</p>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Escolha Seu Plano</h3>
                        <p>Selecione o plano que melhor atende suas necessidades e realize o pagamento seguro via Stripe ou Mercado Pago.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Receba Sua Licença</h3>
                        <p>Após a confirmação do pagamento, envie o código do seu indicador e receba instantaneamente sua licença por email.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Comece a Operar</h3>
                        <p>Ative sua licença no indicador e comece a receber sinais profissionais em tempo real.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>O Que Dizem Nossos Clientes</h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "Melhor indicador que já usei. Os sinais são precisos e o suporte é excepcional. Meu win rate aumentou significativamente."
                    </p>
                    <div class="testimonial-author">
                        <strong>Carlos M.</strong>
                        <span>Day Trader</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "Interface intuitiva e sinais confiáveis. Vale cada centavo. Recomendo para traders de todos os níveis."
                    </p>
                    <div class="testimonial-author">
                        <strong>Ana S.</strong>
                        <span>Swing Trader</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "A análise multi-timeframe é incrível. Consigo operar com muito mais segurança agora. Suporte nota 10!"
                    </p>
                    <div class="testimonial-author">
                        <strong>Roberto F.</strong>
                        <span>Scalper Profissional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq">
        <div class="container">
            <div class="section-header">
                <h2>Perguntas Frequentes</h2>
            </div>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Como funciona o sistema de licenciamento?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Após a compra, você receberá um código de licença único. Envie o código do seu indicador através do painel do cliente, e dentro de minutos você receberá a licença ativada por email, válida pelo período contratado.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Posso usar em múltiplos dispositivos?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Sim! Dependendo do plano escolhido, você pode ativar sua licença em 1, 2 ou até 5 dispositivos diferentes simultaneamente.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Existe garantia de devolução?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Sim! Oferecemos garantia incondicional de 7 dias. Se não estiver satisfeito, devolvemos 100% do seu investimento, sem perguntas.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Como recebo suporte técnico?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nossa equipe está disponível 24/7 via email, WhatsApp e Telegram. Planos trimestrais e anuais têm prioridade no atendimento.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>O indicador funciona em qual plataforma?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nosso indicador é compatível com as principais plataformas de trading, incluindo MetaTrader 4, MetaTrader 5, TradingView e plataformas web personalizadas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="cta-final">
        <div class="container">
            <h2>Pronto Para Transformar Seus Resultados?</h2>
            <p>Junte-se a milhares de traders que já estão operando com confiança</p>
            <a href="#pricing" class="btn btn-primary btn-lg">
                <i class="fas fa-rocket"></i> Começar Agora
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Sobre</h4>
                    <p>Indicador profissional para traders que buscam resultados consistentes.</p>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <ul>
                        <li><a href="#features">Recursos</a></li>
                        <li><a href="#pricing">Preços</a></li>
                        <li><a href="#how-it-works">Como Funciona</a></li>
                        <li><a href="activate.php">Ativar Licença</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Suporte</h4>
                    <ul>
                        <li><a href="mailto:suporte@example.com">Email</a></li>
                        <li><a href="#">WhatsApp</a></li>
                        <li><a href="#">Telegram</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Termos de Uso</a></li>
                        <li><a href="#">Política de Privacidade</a></li>
                        <li><a href="#">Política de Reembolso</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Indicador Premium PHP. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Payment Modal -->
    <div id="payment-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Escolha a Forma de Pagamento</h2>
            <div class="payment-options">
                <button class="payment-option" onclick="processPayment('stripe')">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" height="40">
                    <span>Pagar com Stripe</span>
                </button>
                <button class="payment-option" onclick="processPayment('mercadopago')">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/3f/Mercado_Pago_logo.svg" alt="Mercado Pago" height="40">
                    <span>Pagar com Mercado Pago</span>
                </button>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>

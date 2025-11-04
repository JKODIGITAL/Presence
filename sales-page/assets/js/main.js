// Main JavaScript for Indicator Sales Page

// Global variables
let selectedProduct = null;
let selectedAmount = null;

// FAQ Accordion
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Close all FAQ items
            faqItems.forEach(faq => faq.classList.remove('active'));

            // Open clicked item if it wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Modal functionality
    const modal = document.getElementById('payment-modal');
    const closeBtn = document.querySelector('.close');

    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});

// Initiate purchase process
function initiatePurchase(productId, amount) {
    selectedProduct = productId;
    selectedAmount = amount;

    // Show payment method selection modal
    const modal = document.getElementById('payment-modal');
    modal.style.display = 'block';
}

// Process payment with selected method
async function processPayment(method) {
    if (!selectedProduct || !selectedAmount) {
        alert('Erro: Produto não selecionado');
        return;
    }

    // Collect customer information
    const customerData = await collectCustomerInfo();

    if (!customerData) {
        return; // User cancelled
    }

    // Show loading state
    showLoading('Processando pagamento...');

    try {
        if (method === 'stripe') {
            await processStripePayment(customerData);
        } else if (method === 'mercadopago') {
            await processMercadoPagoPayment(customerData);
        }
    } catch (error) {
        console.error('Payment error:', error);
        alert('Erro ao processar pagamento. Por favor, tente novamente.');
        hideLoading();
    }
}

// Collect customer information
async function collectCustomerInfo() {
    // Simple prompt-based collection (you can replace with a nicer modal)
    const name = prompt('Digite seu nome completo:');
    if (!name) return null;

    const email = prompt('Digite seu email:');
    if (!email || !isValidEmail(email)) {
        alert('Email inválido');
        return null;
    }

    const phone = prompt('Digite seu telefone (opcional):') || '';

    return { name, email, phone };
}

// Validate email
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Process Stripe payment
async function processStripePayment(customerData) {
    try {
        const response = await fetch('../src/controllers/PaymentController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'create_stripe_session',
                product_id: selectedProduct,
                amount: selectedAmount,
                customer: customerData
            })
        });

        const data = await response.json();

        if (data.success) {
            // Redirect to Stripe Checkout
            window.location.href = data.checkout_url;
        } else {
            throw new Error(data.message || 'Erro ao criar sessão de pagamento');
        }
    } catch (error) {
        console.error('Stripe error:', error);
        throw error;
    }
}

// Process Mercado Pago payment
async function processMercadoPagoPayment(customerData) {
    try {
        const response = await fetch('../src/controllers/PaymentController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'create_mercadopago_preference',
                product_id: selectedProduct,
                amount: selectedAmount,
                customer: customerData
            })
        });

        const data = await response.json();

        if (data.success) {
            // Redirect to Mercado Pago
            window.location.href = data.init_point;
        } else {
            throw new Error(data.message || 'Erro ao criar preferência de pagamento');
        }
    } catch (error) {
        console.error('MercadoPago error:', error);
        throw error;
    }
}

// Show loading overlay
function showLoading(message = 'Carregando...') {
    let overlay = document.getElementById('loading-overlay');

    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            color: white;
            font-size: 1.2rem;
        `;

        overlay.innerHTML = `
            <div style="text-align: center;">
                <div class="spinner" style="
                    border: 4px solid rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    border-top: 4px solid white;
                    width: 50px;
                    height: 50px;
                    animation: spin 1s linear infinite;
                    margin: 0 auto 20px;
                "></div>
                <p>${message}</p>
            </div>
        `;

        // Add animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(overlay);
    }

    overlay.style.display = 'flex';
}

// Hide loading overlay
function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

// Animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.feature-card, .pricing-card, .testimonial-card, .step');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

# 🚀 Sistema de Vendas e Licenciamento de Indicador PHP

Sistema completo de landing page, processamento de pagamentos (Stripe e Mercado Pago) e gerenciamento de licenças para indicadores PHP.

## 📋 Características

### Frontend
- ✨ Landing page moderna e responsiva
- 🎨 Design profissional com animações suaves
- 📱 100% Mobile-first
- 🎯 Otimizado para conversão
- 💳 Integração com múltiplos métodos de pagamento

### Backend
- 🔐 Sistema de licenciamento robusto
- 💰 Integração com Stripe e Mercado Pago
- 📊 Painel administrativo completo
- 🗄️ Banco de dados MySQL
- 📧 Sistema de emails automáticos
- 🔒 Segurança avançada

### Sistema de Licenças
- 🔑 Geração automática de licenças únicas
- ⏱️ Controle de expiração por período
- 🔄 Ativação por código do indicador
- 📈 Log completo de ativações
- 🚫 Revogação de licenças

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Pagamentos**: Stripe API, Mercado Pago SDK
- **Servidor**: Apache/Nginx

## 📦 Instalação

### Pré-requisitos

```bash
- PHP >= 7.4
- MySQL >= 5.7
- Composer
- Apache/Nginx com mod_rewrite habilitado
```

### Passo 1: Clone o Projeto

```bash
git clone <repository-url>
cd sales-page
```

### Passo 2: Instale as Dependências

```bash
composer install
```

### Passo 3: Configure o Banco de Dados

1. Crie um banco de dados MySQL:
```sql
CREATE DATABASE indicator_sales CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importe o schema:
```bash
mysql -u root -p indicator_sales < database/schema.sql
```

### Passo 4: Configure o Sistema

1. Edite o arquivo `src/config/config.php`:

```php
return [
    'db' => [
        'host' => 'localhost',
        'database' => 'indicator_sales',
        'username' => 'seu_usuario',
        'password' => 'sua_senha',
    ],

    'stripe' => [
        'publishable_key' => 'pk_live_...',
        'secret_key' => 'sk_live_...',
        'webhook_secret' => 'whsec_...',
    ],

    'mercadopago' => [
        'public_key' => 'APP_USR-...',
        'access_token' => 'APP_USR-...',
    ],

    // ... outras configurações
];
```

2. Configure as permissões:
```bash
chmod -R 755 sales-page
chmod -R 777 sales-page/data
```

### Passo 5: Configure o Servidor Web

#### Apache

Certifique-se de que o `mod_rewrite` está habilitado:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Aponte o DocumentRoot para a pasta `public/`:
```apache
<VirtualHost *:80>
    ServerName seu-dominio.com
    DocumentRoot /caminho/para/sales-page/public

    <Directory /caminho/para/sales-page/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name seu-dominio.com;
    root /caminho/para/sales-page/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Passo 6: Configure os Webhooks

#### Stripe Webhook
1. Acesse o painel do Stripe
2. Vá em Developers > Webhooks
3. Adicione endpoint: `https://seu-dominio.com/webhook-stripe.php`
4. Selecione eventos: `checkout.session.completed`, `payment_intent.payment_failed`
5. Copie o webhook secret para o config.php

#### Mercado Pago Webhook
1. Acesse suas integrações no Mercado Pago
2. Configure IPN/Webhook: `https://seu-dominio.com/webhook-mercadopago.php`
3. Copie o webhook secret para o config.php

## 🚀 Uso

### Acesso Administrativo

1. **Login Admin**
   - URL: `https://seu-dominio.com/admin/login.php`
   - Usuário padrão: `admin`
   - Senha padrão: `admin123` (⚠️ ALTERAR IMEDIATAMENTE!)

2. **Alterar senha do admin**:
```sql
UPDATE admin_users
SET password_hash = '$2y$10$NOVA_SENHA_HASH'
WHERE username = 'admin';
```

Para gerar nova hash:
```php
echo password_hash('sua_nova_senha', PASSWORD_DEFAULT);
```

### Fluxo de Venda

1. **Cliente acessa a landing page** → `index.php`
2. **Escolhe um plano e realiza o pagamento** via Stripe ou Mercado Pago
3. **Após confirmação**, recebe email com:
   - Número do pedido
   - Instruções de ativação
4. **Cliente ativa a licença** → `activate.php`
   - Envia número do pedido + código do indicador
   - Recebe licença ativada
5. **Cliente usa a licença** no indicador

### API de Validação de Licença

Para validar uma licença no seu indicador PHP:

```php
// Exemplo de validação
$ch = curl_init('https://seu-dominio.com/src/controllers/LicenseController.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'action' => 'validate',
    'license_key' => 'IND-XXXX-XXXX-XXXX-XXXX',
    'indicator_code' => 'CODIGO_DO_INDICADOR'
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$result = json_decode($response, true);

if ($result['success'] && $result['valid']) {
    echo "Licença válida! Expira em: " . $result['days_remaining'] . " dias";
} else {
    echo "Licença inválida: " . $result['message'];
}
```

## 📊 Estrutura do Projeto

```
sales-page/
├── public/                 # Arquivos públicos
│   ├── index.php          # Landing page principal
│   ├── activate.php       # Página de ativação de licença
│   ├── success.php        # Página de sucesso pós-pagamento
│   ├── admin/             # Painel administrativo
│   │   ├── index.php      # Dashboard
│   │   ├── login.php      # Login admin
│   │   └── logout.php     # Logout
│   └── .htaccess          # Configurações Apache
├── src/
│   ├── config/            # Configurações
│   │   ├── config.php     # Configuração principal
│   │   └── Database.php   # Conexão com banco
│   ├── controllers/       # Controllers
│   │   ├── PaymentController.php
│   │   └── LicenseController.php
│   └── models/            # Models
│       ├── Customer.php
│       ├── Product.php
│       ├── Order.php
│       └── License.php
├── assets/
│   ├── css/               # Estilos
│   ├── js/                # Scripts
│   └── images/            # Imagens
├── database/
│   └── schema.sql         # Schema do banco de dados
├── composer.json          # Dependências PHP
└── README.md             # Este arquivo
```

## 🔒 Segurança

### Recomendações de Produção

1. **SSL/TLS**: Configure certificado SSL (Let's Encrypt gratuito)
2. **Variáveis de Ambiente**: Mova credenciais para variáveis de ambiente
3. **Firewall**: Configure firewall (UFW, iptables)
4. **Backup**: Configure backups automáticos do banco de dados
5. **Monitoramento**: Implemente logs e monitoramento
6. **Rate Limiting**: Configure proteção contra brute force
7. **Atualizações**: Mantenha PHP e dependências atualizadas

### Alterações Obrigatórias

```bash
# 1. Alterar senha do admin
# 2. Configurar chaves reais do Stripe/Mercado Pago
# 3. Configurar email SMTP real
# 4. Habilitar HTTPS
# 5. Alterar URL base no config.php
```

## 📧 Configuração de Email

Para enviar emails transacionais, configure SMTP no `config.php`:

```php
'email' => [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'seu-email@gmail.com',
    'smtp_password' => 'sua-senha-app',
    'smtp_encryption' => 'tls',
],
```

**Recomendação**: Use serviços profissionais como SendGrid, Mailgun ou AWS SES.

## 🐛 Troubleshooting

### Erro de Conexão com Banco
```bash
# Verifique credenciais no config.php
# Verifique se MySQL está rodando:
sudo systemctl status mysql
```

### Erro 500 no Apache
```bash
# Verifique logs:
tail -f /var/log/apache2/error.log

# Verifique permissões:
ls -la sales-page/
```

### Pagamentos não funcionam
```bash
# Verifique se as chaves API estão corretas
# Verifique logs em src/logs/
# Teste webhooks usando Stripe CLI ou Mercado Pago Sandbox
```

## 📈 Melhorias Futuras

- [ ] Sistema de cupons de desconto
- [ ] Planos de assinatura recorrente
- [ ] Dashboard de analytics avançado
- [ ] Sistema de afiliados
- [ ] Suporte a mais gateways de pagamento
- [ ] API REST completa
- [ ] Testes automatizados
- [ ] Docker containerization

## 📄 Licença

Este projeto é proprietário. Todos os direitos reservados.

## 🤝 Suporte

Para dúvidas ou problemas:
- Email: suporte@example.com
- WhatsApp: +55 (11) 99999-9999
- Telegram: @suporte

## 👥 Créditos

Desenvolvido com ❤️ para vendedores de indicadores PHP.

---

**⚠️ Lembre-se**: Este é um sistema financeiro. Teste extensivamente antes de colocar em produção!

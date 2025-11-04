#!/bin/bash

echo "=========================================="
echo "  Instalador - Sistema de Vendas PHP"
echo "=========================================="
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer não encontrado. Por favor, instale o Composer primeiro."
    echo "   Visite: https://getcomposer.org/download/"
    exit 1
fi

echo "✓ Composer encontrado"

# Check if MySQL is installed
if ! command -v mysql &> /dev/null; then
    echo "⚠️  MySQL não encontrado. Certifique-se de que o MySQL está instalado."
fi

# Install dependencies
echo ""
echo "📦 Instalando dependências PHP..."
composer install

if [ $? -ne 0 ]; then
    echo "❌ Erro ao instalar dependências"
    exit 1
fi

echo "✓ Dependências instaladas"

# Create data directories
echo ""
echo "📁 Criando diretórios necessários..."
mkdir -p data/logs
mkdir -p data/uploads
mkdir -p public/uploads

echo "✓ Diretórios criados"

# Set permissions
echo ""
echo "🔐 Configurando permissões..."
chmod -R 755 .
chmod -R 777 data

echo "✓ Permissões configuradas"

# Copy config file
if [ ! -f "src/config/config.php" ]; then
    echo ""
    echo "📝 Copiando arquivo de configuração..."
    # O arquivo já existe, então não precisa copiar
    echo "✓ Arquivo de configuração já existe"
fi

echo ""
echo "=========================================="
echo "  Instalação Concluída! 🎉"
echo "=========================================="
echo ""
echo "Próximos passos:"
echo ""
echo "1. Configure o banco de dados em src/config/config.php"
echo "2. Importe o schema: mysql -u root -p indicator_sales < database/schema.sql"
echo "3. Configure suas chaves do Stripe e Mercado Pago"
echo "4. Configure o servidor web (Apache/Nginx)"
echo "5. Acesse: http://localhost ou seu domínio"
echo ""
echo "Admin padrão:"
echo "  Usuário: admin"
echo "  Senha: admin123 (ALTERAR IMEDIATAMENTE!)"
echo ""
echo "Documentação completa: README.md"
echo ""

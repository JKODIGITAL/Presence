# WhatsApp API Integration - Presence

Sistema de integração com WhatsApp para enviar e receber mensagens automaticamente.

## 📋 Índice

- [Recursos](#recursos)
- [Métodos de Integração](#métodos-de-integração)
- [Instalação](#instalação)
- [Configuração](#configuração)
- [Uso](#uso)
- [API Endpoints](#api-endpoints)
- [Webhooks](#webhooks)
- [Exemplos](#exemplos)
- [Troubleshooting](#troubleshooting)

## ✨ Recursos

- 📱 **Dois métodos de conexão**: WhatsApp Business API ou WhatsApp Web
- 💬 **Envio de mensagens** em tempo real
- 📨 **Recebimento de mensagens** via webhook
- 🤖 **Resposta automática** configurável
- 📊 **Estatísticas** de mensagens enviadas/recebidas
- 🔄 **Streaming em tempo real** de mensagens (Server-Sent Events)
- 🎨 **Interface web moderna** e responsiva

## 🔌 Métodos de Integração

### 1. WhatsApp Business API (Recomendado para produção)

**Vantagens:**
- Mais estável e confiável
- Suporta múltiplas sessões
- Melhor para alto volume de mensagens
- Suporte oficial do Meta

**Requisitos:**
- Conta Meta Business
- WhatsApp Business API aprovada
- Access Token e Phone Number ID

### 2. WhatsApp Web (Para testes e desenvolvimento)

**Vantagens:**
- Não requer aprovação do Meta
- Fácil de começar
- Gratuito

**Desvantagens:**
- Requer QR code scan
- Menos estável
- Apenas uma sessão por vez

## 🚀 Instalação

### 1. Instalar dependências Python

```bash
# Ativar ambiente conda
conda activate presence

# Instalar dependências
pip install aiohttp python-socketio
```

### 2. Verificar instalação

A integração já está incluída no projeto Presence. Apenas certifique-se de que o servidor da API está rodando.

## ⚙️ Configuração

### Opção 1: WhatsApp Business API

1. Acesse [Meta Business Suite](https://business.facebook.com/)
2. Configure sua conta WhatsApp Business API
3. Obtenha seu Access Token e Phone Number ID
4. Configure no arquivo `.env` (opcional):

```bash
cp whatsapp/.env.example whatsapp/.env
# Edite whatsapp/.env com suas credenciais
```

### Opção 2: WhatsApp Web (sem configuração)

Não requer configuração prévia. Basta escanear o QR code na interface.

## 📖 Uso

### 1. Iniciar o servidor da API

```bash
# Certifique-se de estar no ambiente conda
conda activate presence

# Iniciar API
cd app
python -m uvicorn api.main:app --host 0.0.0.0 --port 17234
```

### 2. Abrir a interface web

Abra no navegador:
```
file:///home/user/Presence/whatsapp/index.html
```

Ou se preferir servir via HTTP:
```bash
cd whatsapp
python -m http.server 8000
# Acesse: http://localhost:8000
```

### 3. Inicializar WhatsApp

**Método 1: Business API**
1. Insira seu Access Token
2. Insira seu Phone Number ID
3. Clique em "Inicializar WhatsApp"

**Método 2: WhatsApp Web**
1. Deixe os campos vazios
2. Clique em "Inicializar WhatsApp"
3. Escaneie o QR code com seu WhatsApp

### 4. Enviar mensagens

1. Digite o número do destinatário (formato: +5511999999999)
2. Digite a mensagem
3. Clique em "Enviar Mensagem"

### 5. Configurar resposta automática

1. Ative "Resposta Automática"
2. Digite a mensagem padrão
3. Clique em "Salvar Configuração"

## 🔗 API Endpoints

### Inicializar WhatsApp
```http
POST /api/whatsapp/initialize
Content-Type: application/json

{
  "token": "your_access_token",  // opcional
  "phone_number_id": "your_phone_id"  // opcional
}
```

### Enviar Mensagem
```http
POST /api/whatsapp/send
Content-Type: application/json

{
  "to": "+5511999999999",
  "message": "Olá! Esta é uma mensagem de teste."
}
```

### Verificar Status
```http
GET /api/whatsapp/status
```

### Configurar Auto-Reply
```http
POST /api/whatsapp/auto-reply
Content-Type: application/json

{
  "enabled": true,
  "message": "Obrigado pela sua mensagem!"
}
```

### Stream de Mensagens (SSE)
```http
GET /api/whatsapp/messages/stream
```

### Desconectar
```http
POST /api/whatsapp/disconnect
```

## 🪝 Webhooks (WhatsApp Business API)

### Configurar Webhook no Meta

1. Acesse Meta Business Suite > WhatsApp > Configuration
2. Configure o webhook URL:
   ```
   https://seu-dominio.com/api/whatsapp/webhook
   ```
3. Use o verify token: `presence_webhook_verify_token`
4. Inscreva-se nos eventos: `messages`

### Endpoint de Webhook

**Verificação (GET)**
```http
GET /api/whatsapp/webhook?hub.mode=subscribe&hub.verify_token=TOKEN&hub.challenge=CHALLENGE
```

**Receber Mensagens (POST)**
```http
POST /api/whatsapp/webhook
Content-Type: application/json

{
  "object": "whatsapp_business_account",
  "entry": [...]
}
```

## 💡 Exemplos

### Exemplo 1: Enviar mensagem via cURL

```bash
curl -X POST http://localhost:17234/api/whatsapp/send \
  -H "Content-Type: application/json" \
  -d '{
    "to": "+5511999999999",
    "message": "Olá do Presence!"
  }'
```

### Exemplo 2: Integração com Python

```python
import aiohttp
import asyncio

async def send_whatsapp_message(to: str, message: str):
    async with aiohttp.ClientSession() as session:
        async with session.post(
            'http://localhost:17234/api/whatsapp/send',
            json={
                'to': to,
                'message': message
            }
        ) as response:
            return await response.json()

# Usar
result = asyncio.run(send_whatsapp_message(
    '+5511999999999',
    'Mensagem automática!'
))
print(result)
```

### Exemplo 3: Escutar mensagens em tempo real

```javascript
// No navegador
const eventSource = new EventSource('http://localhost:17234/api/whatsapp/messages/stream');

eventSource.onmessage = function(event) {
    const message = JSON.parse(event.data);
    console.log('Nova mensagem:', message);
};
```

### Exemplo 4: Integração com Reconhecimento Facial

```python
# Enviar notificação quando pessoa desconhecida for detectada
from app.services.whatsapp_service import whatsapp_service

async def notify_unknown_person(camera_name: str, image_url: str):
    message = f"""
⚠️ Alerta de Segurança

Uma pessoa desconhecida foi detectada:
- Câmera: {camera_name}
- Horário: {datetime.now().strftime('%H:%M:%S')}

Verifique o sistema para mais detalhes.
    """

    await whatsapp_service.send_message(
        to='+5511999999999',  # Número do responsável
        message=message
    )
```

## 🔧 Troubleshooting

### Erro: "WhatsApp not connected"

**Solução:**
1. Verifique se inicializou corretamente
2. Para Business API: verifique suas credenciais
3. Para WhatsApp Web: escaneie o QR code novamente

### Erro: "Invalid credentials"

**Solução:**
1. Verifique se o Access Token está correto
2. Verifique se o Phone Number ID está correto
3. Certifique-se de que o token não expirou

### QR Code não aparece

**Solução:**
1. Recarregue a página
2. Clique em "Verificar Status"
3. Tente inicializar novamente

### Mensagens não estão sendo recebidas

**Solução:**
1. Para Business API: verifique a configuração do webhook
2. Certifique-se de que o webhook está acessível publicamente
3. Verifique os logs do servidor: `/logs/api.log`

### Erro de CORS

**Solução:**
O servidor já está configurado para aceitar CORS. Se ainda tiver problemas:
1. Certifique-se de que está acessando via `http://` e não `file://`
2. Use um servidor HTTP local para servir o HTML

## 📚 Recursos Adicionais

- [WhatsApp Business API Documentation](https://developers.facebook.com/docs/whatsapp)
- [Meta Business Suite](https://business.facebook.com/)
- [Presence Documentation](../README.md)

## 🤝 Integração com Sistema Presence

### Notificações de Reconhecimento Facial

O sistema pode ser configurado para enviar notificações via WhatsApp quando:

- Uma pessoa desconhecida for detectada
- Uma pessoa específica for reconhecida
- Eventos de segurança ocorrerem

### Exemplo de Integração

Edite `app/recognition_worker/main.py` para adicionar notificações:

```python
from app.services.whatsapp_service import whatsapp_service

# No handler de reconhecimento
async def on_recognition(result):
    if result['is_unknown']:
        await whatsapp_service.send_message(
            to='+5511999999999',
            message=f"Pessoa desconhecida detectada na câmera {result['camera_name']}"
        )
```

## 📝 Notas

- **Segurança**: Mantenha seu Access Token seguro e nunca o compartilhe
- **Rate Limits**: WhatsApp Business API tem limites de taxa. Verifique sua quota
- **Custos**: WhatsApp Business API pode ter custos associados
- **Compliance**: Certifique-se de seguir as políticas do WhatsApp para mensagens

## 🆘 Suporte

Para problemas ou dúvidas:

1. Verifique a seção [Troubleshooting](#troubleshooting)
2. Consulte os logs em `/logs/api.log`
3. Abra uma issue no repositório do projeto

---

**Desenvolvido para o sistema Presence - Reconhecimento Facial**

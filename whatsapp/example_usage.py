"""
WhatsApp Integration - Example Usage

This file demonstrates how to use the WhatsApp integration
in your Python applications.
"""

import asyncio
import aiohttp
from datetime import datetime
from typing import Optional, Dict, Any


class WhatsAppClient:
    """Simple client for WhatsApp API integration"""

    def __init__(self, api_base_url: str = "http://localhost:17234"):
        self.api_base_url = api_base_url
        self.session: Optional[aiohttp.ClientSession] = None

    async def __aenter__(self):
        self.session = aiohttp.ClientSession()
        return self

    async def __aexit__(self, exc_type, exc_val, exc_tb):
        if self.session:
            await self.session.close()

    async def initialize(
        self,
        access_token: Optional[str] = None,
        phone_number_id: Optional[str] = None
    ) -> Dict[str, Any]:
        """Initialize WhatsApp connection"""
        async with self.session.post(
            f"{self.api_base_url}/api/whatsapp/initialize",
            json={
                "token": access_token,
                "phone_number_id": phone_number_id
            }
        ) as response:
            return await response.json()

    async def send_message(
        self,
        to: str,
        message: str
    ) -> Dict[str, Any]:
        """Send a WhatsApp message"""
        async with self.session.post(
            f"{self.api_base_url}/api/whatsapp/send",
            json={
                "to": to,
                "message": message
            }
        ) as response:
            return await response.json()

    async def get_status(self) -> Dict[str, Any]:
        """Get WhatsApp connection status"""
        async with self.session.get(
            f"{self.api_base_url}/api/whatsapp/status"
        ) as response:
            return await response.json()

    async def configure_auto_reply(
        self,
        enabled: bool,
        message: str
    ) -> Dict[str, Any]:
        """Configure auto-reply"""
        async with self.session.post(
            f"{self.api_base_url}/api/whatsapp/auto-reply",
            json={
                "enabled": enabled,
                "message": message
            }
        ) as response:
            return await response.json()

    async def disconnect(self) -> Dict[str, Any]:
        """Disconnect from WhatsApp"""
        async with self.session.post(
            f"{self.api_base_url}/api/whatsapp/disconnect"
        ) as response:
            return await response.json()


# Example 1: Basic usage - Send a simple message
async def example_send_message():
    """Example: Send a simple WhatsApp message"""
    print("=== Example 1: Send Message ===\n")

    async with WhatsAppClient() as client:
        # Initialize (using WhatsApp Web - no credentials needed)
        print("Initializing WhatsApp...")
        init_result = await client.initialize()
        print(f"Initialization: {init_result}\n")

        # Wait a bit for connection
        await asyncio.sleep(2)

        # Send message
        print("Sending message...")
        result = await client.send_message(
            to="+5511999999999",  # Replace with actual number
            message="Hello from Presence! This is a test message."
        )
        print(f"Result: {result}\n")


# Example 2: Check status and statistics
async def example_check_status():
    """Example: Check WhatsApp connection status"""
    print("=== Example 2: Check Status ===\n")

    async with WhatsAppClient() as client:
        status = await client.get_status()

        print(f"Connected: {status.get('connected')}")
        print(f"Stats: {status.get('stats')}")
        print()


# Example 3: Configure auto-reply
async def example_configure_auto_reply():
    """Example: Configure automatic replies"""
    print("=== Example 3: Configure Auto-Reply ===\n")

    async with WhatsAppClient() as client:
        result = await client.configure_auto_reply(
            enabled=True,
            message="Obrigado pela sua mensagem! Responderemos em breve. 🤖"
        )
        print(f"Auto-reply configured: {result}\n")


# Example 4: Send notification when unknown person detected
async def example_security_notification():
    """
    Example: Send WhatsApp notification when unknown person is detected
    This would be integrated with the recognition system
    """
    print("=== Example 4: Security Notification ===\n")

    async with WhatsAppClient() as client:
        # Simulate unknown person detection
        camera_name = "Entrance Camera"
        timestamp = datetime.now().strftime("%d/%m/%Y %H:%M:%S")

        message = f"""
⚠️ ALERTA DE SEGURANÇA

Uma pessoa desconhecida foi detectada!

📍 Local: {camera_name}
🕐 Horário: {timestamp}

Por favor, verifique o sistema para mais detalhes.
        """.strip()

        result = await client.send_message(
            to="+5511999999999",  # Security team number
            message=message
        )

        print(f"Notification sent: {result}\n")


# Example 5: Send multiple messages with delay
async def example_bulk_messages():
    """Example: Send multiple messages with delay"""
    print("=== Example 5: Bulk Messages ===\n")

    async with WhatsAppClient() as client:
        recipients = [
            "+5511999999999",  # Replace with actual numbers
            "+5511888888888",
        ]

        message = "Esta é uma mensagem automática do sistema Presence."

        for recipient in recipients:
            print(f"Sending to {recipient}...")
            result = await client.send_message(recipient, message)
            print(f"Result: {result.get('success')}")

            # Delay to avoid rate limiting
            await asyncio.sleep(2)

        print()


# Example 6: Integration with face recognition
class RecognitionNotifier:
    """Example class integrating WhatsApp with face recognition"""

    def __init__(self, alert_number: str):
        self.alert_number = alert_number
        self.client = WhatsAppClient()

    async def notify_unknown_person(
        self,
        camera_name: str,
        confidence: float,
        image_url: Optional[str] = None
    ):
        """Send notification when unknown person is detected"""
        timestamp = datetime.now().strftime("%d/%m/%Y %H:%M:%S")

        message = f"""
🚨 PESSOA DESCONHECIDA DETECTADA

📹 Câmera: {camera_name}
🕐 Horário: {timestamp}
📊 Confiança: {confidence:.2%}

Acesse o sistema para visualizar detalhes.
        """.strip()

        if image_url:
            message += f"\n\n🖼️ Imagem: {image_url}"

        async with self.client as client:
            return await client.send_message(
                to=self.alert_number,
                message=message
            )

    async def notify_person_recognized(
        self,
        person_name: str,
        camera_name: str,
        confidence: float
    ):
        """Send notification when specific person is recognized"""
        timestamp = datetime.now().strftime("%d/%m/%Y %H:%M:%S")

        message = f"""
✅ PESSOA RECONHECIDA

👤 Nome: {person_name}
📹 Câmera: {camera_name}
🕐 Horário: {timestamp}
📊 Confiança: {confidence:.2%}
        """.strip()

        async with self.client as client:
            return await client.send_message(
                to=self.alert_number,
                message=message
            )


async def example_recognition_integration():
    """Example: Integration with recognition system"""
    print("=== Example 6: Recognition Integration ===\n")

    notifier = RecognitionNotifier(alert_number="+5511999999999")

    # Simulate unknown person detection
    print("Simulating unknown person detection...")
    await notifier.notify_unknown_person(
        camera_name="Main Entrance",
        confidence=0.85,
        image_url="http://localhost:17234/data/uploads/unknown_123.jpg"
    )

    await asyncio.sleep(2)

    # Simulate known person recognition
    print("Simulating known person recognition...")
    await notifier.notify_person_recognized(
        person_name="João Silva",
        camera_name="Reception",
        confidence=0.95
    )

    print()


# Example 7: Health check and monitoring
async def example_health_monitoring():
    """Example: Monitor WhatsApp connection health"""
    print("=== Example 7: Health Monitoring ===\n")

    async with WhatsAppClient() as client:
        while True:
            status = await client.get_status()

            if not status.get('connected'):
                print("⚠️ WhatsApp disconnected! Attempting to reconnect...")

                # Try to reinitialize
                init_result = await client.initialize()

                if init_result.get('success'):
                    print("✅ Reconnected successfully!")
                else:
                    print(f"❌ Reconnection failed: {init_result.get('error')}")

            else:
                print(f"✅ WhatsApp connected. Stats: {status.get('stats')}")

            # Check every 30 seconds
            await asyncio.sleep(30)


# Main function to run examples
async def main():
    """Run all examples"""
    print("WhatsApp Integration - Example Usage\n")
    print("=" * 50)
    print()

    # Run examples (uncomment the ones you want to test)

    # Basic examples
    # await example_send_message()
    # await example_check_status()
    # await example_configure_auto_reply()

    # Advanced examples
    # await example_security_notification()
    # await example_bulk_messages()
    # await example_recognition_integration()

    # Monitoring (runs indefinitely)
    # await example_health_monitoring()

    print("Choose which example to run by uncommenting it in the main() function")


if __name__ == "__main__":
    try:
        asyncio.run(main())
    except KeyboardInterrupt:
        print("\n\nExiting...")

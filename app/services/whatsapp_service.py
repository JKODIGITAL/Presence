"""
WhatsApp Service
Handles WhatsApp Business API integration for sending and receiving messages
"""

import asyncio
import logging
from typing import Optional, Dict, Any, List
from datetime import datetime
import aiohttp
import json
from queue import Queue
import threading

logger = logging.getLogger(__name__)


class WhatsAppService:
    """Service for WhatsApp Business API integration"""

    def __init__(self):
        self.connected = False
        self.access_token: Optional[str] = None
        self.phone_number_id: Optional[str] = None
        self.business_account_id: Optional[str] = None
        self.webhook_verify_token: str = "presence_webhook_verify_token"

        # Message queues
        self.incoming_messages: Queue = Queue()
        self.message_listeners: List = []

        # Statistics
        self.stats = {
            "received": 0,
            "sent": 0,
            "processed": 0,
            "errors": 0
        }

        # Auto-reply configuration
        self.auto_reply_enabled = False
        self.auto_reply_message = "Olá! Obrigado pela sua mensagem. Responderemos em breve."

        # Session data (for whatsapp-web.js alternative)
        self.qr_code: Optional[str] = None
        self.client_ready = False

        logger.info("WhatsApp Service initialized")

    async def initialize(
        self,
        access_token: Optional[str] = None,
        phone_number_id: Optional[str] = None
    ) -> Dict[str, Any]:
        """
        Initialize WhatsApp connection

        Args:
            access_token: WhatsApp Business API access token
            phone_number_id: Phone number ID from WhatsApp Business

        Returns:
            Dictionary with initialization status
        """
        try:
            self.access_token = access_token
            self.phone_number_id = phone_number_id

            if access_token and phone_number_id:
                # Using WhatsApp Business API (Cloud API)
                is_valid = await self._verify_credentials()

                if is_valid:
                    self.connected = True
                    logger.info("WhatsApp Business API connected successfully")
                    return {
                        "success": True,
                        "message": "Connected to WhatsApp Business API",
                        "type": "business_api"
                    }
                else:
                    return {
                        "success": False,
                        "error": "Invalid credentials",
                        "type": "business_api"
                    }
            else:
                # Using WhatsApp Web (whatsapp-web.js) - requires QR code scan
                # For this implementation, we'll simulate QR code generation
                self.qr_code = await self._generate_qr_code()

                return {
                    "success": True,
                    "message": "QR Code generated. Please scan to connect.",
                    "qr_code": self.qr_code,
                    "type": "web"
                }

        except Exception as e:
            logger.error(f"Error initializing WhatsApp: {e}")
            return {
                "success": False,
                "error": str(e)
            }

    async def _verify_credentials(self) -> bool:
        """Verify WhatsApp Business API credentials"""
        try:
            url = f"https://graph.facebook.com/v18.0/{self.phone_number_id}"
            headers = {
                "Authorization": f"Bearer {self.access_token}"
            }

            async with aiohttp.ClientSession() as session:
                async with session.get(url, headers=headers) as response:
                    if response.status == 200:
                        data = await response.json()
                        logger.info(f"WhatsApp credentials verified: {data}")
                        return True
                    else:
                        logger.error(f"Failed to verify credentials: {response.status}")
                        return False

        except Exception as e:
            logger.error(f"Error verifying credentials: {e}")
            return False

    async def _generate_qr_code(self) -> str:
        """
        Generate QR code for WhatsApp Web connection
        In production, this would use whatsapp-web.js
        For now, returns a placeholder
        """
        # Simulate QR code generation
        await asyncio.sleep(1)

        # In production, integrate with whatsapp-web.js or similar library
        # This is a placeholder QR code data URL
        qr_placeholder = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2ZmZiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LXNpemU9IjE2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+UVIgQ29kZSBQbGFjZWhvbGRlcjwvdGV4dD48L3N2Zz4="

        self.qr_code = qr_placeholder

        # Simulate connection after QR scan (in production, this would be event-driven)
        asyncio.create_task(self._simulate_qr_scan())

        return qr_placeholder

    async def _simulate_qr_scan(self):
        """Simulate QR code scan and connection (for testing)"""
        await asyncio.sleep(5)  # Simulate 5 seconds for user to scan
        self.connected = True
        self.client_ready = True
        logger.info("WhatsApp Web connected (simulated)")

    async def send_message(
        self,
        to: str,
        message: str,
        message_type: str = "text"
    ) -> Dict[str, Any]:
        """
        Send a WhatsApp message

        Args:
            to: Recipient phone number (with country code)
            message: Message text
            message_type: Type of message (text, image, etc.)

        Returns:
            Dictionary with send status
        """
        try:
            if not self.connected:
                return {
                    "success": False,
                    "error": "WhatsApp not connected"
                }

            # Clean phone number
            to_clean = to.replace("+", "").replace("-", "").replace(" ", "")

            if self.access_token and self.phone_number_id:
                # Send via WhatsApp Business API
                result = await self._send_via_business_api(to_clean, message, message_type)
            else:
                # Send via WhatsApp Web
                result = await self._send_via_web(to_clean, message)

            if result["success"]:
                self.stats["sent"] += 1
                logger.info(f"Message sent to {to_clean}")

            return result

        except Exception as e:
            logger.error(f"Error sending message: {e}")
            self.stats["errors"] += 1
            return {
                "success": False,
                "error": str(e)
            }

    async def _send_via_business_api(
        self,
        to: str,
        message: str,
        message_type: str
    ) -> Dict[str, Any]:
        """Send message via WhatsApp Business API"""
        try:
            url = f"https://graph.facebook.com/v18.0/{self.phone_number_id}/messages"
            headers = {
                "Authorization": f"Bearer {self.access_token}",
                "Content-Type": "application/json"
            }

            payload = {
                "messaging_product": "whatsapp",
                "to": to,
                "type": message_type,
                "text": {
                    "body": message
                }
            }

            async with aiohttp.ClientSession() as session:
                async with session.post(url, json=payload, headers=headers) as response:
                    if response.status == 200:
                        data = await response.json()
                        return {
                            "success": True,
                            "message_id": data.get("messages", [{}])[0].get("id"),
                            "data": data
                        }
                    else:
                        error_data = await response.text()
                        logger.error(f"Failed to send message: {response.status} - {error_data}")
                        return {
                            "success": False,
                            "error": f"API error: {response.status}"
                        }

        except Exception as e:
            logger.error(f"Error in Business API send: {e}")
            return {
                "success": False,
                "error": str(e)
            }

    async def _send_via_web(self, to: str, message: str) -> Dict[str, Any]:
        """Send message via WhatsApp Web (simulated)"""
        # In production, this would use whatsapp-web.js
        logger.info(f"Simulating web send to {to}: {message}")

        # Simulate sending
        await asyncio.sleep(0.5)

        return {
            "success": True,
            "message_id": f"web_{datetime.now().timestamp()}",
            "method": "web"
        }

    async def handle_incoming_message(self, message_data: Dict[str, Any]):
        """
        Handle incoming WhatsApp message

        Args:
            message_data: Message data from webhook or client
        """
        try:
            self.stats["received"] += 1

            # Add to incoming queue
            self.incoming_messages.put(message_data)

            # Notify listeners
            for listener in self.message_listeners:
                try:
                    await listener(message_data)
                except Exception as e:
                    logger.error(f"Error in message listener: {e}")

            # Auto-reply if enabled
            if self.auto_reply_enabled:
                sender = message_data.get("from")
                if sender:
                    await self.send_message(
                        to=sender,
                        message=self.auto_reply_message
                    )
                    self.stats["processed"] += 1

            logger.info(f"Incoming message processed from {message_data.get('from')}")

        except Exception as e:
            logger.error(f"Error handling incoming message: {e}")
            self.stats["errors"] += 1

    def add_message_listener(self, listener_func):
        """Add a listener function for incoming messages"""
        self.message_listeners.append(listener_func)

    def remove_message_listener(self, listener_func):
        """Remove a message listener"""
        if listener_func in self.message_listeners:
            self.message_listeners.remove(listener_func)

    def configure_auto_reply(self, enabled: bool, message: str):
        """Configure auto-reply settings"""
        self.auto_reply_enabled = enabled
        self.auto_reply_message = message
        logger.info(f"Auto-reply configured: enabled={enabled}")

    async def disconnect(self) -> Dict[str, Any]:
        """Disconnect from WhatsApp"""
        try:
            self.connected = False
            self.client_ready = False
            self.qr_code = None

            logger.info("WhatsApp disconnected")

            return {
                "success": True,
                "message": "Disconnected successfully"
            }

        except Exception as e:
            logger.error(f"Error disconnecting: {e}")
            return {
                "success": False,
                "error": str(e)
            }

    def get_status(self) -> Dict[str, Any]:
        """Get current WhatsApp connection status"""
        return {
            "connected": self.connected,
            "client_ready": self.client_ready,
            "has_token": self.access_token is not None,
            "has_phone_id": self.phone_number_id is not None,
            "stats": self.stats,
            "auto_reply_enabled": self.auto_reply_enabled
        }

    def get_messages(self, limit: int = 50) -> List[Dict[str, Any]]:
        """Get recent messages from queue"""
        messages = []
        count = 0

        while not self.incoming_messages.empty() and count < limit:
            try:
                messages.append(self.incoming_messages.get_nowait())
                count += 1
            except:
                break

        return messages


# Global instance
whatsapp_service = WhatsAppService()

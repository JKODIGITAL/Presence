"""
WhatsApp API Routes
Endpoints for WhatsApp Business API integration
"""

from fastapi import APIRouter, HTTPException, Request
from fastapi.responses import StreamingResponse, JSONResponse
from pydantic import BaseModel
from typing import Optional, Dict, Any
import logging
import asyncio
import json

from app.services.whatsapp_service import whatsapp_service

logger = logging.getLogger(__name__)

router = APIRouter(prefix="/api/whatsapp", tags=["whatsapp"])


# Request Models
class InitializeRequest(BaseModel):
    token: Optional[str] = None
    phone_number_id: Optional[str] = None


class SendMessageRequest(BaseModel):
    to: str
    message: str
    message_type: str = "text"


class AutoReplyRequest(BaseModel):
    enabled: bool
    message: str


class WebhookVerification(BaseModel):
    hub_mode: str
    hub_challenge: str
    hub_verify_token: str


# Initialize WhatsApp
@router.post("/initialize")
async def initialize_whatsapp(request: InitializeRequest):
    """
    Initialize WhatsApp connection

    - If token and phone_number_id provided: Uses WhatsApp Business API
    - If not provided: Uses WhatsApp Web (requires QR scan)
    """
    try:
        result = await whatsapp_service.initialize(
            access_token=request.token,
            phone_number_id=request.phone_number_id
        )

        return result

    except Exception as e:
        logger.error(f"Error initializing WhatsApp: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Get Status
@router.get("/status")
async def get_whatsapp_status():
    """Get current WhatsApp connection status and statistics"""
    try:
        status = whatsapp_service.get_status()
        return status

    except Exception as e:
        logger.error(f"Error getting status: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Send Message
@router.post("/send")
async def send_message(request: SendMessageRequest):
    """
    Send a WhatsApp message

    Args:
        to: Recipient phone number (with country code, e.g., +5511999999999)
        message: Message text
        message_type: Type of message (default: "text")
    """
    try:
        result = await whatsapp_service.send_message(
            to=request.to,
            message=request.message,
            message_type=request.message_type
        )

        if not result["success"]:
            raise HTTPException(status_code=400, detail=result.get("error", "Failed to send message"))

        return result

    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error sending message: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Configure Auto-Reply
@router.post("/auto-reply")
async def configure_auto_reply(request: AutoReplyRequest):
    """Configure automatic reply settings"""
    try:
        whatsapp_service.configure_auto_reply(
            enabled=request.enabled,
            message=request.message
        )

        return {
            "success": True,
            "message": "Auto-reply configured successfully"
        }

    except Exception as e:
        logger.error(f"Error configuring auto-reply: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Disconnect
@router.post("/disconnect")
async def disconnect_whatsapp():
    """Disconnect from WhatsApp"""
    try:
        result = await whatsapp_service.disconnect()
        return result

    except Exception as e:
        logger.error(f"Error disconnecting: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Get Messages
@router.get("/messages")
async def get_messages(limit: int = 50):
    """Get recent received messages"""
    try:
        messages = whatsapp_service.get_messages(limit=limit)

        return {
            "success": True,
            "count": len(messages),
            "messages": messages
        }

    except Exception as e:
        logger.error(f"Error getting messages: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Server-Sent Events for real-time messages
@router.get("/messages/stream")
async def stream_messages(request: Request):
    """
    Stream incoming messages in real-time using Server-Sent Events
    """
    async def event_generator():
        message_queue = asyncio.Queue()

        async def message_listener(message_data):
            await message_queue.put(message_data)

        # Add listener
        whatsapp_service.add_message_listener(message_listener)

        try:
            while True:
                # Check if client is still connected
                if await request.is_disconnected():
                    break

                try:
                    # Wait for message with timeout
                    message = await asyncio.wait_for(
                        message_queue.get(),
                        timeout=30.0
                    )

                    # Send message as SSE
                    yield f"data: {json.dumps(message)}\n\n"

                except asyncio.TimeoutError:
                    # Send keepalive
                    yield f": keepalive\n\n"

        finally:
            # Remove listener
            whatsapp_service.remove_message_listener(message_listener)

    return StreamingResponse(
        event_generator(),
        media_type="text/event-stream",
        headers={
            "Cache-Control": "no-cache",
            "Connection": "keep-alive",
            "X-Accel-Buffering": "no"
        }
    )


# Webhook for WhatsApp Business API
@router.get("/webhook")
async def webhook_verification(
    hub_mode: str = None,
    hub_challenge: str = None,
    hub_verify_token: str = None
):
    """
    Webhook verification endpoint for WhatsApp Business API
    Used by Meta to verify the webhook URL
    """
    try:
        if hub_mode == "subscribe" and hub_verify_token == whatsapp_service.webhook_verify_token:
            logger.info("Webhook verified successfully")
            return JSONResponse(content=int(hub_challenge))
        else:
            logger.warning("Webhook verification failed")
            raise HTTPException(status_code=403, detail="Verification failed")

    except Exception as e:
        logger.error(f"Error in webhook verification: {e}")
        raise HTTPException(status_code=500, detail=str(e))


@router.post("/webhook")
async def webhook_incoming(request: Request):
    """
    Webhook endpoint for receiving WhatsApp messages
    Called by Meta when a message is received
    """
    try:
        body = await request.json()

        logger.info(f"Webhook received: {body}")

        # Parse WhatsApp webhook data
        if body.get("object") == "whatsapp_business_account":
            entries = body.get("entry", [])

            for entry in entries:
                changes = entry.get("changes", [])

                for change in changes:
                    value = change.get("value", {})

                    # Handle messages
                    if "messages" in value:
                        messages = value["messages"]

                        for message in messages:
                            # Extract message data
                            message_data = {
                                "from": message.get("from"),
                                "id": message.get("id"),
                                "timestamp": message.get("timestamp"),
                                "type": message.get("type"),
                                "text": message.get("text", {}).get("body"),
                                "body": message.get("text", {}).get("body"),
                            }

                            # Handle the message
                            await whatsapp_service.handle_incoming_message(message_data)

                    # Handle status updates
                    if "statuses" in value:
                        statuses = value["statuses"]
                        for status in statuses:
                            logger.info(f"Message status update: {status}")

        return {"success": True}

    except Exception as e:
        logger.error(f"Error processing webhook: {e}")
        # Return 200 to prevent Meta from retrying
        return {"success": False, "error": str(e)}


# Test endpoint
@router.post("/test/send")
async def test_send_message(to: str, message: str):
    """Test endpoint for sending messages"""
    try:
        result = await whatsapp_service.send_message(to=to, message=message)
        return result

    except Exception as e:
        logger.error(f"Error in test send: {e}")
        raise HTTPException(status_code=500, detail=str(e))


# Get QR Code
@router.get("/qr-code")
async def get_qr_code():
    """Get current QR code for WhatsApp Web connection"""
    try:
        if whatsapp_service.qr_code:
            return {
                "success": True,
                "qr_code": whatsapp_service.qr_code
            }
        else:
            return {
                "success": False,
                "message": "No QR code available. Please initialize first."
            }

    except Exception as e:
        logger.error(f"Error getting QR code: {e}")
        raise HTTPException(status_code=500, detail=str(e))

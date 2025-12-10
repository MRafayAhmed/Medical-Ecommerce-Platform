@extends('layouts.seller')

@section('title', 'Messages & Support - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .messages-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
        height: calc(100vh - 200px);
    }

    .conversation-list {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: auto;
    }

    .conversation-item {
        padding: 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .conversation-item:hover {
        background: #f9fafb;
    }

    .conversation-item.active {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
    }

    .conversation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .conversation-name {
        font-weight: 700;
        color: #1f2937;
    }

    .conversation-time {
        font-size: 0.75rem;
        color: #9ca3af;
    }

    .conversation-preview {
        color: #6b7280;
        font-size: 0.9rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-window {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        padding: 1.5rem;
        border-bottom: 2px solid #f3f4f6;
        font-weight: 700;
        font-size: 1.1rem;
        color: #1f2937;
    }

    .chat-messages {
        flex: 1;
        padding: 1.5rem;
        overflow-y: auto;
    }

    .message {
        margin-bottom: 1rem;
        display: flex;
        gap: 0.75rem;
    }

    .message.received {
        justify-content: flex-start;
    }

    .message.sent {
        justify-content: flex-end;
    }

    .message-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
    }

    .message.received .message-bubble {
        background: #f3f4f6;
        color: #1f2937;
    }

    .message.sent .message-bubble {
        background: #3b82f6;
        color: white;
    }

    .chat-input {
        padding: 1.5rem;
        border-top: 2px solid #f3f4f6;
        display: flex;
        gap: 1rem;
    }

    .chat-input input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
    }

    .btn-send {
        padding: 0.75rem 1.5rem;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .messages-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1 class="page-title">💬 Messages & Support</h1>

<div class="messages-container">
    <div class="conversation-list">
        <div class="conversation-item active">
            <div class="conversation-header">
                <span class="conversation-name">John Smith</span>
                <span class="conversation-time">10:30 AM</span>
            </div>
            <div class="conversation-preview">When will my order be delivered?</div>
        </div>

        <div class="conversation-item">
            <div class="conversation-header">
                <span class="conversation-name">Sarah Johnson</span>
                <span class="conversation-time">Yesterday</span>
            </div>
            <div class="conversation-preview">Thank you for the quick delivery!</div>
        </div>

        <div class="conversation-item">
            <div class="conversation-header">
                <span class="conversation-name">Michael Brown</span>
                <span class="conversation-time">2 days ago</span>
            </div>
            <div class="conversation-preview">Do you have this in stock?</div>
        </div>

        <div class="conversation-item">
            <div class="conversation-header">
                <span class="conversation-name">Support Team</span>
                <span class="conversation-time">Dec 5</span>
            </div>
            <div class="conversation-preview">Your support ticket has been resolved.</div>
        </div>
    </div>

    <div class="chat-window">
        <div class="chat-header">John Smith</div>
        
        <div class="chat-messages">
            <div class="message received">
                <div class="message-bubble">
                    Hi, I ordered Paracetamol yesterday. When will it be delivered?
                </div>
            </div>

            <div class="message sent">
                <div class="message-bubble">
                    Hello! Your order #ORD-2834 is being packed and will be shipped today. Expected delivery is within 2-3 business days.
                </div>
            </div>

            <div class="message received">
                <div class="message-bubble">
                    Great! Can you provide tracking information?
                </div>
            </div>

            <div class="message sent">
                <div class="message-bubble">
                    Sure! Once shipped, you'll receive tracking details via email and SMS.
                </div>
            </div>
        </div>

        <div class="chat-input">
            <input type="text" placeholder="Type your message...">
            <button class="btn-send">Send</button>
        </div>
    </div>
</div>

@endsection

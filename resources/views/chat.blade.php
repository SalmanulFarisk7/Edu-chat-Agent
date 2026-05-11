<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EduHelper - An AI chatbot that helps students learn about Solar System, Fractions, and Water Cycle.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EduHelper — AI Study Buddy</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ── CSS Reset & Variables ──────────────────────────────── */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0f0f1a;
            --bg-secondary: #1a1a2e;
            --bg-card: #16213e;
            --bg-input: #1a1a2e;
            --accent-primary: #6c63ff;
            --accent-secondary: #e94560;
            --accent-gradient: linear-gradient(135deg, #6c63ff 0%, #e94560 100%);
            --text-primary: #e8e8f0;
            --text-secondary: #9898b0;
            --text-muted: #6868a0;
            --bubble-user: linear-gradient(135deg, #6c63ff 0%, #7f78ff 100%);
            --bubble-bot: #1e2a4a;
            --border: rgba(108, 99, 255, 0.15);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(108, 99, 255, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(233, 69, 96, 0.06) 0%, transparent 50%);
        }

        /* ── Chat Container ────────────────────────────────────── */
        .chat-container {
            width: 100%;
            max-width: 520px;
            height: 92vh;
            max-height: 760px;
            display: flex;
            flex-direction: column;
            background: var(--bg-secondary);
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow), 0 0 80px rgba(108, 99, 255, 0.05);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Header ────────────────────────────────────────────── */
        .chat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 1.5rem;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        }

        .header-info h1 {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .header-info p {
            font-size: 0.72rem;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .status-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #4ade80;
            border-radius: 50%;
            margin-right: 4px;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50%      { opacity: 0.4; }
        }

        .btn-clear {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: 0.4rem 0.75rem;
            border-radius: 8px;
            font-size: 0.72rem;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-clear:hover {
            background: rgba(233, 69, 96, 0.1);
            border-color: var(--accent-secondary);
            color: var(--accent-secondary);
        }

        /* ── Messages Area ─────────────────────────────────────── */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            scroll-behavior: smooth;
        }

        .chat-messages::-webkit-scrollbar {
            width: 4px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: rgba(108, 99, 255, 0.2);
            border-radius: 4px;
        }

        /* ── Message Bubbles ───────────────────────────────────── */
        .message {
            display: flex;
            gap: 0.5rem;
            max-width: 85%;
            animation: msgIn 0.35s ease-out;
        }

        @keyframes msgIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message.bot {
            align-self: flex-start;
        }

        .msg-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .message.user .msg-avatar {
            background: rgba(108, 99, 255, 0.2);
        }

        .message.bot .msg-avatar {
            background: rgba(233, 69, 96, 0.15);
        }

        .msg-content {
            padding: 0.8rem 1rem;
            border-radius: var(--radius);
            font-size: 0.88rem;
            line-height: 1.55;
            position: relative;
        }

        .message.user .msg-content {
            background: var(--bubble-user);
            color: #fff;
            border-bottom-right-radius: 4px;
        }

        .message.bot .msg-content {
            background: var(--bubble-bot);
            color: var(--text-primary);
            border-bottom-left-radius: 4px;
            border: 1px solid var(--border);
        }

        .msg-time {
            font-size: 0.62rem;
            color: var(--text-muted);
            margin-top: 4px;
            text-align: right;
        }

        .message.bot .msg-time {
            text-align: left;
        }

        /* ── Typing Indicator ──────────────────────────────────── */
        .typing-indicator {
            display: none;
            align-self: flex-start;
            gap: 0.5rem;
            max-width: 85%;
            animation: msgIn 0.35s ease-out;
        }

        .typing-indicator.active {
            display: flex;
        }

        .typing-dots {
            padding: 0.8rem 1.2rem;
            background: var(--bubble-bot);
            border-radius: var(--radius);
            border-bottom-left-radius: 4px;
            border: 1px solid var(--border);
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .typing-dots span {
            width: 7px;
            height: 7px;
            background: var(--text-muted);
            border-radius: 50%;
            animation: bounce 1.4s ease-in-out infinite;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 60%, 100% { transform: translateY(0); }
            30%            { transform: translateY(-6px); }
        }

        /* ── Welcome Card ──────────────────────────────────────── */
        .welcome-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            margin: auto 0;
        }

        .welcome-card .emoji {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
        }

        .welcome-card h2 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-card p {
            font-size: 0.82rem;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .topic-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
        }

        .chip {
            padding: 0.4rem 0.85rem;
            background: rgba(108, 99, 255, 0.1);
            border: 1px solid rgba(108, 99, 255, 0.2);
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--accent-primary);
            cursor: pointer;
            transition: var(--transition);
            font-family: inherit;
        }

        .chip:hover {
            background: rgba(108, 99, 255, 0.2);
            transform: translateY(-1px);
        }

        /* ── Input Area ────────────────────────────────────────── */
        .chat-input {
            padding: 1rem 1.25rem;
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            display: flex;
            gap: 0.75rem;
            align-items: flex-end;
        }

        .chat-input textarea {
            flex: 1;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.88rem;
            resize: none;
            max-height: 100px;
            outline: none;
            transition: var(--transition);
            line-height: 1.4;
        }

        .chat-input textarea::placeholder {
            color: var(--text-muted);
        }

        .chat-input textarea:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        }

        .btn-send {
            width: 44px;
            height: 44px;
            background: var(--accent-gradient);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .btn-send:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(108, 99, 255, 0.4);
        }

        .btn-send:active {
            transform: scale(0.95);
        }

        .btn-send:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* ── Responsive ────────────────────────────────────────── */
        @media (max-width: 560px) {
            body { padding: 0; }
            .chat-container {
                max-width: 100%;
                height: 100vh;
                max-height: 100vh;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="chat-container" id="chatContainer">
    <!-- ── Header ──────────────────────────────────────────── -->
    <div class="chat-header">
        <div class="header-left">
            <div class="avatar">🎓</div>
            <div class="header-info">
                <h1>EduHelper</h1>
                <p><span class="status-dot"></span>AI Study Buddy</p>
            </div>
        </div>
        <button class="btn-clear" id="btnClear" title="Clear chat history">
            🗑 Clear
        </button>
    </div>

    <!-- ── Messages ────────────────────────────────────────── -->
    <div class="chat-messages" id="chatMessages">

        {{-- If no messages exist, show the welcome card --}}
        @if(empty($messages))
            <div class="welcome-card" id="welcomeCard">
                <div class="emoji">📚</div>
                <h2>Welcome to EduHelper!</h2>
                <p>I can help you learn about these topics. Click one to get started!</p>
                <div class="topic-chips">
                    <button class="chip" onclick="sendQuickQuestion('Tell me about the Solar System')">🪐 Solar System</button>
                    <button class="chip" onclick="sendQuickQuestion('How do I add fractions?')">🔢 Fractions</button>
                    <button class="chip" onclick="sendQuickQuestion('Explain the Water Cycle')">💧 Water Cycle</button>
                </div>
            </div>
        @else
            {{-- Render existing messages from session --}}
            @foreach($messages as $msg)
                <div class="message {{ $msg['role'] === 'user' ? 'user' : 'bot' }}">
                    <div class="msg-avatar">
                        {{ $msg['role'] === 'user' ? '👤' : '🎓' }}
                    </div>
                    <div>
                        <div class="msg-content">{{ $msg['content'] }}</div>
                        <div class="msg-time">{{ $msg['time'] }}</div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Typing indicator (hidden by default) --}}
        <div class="typing-indicator" id="typingIndicator">
            <div class="msg-avatar" style="background: rgba(233, 69, 96, 0.15);">🎓</div>
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <!-- ── Input ───────────────────────────────────────────── -->
    <div class="chat-input">
        <textarea
            id="messageInput"
            placeholder="Ask about Solar System, Fractions, or Water Cycle…"
            rows="1"
            maxlength="500"
        ></textarea>
        <button class="btn-send" id="btnSend" title="Send message">
            ➤
        </button>
    </div>
</div>

<script>
    // ── DOM Elements ──────────────────────────────────────────
    const chatMessages  = document.getElementById('chatMessages');
    const messageInput  = document.getElementById('messageInput');
    const btnSend       = document.getElementById('btnSend');
    const btnClear      = document.getElementById('btnClear');
    const typingIndicator = document.getElementById('typingIndicator');
    const welcomeCard   = document.getElementById('welcomeCard');

    // CSRF token for POST requests (Laravel requirement)
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // ── Auto-resize textarea ──────────────────────────────────
    messageInput.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
    });

    // ── Send on Enter (Shift+Enter for new line) ──────────────
    messageInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // ── Send button click ─────────────────────────────────────
    btnSend.addEventListener('click', sendMessage);

    // ── Clear button click ────────────────────────────────────
    btnClear.addEventListener('click', clearChat);

    // ── Main send function ────────────────────────────────────
    async function sendMessage() {
        const text = messageInput.value.trim();
        if (!text) return;

        // Remove welcome card if it exists
        if (welcomeCard) welcomeCard.remove();

        // Add user message to UI
        appendMessage('user', text);

        // Clear input
        messageInput.value = '';
        messageInput.style.height = 'auto';
        btnSend.disabled = true;

        // Show typing indicator
        typingIndicator.classList.add('active');
        scrollToBottom();

        try {
            // Send POST request to the server
            const response = await fetch('{{ route("chat.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await response.json();

            // Hide typing indicator
            typingIndicator.classList.remove('active');

            if (data.success) {
                // Add bot response to UI
                appendMessage('bot', data.reply);
            } else {
                appendMessage('bot', data.reply || 'Sorry, something went wrong.');
            }
        } catch (error) {
            typingIndicator.classList.remove('active');
            appendMessage('bot', 'Connection error. Please check your internet and try again.');
            console.error('Chat error:', error);
        }

        btnSend.disabled = false;
        messageInput.focus();
    }

    // ── Quick question from topic chips ───────────────────────
    function sendQuickQuestion(question) {
        messageInput.value = question;
        sendMessage();
    }

    // ── Append message bubble to chat ─────────────────────────
    function appendMessage(role, content) {
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
        });

        const msgDiv = document.createElement('div');
        msgDiv.className = `message ${role === 'user' ? 'user' : 'bot'}`;
        msgDiv.innerHTML = `
            <div class="msg-avatar">${role === 'user' ? '👤' : '🎓'}</div>
            <div>
                <div class="msg-content">${escapeHtml(content)}</div>
                <div class="msg-time">${time}</div>
            </div>
        `;

        // Insert before typing indicator
        chatMessages.insertBefore(msgDiv, typingIndicator);
        scrollToBottom();
    }

    // ── Clear chat history ────────────────────────────────────
    async function clearChat() {
        try {
            await fetch('{{ route("chat.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            // Reload the page to show the welcome card again
            window.location.reload();
        } catch (error) {
            console.error('Clear chat error:', error);
        }
    }

    // ── Scroll to bottom of messages ──────────────────────────
    function scrollToBottom() {
        requestAnimationFrame(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        });
    }

    // ── Escape HTML to prevent XSS ────────────────────────────
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ── Auto-scroll on page load if messages exist ────────────
    scrollToBottom();
</script>

</body>
</html>

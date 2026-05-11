# 🎓 EduHelper — AI Educational Chat Agent

A **beginner-friendly** Laravel chatbot that uses OpenAI (via the [LarAgent](https://github.com/MaestroError/LarAgent) package) to answer student questions about **three topics only**:

| Topic | Examples |
|-------|---------|
| 🪐 **Solar System** | Planets, orbits, sun, moon, space facts |
| 🔢 **Fractions** | Adding, subtracting, simplifying fractions |
| 💧 **Water Cycle** | Evaporation, condensation, precipitation |

Any off-topic question gets the response:
> *"I can only help with Solar System, Fractions, or Water Cycle for now."*

---

## 📁 Project Structure

```
edu-chat-agent/
├── app/
│   ├── AiAgents/
│   │   └── EduHelperAgent.php      ← AI agent (system prompt + config)
│   └── Http/Controllers/
│       └── ChatController.php      ← Handles chat requests
├── config/
│   └── laragent.php                ← LarAgent provider configuration
├── resources/views/
│   └── chat.blade.php              ← Chat UI (single-file Blade)
├── routes/
│   └── web.php                     ← Route definitions
├── .env                            ← Environment variables (API key here)
└── README.md                       ← You are here
```

---

## 🚀 Quick Start

### Prerequisites
- **PHP 8.3+**
- **Composer**
- **OpenAI API Key** → [Get one here](https://platform.openai.com/api-keys)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/your-username/edu-chat-agent.git
cd edu-chat-agent

# 2. Install PHP dependencies
composer install

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Add your OpenAI API key
# Open .env and set:
#   OPENAI_API_KEY=sk-your-actual-key-here

# 5. Run the development server
php artisan serve
```

### Open in browser
Visit **http://127.0.0.1:8000/chat**

---

## 🏗️ Architecture Overview

### How It Works (Simple Flow)

```
User types message
       ↓
POST /chat  →  ChatController::send()
       ↓
EduHelperAgent::for(sessionId)->respond(message)
       ↓
LarAgent sends message + system prompt to OpenAI API
       ↓
AI response returned → stored in session → sent as JSON
       ↓
JavaScript renders the bot reply in the chat UI
```

### Key Files Explained

| File | Purpose |
|------|---------|
| `EduHelperAgent.php` | Defines the AI's personality, allowed topics, and rejection message via the `instructions()` method |
| `ChatController.php` | Receives user messages, passes them to the agent, and returns JSON responses |
| `chat.blade.php` | Single-file Blade template with HTML + CSS + JavaScript for the chat interface |
| `web.php` | Three routes: show chat page, send message, clear history |
| `laragent.php` | Configuration for LarAgent — API keys, model settings, providers |

### Session-Based Memory

- **LarAgent** stores conversation history in Laravel's session (`$history = 'session'`)
- **ChatController** also stores a simple message array in the session for rendering the UI
- No database needed — everything lives in file-based sessions

---

## ⚙️ Configuration

### Environment Variables

| Variable | Description | Required |
|----------|-------------|----------|
| `OPENAI_API_KEY` | Your OpenAI API key | ✅ Yes |
| `SESSION_DRIVER` | Set to `file` (default) | Pre-configured |
| `CACHE_STORE` | Set to `file` (default) | Pre-configured |

### Changing the AI Model

Edit `app/AiAgents/EduHelperAgent.php`:

```php
// Current (fast + cheap):
protected $model = 'gpt-4.1-nano';

// Alternative (smarter but slower):
protected $model = 'gpt-4.1-mini';
```

---

## 💬 Example Chat Flow

```
Student: Hello!
Bot:     Hi there! 👋 I'm EduHelper, your study buddy. I can help you
         learn about the Solar System, Fractions, and the Water Cycle.
         What would you like to know?

Student: How many planets are in the solar system?
Bot:     There are 8 planets in our solar system: Mercury, Venus, Earth,
         Mars, Jupiter, Saturn, Uranus, and Neptune. They all orbit
         around the Sun!

Student: How do I add 1/3 + 1/4?
Bot:     To add 1/3 + 1/4, find a common denominator (12).
         Convert: 4/12 + 3/12 = 7/12. The answer is 7/12!

Student: Who is the president of the USA?
Bot:     I can only help with Solar System, Fractions, or Water Cycle for now.
```

---

## 🎥 Demo Video Tips

If recording a demo:

1. **Start the server**: `php artisan serve`
2. **Open the chat**: Navigate to `http://127.0.0.1:8000/chat`
3. **Show the welcome screen** with the topic chips
4. **Ask one question per topic** (Solar System, Fractions, Water Cycle)
5. **Ask an off-topic question** to demonstrate the rejection message
6. **Show the conversation memory** — ask a follow-up referencing a previous answer
7. **Clear the chat** to show the reset functionality
8. **Briefly show the code** — highlight `EduHelperAgent.php` (the instructions method)

---

## 🧪 Self-Check Validation

| Check | Status |
|-------|--------|
| Only 3 topics accepted | ✅ Enforced via system prompt |
| Exact rejection message | ✅ Hardcoded in instructions |
| Responses under 60 words | ✅ Instructed in system prompt |
| Session memory works | ✅ `$history = 'session'` |
| Runs with `php artisan serve` | ✅ No database needed |
| Beginner-friendly code | ✅ Fully commented |

---

## 📦 Tech Stack

- **Laravel 13** — PHP web framework
- **LarAgent 1.4** — AI agent framework for Laravel
- **OpenAI GPT-4.1-nano** — Language model
- **Vanilla CSS + JavaScript** — No frontend build tools required for the chat UI

---

## 📄 License

MIT — Feel free to use this for learning and interviews!

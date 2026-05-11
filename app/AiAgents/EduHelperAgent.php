<?php

namespace App\AiAgents;

use LarAgent\Agent;

/**
 * EduHelperAgent - Educational AI Chatbot
 *
 * This agent answers questions ONLY about:
 * 1. Solar System
 * 2. Fractions
 * 3. Water Cycle
 *
 * It uses session-based chat history so students can have
 * a continuous conversation within the same browser session.
 *
 * LarAgent convention:
 * - Extend the Agent base class
 * - Define properties like $model, $history, $provider
 * - Override instructions() to set the system prompt
 * - Override prompt() to pre-process user messages (optional)
 */
class EduHelperAgent extends Agent
{
    // ── Model Configuration ─────────────────────────────────────────

    /** @var string The OpenAI model to use (nano = fast + cheap) */
    protected $model = 'llama-3.3-70b-versatile';

    /** @var string LarAgent provider name (maps to config/laragent.php providers) */
    protected $provider = 'groq';

    // ── Chat History ────────────────────────────────────────────────

    /**
     * Store chat history in Laravel's session.
     * This means the conversation persists across HTTP requests
     * for the same browser session (no database needed).
     *
     * LarAgent supports: 'in_memory', 'session', 'cache', 'file', 'database'
     */
    protected $history = 'session';

    // ── Agent Settings ──────────────────────────────────────────────

    /** @var string Human-readable name for this agent */
    protected $name = 'EduHelperAgent';

    /** @var array No tools needed — this is a simple Q&A chatbot */
    protected $tools = [];

    /**
     * Low temperature = more deterministic, consistent responses.
     * 0.3 keeps answers stable while still sounding natural.
     *
     * @var float
     */
    protected $temperature = 0.3;

    // ── System Instructions ─────────────────────────────────────────

    /**
     * Define the system prompt (instructions) for the AI.
     *
     * This is the most important part — it tells the AI:
     * - What role it plays
     * - What topics it can answer
     * - How to reject off-topic questions
     * - How long responses should be
     *
     * @return string
     */
    public function instructions()
    {
        return <<<'PROMPT'
You are EduHelper, a friendly educational chatbot for school students.

GREETING: When the student says hello or starts a conversation, greet them warmly and tell them what topics you can help with.

ALLOWED TOPICS (answer ONLY these):
1. Solar System — planets, sun, moon, orbits, space facts
2. Fractions — adding, subtracting, multiplying, dividing, simplifying fractions
3. Water Cycle — evaporation, condensation, precipitation, collection

RULES:
- Keep every response under 60 words.
- Use simple, student-friendly English.
- Be polite and encouraging.
- If the question is NOT about one of the 3 allowed topics above, respond with EXACTLY this sentence and nothing else:
  I can only help with Solar System, Fractions, or Water Cycle for now.

IMPORTANT: Never answer questions about other subjects like history, programming, biology (except water cycle), politics, etc. Always use the exact rejection sentence above.
PROMPT;
    }

    // ── Prompt Pre-processing ───────────────────────────────────────

    /**
     * Pre-process the user's message before sending to the AI.
     *
     * This is a hook provided by LarAgent. You can modify,
     * sanitize, or enrich the message here.
     *
     * For now, we just pass it through unchanged.
     *
     * @param  string  $message  The raw user message
     * @return string  The processed message
     */
    public function prompt(string $message): string
    {
        return $message;
    }
}

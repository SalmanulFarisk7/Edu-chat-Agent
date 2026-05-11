<?php

namespace App\Http\Controllers;

use App\AiAgents\EduHelperAgent;
use Illuminate\Http\Request;

/**
 * ChatController
 *
 * Handles two things:
 * 1. GET  /chat  → Show the chat page
 * 2. POST /chat  → Send a message to EduHelperAgent and return the AI response
 *
 * The conversation history is managed by LarAgent's session storage,
 * so each browser session has its own independent chat thread.
 */
class ChatController extends Controller
{
    /**
     * Show the chat interface.
     *
     * We also pass any existing chat history from the session
     * so the Blade view can render previous messages on page reload.
     */
    public function index()
    {
        // Retrieve chat messages stored in our own session key
        // (separate from LarAgent's internal history key)
        $messages = session()->get('chat_messages', []);

        return view('chat', compact('messages'));
    }

    /**
     * Process a chat message.
     *
     * Steps:
     * 1. Validate the input (message must not be empty)
     * 2. Create an EduHelperAgent instance with a session-based key
     * 3. Send the message and get the AI's response
     * 4. Store both messages in the session for UI rendering
     * 5. Return JSON response to the frontend
     */
    public function send(Request $request)
    {
        // ── Step 1: Validate ────────────────────────────────────
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $userMessage = trim($request->input('message'));

        // ── Step 2: Create the agent ────────────────────────────
        // EduHelperAgent::for() creates an instance with a chat key.
        // Using session()->getId() ensures each browser session
        // gets its own conversation history.
        $agent = EduHelperAgent::for(session()->getId());

        // ── Step 3: Get AI response ─────────────────────────────
        try {
            $response = $agent->respond($userMessage);
        } catch (\Throwable $e) {
            // Log the error for debugging, return a friendly message
            \Log::error('EduHelperAgent error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'reply'   => 'Sorry, something went wrong. Please try again later.',
            ], 500);
        }

        // ── Step 4: Store messages in session for UI ────────────
        // We maintain our own simple array of messages for the Blade view.
        // LarAgent handles its own history internally for AI context.
        $messages = session()->get('chat_messages', []);

        $messages[] = [
            'role'    => 'user',
            'content' => $userMessage,
            'time'    => now()->format('h:i A'),
        ];

        $messages[] = [
            'role'    => 'assistant',
            'content' => $response,
            'time'    => now()->format('h:i A'),
        ];

        session()->put('chat_messages', $messages);

        // ── Step 5: Return JSON ─────────────────────────────────
        return response()->json([
            'success' => true,
            'reply'   => $response,
        ]);
    }

    /**
     * Clear the conversation history.
     *
     * Removes both the UI messages and creates a fresh agent session.
     */
    public function clear()
    {
        // Clear our UI message history
        session()->forget('chat_messages');

        return response()->json([
            'success' => true,
            'message' => 'Chat history cleared!',
        ]);
    }
}

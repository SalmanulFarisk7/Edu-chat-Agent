<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Routes for the EduHelper chatbot.
| - GET  /      → Redirect to chat page
| - GET  /chat  → Show the chat interface
| - POST /chat  → Send a message to the AI agent
| - POST /chat/clear → Clear conversation history
|
*/

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Redirect home to chat page
Route::get('/', function () {
    return redirect('/chat');
});

// Chat routes
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
Route::post('/chat/clear', [ChatController::class, 'clear'])->name('chat.clear');

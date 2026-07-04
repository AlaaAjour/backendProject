<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatGPTController extends Controller
{
    // Dependency injection of AI chat service
    public function __construct(
        private readonly AiChatService $chatService,
    ) {}

    // Get list of conversations for authenticated user
    public function index(Request $request): JsonResponse
    {
        $conversations = Conversation::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $conversations
        ]);
    }

    // Get conversation details with messages
    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        if ($conversation->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
            'messages' => $messages
        ]);
    }

    // Send message to AI and get response
    public function send(Request $request): JsonResponse
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();
        $userMessage = $data['message'];
        $conversationId = $data['conversation_id'] ?? null;

        /// Create new conversation if no ID provided, otherwise fetch existing conversation
        if (!$conversationId) {
            $conversation = $this->chatService->createConversation(
                $user->id,
                $userMessage
            );
        } else {
            $conversation = Conversation::where('id', $conversationId)
                ->where('user_id', $user->id)
                ->firstOrFail();
        }

        // Send message to AI and get response
        $aiResponse = $this->chatService->sendMessage(
            $conversation,
            $userMessage
        );

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'conversation_title' => $conversation->title,
            'message' => $aiResponse,
        ]);
    }

    // Delete conversation
    public function destroy(Request $request, Conversation $conversation): JsonResponse
    {
        if ($conversation->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted successfully'
        ]);
    }
}

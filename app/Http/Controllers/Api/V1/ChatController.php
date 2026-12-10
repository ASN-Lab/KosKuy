<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;

        $conversations = Conversation::with(['student', 'owner', 'listing'])
            ->where(function ($query) use ($userId) {
                $query->where('student_id', $userId)
                    ->orWhere('owner_id', $userId);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $conversations,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'listing_type' => 'required|in:kos,thrift',
            'listing_id' => 'required|integer',
            'owner_id' => 'required|exists:users,id',
            'student_id' => 'nullable|exists:users,id',
        ]);

        $authUser = $request->user();
        $studentId = $request->filled('student_id') && (int) $authUser->id === (int) $request->owner_id
            ? (int) $request->student_id
            : (int) $authUser->id;

        $conversation = Conversation::firstOrCreate(
            [
                'student_id' => $studentId,
                'owner_id' => (int) $request->owner_id,
                'listing_type' => $request->listing_type,
                'listing_id' => (int) $request->listing_id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'data' => $conversation->load(['student', 'owner', 'listing']),
        ]);
    }

    public function messages(Request $request, Conversation $conversation)
    {
        $this->authorizeAccess($request->user(), $conversation);

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorizeAccess($request->user(), $conversation);

        $request->validate(['body' => 'required|string']);

        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $request->body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Throwable $e) {
            // Abaikan error broadcast jika websocket server tidak aktif
        }

        return response()->json([
            'success' => true,
            'data' => $message->load('sender'),
        ], 201);
    }

    private function authorizeAccess($user, Conversation $conversation)
    {
        if ((int) $user->id !== (int) $conversation->student_id && (int) $user->id !== (int) $conversation->owner_id) {
            abort(403, 'Unauthorized');
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentMessageController extends Controller
{
    /**
     * Display the chat page with conversations
     */
    public function index()
    {
        $agent = Agent::where('user_id', auth()->id())->first();
        $userId = auth()->id();

        // Get unique conversations (users the agent has chatted with)
        $conversations = $this->getConversations($userId);

        // Get the active conversation (first one or from query param)
        $activeUserId = request('user');
        $activeConversation = null;
        $messages = collect();

        if ($activeUserId) {
            $activeConversation = User::find($activeUserId);
            $messages = $this->getMessagesWithUser($userId, $activeUserId);
            
            // Mark messages as read
            Message::where('sender_id', $activeUserId)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } elseif ($conversations->isNotEmpty()) {
            $activeConversation = $conversations->first();
            $messages = $this->getMessagesWithUser($userId, $activeConversation->id);
            
            // Mark messages as read
            Message::where('sender_id', $activeConversation->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('agent-chat', compact('agent', 'conversations', 'activeConversation', 'messages'));
    }

    /**
     * Send a new message
     */
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return back()->with('success', 'Message sent successfully');
    }

    /**
     * Get messages for AJAX loading
     */
    public function getMessages($userId)
    {
        $messages = $this->getMessagesWithUser(auth()->id(), $userId);
        
        // Mark as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'messages' => $messages,
        ]);
    }

    /**
     * Start a new conversation
     */
    public function newConversation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        return redirect()->route('agent.chat', ['user' => $request->user_id]);
    }

    /**
     * Get conversations for the user
     */
    private function getConversations($userId)
    {
        // Get all users the current user has exchanged messages with
        $userIds = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->select(DB::raw("CASE WHEN sender_id = {$userId} THEN receiver_id ELSE sender_id END as other_user_id"))
            ->distinct()
            ->pluck('other_user_id');

        // Get the users with latest message info
        return User::whereIn('id', $userIds)
            ->with(['sentMessages' => function($q) use ($userId) {
                $q->where('receiver_id', $userId)->latest()->limit(1);
            }, 'receivedMessages' => function($q) use ($userId) {
                $q->where('sender_id', $userId)->latest()->limit(1);
            }])
            ->get()
            ->map(function($user) use ($userId) {
                // Get the latest message between the two users
                $latestMessage = Message::where(function($q) use ($userId, $user) {
                    $q->where('sender_id', $userId)->where('receiver_id', $user->id);
                })->orWhere(function($q) use ($userId, $user) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $userId);
                })->latest()->first();

                $user->latest_message = $latestMessage;
                $user->last_message_at = $latestMessage ? $latestMessage->created_at : null;
                
                // Count unread messages from this user
                $user->unread_count = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return $user;
            })
            ->sortByDesc('last_message_at')
            ->values();
    }

    /**
     * Get messages between two users
     */
    private function getMessagesWithUser($userId, $otherUserId)
    {
        return Message::where(function($q) use ($userId, $otherUserId) {
            $q->where('sender_id', $userId)->where('receiver_id', $otherUserId);
        })->orWhere(function($q) use ($userId, $otherUserId) {
            $q->where('sender_id', $otherUserId)->where('receiver_id', $userId);
        })
        ->with(['sender'])
        ->orderBy('created_at', 'asc')
        ->get();
    }
}

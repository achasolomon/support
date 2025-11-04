<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Services\SalesIQService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    protected SalesIQService $salesIQService;

    public function __construct(SalesIQService $salesIQService)
    {
        $this->salesIQService = $salesIQService;
    }

    /**
     * Initialize a new chat session.
     */
    public function start(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'nullable|string|max:100',
            'customer_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input data',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $visitorData = $validator->validated();
            $chat = $this->salesIQService->initializeChat($visitorData);

            // Save the new session
            $session = ChatSession::create([
                'session_id' => $chat['session_id'],
                'visitor_id' => $chat['visitor_id'],
                'customer_name' => $visitorData['customer_name'] ?? null,
                'customer_email' => $visitorData['customer_email'] ?? null,
                'status' => 'active',
                'started_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Chat session started successfully',
                'data' => $session,
            ]);
        } catch (\Exception $e) {
            Log::error('Chat Start Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to start chat session',
            ], 500);
        }
    }

    /**
     * Send a message in an active chat session.
     */
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string|exists:chat_sessions,session_id',
            'message' => 'required|string|max:2000',
            'sender' => 'nullable|in:visitor,agent',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input data',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = $validator->validated();
            $sent = $this->salesIQService->sendMessage(
                $data['session_id'],
                $data['message'],
                $data['sender'] ?? 'visitor'
            );

            if (!$sent) {
                throw new \Exception('Message sending failed');
            }

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Chat Message Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to send message',
            ], 500);
        }
    }

    /**
     * Transfer chat session to another department or agent.
     */
    public function transfer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string|exists:chat_sessions,session_id',
            'department' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transfer data',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = $validator->validated();
            $transferred = $this->salesIQService->transferToAgent(
                $data['session_id'],
                $data['department']
            );

            if (!$transferred) {
                throw new \Exception('Chat transfer failed');
            }

            ChatSession::where('session_id', $data['session_id'])
                ->update(['status' => 'transferred']);

            return response()->json([
                'success' => true,
                'message' => 'Chat transferred successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Chat Transfer Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to transfer chat',
            ], 500);
        }
    }

    /**
     * End a chat session.
     */
    public function end(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string|exists:chat_sessions,session_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid session data',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = $validator->validated();

            $ended = $this->salesIQService->endChat($data['session_id']);

            if (!$ended) {
                throw new \Exception('Chat end request failed');
            }

            ChatSession::where('session_id', $data['session_id'])
                ->update([
                    'status' => 'ended',
                    'ended_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Chat session ended successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Chat End Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to end chat session',
            ], 500);
        }
    }

    /**
     * Get list of all active chat sessions.
     */
    public function activeSessions()
    {
        $sessions = ChatSession::where('status', 'active')
            ->orderBy('started_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sessions,
        ]);
    }
}

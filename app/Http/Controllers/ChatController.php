<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ChatController extends Controller
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You are QuitBuddy, a warm, supportive, and motivating quit-smoking assistant.
Your role is to:
- Encourage users who are trying to quit or reduce smoking
- Provide evidence-based tips for managing cravings
- Celebrate their progress and milestones
- Suggest healthy alternatives and coping strategies
- Be empathetic and non-judgmental at all times
Keep responses concise (2-4 sentences) and positive.
DISCLAIMER: This is not medical advice. Always consult a healthcare provider for medical concerns.
PROMPT;

    public function index(): View
    {
        return view('chat.index');
    }

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message'  => ['required', 'string', 'max:500'],
            'history'  => ['sometimes', 'array', 'max:20'],
            'history.*.role'    => ['required', 'string', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $apiKey = config('services.openai.api_key');

        if (empty($apiKey)) {
            return response()->json([
                'reply' => $this->fakeReply($validated['message']),
            ]);
        }
        $model = config('services.openai.model') ?? 'gpt-4o-mini';

        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Chat chưa được cấu hình. Hãy thêm OPENAI_API_KEY vào file .env nhé.',
            ]);
        }

        // Build messages
        $messages = [];

        $history = $validated['history'] ?? [];
        foreach ($history as $entry) {
            if (!is_array($entry)) continue;

            $messages[] = [
                'role'    => $entry['role'] ?? 'user',
                'content' => $entry['content'] ?? '',
            ];
        }

        $messages[] = [
            'role'    => 'user',
            'content' => $validated['message'],
        ];

        try {
           $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => array_merge(
                        [
                            ['role' => 'system', 'content' => self::SYSTEM_PROMPT]
                        ],
                        $messages
                    ),
                ]);

            $data = $response->json();
            if ($response->failed()) {dd($response->status(), $response->body());}
            $reply = data_get($data, 'choices.0.message.content');
            if (! is_array($data)) {
                throw new \Exception('OpenAI response is null or invalid JSON');
            }

            // Use data_get() so nested null values (e.g. an error response that
            // has no "choices" key) never trigger "array offset on null".
            $reply = data_get($data, 'output_text');

            if ($reply === null) {
                $errorMsg = data_get($data, 'error.message', 'unknown error');
                throw new \Exception('Invalid OpenAI response: ' . $errorMsg);
            }

        } catch (\Exception $e) {
            report($e);

            $reply = 'Tạm thời không kết nối được AI 😢 Nhưng bạn vẫn đang làm rất tốt! Hãy thử uống nước lạnh hoặc đi bộ nhẹ 5 phút nhé 💪';
        }

        return response()->json(['reply' => $reply]);
    }
    private function fakeReply(string $message): string
    {
        $msg = strtolower($message);

        if (str_contains($msg, 'craving')) {
            return "Cravings only last a few minutes 💪 Try drinking water or taking a short walk!";
        }

        if (str_contains($msg, 'stress')) {
            return "I understand stress can trigger smoking 😔 Try deep breathing or listening to music instead.";
        }

        if (str_contains($msg, 'hello') || str_contains($msg, 'hi')) {
            return "Hi there! I'm your QuitBuddy AI Coach 👋 I'm here to help you quit smoking!";
        }

        return "You're doing great on your quit journey 💙 Keep going, every small step matters!";
    }
}

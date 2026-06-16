<?php

namespace App\Http\Controllers;

use App\Models\AIUsageLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class AIController extends Controller
{
    private const API_URL = 'https://openrouter.ai/api/v1/chat/completions';

    public function chatPage()
    {
        return Inertia::render('AI/Chat');
    }

    public function storyPage()
    {
        return Inertia::render('AI/Story');
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'mode'    => 'in:cricket,general',
        ]);

        $mode = $request->input('mode', 'cricket');
        $systemPrompt = $mode === 'cricket'
            ? "You are CricketAI, an expert cricket assistant. Answer all cricket questions enthusiastically with stats and insights. Keep responses to 2-3 paragraphs. Reply in the user's language (Urdu or English)."
            : "You are CricketAI's general assistant. Help with any topic concisely.";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openrouter.key'),
            'Content-Type'  => 'application/json',
            'HTTP-Referer'  => config('app.url'),
            'X-Title'       => config('app.name'),
        ])->post(self::API_URL, [
            'model'      => config('services.openrouter.model', 'anthropic/claude-3.5-sonnet'),
            'max_tokens' => 1000,
            'messages'   => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user',   'content' => $request->message],
            ],
        ]);

        $text   = '';
        $tokens = 0;

        if ($response->successful()) {
            $data   = $response->json();
            $text   = $data['choices'][0]['message']['content'] ?? '';
            $tokens = $data['usage']['completion_tokens'] ?? 0;
        } else {
            $text = $this->fallbackChatResponse();
        }

        $this->logUsage('chat', $request->message, $tokens, $request);

        return response()->json(['reply' => $text]);
    }

    public function story(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:500',
            'style'  => 'required|string',
            'length' => 'required|string',
        ]);

        $wordCount = match ($request->length) {
            'Short (200 words)'  => '~200',
            'Long (1000 words)'  => '~1000',
            default              => '~500',
        };

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openrouter.key'),
            'Content-Type'  => 'application/json',
            'HTTP-Referer'  => config('app.url'),
            'X-Title'       => config('app.name'),
        ])->post(self::API_URL, [
            'model'      => config('services.openrouter.model', 'anthropic/claude-3.5-sonnet'),
            'max_tokens' => 1200,
            'messages'   => [
                [
                    'role'    => 'system',
                    'content' => "You are a creative cricket story writer. Write engaging {$request->style} stories. Format: First line = TITLE only. Blank line. Then story in {$wordCount} words. No markdown.",
                ],
                [
                    'role'    => 'user',
                    'content' => "Write a {$request->style} story about: {$request->prompt}",
                ],
            ],
        ]);

        $text   = '';
        $tokens = 0;

        if ($response->successful()) {
            $data   = $response->json();
            $text   = $data['choices'][0]['message']['content'] ?? '';
            $tokens = $data['usage']['completion_tokens'] ?? 0;
        } else {
            $text = $this->fallbackStory();
        }

        $lines = explode("\n", $text);
        $title = trim(preg_replace('/^title:\s*/i', '', $lines[0] ?? ''));
        $body  = trim(implode("\n", array_slice($lines, 2)));

        $this->logUsage('story', $request->prompt, $tokens, $request);

        return response()->json(['title' => $title, 'body' => $body]);
    }

    private function logUsage(string $type, string $query, int $tokens, Request $request): void
    {
        AIUsageLog::create([
            'user_id'     => Auth::id(),
            'ip_address'  => $request->ip(),
            'type'        => $type,
            'query'       => $query,
            'tokens_used' => $tokens,
            'used_at'     => now(),
        ]);
    }

    private function fallbackChatResponse(): string
    {
        $responses = [
            'Based on current form and AI analysis, India has a 62% win probability in their upcoming series. Rohit Sharma\'s form is key! 🏏',
            'Virat Kohli vs Babar Azam is the greatest batting debate of our era! Kohli leads in Tests (avg 47.3) while Babar dominates ODIs (avg 59.2). ⭐',
            'IPL 2025 Final: Mumbai Indians 58% vs Chennai Super Kings 42%. Rohit Sharma\'s starts and Bumrah\'s death bowling give MI the edge. 🏆',
        ];
        return $responses[array_rand($responses)];
    }

    private function fallbackStory(): string
    {
        return "The Last Over\n\nThe stadium fell silent as Ahmed walked to the crease. 7 needed off 3 balls. The crowd of 90,000 held their breath under the Karachi floodlights.\n\nHe remembered his coach: \"Cricket is not played in the head, beta. It is played in the heart.\"\n\nFirst ball: yorker. He jammed it for 2. Second ball: bouncer. He pulled it to the boundary — four! Tied. Last ball. Time slowed. Ahmed's bat swung in a wide, powerful arc...\n\nThe ball sailed over deep midwicket, clearing the rope by ten meters. Pakistan had won the World Cup.";
    }
}

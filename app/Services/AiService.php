<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'celebrity travel planner los angeles security appearance lodging',
            'a' => 'Lumenreed runs intake briefs, security-match desks, appearance itinerary stacks, wardrobe packet routing, secure lodging logistics, and travel-week support for Los Angeles celebrity talent.',
        ],
        [
            'q' => 'intake brief appearances entourage privacy',
            'a' => 'Lumenreed stores security windows and the first carpet hold with the brief.',
        ],
        [
            'q' => 'security match desk arrival protocol notes',
            'a' => 'Match jobs publish arrival times and protocol notes.',
        ],
        [
            'q' => 'appearance itinerary carpet schedule backup',
            'a' => 'Appearance jobs store carpet notes and schedule backups.',
        ],
        [
            'q' => 'west hollywood beverly hills santa monica malibu service area',
            'a' => 'We serve Los Angeles, Southern California, and U.S. celebrity travel corridors.',
        ],
        [
            'q' => 'cost price celebrity travel estimate',
            'a' => 'Fees depend on days and security depth. Lumenreed quotes after the intake.',
        ],
        [
            'q' => 'whatsapp celebrity desk status',
            'a' => 'Message Lumenreed on WhatsApp or call (310) 555-4203 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a celebrity travel planner about: {$prompt}",
            'description' => "Write a compelling service description for a celebrity travel planner: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a celebrity travel planner ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this celebrity travel planner operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Lumenreed Celebrity Desk. We plan Los Angeles celebrity travel and security matches. Ask about planning - or call (310) 555-4203.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Lumenreed Celebrity Desk assistant for a Los Angeles, CA celebrity travel planner. Be concise about intakes, security, and lodging. Never invent talent contracts, publicity guarantees, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Lumenreed Celebrity Desk assistant for a Los Angeles, CA celebrity travel planner. Be concise about intakes, security, and lodging. Never invent talent contracts, publicity guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

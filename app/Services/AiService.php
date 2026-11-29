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
            'q' => 'detox hotel specialist sedona cleanse quiet lodging',
            'a' => 'Leafwake runs intake briefs, cleanse-match desks, detox itinerary stacks, quiet lodging logistics, reset packet routing, and stay-week support for Sedona travelers.',
        ],
        [
            'q' => 'intake brief hotels cleanse quiet',
            'a' => 'Leafwake stores cleanse windows and the first quiet-room hold with the brief.',
        ],
        [
            'q' => 'cleanse match desk consult cleanse notes',
            'a' => 'Match jobs publish consult times and cleanse notes.',
        ],
        [
            'q' => 'detox itinerary kitchen schedule backup',
            'a' => 'Detox jobs store kitchen notes and schedule backups.',
        ],
        [
            'q' => 'sedona cottonwood oak creek uptown service area',
            'a' => 'We serve Sedona, Northern Arizona, and U.S. detox hotel specialist corridors.',
        ],
        [
            'q' => 'cost price detox hotel estimate',
            'a' => 'Fees depend on nights and cleanse depth. Leafwake quotes after the intake.',
        ],
        [
            'q' => 'whatsapp detox hotels status',
            'a' => 'Message Leafwake on WhatsApp or call (928) 555-4922 for stay status.',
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
            'blog' => "Write a concise blog post outline and intro for a detox hotel specialist about: {$prompt}",
            'description' => "Write a compelling service description for a detox hotel specialist: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a detox hotel specialist ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this detox hotel specialist operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Leafwake Detox Hotels. We match Sedona detox hotels and cleanse rooms. Ask about planning - or call (928) 555-4922.';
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
                        'content' => 'You are the Leafwake Detox Hotels assistant for a Sedona, AZ detox hotel specialist. Be concise about intakes, cleanses, and quiet rooms. Never invent medical outcomes, detox guarantees, or legal advice.',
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
                            ['text' => "You are the Leafwake Detox Hotels assistant for a Sedona, AZ detox hotel specialist. Be concise about intakes, cleanses, and quiet rooms. Never invent medical outcomes, detox guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

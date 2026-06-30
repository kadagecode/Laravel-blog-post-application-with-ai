<?php

namespace App\Services;

use GuzzleHttp\Client;

class AiService
{
    protected $client;
    protected $model;
    protected $key;

    public function __construct()
    {
        $this->key = config('ai.openai_key') ?? env('OPENAI_API_KEY');
        $this->model = config('ai.model') ?? 'gpt-3.5-turbo';
        $this->client = new Client([
            'base_uri' => 'https://api.openai.com',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->key,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 30,
        ]);
    }

    /**
     * Generate a blog post using the OpenAI Chat Completions API.
     * Returns the generated text or null on failure.
     */
    public function generatePost(string $title, string $keywords = '', int $maxTokens = 800): ?string
    {
        $system = "You are an assistant that writes helpful, well-structured blog posts.";
        $prompt = "Write a blog post titled \"{$title}\"";
        if ($keywords) {
            $prompt .= " focusing on: {$keywords}.";
        }
        $prompt .= " Include an introduction, several sections with headings, and a short conclusion. Keep it readable and informative.";

        $body = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => $maxTokens,
            'temperature' => 0.7,
        ];

        try {
            $res = $this->client->post('/v1/chat/completions', ['json' => $body]);
            $data = json_decode($res->getBody()->getContents(), true);
            if (isset($data['choices'][0]['message']['content'])) {
                return trim($data['choices'][0]['message']['content']);
            }
        } catch (\Exception $e) {
            \Log::error('AI generatePost error: ' . $e->getMessage());
        }
        return null;
    }
}

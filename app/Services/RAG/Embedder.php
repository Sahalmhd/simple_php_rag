<?php

namespace App\Services\RAG;


class Embedder
{
    private function env(string $key, ?string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }

    public function embed(string $text): array
    {
        if (trim($text) === '') {
            throw new \InvalidArgumentException('Text for embedding cannot be empty');
        }

        $url = $this->env('OLLAMA_URL', 'http://localhost:11434');
        $model = $this->env('EMBEDDER_MODEL', 'nomic-embed-text');

        $client = new \GuzzleHttp\Client([
            'timeout' => 20,
            'connect_timeout' => 5,
            'verify' => true
        ]);

        $resp = $client->post(rtrim($url, '/') . '/api/embeddings', [
            'json' => [
                'model' => $model,
                'prompt' => $text
            ]
        ]);

        $data = json_decode($resp->getBody(), true);

        if (!is_array($data) || !isset($data['embedding']) || !is_array($data['embedding'])) {
            throw new \RuntimeException('Invalid embedding response');
        }

        return $data['embedding'];
    }
}

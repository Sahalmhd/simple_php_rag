<?php

namespace App\Services\AI\Providers;

use GuzzleHttp\Client;

class OllamaProvider
{
    private function env(string $key, ?string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }

    public function generate($prompt)
    {
        $url = $this->env('OLLAMA_URL', 'http://localhost:11434');
        $model = $this->env('OLLAMA_MODEL', 'mistral');

        $client = new Client([
            'timeout' => 30,
            'connect_timeout' => 5,
            'verify' => true
        ]);

        try {
            $res = $client->post(rtrim($url, '/') . '/api/generate', [
                'json' => [
                    'model' => $model,
                    'prompt' => $prompt,
                    'stream' => false
                ]
            ]);

            $data = json_decode($res->getBody(), true);
            if (!is_array($data) || !isset($data['response'])) {
                throw new \RuntimeException('Invalid Ollama response');
            }

            return (string) $data['response'];
        } catch (\Throwable $e) {
            throw new \RuntimeException('Ollama request failed: ' . $e->getMessage(), 0, $e);
        }
    }
}

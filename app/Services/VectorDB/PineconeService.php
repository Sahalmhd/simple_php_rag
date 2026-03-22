<?php

namespace App\Services\VectorDB;

use GuzzleHttp\Client;

class PineconeService
{
    private function env(string $key, ?string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }

    private function client(): Client
    {
        $caCertPath = __DIR__ . '/../../cacert.pem';
        $verify = file_exists($caCertPath) ? $caCertPath : true;

        return new Client([
            'verify' => false,
            'timeout' => 10,
            'connect_timeout' => 5,
        ]);
    }

    public function search(array $vector): array
    {
        $url = $this->env('PINECONE_QUERY_URL');
        $key = $this->env('PINECONE_KEY');
        $index = $this->env('PINECONE_INDEX_NAME');

        if (empty($url) || empty($key) || empty($index)) {
            throw new \InvalidArgumentException('Pinecone configuration missing');
        }

        try {
            $res = $this->client()->post(rtrim($url, '/') . '/query', [
                'headers' => [
                    'Api-Key' => $key,
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'vector' => $vector,
                    'topK' => 5,
                    'includeMetadata' => true,
                    'namespace' => $index
                ]
            ]);

            $data = json_decode($res->getBody(), true);
            if (!is_array($data)) {
                throw new \RuntimeException('Invalid Pinecone response');
            }

            return $data['matches'] ?? [];
        } catch (\Throwable $e) {
            throw new \RuntimeException('Pinecone request failed: ' . $e->getMessage(), 0, $e);
        }
    }

    public function upsert(string $id, array $vector, array $metadata = []): bool
    {
        $url = $this->env('PINECONE_QUERY_URL');
        $key = $this->env('PINECONE_KEY');
        $index = $this->env('PINECONE_INDEX_NAME');

        if (empty($url) || empty($key) || empty($index)) {
            throw new \InvalidArgumentException('Pinecone configuration missing');
        }

        $payload = [
            'vectors' => [
                [
                    'id' => $id,
                    'values' => $vector,
                    'metadata' => $metadata,
                ]
            ],
            'namespace' => $index
        ];

        try {
            $this->client()->post(rtrim($url, '/') . '/vectors/upsert', [
                'headers' => [
                    'Api-Key' => $key,
                    'Content-Type' => 'application/json'
                ],
                'json' => $payload,
            ]);

            return true;
        } catch (\Throwable $e) {
            throw new \RuntimeException('Pinecone upsert failed: ' . $e->getMessage(), 0, $e);
        }
    }
}

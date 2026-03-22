<?php

namespace App\Controllers;

use Illuminate\Http\JsonResponse;

class DocumentController
{
    public function store()
    {
        // 🔥 Read raw JSON input
        $input = json_decode(file_get_contents("php://input"), true);

        $title = trim((string) ($input['title'] ?? ''));
        $content = trim((string) ($input['content'] ?? ''));

        // ✅ Validation
        if ($title === '' || $content === '') {
            return new JsonResponse([
                'error' => 'title and content are required'
            ], 400);
        }

        try {
            // 🧠 Generate embedding
            $embedder = new \App\Services\RAG\Embedder();
            $vector = $embedder->embed($content);

            // 📦 Store in Pinecone
            $pinecone = new \App\Services\VectorDB\PineconeService();
            $id = uniqid('doc_', true);

            $metadata = [
                'title' => $title,
                'content' => substr($content, 0, 2000)
            ];

            if (!$pinecone->upsert($id, $vector, $metadata)) {
                throw new \RuntimeException('Failed to store vector in Pinecone');
            }

            return new JsonResponse([
                'status' => 'ok',
                'id' => $id
            ], 201);

        } catch (\Throwable $e) {
            return new JsonResponse([
                'error' => 'unable to store document',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
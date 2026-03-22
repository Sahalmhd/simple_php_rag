<?php

namespace App\Controllers;

use App\Services\RAG\Retriever;
use App\Services\AI\AIManager;
use Illuminate\Http\JsonResponse;

class ChatController
{
    public function ask()
    {
        // 🔥 Read JSON input
        $input = json_decode(file_get_contents("php://input"), true);

        $message = trim((string) ($input['message'] ?? ''));

        // ✅ Validation
        if ($message === '') {
            return new JsonResponse([
                'error' => 'message is required'
            ], 400);
        }

        if (mb_strlen($message) > 2000) {
            return new JsonResponse([
                'error' => 'message too long (max 2000 chars)'
            ], 400);
        }

        try {
            // 🔎 Retrieve context
            $retriever = new Retriever();
            $context = $retriever->getContext($message);

            // 🤖 AI response
            $ai = (new AIManager())->driver();

            $prompt = "Context:\n" . trim($context) .
                      "\n\nQuestion:\n" . $message .
                      "\n\nAnswer clearly.";

            $response = $ai->generate($prompt);

            return new JsonResponse([
                'answer' => $response
            ]);

        } catch (\Throwable $ex) {
            return new JsonResponse([
                'error' => 'internal server error',
                'details' => $ex->getMessage()
            ], 500);
        }
    }
}
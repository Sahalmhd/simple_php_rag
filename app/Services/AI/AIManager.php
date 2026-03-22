<?php
namespace App\Services\AI;

use App\Services\AI\Providers\OpenAIProvider;
use App\Services\AI\Providers\OllamaProvider;

class AIManager
{
    public function driver()
    {
        $driver = $_ENV['AI_DRIVER'] ?? 'openai';

        return match($driver) {
            'ollama' => new OllamaProvider(),
            default => new OpenAIProvider()
        };
    }
}
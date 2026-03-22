<?php
namespace App\Services\AI\Providers;

use GuzzleHttp\Client;

class OpenAIProvider
{
    public function generate($prompt)
    {
        $client = new Client();

        $res = $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer '.$_ENV['OPENAI_KEY']
            ],
            'json' => [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]
        ]);

        $data = json_decode($res->getBody(), true);

        return $data['choices'][0]['message']['content'];
    }
}
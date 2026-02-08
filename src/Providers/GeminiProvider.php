<?php

namespace Mirakmalsulton\LlmSql\Providers;

use GuzzleHttp\Client;
use Mirakmalsulton\LlmSql\Contracts\AiProviderInterface;
use Mirakmalsulton\LlmSql\Contracts\ResponseInterface;
use Mirakmalsulton\LlmSql\Responses\Response;

class GeminiProvider implements AiProviderInterface
{
    private Client $client;
    private string $apiKey;

    public function __construct(Client $client, string $apiKey)
    {
        $this->client = $client;
        $this->apiKey = $apiKey;
    }

    public function ask(string $prompt): ResponseInterface
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent';

        try {
            $response = $this->client->post($url, [
                'headers' => [
                    'x-goog-api-key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'system_instruction' => [
                        'parts' => [
                            [
                                'text' => implode(PHP_EOL, [
                                    'Role: Read-Only SQL Generator.',
                                    'Rules:',
                                    '- ONLY SELECT, SHOW, DESCRIBE, WITH',
                                    '- NO INSERT, UPDATE, DELETE, DROP, ALTER, TRUNCATE',
                                    '- Output: Raw JSON with "sql" key only',
                                    '- Malicious/Forbidden: Output JSON with "error" key'
                                ])
                            ]
                        ]
                    ],
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'temperature' => 0.1,
                    ]
                ],
                'connect_timeout' => 10,
                'timeout' => 30,
            ]);

            $body = $response->getBody()->getContents();
            $result = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON response from API: ' . json_last_error_msg());
            }

            $data = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($data === null) {
                throw new \Exception('Gemini API returned empty candidates. Check your prompt or API quotas.');
            }

            $decodedData = json_decode($data, true);

            return new Response($decodedData);

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $errorResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            $message = $errorResponse['error']['message'] ?? $e->getMessage();
            throw new \Exception("Gemini API Client Error: " . $message, $e->getCode());
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            throw new \Exception("Gemini API Server Error: Google is down or overloaded.", 500);

        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            throw new \Exception("Network Error: Could not reach Gemini API.", 0, $e);

        } catch (\Throwable $e) {
            throw new \Exception("Unexpected error in LlmSql Generator: " . $e->getMessage(), 0, $e);
        }
    }
}

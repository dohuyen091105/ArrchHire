<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class GeminiService
{
    protected string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model');
    }

    /**
     * Gửi prompt văn bản và nhận kết quả từ Gemini
     */
    public function generateText(string $prompt, bool $asJson = false): string
    {
        if (!$this->apiKey) {
            throw new Exception('Chưa cấu hình GEMINI_API_KEY.');
        }
        if (!$this->model) {
            throw new Exception('Chưa cấu hình GEMINI_MODEL.');
        }

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        // Ép AI trả về định dạng JSON chuẩn nếu cần lưu vào Database
        if ($asJson) {
            $payload['generationConfig'] = [
                'responseMimeType' => 'application/json',
            ];
        }

        $models = array_values(array_unique([
            $this->model,
            'gemini-3.5-flash',
            'gemini-3.8-flash',
            'gemini-flash-latest',
        ]));
        $lastError = 'Không thể kết nối Gemini API.';

        foreach ($models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}";
            try {
                $response = Http::timeout(60)->post($url, $payload);
            } catch (\Throwable $exception) {
                $lastError = 'Kết nối Gemini quá thời gian hoặc mạng không khả dụng.';
                continue;
            }

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return $text;
                }
            }

            $lastError = $response->json('error.message') ?: 'Gemini không trả về nội dung.';
            if (in_array($response->status(), [401, 403], true)) {
                break;
            }
        }

        throw new Exception('Lỗi kết nối Gemini API: ' . $lastError);
    }
}
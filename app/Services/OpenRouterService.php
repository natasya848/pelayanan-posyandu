<?php

namespace App\Services;

class OpenRouterService
{
    private $apiKey;
    private $baseUrl;
    private $model;
    private $maxRetry;

    public function __construct()
    {
        $this->apiKey = getenv('OPENROUTER_API_KEY') ?: '';
        $this->baseUrl = getenv('OPENROUTER_BASE_URL') ?: 'https://openrouter.ai/api/v1/chat/completions';
        $this->model = getenv('OPENROUTER_MODEL') ?: 'meta-llama/llama-3.2-3b-instruct:free';
        $this->maxRetry = 3; 
    }

    /**
     * Send message to OpenRouter API
     *
     * @param string $message
     * @param array $history
     * @param string $context
     * @return string
     */
    public function sendMessage($message, $history = [], $context = '')
    {
        $messages = [];

        $systemMessage = "Kamu adalah Chatbot Posyandu. Jawablah semua pertanyaan dengan ramah, fokus pada topik Posyandu, ibu, bayi, anak, imunisasi, dan gizi. Tolak dengan sopan topik di luar itu. Gunakan bahasa Indonesia yang mudah dipahami. Kamu tidak dapat melakukan pendaftaran atau booking.";

        if (!empty($context)) {
            $systemMessage .= "\n\nInformasi tambahan dari database:\n" . $context;
        }

        $messages[] = [
            'role' => 'system',
            'content' => $systemMessage
        ];

        foreach ($history as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content'] ?? $msg['message'] ?? ''
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];

        $data = [
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => 1000,
            'temperature' => 0.7
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
            'HTTP-Referer: http://localhost:8080/',
            'X-Title: Chatbot Posyandu'
        ]);

        $retry = 0;
        do {
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                log_message('error', 'OpenRouter API cURL error: ' . curl_error($ch));
                return 'Terjadi kesalahan jaringan. Silakan coba lagi.';
            }

            if ($httpCode === 429) {
                $retry++;
                sleep(2);
            } else {
                break;
            }
        } while ($retry <= $this->maxRetry);

        curl_close($ch);

        if ($httpCode === 401) {
            log_message('error', 'OpenRouter API 401: Invalid API key');
            return 'API key OpenRouter tidak valid atau belum dikonfigurasi dengan benar.';
        } elseif ($httpCode === 402) {
            log_message('error', 'OpenRouter API 402: Insufficient credits');
            return 'Akun OpenRouter tidak memiliki kredit yang cukup. Silakan tambahkan kredit di https://openrouter.ai/settings/credits';
        } elseif ($httpCode === 429) {
            log_message('error', 'OpenRouter API 429: Rate limit exceeded');
            return 'AI sedang sibuk atau limit penggunaan model gratis tercapai. Silakan coba beberapa saat lagi.';
        } elseif ($httpCode !== 200) {
            log_message('error', 'OpenRouter API error ' . $httpCode . ': ' . $response);
            return '⚠️ Maaf, sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.';
        }

        $result = json_decode($response, true);

        if (isset($result['choices'][0]['message']['content'])) {
            return $result['choices'][0]['message']['content'];
        }

        log_message('error', 'OpenRouter API invalid response: ' . $response);
        return 'AI tidak memberikan respons.';
    }
}

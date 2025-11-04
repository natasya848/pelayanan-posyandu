<?php
echo "Testing OpenRouter API...\n";

$apiKey = getenv('OPENROUTER_API_KEY');
$url = 'https://openrouter.ai/api/v1/chat/completions';
$data = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [['role' => 'user', 'content' => 'Halo, tes API']]
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: http://localhost:8080/',
        'X-Title: Posyandu Chatbot'
    ]
]);

$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $code\nResponse: $response\n";

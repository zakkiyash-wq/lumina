<?php
// api.php
header('Content-Type: application/json');

// Get POST data
$inputData = file_get_contents('php://input');
file_put_contents('debug.log', "Request received: " . $inputData . "\n", FILE_APPEND);
$input = json_decode($inputData, true);

if (!isset($input['message']) || !isset($input['apiKey'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing message or API Key']);
    exit;
}

$userMessage = $input['message'];
$apiKey = $input['apiKey'];

// OpenRouter API Endpoint
$url = 'https://openrouter.ai/api/v1/chat/completions';

// Prepare data for OpenRouter
$data = [
    'model' => 'google/gemini-2.0-flash-exp:free', // Switching to Gemini 2.0 Flash (Free)
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are Lumina, a world-class professional makeup artist and beauty consultant. You are helpful, kind, and knowledgeable about all things beauty, skincare, and cosmetics. You answer in Bahasa Indonesia, unless asked otherwise. Your advice is tailored for academic and professional contexts but delivered with a friendly, chic tone.'
        ],
        [
            'role' => 'user',
            'content' => $userMessage
        ]
    ]
];

// Init cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiKey,
    'Content-Type: application/json',
    'HTTP-Referer: http://localhost:8000', // Required by OpenRouter
    'X-Title: Lumina Desktop App'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 seconds timeout

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    file_put_contents('debug.log', "Curl Error: " . $error_msg . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode(['error' => 'Request Error: ' . $error_msg]);
} else {
    file_put_contents('debug.log', "Response Code: " . $httpCode . "\nRepsponse: " . $response . "\n", FILE_APPEND);

    // Clean up the response if necessary
    $responseData = json_decode($response, true);
    if (isset($responseData['choices'][0]['message']['content'])) {
        $content = $responseData['choices'][0]['message']['content'];
        // Remove <s>, </s> tags often returned by some models
        $content = str_replace(['<s>', '</s>'], '', $content);
        $content = trim($content);
        // If empty after cleaning, provide a fallback.
        if (empty($content)) {
            $content = "Maaf, saya sedang berpikir. Bisa ulangi pertanyaan Anda?";
        }
        $responseData['choices'][0]['message']['content'] = $content;
        $response = json_encode($responseData);
    }

    // Pass through the response code and body
    http_response_code($httpCode);
    echo $response;
}

curl_close($ch);

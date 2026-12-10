<?php
// includes/chat-handler.php
require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer packages

use OpenAI;

// IMPORTANT: Store your API key securely, e.g., in an environment variable.
// Do not hardcode it directly in this file.
$yourApiKey = getenv('OPENAI_API_KEY'); 
$client = OpenAI::client($yourApiKey);

// Get the user's message from the AJAX request
$userMessage = $_POST['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['error' => 'No message provided']);
    exit;
}

// Define the "personality" and knowledge of your agent
$systemPrompt = "You are a helpful and professional assistant for Digital Ox Solution LLC, a medical billing company. You answer questions about services like medical billing, credentialing, virtual assistance, and digital marketing. Be concise and polite. Do not provide medical advice or collect any patient information (PHI).";

try {
    $result = $client->chat()->create([
        'model' => 'gpt-4o-mini', // Or another suitable model
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userMessage],
        ],
    ]);

    $botReply = $result->choices[0]->message->content;
    echo json_encode(['reply' => $botReply]);

} catch (Exception $e) {
    // Log the error for debugging
    error_log($e->getMessage());
    echo json_encode(['error' => 'Sorry, I am having trouble connecting to my brain. Please try again later.']);
}
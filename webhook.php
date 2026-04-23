<?php
$config = require __DIR__ . '/config/config.php';
require __DIR__ . '/src/WebhookData.php';
require __DIR__ . '/src/Forwarder.php';

$verify_token = $config['verify_token'];

// Webhook Verification (GET Request)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['hub_mode']) && isset($_GET['hub_verify_token']) && isset($_GET['hub_challenge'])) {
        if ($_GET['hub_mode'] === 'subscribe' && $_GET['hub_verify_token'] === $verify_token) {
            echo $_GET['hub_challenge'];
            http_response_code(200);
            exit;
        } else {
            http_response_code(403);
            exit;
        }
    }
}

// Incoming Data Handling (POST Request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    
    // Logging
    $log_data = "Time: " . date('Y-m-d H:i:s') . "\n";
    $log_data .= "Received Data: " . $input . "\n";
    $log_data .= "----------------------------------------\n";
    file_put_contents(__DIR__ . '/data/webhook_log.txt', $log_data, FILE_APPEND);
    
    // Quick Response
    http_response_code(200);
    echo "OK";
    
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    
    // Forwarding
    $webhookData = new WebhookData();
    $urls = $webhookData->getWebhooks();
    
    $forwarder = new Forwarder($webhookData);
    $forwarder->forward($urls, $input);
}

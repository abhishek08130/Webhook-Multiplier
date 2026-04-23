<?php
$config = require __DIR__ . '/config/config.php';
require __DIR__ . '/src/Auth.php';
require __DIR__ . '/src/WebhookData.php';

$auth = new Auth($config);

if (isset($_POST['login'])) {
    if (!$auth->login($_POST['username'], $_POST['password'])) {
        $error = "Invalid username or password.";
    }
}

if (!$auth->checkLogin()) {
    $title = "Login - Webhook Admin";
    include __DIR__ . '/views/login.php';
    exit;
}

$webhookData = new WebhookData();

if (isset($_POST['add_webhook']) && !empty($_POST['new_url'])) {
    $token = trim($_POST['new_token'] ?? '');
    if ($webhookData->addWebhook(trim($_POST['new_url']), $token)) {
        $msg = "Webhook added successfully.";
    } else {
        $error = "Invalid URL or webhook already exists.";
    }
}

if (isset($_GET['delete'])) {
    $webhookData->deleteWebhook((int)$_GET['delete']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['toggle'])) {
    $webhookData->toggleStatus((int)$_GET['toggle']);
    header("Location: index.php");
    exit;
}

$webhooks = $webhookData->getWebhooks();
$title = "Dashboard - Webhook Admin";
include __DIR__ . '/views/dashboard.php';

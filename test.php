<?php
require 'src/WebhookData.php';
$w = new WebhookData();
var_dump($w->deleteWebhook(0));
var_dump($w->getWebhooks());

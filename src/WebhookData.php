<?php
class WebhookData {
    private $file = __DIR__ . '/../data/webhooks.json';
    
    public function __construct() {
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
    }
    
    public function getWebhooks() {
        $data = json_decode(file_get_contents($this->file), true);
        return is_array($data) ? $data : [];
    }
    
    public function addWebhook($url, $token) {
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $webhooks = $this->getWebhooks();
            
            // Check if URL already exists
            foreach ($webhooks as $w) {
                if ($w['url'] === $url) {
                    return false;
                }
            }
            
            $webhooks[] = [
                'url' => $url,
                'token' => $token,
                'active' => true,
                'last_status' => 'Not Tested'
            ];
            
            file_put_contents($this->file, json_encode($webhooks, JSON_PRETTY_PRINT));
            return true;
        }
        return false;
    }
    
    public function deleteWebhook($index) {
        $webhooks = $this->getWebhooks();
        if (isset($webhooks[$index])) {
            unset($webhooks[$index]);
            $webhooks = array_values($webhooks); // Re-index array
            file_put_contents($this->file, json_encode($webhooks, JSON_PRETTY_PRINT));
            return true;
        }
        return false;
    }
    
    public function toggleStatus($index) {
        $webhooks = $this->getWebhooks();
        if (isset($webhooks[$index])) {
            $webhooks[$index]['active'] = !$webhooks[$index]['active'];
            file_put_contents($this->file, json_encode($webhooks, JSON_PRETTY_PRINT));
            return true;
        }
        return false;
    }
    
    public function updateLastStatus($index, $status) {
        $webhooks = $this->getWebhooks();
        if (isset($webhooks[$index])) {
            $webhooks[$index]['last_status'] = $status;
            file_put_contents($this->file, json_encode($webhooks, JSON_PRETTY_PRINT));
            return true;
        }
        return false;
    }
}

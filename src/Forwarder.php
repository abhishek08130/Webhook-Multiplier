<?php
class Forwarder {
    private $webhookData;
    
    public function __construct($webhookData) {
        $this->webhookData = $webhookData;
    }
    
    public function forward($webhooks, $payload) {
        if (empty($webhooks)) return;
        
        $multi_handle = curl_multi_init();
        $curl_handles = [];
        $index_map = []; // Maps curl handle to webhook array index
        
        foreach ($webhooks as $index => $webhook) {
            // Skip inactive webhooks
            if (isset($webhook['active']) && $webhook['active'] === false) {
                continue;
            }
            
            $url = $webhook['url'];
            $token = $webhook['token'] ?? '';
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            
            // Set Headers including Verify Token
            $headers = [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($payload)
            ];
            
            if (!empty($token)) {
                $headers[] = 'Authorization: Bearer ' . $token;
                $headers[] = 'X-Verify-Token: ' . $token;
            }
            
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            curl_multi_add_handle($multi_handle, $ch);
            
            // Store handle to extract response later
            $ch_id = (int)$ch;
            $curl_handles[$ch_id] = $ch;
            $index_map[$ch_id] = $index;
        }
        
        if (empty($curl_handles)) return;
        
        $running = null;
        do {
            curl_multi_exec($multi_handle, $running);
            curl_multi_select($multi_handle);
        } while ($running > 0);
        
        // Capture responses and update status
        foreach ($curl_handles as $ch_id => $ch) {
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            
            $original_index = $index_map[$ch_id];
            
            if ($curlError) {
                $statusMsg = "Failed (cURL Error)";
            } else {
                $statusMsg = ($httpCode >= 200 && $httpCode < 300) ? "Success ($httpCode)" : "Failed ($httpCode)";
            }
            
            // Update the status in JSON
            $this->webhookData->updateLastStatus($original_index, $statusMsg);
            
            curl_multi_remove_handle($multi_handle, $ch);
            curl_close($ch);
        }
        
        curl_multi_close($multi_handle);
    }
}

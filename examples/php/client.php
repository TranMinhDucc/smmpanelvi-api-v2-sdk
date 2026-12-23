<?php

class SmmPanelViClient
{
    private string $apiUrl = 'https://smmpanelvi.com/api/v2';

    public function __construct(private string $apiKey) {}

    private function request(array $payload): array
    {
        $payload['key'] = $this->apiKey;
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_TIMEOUT => 30,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response ?: '{}', true) ?? [];
    }

    public function balance(): array { return $this->request(['action' => 'balance']); }
    public function services(): array { return $this->request(['action' => 'services']); }
    public function status(int $orderId): array { return $this->request(['action' => 'status', 'order' => $orderId]); }
    public function refill(int $orderId): array { return $this->request(['action' => 'refill', 'order' => $orderId]); }

    public function addOrder(int $serviceId, string $link, int $quantity): array
    {
        return $this->request([
            'action' => 'add',
            'service' => $serviceId,
            'link' => $link,
            'quantity' => $quantity,
        ]);
    }
}

// Usage:
$api = new SmmPanelViClient('YOUR_API_KEY');
print_r($api->balance());

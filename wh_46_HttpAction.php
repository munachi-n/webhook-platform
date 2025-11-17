<?php
namespace App\Actions;

use Illuminate\Support\Facades\Http;

class HttpAction
{
    public function run($event, array $config): array
    {
        $method = $config['method'] ?? 'POST';
        $url = $config['url'];
        $headers = $config['headers'] ?? [];
        $body = $config['body'] ?? $event->data;

        $response = Http::withHeaders($headers)->$method($url, $body);
        
        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }
}

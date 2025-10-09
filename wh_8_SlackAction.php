<?php
namespace App\Actions;

use Illuminate\Support\Facades\Http;

class SlackAction
{
    public function run($event, array $config): bool
    {
        $webhookUrl = $config['webhook_url'];
        $message = $config['message'] ?? json_encode($event->data);

        $response = Http::post($webhookUrl, [
            'text' => $message,
        ]);

        return $response->successful();
    }
}

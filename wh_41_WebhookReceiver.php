<?php
namespace App\Services;

class WebhookReceiver
{
    protected array $validSources = [];
    
    public function receive(array $payload): WebhookEvent
    {
        $event = new WebhookEvent();
        $event->source = $payload['source'] ?? 'unknown';
        $event->type = $payload['type'] ?? 'generic';
        $event->data = $payload['data'] ?? [];
        $event->timestamp = now();
        $event->save();
        
        return $event;
    }
    
    public function validateSignature(string $payload, string $signature): bool
    {
        $expected = hash_hmac('sha256', $payload, config('webhook.secret'));
        return hash_equals($expected, $signature);
    }
    
    public function addValidSource(string $source): self
    {
        $this->validSources[] = $source;
        return $this;
    }
}

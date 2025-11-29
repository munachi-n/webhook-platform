<?php
namespace App\Actions;

class TransformAction
{
    public function run($event, array $config): array
    {
        $data = $event->data;
        $transformations = $config['transformations'] ?? [];

        foreach ($transformations as $field => $transformation) {
            if (isset($data[$field])) {
                $data[$field] = match($transformation) {
                    'uppercase' => strtoupper($data[$field]),
                    'lowercase' => strtolower($data[$field]),
                    'trim' => trim($data[$field]),
                    'json_decode' => json_decode($data[$field], true),
                    default => $data[$field],
                };
            }
        }

        return $data;
    }
}

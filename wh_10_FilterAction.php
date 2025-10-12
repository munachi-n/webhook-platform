<?php
namespace App\Actions;

class FilterAction
{
    public function run($event, array $config): array
    {
        $data = $event->data;
        $conditions = $config['conditions'] ?? [];

        return array_filter($data, function ($value, $key) use ($conditions) {
            foreach ($conditions as $condition) {
                $field = $condition['field'];
                $operator = $condition['operator'];
                $expected = $condition['value'];

                if ($key !== $field) continue;

                return match($operator) {
                    'equals' => $value === $expected,
                    'not_equals' => $value !== $expected,
                    'contains' => str_contains($value, $expected),
                    'gt' => $value > $expected,
                    'lt' => $value < $expected,
                    default => true,
                };
            }
            return true;
        }, ARRAY_FILTER_USE_BOTH);
    }
}

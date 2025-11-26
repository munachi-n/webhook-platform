<?php
namespace App\Services;

class ActionExecutor
{
    public function execute(string $actionType, array $config, $event): bool
    {
        $action = $this->resolveAction($actionType);
        return $action->run($event, $config);
    }

    protected function resolveAction(string $type): Action
    {
        $actions = [
            'http' => HttpAction::class,
            'email' => EmailAction::class,
            'slack' => SlackAction::class,
            'transform' => TransformAction::class,
            'filter' => FilterAction::class,
        ];

        return new $actions[$type]();
    }
}

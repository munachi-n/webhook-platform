<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    protected $fillable = [
        'name',
        'trigger',
        'actions',
        'is_active',
    ];

    protected $casts = [
        'actions' => 'array',
        'is_active' => 'boolean',
    ];

    public function runs()
    {
        return $this->hasMany(WorkflowRun::class);
    }

    public function execute(WebhookEvent $event)
    {
        $run = WorkflowRun::create([
            'workflow_id' => $this->id,
            'event_id' => $event->id,
            'status' => 'running',
        ]);

        foreach ($this->actions as $action) {
            try {
                $actionClass = $action['type'];
                $result = (new $actionClass())->execute($event, $action['config'] ?? []);
                $run->logs()->create(['output' => json_encode($result)]);
            } catch (\Exception $e) {
                $run->status = 'failed';
                $run->save();
                return $run;
            }
        }

        $run->status = 'completed';
        $run->save();
        return $run;
    }
}

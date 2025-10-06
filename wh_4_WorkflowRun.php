<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowRun extends Model
{
    protected $fillable = [
        'workflow_id',
        'event_id',
        'status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function event()
    {
        return $this->belongsTo(WebhookEvent::class, 'event_id');
    }

    public function logs()
    {
        return $this->hasMany(WorkflowLog::class);
    }
}

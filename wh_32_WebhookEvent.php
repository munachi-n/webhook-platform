<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    protected $fillable = [
        'source',
        'type',
        'data',
        'payload',
        'processed',
    ];

    protected $casts = [
        'data' => 'array',
        'processed' => 'boolean',
    ];

    public function workflowRuns()
    {
        return $this->hasMany(WorkflowRun::class);
    }
}

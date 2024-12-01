<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

enum NotificationType: string {
    case Coordinator_Change = 'Coordinator_Change';
    case Accepted_Invite = 'Accepted_Invite';
    case Task_Completed = 'Task_Completed';
    case Assigned_Task = 'Assigned_Task';
}

class Notification extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'notification';
    
    protected $fillable = [
        'type',
        'create_date',
        'viewed',
        'emmited_to',
        'project',
        'project_event',
        'checked',
    ];

    protected $casts = [
        'create_date' => 'date',
        'type' => NotificationType::class,
        'checked' => 'boolean',
    ];

    public function getProject()
    {
        if ($this->project) {
            return $this->belongsTo(Project::class, 'project')->first();
        }

        if ($this->project_event) {
            $projectEvent = $this->projectEvent()->first();

            return $projectEvent ? $projectEvent->project() : null;
        }

        return null;
    }


    public function projectEvent()
    {
        return $this->belongsTo(ProjectEvent::class, 'project_event');
    }

    public function emittedTo()
    {
        return $this->belongsTo(Account::class, 'emmited_to');
    }
}


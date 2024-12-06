<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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
        'emitted_to',
        'project',
        'project_event',
        'checked',
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'type' => NotificationType::class,
        'checked' => 'boolean',
    ];


    public function getProject()
    {
        if (!is_null($this->project)) {
            return $this->belongsTo(Project::class, 'project');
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
        return $this->belongsTo(Account::class, 'emitted_to');
    }

    public function description(): string
    {
        switch ($this->type) {
            case NotificationType::Coordinator_Change:
                $project = $this->getProject;
                return $project
                    ? "Coordinator has changed in project '{$project->name}'."
                    :  "The project coordinator has been changed.";

            case NotificationType::Accepted_Invite:
                $project = $this->getProject;
                return $project
                    ? "A new member joined the project '{$project->name}'."
                    : "A new member joined a project.";

            case NotificationType::Task_Completed:
                $task = $this->projectEvent->getTask;
                return $task
                    ? "The task '{$task->name}' has been completed in project '{$this->getProject->name}'."
                    : "A task has been completed.";

            case NotificationType::Assigned_Task:
                $task = $this->projectEvent->getTask;
                return $task
                    ? "You were assigned to task '{$task->name}' in project '{$this->getProject->name}'."
                    : "A task has been assigned.";

            default:
                return "Notification received.";
        }
    }

}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Task;
use App\Models\TaskTable;
use App\Models\Project;
use Illuminate\Support\Facades\Log;

enum EventType: string {
    case Task_Created = 'Task_Created';
    case Task_Completed = 'Task_Completed';
    case Task_Priority_Changed = 'Task_Priority_Changed';
    case Task_Deactivated = 'Task_Deactivated';
    case Task_Assigned = 'Task_Assigned';
    case Task_Unassigned = 'Task_Unassigned';
}

class ProjectEvent extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'project_event';

    protected $fillable = [
        'account',
        'task',
        'time',
        'event_type',
    ];

    protected $casts = [
        'time' => 'datetime',
        'event_type' => EventType::class,
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function getTask()
    {
        return $this->belongsTo(Task::class, 'task');
    }

    //duvida
    public function notifications()
    {
        return $this->hasMany(
            Notification::class,
            'project_event',
            'id',
        );
    }

    public function project()
    {
        $task = $this->getTask()->first();
        if ($task && $task->taskTable) {
            return $task->taskTable->getProject();
        }

        return null;
    }
    //Get the account name that will be displayed in the project event
    public function accountInDescription(): string
    {
        $account = $this->account()->first();
        $accountName = '@' . ($account->username ?? 'Unknown Account');
        return $accountName;
    }
    public function accountRoute(): string
    {
        $account = $this->account()->first();
        if ($account->id) {
            return route('memberAccount.show', ['project' => $this->project->id, 'member' => $account->id]);
        }
        return "";
    }
    public function description(): string
    {
        $taskName = $this->getTask->name ?? 'Unknown Task';

        switch ($this->event_type) {
            case EventType::Task_Created:
                return " created task \"$taskName\"";

            case EventType::Task_Completed:
                return " marked task \"$taskName\" as completed";

            case EventType::Task_Priority_Changed:
                return " changed the priority of task \"$taskName\"";

            case EventType::Task_Deactivated:
                return " deactivated task \"$taskName\"";

            case EventType::Task_Assigned:
                return " was assigned to task \"$taskName\"";

            case EventType::Task_Unassigned:
                return " was unassigned from task \"$taskName\"";

            default:
                return "An event occurred for task \"$taskName\"";
        }
    }
    public function type(): string
    {
        $type = $this->event_type->name ?? 'Unknown';
        return "$type";
    }

}

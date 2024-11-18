<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'date',
        'event_type',
    ];

    protected $casts = [
        'date' => 'date',
        'event_type' => EventType::class,
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function task()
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
}

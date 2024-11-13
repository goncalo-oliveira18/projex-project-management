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
        'eventType'
    ];

    protected $casts = [
        'date' => 'date',
        'eventType' => EventType::class,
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
    public function taskCompletedNotifications()
    {
        return $this->hasManyThrough(
            Notification::class,         
            TaskCompletedNotification::class, 
            'notifies',                  
            'id',                       
            'id',                        
            'notification_id'           
        );
    }

    public function assginedCompletedNotifications()
    {
        return $this->hasManyThrough(
            Notification::class,         
            AssignedCompletedNotification::class, 
            'notifies',                  
            'id',                       
            'id',                        
            'notification_id'           
        );
    }
}

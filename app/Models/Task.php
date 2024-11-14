<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

enum EventType: string {
    case High = 'High';
    case Medium = 'Medium';
    case Low = 'Low';
}

class Task extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'task';

    protected $fillable = [
        'task_table',
        'name',
        'description',
        'start_date',
        'delivery_date',
        'finish_date',
        'priority',
        'position',
    ];

    protected $casts = [
        'start_date' => 'date',
        'finish_date' => 'date',
        'delivery_date' => 'date',
        'priority' => Priority::class
    ];

    public function taskTable()
    {
        return $this->belongsTo(TaskTable::class, 'task_table');
    }

    //duvida
    public function accounts()
    {
        return $this->belongsToMany(Account::class, 'account_task', 'task', 'account')
    }

    public function accountTasks()
    {
        return $this->hasMany(AccountTask::class, 'task');
    }

    public function projectEvents()
    {
        return $this->hasMany(ProjectEvent::class, 'task');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'project'); 
    }
}
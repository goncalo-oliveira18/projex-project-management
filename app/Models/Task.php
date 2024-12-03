<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

enum Priority: string {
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
        'start_date' => 'date:Y-m-d',
        'finish_date' => 'date:Y-m-d',
        'delivery_date' => 'date:Y-m-d',
        'priority' => Priority::class
    ];

    public function taskTable()
    {
        return $this->belongsTo(TaskTable::class, 'task_table');
    }

    public function accounts()
    {
        return $this->belongsToMany(Account::class, 'account_task', 'task', 'account');
    }

    public function projectEvents()
    {
        return $this->hasMany(ProjectEvent::class, 'task');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'project'); 
    }
    public function getProject()
    {
        return $this->taskTable->getProject()->first();
    }
}
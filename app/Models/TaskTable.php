<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskTable extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'task_table';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'project_id',
        'position',
    ];

    /**
     * Get the project that owns the task_table.
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Get the tasks for the task_table.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'task_table');
    }

    public function tasksByPosition(){
        return $this->hasMany(Task::class, 'task_table')->orderBy('position');
    }
}

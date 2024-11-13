<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\EventType;

class Comment extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'comment';

    protected $fillable = [
        'account',
        'project',
        'content',
        'create_date',
        'task'
    ];

    protected $casts = [
        'create_date' => 'date',
        'content' => 'string',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task');
    }

}

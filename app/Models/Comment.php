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
        'content',
        'create_date',
        'task'
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'content' => 'string',
    ];

    public function getAccount()
    {
        return $this->belongsTo(Account::class, 'account');
    }
    public function getTask()
    {
        return $this->belongsTo(Task::class, 'task');
    }

    public function getProject()
    {
        return $this->getTask()->taskTable->getProject()->first();
    }


}

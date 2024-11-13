<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskCompletedNotification extends Model
{
    use HasFactory;
    public $timestamps = false;

     protected $table = 'task_completed_notification';
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'notifies',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'id');
    }

    public function projectEvent()
    {
        return $this->belongsTo(ProjectEvent::class, 'notifies');
    }
}

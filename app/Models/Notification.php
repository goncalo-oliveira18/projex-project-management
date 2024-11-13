<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'notification';
    
    protected $fillable = [
        'create_date',
        'viewed',
        'emmited_to',
    ];

    public function coordinatorNotification()
    {
        return $this->hasOne(CoordinatorNotification::class, 'id');
    }

    public function acceptedInviteNotification()
    {
        return $this->hasOne(AcceptedInviteNotification::class, 'id');
    }

    public function taskCompletedNotification()
    {
        return $this->hasOne(TaskCompletedNotification::class, 'id');
    }

    public function assignedTaskNotification()
    {
        return $this->hasOne(AssignedTaskNotification::class, 'id');
    }

    public function emittedTo()
    {
        return $this->belongsTo(Account::class, 'emmited_to');
    }
}


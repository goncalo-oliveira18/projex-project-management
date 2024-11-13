<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcceptedInviteNotification extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'accepted_invite_notification';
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

    public function project()
    {
        return $this->belongsTo(Project::class, 'notifies');
    }
    
}

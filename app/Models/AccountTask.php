<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountTask extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'account_task';

    protected $fillable = [
        'account',
        'task',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task');
    }
}

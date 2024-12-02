<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumMessage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'forum_message';

    protected $fillable = [
        'account',
        'project',
        'content',
        'create_date'
    ];

    protected $casts =[
        'create_date' => 'datetime',
        'content' => 'string',
    ];

    public function getAccount()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project');
    }
}

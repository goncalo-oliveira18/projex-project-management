<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'invitation';

    protected $fillable = [
        'project',
        'account',
        'accepted',
    ];

    /**
     * The project that the invitation belongs to.
     */
    public function getProject()
    {
        return $this->belongsTo(Project::class, 'project');
    }

    /**
     * The account that the invitation is for.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }
}

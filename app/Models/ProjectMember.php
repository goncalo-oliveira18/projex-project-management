<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

enum Layout: string
{
    case None = 'None';
    case RightUp = 'RightUp';
    case RightDown = 'RightDown';
    case LeftUp = 'LeftUp';
    case LeftDown = 'LeftDown';
}

class ProjectMember extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'project_member';

    protected $fillable = [
        'account', 
        'project', 
        'is_favourite', 
        'forum_component', 
        'analytics_component', 
        'members_component', 
        'productivity_component',
        'last_accessed',
    ];

    protected $casts = [
        'forum_component' => Layout::class,
        'analytics_component' => Layout::class,
        'members_component' => Layout::class,
        'productivity_component' => Layout::class,
        'last_accessed' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'project';

    protected $fillable = [
        'name',
        'description',
        'isPublic',
        'archived',
        'createDate',
        'finishDate',
        'project_coordinator_id',
    ];

    public function coordinator(){
        return $this->belongsTo(Account::class, 'project_coordinator_id');
    }

    /**
     * Define the many-to-many relationship between Project and Account via ProjectMember.
    */
    public function members()
    {
        return $this->belongsToMany(Account::class, 'project_member', 'project', 'account')
                    ->withPivot('is_favourite', 'forum_component', 'analytics_component', 'members_component', 'productivity_component');
    }

    /**
     * Get all invitations for the project.
     */
    public function invitations()
    {
        return $this->hasMany(Invitation::class, 'project');
    }


    /**
     * Get the task tables for the project.
     *
     */
    public function taskTables(): HasMany
    {
        return $this->hasMany(TaskTable::class, 'project');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'project'); 
    }

    public function forumMessages()
    {
        return $this->hasMany(ForumMessage::class, 'project'); 
    }

    //duvida

    public function acceptedInviteNotifications()
    {
        return $this->hasManyThrough(
            Notification::class,               
            AcceptedInviteNotification::class, 
            'notifies',                         // Chave estrangeira na tabela intermediária
            'id',                               // Chave primária na tabela final
            'id',                               // Chave primária do projeto
            'notification_id'                   // Chave estrangeira na tabela intermediária
        );
    }

    public function coordinatorNotifications()
    {
        return $this->hasManyThrough(
            Notification::class,         
            CoordinatorNotification::class, 
            'notifies',                  
            'id',                       
            'id',                        
            'notification_id'           
        );
    }
}


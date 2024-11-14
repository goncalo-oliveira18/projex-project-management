<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Added to define Eloquent relationships.
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $table = 'account';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    //ToDO admin in fillable?
    protected $fillable = [
        'username',
        'password',
        'name',
        'email',
        'workfield',
        'city',               // foreign key for city
        'blocked',
        'account_image_id'     // foreign key for account_image
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'blocked' => 'boolean',
        'admin' => 'boolean',
    ];

    /**
     * Define relationship with the City model.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city');
    }

    /**
     * Define relationship with the AccountImage model.
     */
    public function accountImage(): BelongsTo
    {
        return $this->belongsTo(AccountImage::class, 'account_image_id');
    }

    /**
     * Define the many-to-many relationship between Account and Project via ProjectMember.
     */

     //ToDo is a ProjectMember Model still needed?
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_member', 'account', 'project')
                    ->withPivot('is_favourite', 'forum_component', 'analytics_component', 'members_component', 'productivity_component');
    }

    //duvida:
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'account_task', 'account', 'task')
    }

    public function tasks()
    {
        return $this->hasMany(AccountTask::class, 'task');
    }

    /**
     * Get all invitations for the account.
     */
    public function invitations()
    {
        return $this->hasMany(Invitation::class, 'account');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'emmited_to');
    }

    public function forumMessages()
    {
        return $this->hasMany(ForumMessage::class, 'account');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'account');
    }

    public function projectEvents()
    {
        return $this->hasMany(ProjectEvent::class, 'account');
    }

}

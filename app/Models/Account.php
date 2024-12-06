<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Log;
// Added to define Eloquent relationships.
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Authenticatable implements CanResetPassword
{
    protected static function boot()
    {
        parent::boot();
    
        static::deleting(function ($user) {
            // Encontra o usuário genérico "unknown"
            $unknownUser = Account::where('email', 'unknown@example.com')->first();
    
            if (!$unknownUser) {
                throw new \Exception('Unknown user not found. Please create it first.');
            }
    
            //e coordenadores?
            $tasks = $user->tasks()->get(); // Busca as tarefas associadas ao usuário
            $comments = $user->comments()->get();
            $projectsAsMember = $user->projects()->get();
            $forumMessages = $user->forumMessages()->get();
            foreach ($projectsAsMember as $project) {
                $project->members()->detach($user->id);

                $isAlreadyMember = $project->members()->wherePivot('account', $unknownUser->id)->exists();
                if (!$isAlreadyMember) {
                    $project->members()->attach($unknownUser->id, [
                        'is_favourite' => false,
                    ]);
                }
            }
    
            // Atualiza as tarefas associadas a esse usuário
            

            foreach ($tasks as $task) {
                $task->accounts()->sync([$unknownUser->id]);
            }

            ProjectEvent::where('account', $user->id)->update(['account' => $unknownUser->id]);
    
             // Busca os comentários associados ao usuário
            foreach ($comments as $comment) {
                Log::info("Reassigning comment {$comment->id} to unknown user {$unknownUser->id}");
                $comment->update(['account' => $unknownUser->id]); // Substitui pelo unknown user
                Log::info("Comment {$comment->id} reassigned successfully.");
            }

            foreach ($forumMessages as $message) {
                Log::info("Reassigning forum message {$message->id} to unknown user {$unknownUser->id}");
                $message->update(['account' => $unknownUser->id]); // Substitui pelo unknown user
                Log::info("Forum message {$message->id} reassigned successfully.");
            }
        });
    }

    use HasApiTokens, HasFactory, Notifiable;

    // Don't add create and update timestamps in database.
    public $timestamps  = false;

    protected $table = 'account';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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
    public function city()
    {
        return $this->belongsTo(City::class, 'city');
    }

    /**
     * Define relationship with the AccountImage model.
     */
    public function accountImage()
    {
        return $this->belongsTo(AccountImage::class, 'account_image_id');
    }

    /**
     * Define the many-to-many relationship between Account and Project via ProjectMember.
     */

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_member', 'account', 'project')
                    ->withPivot('is_favourite', 'forum_component', 'analytics_component', 'members_component', 'productivity_component');
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'account_task', 'account', 'task');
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
        return $this->hasMany(Notification::class, 'emitted_to');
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

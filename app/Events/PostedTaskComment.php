<?php

namespace App\Events;

use App\Models\Comment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostedTaskComment implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $comment;
    /**
     * Create a new event instance.
     */
    public function __construct($commentId)
    {
        $this->comment = Comment::with('getAccount.accountImage')->find($commentId);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return ['projeX'];
    }
    public function broadcastAs(){
        return 'posted-comment';
    }
    public function broadcastWith()
    {
        return [
            'task_id' => $this->comment->task,
            'project_id' => $this->comment->project,
            'comment_id' => $this->comment->id,
            'account_name' => $this->comment->getAccount->name,
            'account_image' => $this->comment->getAccount->accountImage->image ?? '/assets/account/defaultUser.png',
            'comment_content' => $this->comment->content,
            'comment_date' => $this->comment->create_date->format('d M Y, H:i'),
        ];
    }
}

<?php

namespace App\Events;

use App\Models\Invitation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InvitedToProject implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $invitation;

    /**
     * Create a new event instance.
     */
    public function __construct($invitationId)
    {
        $this->invitation = Invitation::with('getProject', 'account')->find($invitationId);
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

    public function broadcastAs()
    {
        return 'invited-to-project';
    }

    public function broadcastWith()
    {
        return [
            'project_name' => $this->invitation->getProject->name,
            'project_id' => $this->invitation->getProject->id,
            'invitation_id' => $this->invitation->id,
            'invitation_status' => $this->invitation->accepted,
            'account_id' => $this->invitation->account,
        ];
    }
}


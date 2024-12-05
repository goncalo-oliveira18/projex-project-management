<?php

namespace App\Events;

use App\Models\Account;
use App\Models\Invitation;
use App\Models\Notification;
use App\Models\Project;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotificationEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;
    /**
     * Create a new event instance.
     */

    public function __construct($notificationId)
    {
        try {
            // Attempt to find the notification, or fail if it doesn't exist

            $this->notification = Notification::find($notificationId);
            Log::info($this->notification->type->value);
        } catch (\Exception $e) {
            $this->notification = null;
            return;
        }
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
        return 'project-notification';
    }

    public function broadcastWith()
    {
        if($this->notification->type->value == 'Task_Completed' || $this->notification->type->value == 'Assigned_Task') {
            Log::info($this->notification->emmited_to);
            return [
                'notification_id' => $this->notification->id,
                'notification_description' => $this->notification->description(),
                'account_id' => $this->notification->emitted_to,
            ];
        }
        else{
            return [
                'notification_id' => $this->notification->id,
                'notification_description' => $this->notification->description(),
                'project_id' => $this->notification->getProject()->first()->id,
            ];
        }
    }
}


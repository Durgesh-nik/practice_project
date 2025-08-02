<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Broadcasting\PrivateChannel;

class CategoryCreated extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    protected $category;

    protected $userId;

    /**
     * Create a new notification instance.
     */
    public function __construct($category, $userId)
    {
        $this->category = $category;
        $this->userId = $userId;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'category_id' => $this->category->id,
            'message' => 'A new category has been created: ' . $this->category->name,
        ];
    }

    /**
     * Get the broadcastable representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'category_id' => $this->category->id,
            'message' => 'A new category has been created: ' . $this->category->name,
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("App.Models.User.{$this->userId}")
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Profile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StoryDecision extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $title, public string $status) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject('VibeStories submission update')->line('Your story “'.$this->title.'” has been '.$this->status.'.')->action('My submissions', url('/submissions'));
    }

    public function shouldSend(object $notifiable, string $channel): bool
    {
        return $notifiable->hasVerifiedEmail() && Profile::whereUserId($notifiable->id)->where('updates', true)->exists();
    }
}

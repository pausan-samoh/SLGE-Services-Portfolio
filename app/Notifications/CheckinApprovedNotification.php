<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CheckinApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public $checkin)
    {
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // ส่งทั้ง Email และเก็บใน DB
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Check-in Approved')
            ->line('Your check-in for the event "'.$this->checkin->activity->name.'" has been approved ✅')
            ->action('View Details', url('/checkins/'.$this->checkin->id))
            ->line('Thank you for participating in our event!');
    }

    public function toArray($notifiable)
    {
        return [
            'success' => 'Your check-in for the event "'.$this->checkin->activity->name.'" has been approved ✅',
            'checkin_id' => $this->checkin->id,
        ];
    }
}

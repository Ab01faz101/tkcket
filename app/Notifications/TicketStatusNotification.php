<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $status,
        public int $ticketId
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $messages = [
            'accepted' => [
                'title' => 'تأیید اولیه درخواست',
                'message' => 'درخواست شما توسط مدیر بررسی و تأیید اولیه شد.',
            ],

            'approved' => [
                'title' => 'تأیید نهایی درخواست',
                'message' => 'درخواست شما با موفقیت تأیید نهایی شد.',
            ],

            'rejected' => [
                'title' => 'رد درخواست',
                'message' => 'متأسفانه درخواست شما توسط مدیر رد شد.',
            ],
        ];

        return [
            'ticket_id' => $this->ticketId,
            'status' => $this->status,
            'title' => $messages[$this->status]['title'],
            'message' => $messages[$this->status]['message'],
        ];
    }
}

<?php

namespace  App\Modules\User\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;


class EmailUpdate extends Notification implements ShouldQueue
{
    use Queueable;
    private $token, $new_email;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($token, $new_email)
    {
        $this->token = $token;
        $this->new_email = $new_email;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {

        return (new MailMessage)
            ->view('emails.email update confirm', ['token' => $this->token, 'email' => $this->new_email])
            ->subject('Email update request');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}

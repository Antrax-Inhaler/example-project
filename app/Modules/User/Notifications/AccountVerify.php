<?php

namespace  App\Modules\User\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;


class AccountVerify extends Notification implements ShouldQueue
{
    use Queueable;
    private $code, $newEmail;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($code, $newEmail)
    {
        $this->code = $code;
        $this->newEmail = $newEmail;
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
            ->view('emails.account verification', ['verifyCode' => $this->code, 'email' => $this->newEmail])
            ->subject('Example-Project.net account verification code');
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

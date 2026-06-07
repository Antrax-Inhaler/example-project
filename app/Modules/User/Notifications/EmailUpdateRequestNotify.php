<?php

namespace  App\Modules\User\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;


class EmailUpdateRequestNotify extends Notification
{
    use Queueable;

    private $user, $encryptedId, $token;
    public $email;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user, $newEmail, $encryptedId, $token)
    {
        $this->user         = $user;
        $this->email        = $newEmail;
        $this->encryptedId = ($encryptedId == '')? 'empty': $encryptedId;
        $this->token        = $token;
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

        // UjQ0PQ==
        return (new MailMessage)
                ->view('emails.email_update_request_confirmation',
                    ['user' => $this->user, 'encryptedId' => $this->encryptedId, 'token' => $this->token, 'newEmail' => $this->email])
                ->subject('Example-Project.net: ' . _('Email Change Request Confirmation'));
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

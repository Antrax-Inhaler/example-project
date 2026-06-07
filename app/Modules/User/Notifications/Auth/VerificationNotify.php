<?php

namespace  App\Modules\User\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;


class VerificationNotify extends Notification implements ShouldQueue
{
    use Queueable;
    private $verificationCode, $webRequest, $token;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($verificationCode, $token ='', $webRequest = 0)
    {
        //$this->user = $user;
        $this->verificationCode = $verificationCode;
        $this->webRequest = $webRequest; //if webrequest is true, send link, not only verification code
        $this->token = $token;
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

        if($this->webRequest) {
            return (new MailMessage)
                ->view('emails.account verification link', ['verificationCode' => $this->verificationCode, 'token' => $this->token, 'email' => $notifiable->email])
                ->subject('Example-Project.net: ' . _('Password reset verification code'));
        }
        else {
            return (new MailMessage)
                ->view('emails.account verification', ['verificationCode' => $this->verificationCode])
                ->subject('Example-Project.net: ' . _('Account verification code'));
        }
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

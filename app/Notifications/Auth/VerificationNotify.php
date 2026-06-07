<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;


class VerificationNotify extends Notification implements ShouldQueue
{
    use Queueable;
    private int $verificationCode;
    private bool $includeLink;
    private string $token;
    private string $userFirstName;
    private bool $isNewUser;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(int $verificationCode, string $token ='', bool $includeLink = false, string $userFirstName = '', bool $isNewUser = false)
    {
        //$this->user = $user;
        $this->verificationCode = $verificationCode;
        $this->includeLink = $includeLink; //if $includeLink is true, send link, not only verification code
        $this->token = $token;
        $this->userFirstName = $userFirstName;
        $this->isNewUser = $isNewUser;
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
        if($this->isNewUser) {
            return (new MailMessage)
                ->view('emails.account password setup', ['userFirstName' => $this->userFirstName, 'verificationCode' => $this->verificationCode, 'token' => $this->token, 'email' => $notifiable->email])
                ->subject('Example-Project.net: ' . _('Welcome!'));
        }
        else if($this->includeLink) {
            return (new MailMessage)
                ->view('emails.password reset', ['verificationCode' => $this->verificationCode, 'token' => $this->token, 'email' => $notifiable->email])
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

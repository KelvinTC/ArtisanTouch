<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    private $email;
    private $password;
    private $full_name;

    /**
     * Create a new message instance.
     *
     * @param $email
     * @param $full_name
     * @param $password
     */
    public function __construct($email , $full_name , $password)
    {
        $this->email = $email;
        $this->full_name = $full_name;
        $this->password = $password;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = (new MailMessage)
            ->greeting('Dear '. ucwords($this->full_name))
            ->line('Welcome to ' . config('app.url'))
            ->line('Your Login details are as follows :')
            ->line('Email : ' . $this->email)
            ->line('Password : ' . $this->password)
            ->action('Login' , config('app.url'))
            ->line('Thank you for using Steward ' . config('app.name'));
        return  $this->subject('Welcome to ' . config('app.name'))
            ->markdown('vendor.notifications.email' , $mail->data());

    }
}

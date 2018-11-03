<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailVerification extends Mailable
{
    use Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if($this->user->updateemail != ''){
            return $this->view('app.email.updateemail')->with([
                'email_token' => $this->user->email_token    
            ]);
        }else{
            return $this->view('app.email.verifyaccount')->with([
                'email_token' => $this->user->email_token    
            ]);
        }

    }
}

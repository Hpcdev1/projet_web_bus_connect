<?php

namespace App\Services;

use App\Mail\AdminNewUserMail;
use App\Mail\UserWelcomeMail;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendWelcomeAndNotifyAdmin($user)
    {
        Mail::to($user->email)
            ->send(new UserWelcomeMail($user));

        Mail::to('hospicehospice74@gmail.com')
            ->send(new AdminNewUserMail($user));
    }
}


<?php

namespace App\Services;

use App\Mail\AdminNewUserMail;
use App\Mail\ReservationConfirmedMail;
use App\Mail\UserWelcomeMail;
use App\Models\Reservation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendWelcomeAndNotifyAdmin($user)
    {
        Mail::to($user->email)
            ->queue(new UserWelcomeMail($user));

        Mail::to('hospicehospice74@gmail.com')
            ->queue(new AdminNewUserMail($user));
    }

}


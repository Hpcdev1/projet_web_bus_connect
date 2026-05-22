<?php

namespace App\Services;

use App\Mail\ReservationConfirmedMail;
use App\Mail\AdminNewReservationMail;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ReservationMailService
{
    /**
     * Envoie les emails liés à une réservation confirmée
     */
    public function sendReservationEmails(Reservation $reservation): void
    {
        try {
            // Email à l'utilisateur
            Mail::to($reservation->user->email)
                ->send(new ReservationConfirmedMail($reservation));

            // Email à l'administrateur
            Mail::to('hospicehospice74@gmail.com')
                ->send(new AdminNewReservationMail($reservation));

            Log::info('📧 Emails de réservation envoyés avec succès', [
                'reservation_id' => $reservation->id,
                'numero_billet'  => $reservation->numero_billet,
                'user_email'     => $reservation->user->email
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi emails réservation', [
                'reservation_id' => $reservation->id,
                'error'          => $e->getMessage()
            ]);
        }
    }
}
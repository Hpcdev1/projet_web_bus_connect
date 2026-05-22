<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\AdminNewReservationMail;
use App\Mail\ReservationConfirmedMail;
use App\Models\Reservation;
use App\Models\Trips;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use App\Services\ReservationMailService;
use FedaPay\FedaPay;
use FedaPay\Transaction;

class ReservationsController extends Controller
{

    protected $reservationMailService;

    public function __construct(ReservationMailService $reservationMailService)
    {
        $this->reservationMailService = $reservationMailService;
    }

     /**
     * Finalisation après paiement réussi (appelée par webhook ou callback)
     */
   public function finalizeReservation(Reservation $reservation)
    {
        $reservation->update([
            'statut'  => 'confirmé',
            'paid_at' => now(),
        ]);

        $trip = $reservation->trip;

        // Mise à jour statut du trip si complet
        $taken = Reservation::where('trip_id', $trip->id)
                    ->where('statut', 'confirmé')
                    ->count();

        if ($taken >= ($trip->bus?->capacite ?? 45)) {
            $trip->update(['statut' => 'complet']);
        }

        // Envoi des emails de réservation
        $this->reservationMailService->sendReservationEmails($reservation);

        return $reservation;
    }


    public function step(){
        $trajets = Trips::with(['bus', 'destination'])
            ->where('statut', 'actif')
            ->where('date_depart', '>=', now()->toDateString())
            ->orderBy('date_depart')
            ->orderBy('heure_depart')
            ->get();

        $formattedTrajets = $trajets->map(function ($trip) {
            $totalSeats = $trip->bus?->capacite ?? 45;
            $takenSeats = Reservation::where('trip_id', $trip->id)
                            ->where('statut', '!=', 'annulé')
                            ->count();

            $available = max(0, $totalSeats - $takenSeats);

            return [
                'id'              => $trip->id,
                'from'            => $trip->destination?->ville_depart ?? 'Inconnu',
                'to'              => $trip->destination?->ville_arrivee ?? 'Inconnu',
                'code_from'       => $trip->destination?->code_depart ?? 'DEP',
                'code_to'         => $trip->destination?->code_arrivee ?? 'ARR',
                'heure_depart'    => Carbon::parse($trip->heure_depart)->format('H:i'),
                'duration'        => $trip->duree_estimee ?? '4h 00',
                'prix'            => $trip->prix ?? 8500,
                'bus_type'        => $trip->bus?->type ?? 'Standard',
                'days'            => Carbon::parse($trip->date_depart)->format('l d M Y'),
                'total_seats'     => $totalSeats,
                'taken_seats'     => $takenSeats,
                'available_seats' => $available,
                'next_seat'       => $takenSeats + 1,
                'is_full'         => $available <= 0,
            ];
        });

    return view('users.step', ['trajets' => $formattedTrajets]);
    }

    public function store(Request $request)
    {
       $user = auth()->user();

    $validated = $request->validate([
        'trip_id'          => 'required|exists:trips,id',
        'methode_paiement' => 'required|in:mobile_money,stripe',
        'reseau_mobile'    => 'required_if:methode_paiement,mobile_money|in:MTN,Moov,Orange',
        'momo_num'         => 'required_if:methode_paiement,mobile_money|digits_between:8,13',

    ]);

    $trip = Trips::with('bus')->findOrFail($validated['trip_id']);

    

    if ($trip->statut !== 'actif') {
        return response()->json(['success' => false, 'message' => 'Ce trajet n\'est plus disponible.'], 422);
    }

    $totalSeats = $trip->bus?->capacite ?? 45;
    $takenSeats = Reservation::where('trip_id', $trip->id)
                    ->whereIn('statut', ['confirmé', 'en_attente'])
                    ->count();

    if ($takenSeats >= $totalSeats) {
        return response()->json(['success' => false, 'message' => 'Désolé, ce bus est complet.'], 422);
    }

    $seatNumber = $takenSeats + 1;

    // Prix directement depuis la base, plus de fallback
        $frais_service = round($trip->prix * 0.02, 2);
        $prix_total    = $trip->prix + $frais_service;

    $reservation = Reservation::create([
        'user_id'          => $user->id,
        'trip_id'          => $trip->id,
        'seat_number'      => $seatNumber,
        'prix_total'       => $prix_total,
        'frais_service'    => $frais_service,
        'methode_paiement' => $validated['methode_paiement'],
        'reseau_mobile'    => $validated['reseau_mobile'],
        'numero_billet'    => Reservation::generateNumero(),
        'statut'           => 'en_attente',
    ]);

    if ($validated['methode_paiement'] === 'mobile_money') {
        return $this->initiateFedapayPayment($reservation, $trip, $validated['momo_num']);
    } 


    // Stripe plus tard
    return $this->initiateStripePayment($reservation, $trip);

        
    }

    /**
 * Initiation Paiement Fedapay (Mobile Money)
 */
private function initiateFedapayPayment(Reservation $reservation, Trips $trip, string $phoneNumber)
{
    try {
        FedaPay::setApiKey(config('services.fedapay.secret'));
        FedaPay::setEnvironment(config('services.fedapay.environment', 'sandbox'));

        $amount = (int) round($reservation->prix_total);

        // Log pour debug
        Log::info('FedaPay init', [
            'api_key_set'  => !empty(config('services.fedapay.secret')),
            'environment'  => config('services.fedapay.environment'),
            'amount'       => $amount,
            'phone'        => $phoneNumber,
        ]);

        $transaction = Transaction::create([
            'description'  => "Billet BusConnect - {$reservation->numero_billet}",
            'amount'       => $amount,
            'currency'     => ['iso' => 'XOF'],
            'callback_url' => route('fedapay.callback', $reservation->id),
            'customer'     => [
                'firstname' => $reservation->user->first_name ?? 'Client',
                'lastname'  => $reservation->user->last_name  ?? '',
                'email'     => $reservation->user->email,
                'phone_number' => [
                    'number'  => preg_replace('/^\+229/', '', $phoneNumber),
                    'country' => 'BJ',
                ],
            ],
            'metadata' => [
                'reservation_id' => $reservation->id,
                'numero_billet'  => $reservation->numero_billet,
            ],
        ]);

        $token = $transaction->generateToken();

        return response()->json([
            'success'     => true,
            'payment_url' => $token->url,  // ← objet, pas tableau
            'reservation' => [
                'id'            => $reservation->id,
                'numero_billet' => $reservation->numero_billet,
            ],
        ]);

    } catch (\Exception $e) {
        Log::error('FedaPay Error', [
            'message'        => $e->getMessage(),
            'reservation_id' => $reservation->id,
            'amount'         => (int) round($reservation->prix_total),
            'env'            => config('services.fedapay.environment'),
        ]);

        $reservation->delete();

        return response()->json([
            'success' => false,
            'message' => 'Erreur paiement : ' . $e->getMessage(),
        ], 500);
    }
}

public function fedapayCallback(Request $request, $reservationId)
{
    $reservation = Reservation::findOrFail($reservationId);

    // Vérifier le statut du paiement (idéalement via l'API Fedapay)
    // Pour l'instant on simule en mode sandbox
    if ($request->has('status') && $request->status === 'approved') {
        
        $this->finalizeReservation($reservation);
        
        return redirect()->route('billet', $reservation->id)
                         ->with('success', 'Paiement réussi !');
    }

    // Si paiement échoué ou annulé
    return redirect()->route('users.step')
                     ->with('error', 'Paiement annulé ou échoué.');
}

/**
 * Webhook Fedapay (recommandé pour la fiabilité)
 */
public function fedapayWebhook(Request $request)
{
    // À implémenter plus tard pour plus de sécurité
    Log::info('Fedapay Webhook reçu', $request->all());
    return response()->json(['status' => 'received']);
}

/**
 * Initiation Paiement Stripe
 */
private function initiateStripePayment(Reservation $reservation, Trips $trip)
{
    try {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $amount = (int) round($reservation->prix_total); // en XOF

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'mode'                 => 'payment',

            'line_items' => [[
                'price_data' => [
                    'currency'     => 'xof',
                    'unit_amount'  => $amount, // Stripe XOF = pas de centimes
                    'product_data' => [
                        'name'        => "Billet BusConnect — {$reservation->numero_billet}",
                        'description' => "{$trip->destination?->ville_depart} → {$trip->destination?->ville_arrivee} · Siège {$reservation->seat_number}",
                    ],
                ],
                'quantity' => 1,
            ]],

            'customer_email' => $reservation->user->email,

            'success_url' => route('stripe.callback', $reservation->id)
                             . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url'  => route('users.step')
                             . '?stripe=cancelled',

            'metadata' => [
                'reservation_id' => $reservation->id,
                'numero_billet'  => $reservation->numero_billet,
            ],
        ]);

        return response()->json([
            'success'     => true,
            'payment_url' => $session->url, // ← JS fait window.location.href
        ]);

    } catch (\Exception $e) {
        Log::error('Stripe Error', [
            'message'        => $e->getMessage(),
            'reservation_id' => $reservation->id,
        ]);

        $reservation->delete();

        return response()->json([
            'success' => false,
            'message' => 'Erreur Stripe : ' . $e->getMessage(),
        ], 500);
    }
}

public function stripeCallback(Request $request, $reservationId)
{
    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

    $reservation = Reservation::findOrFail($reservationId);

    try {
        // Vérifie que la session est bien payée
        $session = \Stripe\Checkout\Session::retrieve(
            $request->query('session_id')
        );

        if ($session->payment_status === 'paid') {
            $this->finalizeReservation($reservation);

            return redirect()->route('billet', $reservation->id)
                             ->with('success', 'Paiement Stripe réussi !');
        }

        return redirect()->route('users.step')
                         ->with('error', 'Paiement non complété.');

    } catch (\Exception $e) {
        Log::error('Stripe Callback Error', ['msg' => $e->getMessage()]);

        return redirect()->route('users.step')
                         ->with('error', 'Erreur de vérification Stripe.');
    }
}

 public function billet($id)
{
    $reservation = Reservation::with(['user', 'trip.bus', 'trip.destination'])
                    ->where('user_id', auth()->id())
                    ->findOrFail($id);

    return view('users.billet', compact('reservation'));
}

/**
 * Liste de tous les billets de l'utilisateur (Mes Billets)
 */
public function billets()
{
    $billets = Reservation::with(['trip.bus', 'trip.destination'])
                ->where('user_id', auth()->id())
                ->where('statut', 'confirmé')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

    return view('users.billets', compact('billets'));
}

}
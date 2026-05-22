<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Reservation extends Model
{
    //
      use HasFactory;
 
   protected $fillable = [
        'user_id',
        'trip_id',
        'seat_number',
        'prix_total',
        'frais_service',
        'methode_paiement',
        'reseau_mobile',
        'numero_billet',
        'statut',
        'payment_reference',   // ← Ajouté (important pour Fedapay/Stripe)
        'paid_at',             // ← Ajouté (date de paiement réussi)
    ];

    protected $casts = [
        'prix_total'       => 'decimal:2',
        'frais_service'    => 'decimal:2',
        'paid_at'          => 'datetime',
        'seat_number'      => 'integer',
    ];

    // ── Relations ──────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trips::class, 'trip_id');   // ← Correction : Trip (singulier)
    }

    // ── Helpers ────────────────────────────────────────────

    public static function generateNumero(): string
    {
        do {
            $code = 'BC-' . strtoupper(substr(uniqid(), -6)) . '-' . rand(1000, 9999);
        } while (self::where('numero_billet', $code)->exists());

        return $code;
    }

    public function getPrixFormatAttribute(): string
    {
        return number_format($this->prix_total, 0, ',', ' ') . ' FCFA';
    }

    public function getSeatFormattedAttribute(): string
    {
        return str_pad($this->seat_number, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Données chiffrées pour le QR Code
     * Seuls ton système de scan interne pourra le déchiffrer
     */
    public function getEncryptedQrDataAttribute(): string
    {
        $data = [
            'id'            => $this->id,
            'numero_billet' => $this->numero_billet,
            'user_id'       => $this->user_id,
            'trip_id'       => $this->trip_id,
            'seat'          => $this->seat_number,
            'prix'          => $this->prix_total,
            'date'          => $this->trip?->date_depart?->format('Y-m-d'),
            'timestamp'     => now()->timestamp,   // Pour éviter la réutilisation
        ];

        return Crypt::encryptString(json_encode($data));
    }

    /**
     * Scope pour les réservations confirmées
     */
    public function scopeConfirmed($query)
    {
        return $query->where('statut', 'confirmé');
    }

    /**
     * Vérifie si le paiement est validé
     */
    public function isPaid(): bool
    {
        return $this->statut === 'confirmé' && $this->paid_at !== null;
    }
}

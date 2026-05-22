<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .wrapper { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #0f172a, #1d4ed8); padding: 25px 30px; color: white; display: flex; align-items: center; gap: 12px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p  { margin: 4px 0 0; opacity: .7; font-size: 13px; }
        .alert-banner { background: #fef9c3; border-left: 4px solid #f59e0b; padding: 12px 20px; font-size: 13px; color: #92400e; font-weight: 600; }
        .body { padding: 30px; }
        .section-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #9ca3af; margin: 20px 0 8px; }
        .info-box { background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
        .row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #f0f0f0; }
        .row:last-child { border-bottom: none; }
        .row .label { color: #6b7280; font-size: 13px; }
        .row .value { font-weight: 700; color: #111827; font-size: 13px; }
        .billet-ref {
            text-align: center;
            background: #eff6ff;
            border-radius: 8px;
            padding: 10px;
            font-family: monospace;
            font-size: 16px;
            font-weight: 700;
            color: #1d4ed8;
            letter-spacing: .1em;
            margin-bottom: 20px;
        }
        .footer { background: #f9fafb; padding: 16px 30px; text-align: center; color: #9ca3af; font-size: 12px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <div>
            <h1>🔔 Nouvelle réservation</h1>
            <p>Une nouvelle réservation vient d'être enregistrée</p>
        </div>
    </div>

    <div class="alert-banner">
        ⚡ Action requise — Vérifiez dans le tableau de bord admin
    </div>

    <div class="body">

        <div class="billet-ref">{{ $reservation->numero_billet }}</div>

        <div class="section-title">👤 Client</div>
        <div class="info-box">
            <div class="row">
                <span class="label">Nom complet</span>
                <span class="value">{{ $reservation->user?->first_name }} {{ $reservation->user?->last_name }}</span>
            </div>
            <div class="row">
                <span class="label">Email</span>
                <span class="value">{{ $reservation->user?->email }}</span>
            </div>
            <div class="row">
                <span class="label">Téléphone</span>
                <span class="value">{{ $reservation->user?->phone ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="section-title">🚌 Trajet</div>
        <div class="info-box">
            <div class="row">
                <span class="label">Itinéraire</span>
                <span class="value">
                    {{ optional($reservation->trip->destination)->ville_depart ?? 'N/A' }}
                    →
                    {{ optional($reservation->trip->destination)->ville_arrivee ?? 'N/A' }}
                </span>
            </div>
            <div class="row">
                <span class="label">Date de départ</span>
                <span class="value">{{ optional($reservation->trip->date_depart)->format('d M Y') ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Heure</span>
                <span class="value">{{ $reservation->trip->heure_depart ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Numéro de siège</span>
                <span class="value">{{ $reservation->seat_number }}</span>
            </div>
        </div>

        <div class="section-title">💳 Paiement</div>
        <div class="info-box">
            <div class="row">
                <span class="label">Montant</span>
                <span class="value">{{ $reservation->prix_format }}</span>
            </div>
            <div class="row">
                <span class="label">Méthode</span>
                <span class="value">{{ ucfirst($reservation->methode_paiement) }}</span>
            </div>
            @if($reservation->reseau_mobile)
            <div class="row">
                <span class="label">Réseau</span>
                <span class="value">{{ $reservation->reseau_mobile }}</span>
            </div>
            @endif
        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} BusConnect Admin · Ceci est une notification automatique
    </div>

</div>
</body>
</html>
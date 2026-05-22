<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .wrapper { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #1d4ed8, #10b981); padding: 30px; text-align: center; color: white; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p  { margin: 8px 0 0; opacity: .85; font-size: 14px; }
        .body { padding: 30px; }
        .body p { color: #374151; line-height: 1.6; }
        .ticket-box {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            background: #f8fafc;
        }
        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; }
        .row:last-child { border-bottom: none; }
        .row .label { color: #6b7280; font-size: 13px; }
        .row .value { font-weight: 700; color: #111827; font-size: 13px; }
        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #16a34a;
            padding: 4px 14px;
            border-radius: 99px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .billet-ref {
            text-align: center;
            background: #eff6ff;
            border-radius: 8px;
            padding: 12px;
            font-family: monospace;
            font-size: 18px;
            font-weight: 700;
            color: #1d4ed8;
            letter-spacing: .1em;
            margin: 16px 0;
        }
        .footer { background: #f9fafb; padding: 20px 30px; text-align: center; color: #9ca3af; font-size: 12px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <h1>🚌 BusConnect</h1>
        <p>Votre réservation est confirmée !</p>
    </div>

    <div class="body">
        <p>Bonjour <strong>{{ $reservation->user?->first_name ?? 'Cher Voyageur' }}</strong>,</p>
        <p>Votre billet de voyage a bien été enregistré. Voici votre récapitulatif :</p>

        <span class="badge">✅ Réservation confirmée</span>

        <div class="billet-ref">
            {{ $reservation->numero_billet }}
        </div>

        <div class="ticket-box">
            <div class="row">
                <span class="label">Trajet</span>
                <span class="value">
                    {{ optional($reservation->trip->destination)->ville_depart ?? 'N/A' }}
                    →
                    {{ optional($reservation->trip->destination)->ville_arrivee ?? 'N/A' }}
                </span>
            </div>
            <div class="row">
                <span class="label">Date de départ</span>
                <span class="value">
                    {{ optional($reservation->trip->date_depart)->format('d M Y') ?? 'N/A' }}
                </span>
            </div>
            <div class="row">
                <span class="label">Heure de départ</span>
                <span class="value">{{ $reservation->trip->heure_depart ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Numéro de siège</span>
                <span class="value">{{ $reservation->seat_number }}</span>
            </div>
            <div class="row">
                <span class="label">Montant payé</span>
                <span class="value">{{ $reservation->prix_format }}</span>
            </div>
            <div class="row">
                <span class="label">Paiement via</span>
                <span class="value">{{ ucfirst($reservation->methode_paiement) }}</span>
            </div>
        </div>

        <p style="font-size:13px; color:#6b7280;">
            🔒 Présentez ce numéro de billet lors de l'embarquement. Bon voyage !
        </p>
    </div>

    <div class="footer">
        © {{ date('Y') }} BusConnect · Transport Inter-Urbain au Bénin<br>
        Ceci est un email automatique, merci de ne pas y répondre.
    </div>

</div>
</body>
</html>
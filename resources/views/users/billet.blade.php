@extends('users.app')

@section('title', 'Billet N° ' . $reservation->numero_billet)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Votre Billet</h1>
        <p class="text-emerald-600 font-semibold">Confirmé • Siège attribué</p>
    </div>

    {{-- Billet --}}
    <div class="ticket-wrapper mx-auto" style="max-width: 480px;">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- En-tête --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-8 py-10 text-white text-center">
                <div class="flex justify-center mb-4">
                    <i class="fas fa-bus text-4xl"></i>
                </div>
                <h2 class="text-2xl font-black">BUSCONNECT</h2>
                <p class="mt-1 opacity-90">Billet de Voyage</p>
                <p class="font-mono text-lg mt-4">{{ $reservation->numero_billet }}</p>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-xs uppercase text-gray-500">Passager</p>
                            <p class="font-semibold">{{ $reservation->user->first_name }} {{ $reservation->user->last_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs uppercase text-gray-500">Siège</p>
                            <p class="text-4xl font-black text-blue-600">{{ $reservation->seat_formatted }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-gray-500">Trajet</p>
                        <p class="font-semibold text-lg">
                            {{ $reservation->trip->from ?? '---' }} → {{ $reservation->trip->to ?? '---' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs uppercase text-gray-500">Date & Heure</p>
                            <p class="font-semibold">{{ $reservation->trip->date_depart?->format('d M Y') }}</p>
                            <p class="text-lg">{{ $reservation->trip->heure_depart }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-gray-500">Montant Payé</p>
                            <p class="text-2xl font-black text-emerald-600">{{ $reservation->prix_format }}</p>
                        </div>
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="mt-10 flex justify-center">
                    <div id="qr-canvas" class="p-4 bg-white border-2 border-gray-100 rounded-2xl"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-10">
        <button onclick="window.print()" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gray-800 text-white rounded-xl hover:bg-gray-900">
            <i class="fas fa-print"></i> Imprimer le billet
        </button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qr-canvas"), {
        text: "{{ $reservation->encrypted_qr_data }}",
        width: 200,
        height: 200,
        colorDark : "#1e40af",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>
@endsection
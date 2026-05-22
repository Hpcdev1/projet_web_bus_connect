@extends('users.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="p-6 max-w-7xl mx-auto">
    
    <!-- Welcome -->
    <div class="mb-10">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900">
            Bonjour {{ $user->first_name }}, 
            <span class="text-blue-600">prêt pour un nouveau voyage ?</span>
        </h1>
        <p class="text-gray-600 mt-2 text-lg">Voici un aperçu de votre activité</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Billets réservés</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $totalReservations }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl">
                    🎟️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Billets actifs</p>
                    <p class="text-4xl font-bold text-emerald-600 mt-2">{{ $activeTickets }}</p>
                </div>
                <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-3xl">
                    🚌
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Trajets effectués</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $completedTrips }}</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-3xl">
                    ✅
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Points fidélité</p>
                    <p class="text-4xl font-bold text-amber-600 mt-2">1,240</p>
                </div>
                <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-3xl">
                    ⭐
                </div>
            </div>
        </div>
    </div>

    <!-- Next Trip -->
    @if($nextTrip)
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-3xl p-8 mb-10">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="px-4 py-2 bg-white/20 text-white text-sm font-medium rounded-2xl">Prochain voyage</span>
                <h2 class="text-2xl md:text-3xl font-bold mt-4">
                    {{ $nextTrip->trip->from ?? 'Départ' }} → {{ $nextTrip->trip->to ?? 'Arrivée' }}
                </h2>
                <p class="mt-2 text-blue-100">
                    {{ $nextTrip->trip->date_depart?->format('d M Y') }} • {{ $nextTrip->trip->heure_depart }} • Siège {{ $nextTrip->seat_formatted }}
                </p>
            </div>
            <a href="{{ route('billet', $nextTrip->id) }}" 
               class="bg-white text-blue-700 px-8 py-4 rounded-2xl font-semibold hover:bg-gray-100 transition whitespace-nowrap">
                Voir mon billet →
            </a>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('users.step') }}" 
           class="dashboard-card bg-white p-6 rounded-3xl hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <i class="fas fa-search text-2xl"></i>
            </div>
            <h3 class="font-semibold">Réserver un trajet</h3>
            <p class="text-sm text-gray-500">Trouver un nouveau voyage</p>
        </a>

        <a href="{{ route('users.billets') }}" 
           class="dashboard-card bg-white p-6 rounded-3xl hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <i class="fas fa-ticket-alt text-2xl"></i>
            </div>
            <h3 class="font-semibold">Mes Billets</h3>
            <p class="text-sm text-gray-500">{{ $activeTickets }} billet(s) actif(s)</p>
        </a>

        <a href="{{ route('profil') }}" 
           class="dashboard-card bg-white p-6 rounded-3xl hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <i class="fas fa-user text-2xl"></i>
            </div>
            <h3 class="font-semibold">Mon Profil</h3>
            <p class="text-sm text-gray-500">Gérer mes informations</p>
        </a>

        <a href="#" class="dashboard-card bg-white p-6 rounded-3xl hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <i class="fas fa-gift text-2xl"></i>
            </div>
            <h3 class="font-semibold">Promotions</h3>
            <p class="text-sm text-gray-500">Codes & offres spéciales</p>
        </a>
    </div>
</div>
@endsection
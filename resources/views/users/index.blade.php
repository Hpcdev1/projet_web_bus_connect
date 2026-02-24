@extends('users.app')

@section('content')
        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Content -->
            <div class="p-6">
                <!-- Welcome Section -->
                <div class="mb-8 fade-in">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                        Bonjour Moussa, <span class="text-blue-600">prêt pour votre prochain voyage</span> ?
                    </h1>
                    <p class="text-gray-600">
                        Vous avez <span class="font-bold text-green-600">2 billets actifs</span> et <span class="font-bold text-blue-600">15 trajets effectués</span>.
                    </p>
                </div>
                
                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Book Trip Card -->
                    <div class="dashboard-card p-6 bg-gradient-to-r from-blue-600 to-green-500 text-white">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-xl font-bold mb-2">Réserver un trajet</h3>
                                <p class="opacity-90">Trouvez et réservez votre prochain voyage en 2 minutes</p>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-plus text-xl"></i>
                            </div>
                        </div>
                        <button class="w-full py-3 bg-white text-blue-600 hover:bg-gray-100 font-bold rounded-xl transition transform hover:-translate-y-1">
                            <i class="fas fa-search mr-2"></i>Rechercher un trajet
                        </button>
                    </div>
                    
                    <!-- Active Ticket Card -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-1">Billet actif</h3>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold status-upcoming">En attente</span>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-ticket-alt text-blue-600"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <p class="font-bold text-gray-900">Abidjan → Yamoussoukro</p>
                            <p class="text-sm text-gray-600">15 Nov • 08:00 • Siège A3</p>
                        </div>
                        <div class="flex justify-between">
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition">
                                Voir le billet
                            </button>
                            <button class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50 transition">
                                <i class="fas fa-map-marker-alt mr-1"></i>Suivre
                            </button>
                        </div>
                    </div>
                    
                    <!-- Next Destination Card -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-1">Prochaine destination</h3>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold status-active">Confirmé</span>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-green-600"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <p class="font-bold text-gray-900">Yamoussoukro → Bouaké</p>
                            <p class="text-sm text-gray-600">20 Nov • 14:30 • Bus VIP</p>
                        </div>
                        <div class="mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Départ dans 5 jours</span>
                                <span>75% complet</span>
                            </div>
                            <div class="trip-status"></div>
                        </div>
                        <button class="w-full py-2 border border-blue-600 text-blue-600 hover:bg-blue-50 text-sm rounded-lg transition">
                            <i class="fas fa-info-circle mr-1"></i>Détails du trajet
                        </button>
                    </div>
                </div>
                
                <!-- Statistics Section -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Total Reservations -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600 text-sm">Réservations totales</p>
                                <p class="text-3xl font-bold text-gray-900">17</p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-600">+2 ce mois-ci</p>
                        </div>
                    </div>
                    
                    <!-- Trips Completed -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600 text-sm">Trajets effectués</p>
                                <p class="text-3xl font-bold text-gray-900">15</p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                                <i class="fas fa-road text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-600">+5% vs dernier mois</p>
                        </div>
                    </div>
                    
                    <!-- Points -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600 text-sm">Points fidélité</p>
                                <p class="text-3xl font-bold text-gray-900">1,250</p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-gem text-purple-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-600">250 pts pour un trajet gratuit</p>
                        </div>
                    </div>
                    
                    <!-- Saved Money -->
                    <div class="dashboard-card p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600 text-sm">Économies totales</p>
                                <p class="text-3xl font-bold text-gray-900">24,500 <span class="text-lg">FCFA</span></p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-piggy-bank text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-600">Grâce aux promotions</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Reservations & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Recent Reservations -->
                    <div class="lg:col-span-2">
                        <div class="dashboard-card p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold text-gray-900">Réservations récentes</h2>
                                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">
                                    Voir tout l'historique
                                </a>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Reservation 1 -->
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Abidjan → San-Pédro</p>
                                            <p class="text-sm text-gray-600">12 Nov • 10:30 • Confirmé</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">8 500 FCFA</p>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold status-completed">Terminé</span>
                                    </div>
                                </div>
                                
                                <!-- Reservation 2 -->
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-clock text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Abidjan → Yamoussoukro</p>
                                            <p class="text-sm text-gray-600">15 Nov • 08:00 • En attente</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">6 500 FCFA</p>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold status-upcoming">À venir</span>
                                    </div>
                                </div>
                                
                                <!-- Reservation 3 -->
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                                            <i class="fas fa-star text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Bouaké → Korhogo</p>
                                            <p class="text-sm text-gray-600">5 Nov • 16:00 • VIP</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">12 000 FCFA</p>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold status-completed">Terminé</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div>
                        <div class="dashboard-card p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Actions rapides</h2>
                            
                            <div class="space-y-4">
                                <a href="#" class="flex items-center space-x-4 p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
                                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-search text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Rechercher un trajet</p>
                                        <p class="text-sm text-gray-600">Trouvez votre destination</p>
                                    </div>
                                </a>
                                
                                <a href="#" class="flex items-center space-x-4 p-4 bg-green-50 rounded-xl hover:bg-green-100 transition">
                                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-ticket-alt text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Mes billets</p>
                                        <p class="text-sm text-gray-600">2 billets actifs</p>
                                    </div>
                                </a>
                                
                                <a href="#" class="flex items-center space-x-4 p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition">
                                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                                        <i class="fas fa-gift text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Promotions</p>
                                        <p class="text-sm text-gray-600">3 codes disponibles</p>
                                    </div>
                                </a>
                                
                                <a href="#" class="flex items-center space-x-4 p-4 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition">
                                    <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                                        <i class="fas fa-headset text-yellow-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Support</p>
                                        <p class="text-sm text-gray-600">Assistance 24h/24</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    
@endsection
@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-bg text-white py-16 md:py-24">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 slide-in-left">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        Voyagez <span class="text-green-400">sereinement</span>, réservez <span class="text-yellow-400">facilement</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-200">
                        Découvrez la première plateforme de réservation de billets de bus avec siège interactif, paiement mobile money et suivi de trajet en temps réel.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <button class="px-8 py-4 bg-green-500 hover:bg-green-600 text-white rounded-xl font-semibold text-lg transition transform hover:-translate-y-1 shadow-lg">
                            <i class="fas fa-play-circle mr-2"></i>Découvrir la plateforme
                        </button>
                        <button class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-lg transition transform hover:-translate-y-1 shadow-lg">
                            <i class="fas fa-ticket-alt mr-2"></i>Réserver maintenant
                        </button>
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative">
                    <!-- Moteur de recherche visuel -->
                    <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 slide-in-right">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Trouvez votre trajet</h3>
                        
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Ville de départ</label>
                                    <div class="relative">
                                        <i class="fas fa-map-marker-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-blue-500"></i>
                                        <input type="text" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" placeholder="Ex: Abidjan">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Ville d'arrivée</label>
                                    <div class="relative">
                                        <i class="fas fa-map-marker-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-green-500"></i>
                                        <input type="text" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" placeholder="Ex: Bouaké">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Date</label>
                                    <div class="relative">
                                        <i class="fas fa-calendar-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-blue-500"></i>
                                        <input type="date" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Passagers</label>
                                    <div class="relative">
                                        <i class="fas fa-user-friends absolute left-4 top-1/2 transform -translate-y-1/2 text-blue-500"></i>
                                        <select class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                            <option>1 passager</option>
                                            <option>2 passagers</option>
                                            <option>3 passagers</option>
                                            <option>4+ passagers</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="flex items-end">
                                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition flex items-center justify-center pulse-animation">
                                        <i class="fas fa-search mr-2"></i>Rechercher
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Trajets populaires</h4>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-full text-sm font-medium">Abidjan → Yamoussoukro</span>
                                <span class="px-4 py-2 bg-green-50 text-green-700 rounded-full text-sm font-medium">Abidjan → San-Pédro</span>
                                <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-full text-sm font-medium">Bouaké → Korhogo</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Animation flottante -->
                    <div class="absolute -top-10 -right-10 hidden lg:block">
                        <div class="bg-green-500 text-white rounded-xl p-4 shadow-2xl float-animation">
                            <div class="text-center">
                                <i class="fas fa-bolt text-2xl mb-2"></i>
                                <p class="font-bold">Réservation<br>en 2 min</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pourquoi nous choisir ? -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Pourquoi choisir <span class="text-blue-600">BusConnect</span> ?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Nous révolutionnons l'expérience de voyage en bus avec des fonctionnalités uniques pensées pour vous.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="card-hover bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 rounded-xl bg-blue-100 flex items-center justify-center mb-6">
                        <i class="fas fa-couch text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Choix de siège interactif</h3>
                    <p class="text-gray-600">Visualisez le plan du bus en temps réel et sélectionnez votre place préférée avant de réserver.</p>
                </div>
                
                <div class="card-hover bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 rounded-xl bg-green-100 flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Paiement Mobile Money</h3>
                    <p class="text-gray-600">Payez facilement avec Orange Money, MTN Mobile Money ou Wave. Rapide, simple et sécurisé.</p>
                </div>
                
                <div class="card-hover bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 rounded-xl bg-purple-100 flex items-center justify-center mb-6">
                        <i class="fas fa-qrcode text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Billet QR Code</h3>
                    <p class="text-gray-600">Recevez votre billet numérique avec QR Code par email et WhatsApp. Plus besoin d'imprimer.</p>
                </div>
                
                <div class="card-hover bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 rounded-xl bg-yellow-100 flex items-center justify-center mb-6">
                        <i class="fas fa-satellite text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Suivi en temps réel</h3>
                    <p class="text-gray-600">Suivez la position de votre bus en direct et recevez des notifications sur l'heure d'arrivée.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Comment ça marche -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Comment <span class="text-green-500">ça marche</span> ?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Réserver votre billet n'a jamais été aussi simple. Suivez ces 4 étapes.</p>
            </div>
            
            <div class="relative">
                <!-- Ligne de timeline -->
                <div class="hidden md:block absolute left-1/2 transform -translate-x-1/2 h-1 bg-gradient-to-r from-blue-500 to-green-500 w-3/4 top-12"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="relative text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-8 border-blue-500 mx-auto mb-6 flex items-center justify-center shadow-xl">
                            <span class="text-3xl font-bold text-blue-600">1</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Recherchez</h3>
                        <p class="text-gray-600">Saisissez votre trajet, date et nombre de passagers.</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-8 border-green-500 mx-auto mb-6 flex items-center justify-center shadow-xl">
                            <span class="text-3xl font-bold text-green-600">2</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Choisissez</h3>
                        <p class="text-gray-600">Sélectionnez votre bus et votre siège sur le plan interactif.</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-8 border-purple-500 mx-auto mb-6 flex items-center justify-center shadow-xl">
                            <span class="text-3xl font-bold text-purple-600">3</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Payez</h3>
                        <p class="text-gray-600">Finalisez avec votre moyen de paiement préféré.</p>
                    </div>
                    
                    <div class="relative text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-8 border-yellow-500 mx-auto mb-6 flex items-center justify-center shadow-xl">
                            <span class="text-3xl font-bold text-yellow-600">4</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Voyagez</h3>
                        <p class="text-gray-600">Recevez votre billet QR Code et montez à bord !</p>
                    </div>
                </div>
            </div>
            
            <!-- Animation de démonstration -->
            <div class="mt-20 bg-white rounded-2xl shadow-xl p-6 md:p-8">
                <h3 class="text-2xl font-bold text-center text-gray-800 mb-8">Démonstration interactive</h3>
                
                <div class="flex flex-col lg:flex-row items-center justify-between">
                    <div class="lg:w-1/2 mb-10 lg:mb-0">
                        <h4 class="text-xl font-bold text-gray-800 mb-4">Sélection de siège en temps réel</h4>
                        <p class="text-gray-600 mb-6">Visualisez les sièges disponibles et sélectionnez votre place préférée. Notre système empêche la double réservation pour garantir votre siège.</p>
                        
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="flex items-center">
                                <div class="seat available mr-2"></div>
                                <span class="text-sm text-gray-700">Disponible</span>
                            </div>
                            <div class="flex items-center">
                                <div class="seat selected mr-2"></div>
                                <span class="text-sm text-gray-700">Sélectionné</span>
                            </div>
                            <div class="flex items-center">
                                <div class="seat booked mr-2"></div>
                                <span class="text-sm text-gray-700">Occupé</span>
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-blue-800 font-medium">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span id="seat-info">Cliquez sur un siège disponible pour le sélectionner</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="lg:w-1/2">
                        <!-- Plan du bus interactif -->
                        <div class="bus-outline bg-gray-50 p-8 rounded-3xl max-w-md mx-auto">
                            <div class="grid grid-cols-4 gap-4 mb-8">
                                <!-- Rangée 1 -->
                                <div class="seat available" data-seat="A1">A1</div>
                                <div class="seat available" data-seat="A2">A2</div>
                                <div class="seat booked" data-seat="A3">A3</div>
                                <div class="seat available" data-seat="A4">A4</div>
                                <!-- Rangée 2 -->
                                <div class="seat booked" data-seat="B1">B1</div>
                                <div class="seat available" data-seat="B2">B2</div>
                                <div class="seat available" data-seat="B3">B3</div>
                                <div class="seat available" data-seat="B4">B4</div>
                                <!-- Rangée 3 -->
                                <div class="seat available" data-seat="C1">C1</div>
                                <div class="seat available" data-seat="C2">C2</div>
                                <div class="seat booked" data-seat="C3">C3</div>
                                <div class="seat available" data-seat="C4">C4</div>
                                <!-- Rangée 4 -->
                                <div class="seat available" data-seat="D1">D1</div>
                                <div class="seat available" data-seat="D2">D2</div>
                                <div class="seat available" data-seat="D3">D3</div>
                                <div class="seat booked" data-seat="D4">D4</div>
                            </div>
                            
                            <div class="flex justify-center">
                                <div class="w-24 h-12 bg-gray-800 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-door-open text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Paiements & QR Code -->
    <section class="py-16 bg-gradient-to-r from-blue-50 to-green-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">Paiement <span class="text-green-600">sécurisé</span> & Billet <span class="text-blue-600">digital</span></h2>
                    <p class="text-gray-700 text-lg mb-8">
                        Nous proposons toutes les méthodes de paiement locales pour votre commodité. Après paiement, recevez instantanément votre billet numérique avec QR Code unique.
                    </p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-10">
                        <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                            <div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center mx-auto mb-4">
                                <i class="fab fa-cc-paypal text-orange-600 text-2xl"></i>
                            </div>
                            <p class="font-bold text-gray-800">PayPal</p>
                        </div>
                        <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-mobile-alt text-blue-600 text-2xl"></i>
                            </div>
                            <p class="font-bold text-gray-800">Orange Money</p>
                        </div>
                        <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                            <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-sim-card text-yellow-600 text-2xl"></i>
                            </div>
                            <p class="font-bold text-gray-800">MTN Mobile Money</p>
                        </div>
                    </div>
                    
                    <button class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-lg transition shadow-lg flex items-center">
                        <i class="fas fa-ticket-alt mr-3"></i>Réserver mon billet
                    </button>
                </div>
                
                <div class="lg:w-1/2 flex justify-center">
                    <!-- QR Code et billet digital -->
                    <div class="relative">
                        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md transform rotate-3 hover:rotate-0 transition-transform duration-500">
                            <div class="border-2 border-dashed border-blue-300 rounded-xl p-6 text-center">
                                <h4 class="text-xl font-bold text-gray-800 mb-4">Votre billet digital</h4>
                                
                                <div class="bg-gray-100 p-4 rounded-lg inline-block mb-6">
                                    <!-- QR Code visuel -->
                                    <div class="grid grid-cols-5 gap-1" id="qr-code">
                                        <!-- Ceci est une représentation visuelle d'un QR code -->
                                    </div>
                                </div>
                                
                                <div class="text-left space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Trajet:</span>
                                        <span class="font-bold">Abidjan → Yamoussoukro</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Date:</span>
                                        <span class="font-bold">15 Nov 2023 - 08:00</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Siège:</span>
                                        <span class="font-bold" id="selected-seat-display">A1</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Passager:</span>
                                        <span class="font-bold">Jean Dupont</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6 text-center text-gray-600 text-sm">
                                <p><i class="fas fa-envelope mr-2"></i>Reçu par email • <i class="fab fa-whatsapp mr-2 ml-4"></i>Reçu sur WhatsApp</p>
                            </div>
                        </div>
                        
                        <div class="absolute -bottom-6 -right-6 bg-green-500 text-white p-4 rounded-xl shadow-2xl">
                            <div class="text-center">
                                <i class="fas fa-check-circle text-2xl mb-2"></i>
                                <p class="font-bold">Paiement<br>Validé</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques & Confiance -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Ils nous <span class="text-blue-600">font confiance</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Rejoignez les milliers de voyageurs qui utilisent déjà BusConnect pour leurs déplacements.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <div class="stat-card bg-white p-8 rounded-2xl shadow-lg text-center">
                    <div class="text-5xl font-bold text-blue-600 mb-4" id="stat1">0</div>
                    <p class="text-gray-700 font-semibold">Billets vendus</p>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                
                <div class="stat-card bg-white p-8 rounded-2xl shadow-lg text-center">
                    <div class="text-5xl font-bold text-green-600 mb-4" id="stat2">0</div>
                    <p class="text-gray-700 font-semibold">Voyageurs satisfaits</p>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: 94%"></div>
                    </div>
                </div>
                
                <div class="stat-card bg-white p-8 rounded-2xl shadow-lg text-center">
                    <div class="text-5xl font-bold text-purple-600 mb-4" id="stat3">0</div>
                    <p class="text-gray-700 font-semibold">Trajets disponibles</p>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 78%"></div>
                    </div>
                </div>
                
                <div class="stat-card bg-white p-8 rounded-2xl shadow-lg text-center">
                    <div class="text-5xl font-bold text-yellow-600 mb-4" id="stat4">0</div>
                    <p class="text-gray-700 font-semibold">Partenaires transporteurs</p>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-500 rounded-full" style="width: 65%"></div>
                    </div>
                </div>
            </div>
            
            <!-- Témoignages -->
            <div class="bg-gradient-to-r from-blue-500 to-green-500 rounded-3xl p-1">
                <div class="bg-white rounded-3xl p-8 md:p-12">
                    <h3 class="text-3xl font-bold text-center text-gray-800 mb-10">Ce que disent nos <span class="text-blue-600">voyageurs</span></h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Fatoumata K.</h4>
                                    <p class="text-gray-600 text-sm">Voyageuse fréquente</p>
                                </div>
                            </div>
                            <p class="text-gray-700 italic">"Le choix de siège interactif est génial ! Je peux enfin choisir une place près de la fenêtre à chaque voyage."</p>
                            <div class="mt-4 text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Jean-Paul D.</h4>
                                    <p class="text-gray-600 text-sm">Homme d'affaires</p>
                                </div>
                            </div>
                            <p class="text-gray-700 italic">"Le paiement par Mobile Money est tellement pratique. Plus besoin de courir à la gare pour réserver mon billet."</p>
                            <div class="mt-4 text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-purple-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Aminata C.</h4>
                                    <p class="text-gray-600 text-sm">Étudiante</p>
                                </div>
                            </div>
                            <p class="text-gray-700 italic">"Les réductions étudiantes et les billets QR Code m'ont changé la vie. Je voyage plus souvent pour voir ma famille."</p>
                            <div class="mt-4 text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-green-500 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Prêt à voyager <span class="text-yellow-300">autrement</span> ?</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Rejoignez la révolution du transport en bus. Réservez votre premier trajet en moins de 2 minutes.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                <button class="px-10 py-5 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-play-circle mr-3"></i>Découvrir la démo
                </button>
                <button class="px-10 py-5 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-ticket-alt mr-3"></i>Réserver maintenant
                </button>
            </div>
            
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold mb-2">24/7</div>
                    <p class="text-blue-100">Support client</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">100%</div>
                    <p class="text-blue-100">Paiement sécurisé</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">30+</div>
                    <p class="text-blue-100">Destinations</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">5min</div>
                    <p class="text-blue-100">Remboursement</p>
                </div>
            </div>
        </div>
    </section>



    <!-- Scripts JavaScript Frontend -->
    <script>
        // Menu mobile
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Fermer le menu mobile en cliquant sur un lien
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });
        
        // Sélection de siège interactif
        let selectedSeat = 'A1';
        const seatInfo = document.getElementById('seat-info');
        const selectedSeatDisplay = document.getElementById('selected-seat-display');
        
        document.querySelectorAll('.seat.available').forEach(seat => {
            seat.addEventListener('click', function() {
                // Réinitialiser la sélection précédente
                document.querySelectorAll('.seat.selected').forEach(s => {
                    s.classList.remove('selected');
                    s.classList.add('available');
                });
                
                // Sélectionner le nouveau siège
                this.classList.remove('available');
                this.classList.add('selected');
                selectedSeat = this.getAttribute('data-seat');
                seatInfo.textContent = `Siège ${selectedSeat} sélectionné - Excellent choix !`;
                selectedSeatDisplay.textContent = selectedSeat;
            });
        });
        
        // Animation des statistiques
        function animateCounter(elementId, finalValue, duration = 2000) {
            const element = document.getElementById(elementId);
            const step = finalValue / (duration / 16); // 60fps
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= finalValue) {
                    current = finalValue;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 16);
        }
        
        // Démarrer les compteurs quand la section devient visible
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Animer les compteurs
                    animateCounter('stat1', 15432);
                    animateCounter('stat2', 98);
                    animateCounter('stat3', 156);
                    animateCounter('stat4', 42);
                    
                    // Créer un QR code visuel simple
                    createVisualQRCode();
                    
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observer la section statistiques
        const statsSection = document.querySelector('.stat-card');
        if (statsSection) {
            observer.observe(statsSection);
        }
        
        // Créer une représentation visuelle d'un QR code
        function createVisualQRCode() {
            const qrContainer = document.getElementById('qr-code');
            qrContainer.innerHTML = '';
            
            // Créer une grille 5x5 pour simuler un QR code
            for (let i = 0; i < 25; i++) {
                const cell = document.createElement('div');
                // Remplir aléatoirement certaines cellules pour l'effet visuel
                cell.className = Math.random() > 0.5 ? 'bg-black' : 'bg-white';
                cell.style.width = '12px';
                cell.style.height = '12px';
                qrContainer.appendChild(cell);
            }
        }
        
        // Animation au défilement pour les éléments
        const fadeElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right');
        
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        fadeElements.forEach(el => {
            el.style.animationPlayState = 'paused';
            fadeObserver.observe(el);
        });
        
        // Effet parallaxe sur l'hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-bg');
            if (hero) {
                hero.style.backgroundPosition = `center ${scrolled * 0.5}px`;
            }
        });
        
        // Initialiser le QR code visuel au chargement
        document.addEventListener('DOMContentLoaded', function() {
            createVisualQRCode();
            
            // Afficher une alerte de bienvenue
            setTimeout(() => {
                console.log("%cBienvenue sur BusConnect ! 🚍", "color: #3b82f6; font-size: 18px; font-weight: bold;");
                console.log("%cPlateforme de réservation de billets de bus - Version frontend démo", "color: #10b981;");
            }, 1000);
        });
    </script>
</body>
</html>
@endsection
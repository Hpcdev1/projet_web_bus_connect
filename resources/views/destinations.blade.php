@extends('layouts.app')

@section('content')

    <!-- Hero Section Destinations -->
    <section class="destinations-bg hero-bg text-white py-16 md:py-24">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Découvrez nos <span class="text-yellow-300">destinations</span>
                </h1>
                <p class="text-xl mb-8 opacity-90">
                    Voyagez vers les principales villes avec confort, sécurité et aux meilleurs prix. 
                    Comparez et réservez en quelques clics.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="px-8 py-4 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg">
                        <i class="fas fa-play-circle mr-2"></i>Voir la vidéo
                    </button>
                    <button class="px-8 py-4 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg pulse-animation">
                        <i class="fas fa-search mr-2"></i>Rechercher un trajet
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques de confiance -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-blue-600 mb-2" data-target="25000">0</div>
                    <p class="text-gray-700 font-medium">Trajets réalisés</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-green-600 mb-2" data-target="98">0</div>
                    <p class="text-gray-700 font-medium">Satisfaction clients</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-purple-600 mb-2" data-target="45">0</div>
                    <p class="text-gray-700 font-medium">Destinations</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-yellow-600 mb-2" data-target="24">0</div>
                    <p class="text-gray-700 font-medium">Compagnies partenaires</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations populaires -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Destinations <span class="text-blue-600">populaires</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Découvrez nos trajets les plus recherchés avec des prix compétitifs et un confort garanti.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Destination 1 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1548013146-72479768bada?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Abidjan">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">Abidjan</h3>
                        <p class="opacity-90 mb-4">La perle des lagunes, capitale économique</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">5 000 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        5K
                    </div>
                </div>
                
                <!-- Destination 2 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Yamoussoukro">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">Yamoussoukro</h3>
                        <p class="opacity-90 mb-4">Capitale politique et basilique emblématique</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">6 500 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        6.5K
                    </div>
                </div>
                
                <!-- Destination 3 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1534008897995-27a23e859048?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1774&q=80" alt="Bouaké">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">Bouaké</h3>
                        <p class="opacity-90 mb-4">Deuxième ville du pays, carrefour commercial</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">7 000 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        7K
                    </div>
                </div>
                
                <!-- Destination 4 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1589552950456-75eeaf5c4f34?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="San-Pédro">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">San-Pédro</h3>
                        <p class="opacity-90 mb-4">Port maritime et plages magnifiques</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">8 500 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        8.5K
                    </div>
                </div>
                
                <!-- Destination 5 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1556449895-a33e1de43d43?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Korhogo">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">Korhogo</h3>
                        <p class="opacity-90 mb-4">Culture Sénoufo et artisanat traditionnel</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">10 000 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        10K
                    </div>
                </div>
                
                <!-- Destination 6 -->
                <div class="destination-card card-hover">
                    <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Man">
                    <div class="destination-overlay">
                        <h3 class="text-2xl font-bold mb-2">Man</h3>
                        <p class="opacity-90 mb-4">Ville aux 18 montagnes, paysages verdoyants</p>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <p class="text-sm opacity-80">À partir de</p>
                                <p class="text-2xl font-bold">9 000 FCFA</p>
                            </div>
                            <button class="ml-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                Réserver
                            </button>
                        </div>
                    </div>
                    <div class="price-tag">
                        9K
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <button class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg transition shadow-lg">
                    <i class="fas fa-map-marked-alt mr-2"></i>Voir toutes les destinations (45+)
                </button>
            </div>
        </div>
    </section>

    <!-- Comparaison rapide des options -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Comparez les <span class="text-green-500">options</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Choisissez le type de bus qui correspond à vos besoins et votre budget.</p>
            </div>
            
            <div class="overflow-x-auto comparison-table">
                <table class="w-full bg-white">
                    <thead>
                        <tr>
                            <th class="text-left">Type de bus</th>
                            <th>Prix moyen</th>
                            <th>Confort</th>
                            <th>Services inclus</th>
                            <th>Durée moyenne</th>
                            <th>Réservation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-left">
                                <div class="font-bold text-lg">VIP / Confort</div>
                                <p class="text-gray-600 text-sm">Sièges inclinables, espace maximal</p>
                            </td>
                            <td class="font-bold text-xl text-blue-600">12 000 FCFA</td>
                            <td>
                                <div class="flex">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                </div>
                            </td>
                            <td>
                                <span class="feature-badge feature-vip">Wi-Fi</span>
                                <span class="feature-badge feature-vip">Climatisation</span>
                                <span class="feature-badge feature-vip">Collation</span>
                                <span class="feature-badge feature-vip">Chargement USB</span>
                            </td>
                            <td class="font-medium">4h 15min</td>
                            <td>
                                <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                                    Réserver
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-left">
                                <div class="font-bold text-lg">Standard</div>
                                <p class="text-gray-600 text-sm">Confort correct, bon rapport qualité-prix</p>
                            </td>
                            <td class="font-bold text-xl text-green-600">7 500 FCFA</td>
                            <td>
                                <div class="flex">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="far fa-star text-yellow-500"></i>
                                </div>
                            </td>
                            <td>
                                <span class="feature-badge feature-standard">Climatisation</span>
                                <span class="feature-badge feature-standard">Espace bagages</span>
                                <span class="feature-badge feature-standard">Eau minérale</span>
                            </td>
                            <td class="font-medium">4h 30min</td>
                            <td>
                                <button class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition">
                                    Réserver
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-left">
                                <div class="font-bold text-lg">Économique</div>
                                <p class="text-gray-600 text-sm">Pour les petits budgets, transport essentiel</p>
                            </td>
                            <td class="font-bold text-xl text-yellow-600">5 000 FCFA</td>
                            <td>
                                <div class="flex">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="far fa-star text-yellow-500"></i>
                                    <i class="far fa-star text-yellow-500"></i>
                                </div>
                            </td>
                            <td>
                                <span class="feature-badge feature-economy">Transport sécurisé</span>
                                <span class="feature-badge feature-economy">Assurance voyage</span>
                            </td>
                            <td class="font-medium">5h 00min</td>
                            <td>
                                <button class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium transition">
                                    Réserver
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-12 bg-blue-50 rounded-2xl p-8">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-2/3 mb-6 md:mb-0">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Besoin d'aide pour choisir ?</h3>
                        <p class="text-gray-700">Notre équipe est disponible 24h/24 pour vous conseiller sur le meilleur trajet selon vos besoins.</p>
                    </div>
                    <div class="md:w-1/3 text-right">
                        <button class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg transition shadow-lg">
                            <i class="fas fa-headset mr-2"></i>Contactez-nous
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comment réserver facilement -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Réservez en <span class="text-blue-600">3 étapes</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Un processus simplifié pour réserver votre trajet en moins de 2 minutes.</p>
            </div>
            
            <div class="booking-steps max-w-4xl mx-auto">
                <div class="booking-step">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Recherchez votre trajet</h3>
                    <p class="text-gray-700 mb-4">Saisissez votre ville de départ, destination, date et nombre de passagers. Notre moteur de recherche intelligent vous propose les meilleures options.</p>
                    <div class="bg-white rounded-xl p-4 inline-block">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-search text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium">Abidjan → Yamoussoukro</p>
                                <p class="text-sm text-gray-600">15 Nov • 2 passagers</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="booking-step">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Choisissez et payez</h3>
                    <p class="text-gray-700 mb-4">Comparez les trajets disponibles, sélectionnez votre siège et payez en toute sécurité avec Mobile Money, carte bancaire ou PayPal.</p>
                    <div class="flex flex-wrap gap-4">
                        <div class="bg-white rounded-xl p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center mr-3">
                                <i class="fas fa-mobile-alt text-orange-600"></i>
                            </div>
                            <span class="font-medium">Orange Money</span>
                        </div>
                        <div class="bg-white rounded-xl p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fab fa-cc-visa text-blue-600"></i>
                            </div>
                            <span class="font-medium">Carte Visa</span>
                        </div>
                        <div class="bg-white rounded-xl p-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                <i class="fab fa-cc-paypal text-yellow-600"></i>
                            </div>
                            <span class="font-medium">PayPal</span>
                        </div>
                    </div>
                </div>
                
                <div class="booking-step">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Recevez et voyagez</h3>
                    <p class="text-gray-700 mb-4">Obtenez votre billet QR Code par email et WhatsApp. Présentez-le à l'embarquement et profitez de votre voyage.</p>
                    <div class="bg-white rounded-xl p-6 max-w-md">
                        <div class="border-2 border-dashed border-blue-300 rounded-lg p-4 text-center">
                            <div class="grid grid-cols-5 gap-1 mx-auto mb-4" id="demo-qr-code"></div>
                            <p class="font-bold text-gray-800">Billet numérique</p>
                            <p class="text-sm text-gray-600">Abidjan → Yamoussoukro • 15 Nov • Siège A4</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <button class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg transition shadow-lg pulse-animation">
                    <i class="fas fa-play mr-2"></i>Commencer ma réservation
                </button>
            </div>
        </div>
    </section>

    <!-- Témoignages clients -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Ils voyagent avec <span class="text-green-500">confiance</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Découvrez les expériences de nos voyageurs satisfaits.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Fatoumata K.</h4>
                            <p class="text-gray-600 text-sm">Voyageuse fréquente</p>
                            <div class="flex text-yellow-500 mt-1">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">"Je voyage chaque mois pour mon travail. BusConnect a simplifié mes déplacements. Le choix de siège et le paiement par Mobile Money sont des fonctionnalités géniales !"</p>
                    <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2"></i>Trajet : Abidjan → Bouaké
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mr-4">
                            <i class="fas fa-user text-green-600 text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Jean-Paul D.</h4>
                            <p class="text-gray-600 text-sm">Homme d'affaires</p>
                            <div class="flex text-yellow-500 mt-1">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">"Le service VIP est exceptionnel. Wi-Fi, sièges confortables et ponctualité. Je recommande vivement pour les déplacements professionnels."</p>
                    <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2"></i>Trajet : Abidjan → Yamoussoukro
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mr-4">
                            <i class="fas fa-user text-purple-600 text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Aminata C.</h4>
                            <p class="text-gray-600 text-sm">Étudiante</p>
                            <div class="flex text-yellow-500 mt-1">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 italic">"Grâce aux réductions étudiantes, je peux rentrer voir ma famille plus souvent. L'application est intuitive et les billets QR Code très pratiques."</p>
                    <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2"></i>Trajet : Abidjan → San-Pédro
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Garanties et sécurité -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-green-500">
        <div class="container mx-auto px-6">
            <div class="text-center text-white mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Voyagez l'esprit <span class="text-yellow-300">tranquille</span></h2>
                <p class="text-xl opacity-90 max-w-3xl mx-auto">Nous mettons tout en œuvre pour garantir votre sécurité et votre satisfaction.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="trust-badge">
                    <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Paiement sécurisé</h3>
                    <p class="text-gray-600 text-center">Cryptage SSL 256-bit, vos données bancaires sont protégées.</p>
                </div>
                
                <div class="trust-badge">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mb-6">
                        <i class="fas fa-handshake text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Garantie de remboursement</h3>
                    <p class="text-gray-600 text-center">Annulation gratuite jusqu'à 24h avant le départ.</p>
                </div>
                
                <div class="trust-badge">
                    <div class="w-20 h-20 rounded-full bg-purple-100 flex items-center justify-center mb-6">
                        <i class="fas fa-headset text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Support 24h/24</h3>
                    <p class="text-gray-600 text-center">Notre équipe est disponible par téléphone, email et chat.</p>
                </div>
                
                <div class="trust-badge">
                    <div class="w-20 h-20 rounded-full bg-yellow-100 flex items-center justify-center mb-6">
                        <i class="fas fa-bus text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Flotte vérifiée</h3>
                    <p class="text-gray-600 text-center">Tous nos bus sont inspectés régulièrement pour votre sécurité.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action final -->
    <section class="py-20 bg-gray-900 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Prêt à <span class="text-yellow-300">explorer</span> ?</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Rejoignez des milliers de voyageurs qui font confiance à BusConnect pour leurs déplacements.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                <button class="px-10 py-5 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-search mr-3"></i>Rechercher un trajet
                </button>
                <button class="px-10 py-5 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-download mr-3"></i>Télécharger l'app
                </button>
            </div>
        </div>
    </section>

    <!-- Footer (identique à la page d'accueil) -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                            <i class="fas fa-bus text-white text-xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold text-white">Bus<span class="text-green-500">Connect</span></h1>
                    </div>
                    <p class="text-gray-400 mb-6">La première plateforme de réservation de billets de bus avec expérience utilisateur révolutionnaire.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-400 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-pink-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-green-500 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-6">Destinations populaires</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Abidjan → Yamoussoukro</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Abidjan → Bouaké</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Abidjan → San-Pédro</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Bouaké → Korhogo</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Yamoussoukro → Man</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-6">Nos services</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Réservation en ligne</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Choix de siège interactif</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Paiement Mobile Money</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Billets QR Code</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Suivi de trajet</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-6">Contact</h3>
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-400 mr-3"></i>
                            <span class="text-gray-400">Plateau, Abidjan, Côte d'Ivoire</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-green-400 mr-3"></i>
                            <span class="text-gray-400">+225 27 22 44 55 66</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-yellow-400 mr-3"></i>
                            <span class="text-gray-400">contact@busconnect.ci</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-green-500 mr-3"></i>
                            <span class="text-gray-400">+225 07 07 77 88 99</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500">
                <p>&copy; 2023 BusConnect. Tous droits réservés. | Conçu avec <i class="fas fa-heart text-red-500 mx-1"></i> pour révolutionner le transport en bus.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts JavaScript -->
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
        
        // Compteurs animés
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 20);
        }
        
        // Observer pour déclencher l'animation des compteurs
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.counter').forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        animateCounter(counter, target);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(document.querySelector('.counter'));
        
        // Créer un QR code visuel de démonstration
        function createDemoQRCode() {
            const container = document.getElementById('demo-qr-code');
            container.innerHTML = '';
            
            for (let i = 0; i < 25; i++) {
                const cell = document.createElement('div');
                cell.className = Math.random() > 0.5 ? 'bg-black' : 'bg-white';
                cell.style.width = '12px';
                cell.style.height = '12px';
                container.appendChild(cell);
            }
        }
        
        // Gestion des boutons de réservation
        document.querySelectorAll('.destination-card button').forEach(button => {
            button.addEventListener('click', function() {
                const card = this.closest('.destination-card');
                const destination = card.querySelector('h3').textContent;
                const price = card.querySelector('.price-tag').textContent;
                
                // Animation de feedback
                this.innerHTML = '<i class="fas fa-check mr-2"></i>Ajouté au panier';
                this.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                this.classList.add('bg-green-600', 'hover:bg-green-700');
                
                setTimeout(() => {
                    this.innerHTML = 'Réserver';
                    this.classList.remove('bg-green-600', 'hover:bg-green-700');
                    this.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    
                    // Simuler une redirection ou afficher un modal
                    alert(`Redirection vers la réservation pour ${destination} (${price} FCFA)`);
                }, 1500);
            });
        });
        
        // Gestion des boutons de réservation dans le tableau de comparaison
        document.querySelectorAll('.comparison-table button').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const busType = row.querySelector('td:first-child .font-bold').textContent;
                const price = row.querySelector('td:nth-child(2)').textContent;
                
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Redirection...';
                this.disabled = true;
                
                setTimeout(() => {
                    alert(`Redirection vers la réservation d'un bus ${busType} (${price})`);
                    this.innerHTML = 'Réserver';
                    this.disabled = false;
                }, 1000);
            });
        });
        
        // Initialisation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            createDemoQRCode();
            
            // Effet parallaxe sur les cartes de destination au défilement
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const destinations = document.querySelectorAll('.destination-card');
                
                destinations.forEach((card, index) => {
                    const rate = scrolled * 0.05;
                    card.style.transform = `translateY(${rate}px)`;
                });
            });
        });
        
        // Bouton "Voir la vidéo"
        document.querySelector('.destinations-bg button:nth-child(1)').addEventListener('click', function() {
            // Simuler une modale vidéo
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-2xl w-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold">Découvrez BusConnect en vidéo</h3>
                        <button class="close-modal text-gray-600 hover:text-gray-800">
                            <i class="fas fa-times text-2xl"></i>
                        </button>
                    </div>
                    <div class="bg-gray-800 h-64 md:h-96 rounded-lg flex items-center justify-center">
                        <i class="fas fa-play text-white text-6xl"></i>
                    </div>
                    <p class="mt-4 text-gray-600">Découvrez comment réserver votre trajet en 2 minutes seulement.</p>
                </div>
            `;
            
            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
            
            modal.querySelector('.close-modal').addEventListener('click', function() {
                document.body.removeChild(modal);
                document.body.style.overflow = 'auto';
            });
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>
@endsection
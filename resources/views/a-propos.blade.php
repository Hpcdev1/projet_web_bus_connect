@extends('layouts.app')

@section('content')
    <!-- Hero Section À Propos -->
    <section class="hero-about hero-bg text-white py-20 md:py-28">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Notre <span class="text-yellow-300">histoire</span>, notre <span class="text-green-400">mission</span>
                </h1>
                <p class="text-xl mb-10 opacity-90">
                    Nous révolutionnons l'expérience de voyage en bus en Afrique, 
                    en alliant technologie innovante et passion pour le service.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="px-8 py-4 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg">
                        <i class="fas fa-play-circle mr-2"></i>Notre histoire en vidéo
                    </button>
                    <button class="px-8 py-4 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg pulse-animation">
                        <i class="fas fa-handshake mr-2"></i>Devenir partenaire
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Qui sommes-nous ? -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-12">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Qui <span class="text-blue-600">sommes-nous</span> ?
                    </h2>
                    <p class="text-gray-700 text-lg mb-6">
                        BusConnect est né d'une simple observation : voyager en bus en Afrique était souvent 
                        synonyme de longues files d'attente, d'incertitude et de complexité.
                    </p>
                    <p class="text-gray-700 text-lg mb-6">
                        Fondée en 2020 par deux passionnés de technologie et de transport, notre plateforme 
                        a pour ambition de digitaliser l'ensemble du processus de voyage, de la réservation 
                        à l'embarquement, en passant par le paiement.
                    </p>
                    <p class="text-gray-700 text-lg">
                        Aujourd'hui, nous sommes fiers de compter plus de <span class="font-bold text-blue-600">50 000 voyageurs satisfaits</span> 
                        et <span class="font-bold text-green-600">25 compagnies de transport partenaires</span> à travers l'Afrique de l'Ouest.
                    </p>
                    
                    <div class="mt-10 bg-blue-50 rounded-2xl p-6">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                <i class="fas fa-bullseye text-blue-600 text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-800">Notre objectif</h4>
                                <p class="text-gray-700">Devenir la plateforme de référence pour le transport interurbain en Afrique d'ici 2025.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2">
                    <div class="bg-gradient-to-br from-blue-500 to-green-500 rounded-2xl p-1">
                        <div class="bg-white rounded-2xl p-8">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Notre parcours</h3>
                            
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="bg-gray-50 p-6 rounded-2xl shadow-sm">
                                        <div class="text-sm text-blue-600 font-bold mb-2">Février 2020</div>
                                        <h4 class="text-lg font-bold text-gray-800 mb-2">Naissance de l'idée</h4>
                                        <p class="text-gray-700">Observation des difficultés des voyageurs dans les gares routières et première esquisse du projet.</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="bg-gray-50 p-6 rounded-2xl shadow-sm">
                                        <div class="text-sm text-blue-600 font-bold mb-2">Septembre 2020</div>
                                        <h4 class="text-lg font-bold text-gray-800 mb-2">Lancement de la plateforme</h4>
                                        <p class="text-gray-700">Première version avec réservation en ligne et paiement Mobile Money. 5 compagnies partenaires.</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="bg-gray-50 p-6 rounded-2xl shadow-sm">
                                        <div class="text-sm text-blue-600 font-bold mb-2">Juin 2021</div>
                                        <h4 class="text-lg font-bold text-gray-800 mb-2">Expansion régionale</h4>
                                        <p class="text-gray-700">Ouverture à 3 nouveaux pays et intégration du choix de siège interactif.</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="bg-gray-50 p-6 rounded-2xl shadow-sm">
                                        <div class="text-sm text-blue-600 font-bold mb-2">Mars 2023</div>
                                        <h4 class="text-lg font-bold text-gray-800 mb-2">+50 000 voyageurs</h4>
                                        <p class="text-gray-700">Franchissement du cap des 50 000 utilisateurs et lancement de l'application mobile.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre mission -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Notre <span class="text-green-500">mission</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Digitaliser le transport interurbain pour améliorer l'expérience de chaque voyageur.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-8 card-hover">
                        <div class="value-icon bg-blue-100">
                            <i class="fas fa-mobile-alt text-blue-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Digitalisation du transport</h3>
                        <p class="text-gray-700 mb-6">
                            Nous transformons l'expérience traditionnelle du voyage en bus grâce à la technologie.
                            Plus besoin de faire la queue pendant des heures ou de se déplacer pour réserver un billet.
                        </p>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Réservation 100% en ligne, disponible 24h/24</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Billets numériques avec QR Code pour éviter les fraudes</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Paiements sécurisés par Mobile Money et carte bancaire</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-8 card-hover">
                        <div class="value-icon bg-green-100">
                            <i class="fas fa-smile text-green-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Expérience voyageur optimisée</h3>
                        <p class="text-gray-700 mb-6">
                            Nous plaçons le confort et la tranquillité d'esprit du voyageur au cœur de notre démarche.
                            Chaque fonctionnalité est conçue pour simplifier et améliorer le voyage.
                        </p>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Choix de siège interactif pour sélectionner sa place préférée</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Suivi GPS en temps réel pour connaître la position de son bus</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Assistance client disponible 24h/24 en cas de besoin</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 bg-gradient-to-r from-blue-600 to-green-500 rounded-2xl p-1">
                <div class="bg-white rounded-2xl p-8 text-center">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Notre impact</h3>
                    <p class="text-gray-700 max-w-3xl mx-auto">
                        Grâce à notre plateforme, nous avons réduit le temps moyen de réservation de 45 minutes à 2 minutes,
                        éliminé les risques de fraude sur les billets, et augmenté la satisfaction globale des voyageurs de 65%.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos valeurs -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Nos <span class="text-blue-600">valeurs</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Les principes fondamentaux qui guident chaque décision et chaque action chez BusConnect.</p>
            </div>
            
            <div class="stagger-animation grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="value-card bg-gray-50 p-8 rounded-2xl">
                    <div class="value-icon bg-red-100">
                        <i class="fas fa-shield-alt text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Sécurité</h3>
                    <p class="text-gray-700 text-center">
                        La sécurité de nos voyageurs et la protection de leurs données sont notre priorité absolue.
                        Tous nos systèmes sont certifiés et régulièrement audités.
                    </p>
                </div>
                
                <div class="value-card bg-gray-50 p-8 rounded-2xl">
                    <div class="value-icon bg-blue-100">
                        <i class="fas fa-clock text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Fiabilité</h3>
                    <p class="text-gray-700 text-center">
                        Nous tenons nos engagements. Ponctualité, transparence sur les horaires,
                        et service client réactif font partie de notre ADN.
                    </p>
                </div>
                
                <div class="value-card bg-gray-50 p-8 rounded-2xl">
                    <div class="value-icon bg-purple-100">
                        <i class="fas fa-lightbulb text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Innovation</h3>
                    <p class="text-gray-700 text-center">
                        Nous repoussons constamment les limites de la technologie pour améliorer
                        l'expérience voyageur et simplifier les processus.
                    </p>
                </div>
                
                <div class="value-card bg-gray-50 p-8 rounded-2xl">
                    <div class="value-icon bg-green-100">
                        <i class="fas fa-globe-africa text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Accessibilité</h3>
                    <p class="text-gray-700 text-center">
                        Nous croyons que voyager devrait être accessible à tous. C'est pourquoi
                        nous proposons différentes options de prix et acceptons les paiements locaux.
                    </p>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                <p class="text-gray-700 text-lg max-w-3xl mx-auto">
                    Ces valeurs ne sont pas seulement des mots sur un mur. Elles guident nos décisions quotidiennes,
                    de la conception de nouvelles fonctionnalités à l'interaction avec nos voyageurs.
                </p>
            </div>
        </div>
    </section>

    <!-- Pourquoi nous faire confiance ? -->
    <section class="py-16 bg-gradient-to-r from-blue-50 to-green-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Pourquoi nous <span class="text-green-600">faire confiance</span> ?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Des chiffres qui parlent d'eux-mêmes et témoignent de notre engagement.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center mb-16">
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="counter text-4xl md:text-5xl font-bold text-blue-600 mb-2" data-target="50000">0</div>
                    <p class="text-gray-700 font-medium">Voyageurs satisfaits</p>
                    <div class="mt-4">
                        <div class="flex justify-center text-yellow-500">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">Note moyenne 4.7/5</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="counter text-4xl md:text-5xl font-bold text-green-600 mb-2" data-target="25000">0</div>
                    <p class="text-gray-700 font-medium">Trajets réservés</p>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 94%"></div>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">94% de ponctualité</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="counter text-4xl md:text-5xl font-bold text-purple-600 mb-2" data-target="25">0</div>
                    <p class="text-gray-700 font-medium">Compagnies partenaires</p>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: 88%"></div>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">88% de satisfaction partenaire</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="counter text-4xl md:text-5xl font-bold text-yellow-600 mb-2" data-target="45">0</div>
                    <p class="text-gray-700 font-medium">Destinations</p>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 96%"></div>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">96% de couverture nationale</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Reconnaissances et certifications</h3>
                <div class="flex flex-wrap justify-center gap-8">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mb-2">
                            <i class="fas fa-award text-blue-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">ISO 27001</p>
                        <p class="text-sm text-gray-600">Sécurité des données</p>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mb-2">
                            <i class="fas fa-shield-check text-green-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">PCI DSS</p>
                        <p class="text-sm text-gray-600">Paiements sécurisés</p>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mb-2">
                            <i class="fas fa-medal text-purple-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">Prix de l'innovation 2022</p>
                        <p class="text-sm text-gray-600">Transport digital</p>
                    </div>
                    
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mb-2">
                            <i class="fas fa-handshake text-yellow-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">Membre de l'AFTL</p>
                        <p class="text-sm text-gray-600">Transport légal</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre vision pour le transport -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Notre vision pour le <span class="text-blue-600">transport</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Nous imaginons un avenir où voyager en bus est synonyme de confort, de sécurité et de simplicité.</p>
            </div>
            
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-12">
                    <div class="space-y-8">
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-gray-800 mb-3">Transport intelligent et connecté</h3>
                            <p class="text-gray-700">
                                Nous développons actuellement un système d'intelligence artificielle qui prédit 
                                les retards et optimise les trajets en temps réel, réduisant ainsi les temps d'attente 
                                et améliorant la ponctualité de 30%.
                            </p>
                        </div>
                        
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-gray-800 mb-3">Expérience sans couture</h3>
                            <p class="text-gray-700">
                                Notre objectif est de créer une expérience de voyage parfaite, où chaque étape 
                                est fluidifiée : de la réservation en ligne à l'embarquement via QR Code, 
                                jusqu'au suivi GPS et à l'assistance instantanée.
                            </p>
                        </div>
                        
                        <div class="bg-gray-50 p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-gray-800 mb-3">Expansion panafricaine</h3>
                            <p class="text-gray-700">
                                D'ici 2025, nous prévoyons d'étendre nos services à 10 pays supplémentaires 
                                en Afrique, en adaptant notre plateforme aux spécificités locales de chaque marché.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2">
                    <div class="bg-gradient-to-br from-blue-600 to-green-500 rounded-2xl p-8 text-white">
                        <h3 class="text-2xl font-bold mb-6 text-center">Les innovations à venir</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-robot text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg mb-1">Assistant IA voyageur</h4>
                                    <p class="opacity-90">Un assistant virtuel disponible 24h/24 pour répondre aux questions et aider à la réservation.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-bolt text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg mb-1">Réservation flash</h4>
                                    <p class="opacity-90">Réservez en 30 secondes grâce à la reconnaissance faciale et aux paiements biométriques.</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-leaf text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg mb-1">Bus écologiques</h4>
                                    <p class="opacity-90">Partenariat avec des compagnies pour intégrer des bus électriques et hybrides dans notre réseau.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8 pt-8 border-t border-white/20 text-center">
                            <p class="opacity-90">"Notre mission est de rendre le voyage en bus non seulement pratique, mais aussi agréable et moderne."</p>
                            <p class="mt-2 font-bold">— L'équipe BusConnect</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre équipe (optionnel) -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Rencontrez notre <span class="text-green-500">équipe</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Des passionnés de technologie et de transport qui travaillent chaque jour à améliorer votre expérience de voyage.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80" alt="Fondateur">
                    <div class="team-overlay">
                        <h3 class="text-xl font-bold mb-1">Moussa Diarra</h3>
                        <p class="opacity-90 mb-3">Co-fondateur & CEO</p>
                        <p class="text-sm opacity-80">15 ans d'expérience dans le transport et la logistique</p>
                    </div>
                </div>
                
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=776&q=80" alt="Co-fondatrice">
                    <div class="team-overlay">
                        <h3 class="text-xl font-bold mb-1">Aminata Koné</h3>
                        <p class="opacity-90 mb-3">Co-fondatrice & CTO</p>
                        <p class="text-sm opacity-80">Ex-ingénieure logiciel chez Google, spécialiste en UX/UI</p>
                    </div>
                </div>
                
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1568602471122-7832951cc4c5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Directeur opérations">
                    <div class="team-overlay">
                        <h3 class="text-xl font-bold mb-1">Jean-Baptiste Aké</h3>
                        <p class="opacity-90 mb-3">Directeur des Opérations</p>
                        <p class="text-sm opacity-80">Expert en gestion de flotte et relations avec les transporteurs</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <p class="text-gray-700 text-lg max-w-3xl mx-auto">
                    Notre équipe de 35 personnes travaille sans relâche pour améliorer continuellement 
                    la plateforme et offrir le meilleur service possible à nos voyageurs et partenaires.
                </p>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-green-500 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Prêt à voyager avec <span class="text-yellow-300">confiance</span> ?</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Rejoignez la communauté de voyageurs qui font déjà confiance à BusConnect pour leurs déplacements.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                <button class="px-10 py-5 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-search mr-3"></i>Découvrir les destinations
                </button>
                <button class="px-10 py-5 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-ticket-alt mr-3"></i>Réserver un trajet
                </button>
            </div>
            
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold mb-2">24h/24</div>
                    <p class="opacity-90">Support disponible</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">100%</div>
                    <p class="opacity-90">Sécurisé et fiable</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">50K+</div>
                    <p class="opacity-90">Voyageurs satisfaits</p>
                </div>
            </div>
        </div>
    </section>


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
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 30);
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
        
        // Animation des cartes de valeurs
        document.querySelectorAll('.value-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.value-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1) rotate(5deg)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.value-icon');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0)';
                }
            });
        });
        
        // Animation au survol des cartes d'équipe
        document.querySelectorAll('.team-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.2)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        // Bouton "Notre histoire en vidéo"
        document.querySelector('.hero-about button:nth-child(1)').addEventListener('click', function() {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-2xl w-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-800">L'histoire de BusConnect</h3>
                        <button class="close-modal text-gray-600 hover:text-gray-800">
                            <i class="fas fa-times text-2xl"></i>
                        </button>
                    </div>
                    <div class="bg-gray-800 h-64 md:h-96 rounded-lg flex items-center justify-center relative">
                        <i class="fas fa-play text-white text-6xl"></i>
                        <div class="absolute bottom-4 left-4 text-white">
                            <p class="text-sm">Documentaire • 4:30 min</p>
                        </div>
                    </div>
                    <p class="mt-4 text-gray-600">Découvrez comment deux passionnés ont révolutionné le transport en bus en Afrique.</p>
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
        
        // Bouton "Devenir partenaire"
        document.querySelector('.pulse-animation').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Traitement...';
            this.classList.remove('pulse-animation');
            
            setTimeout(() => {
                alert('Redirection vers le formulaire de partenariat...');
                this.innerHTML = '<i class="fas fa-handshake mr-2"></i>Devenir partenaire';
                this.classList.add('pulse-animation');
            }, 1500);
        });
        
        // Effet parallaxe sur la section hero
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-about');
            if (hero) {
                hero.style.backgroundPosition = `center ${scrolled * 0.5}px`;
            }
        });
        
        // Animation des éléments de timeline
        const timelineObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const timelineItems = document.querySelectorAll('.timeline-item');
                    timelineItems.forEach((item, index) => {
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, index * 200);
                    });
                    timelineObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        
        const timelineSection = document.querySelector('.timeline');
        if (timelineSection) {
            // Initialiser les styles pour l'animation
            document.querySelectorAll('.timeline-item').forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            timelineObserver.observe(timelineSection);
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Message de bienvenue dans la console
            console.log("%c🚍 Bienvenue sur la page À Propos de BusConnect", "color: #3b82f6; font-size: 18px; font-weight: bold;");
            console.log("%cDécouvrez notre histoire, notre mission et notre vision pour le transport", "color: #10b981;");
        });
    </script>
</body>
</html>
@endsection
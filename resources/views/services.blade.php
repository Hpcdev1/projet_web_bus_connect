@extends('layouts.app')

@section('content')

    <!-- Hero Section Services -->
    <section class="hero-services text-white py-20 md:py-28">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Des services <span class="text-yellow-300">haut de gamme</span> pour votre voyage
                </h1>
                <p class="text-xl mb-10 opacity-90">
                    Chez BusConnect, nous allons au-delà du simple transport. 
                    Découvrez une expérience de voyage complète, sécurisée et innovante.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="px-8 py-4 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg">
                        <i class="fas fa-play-circle mr-2"></i>Voir la démo
                    </button>
                    <button class="px-8 py-4 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg pulse-animation">
                        <i class="fas fa-ticket-alt mr-2"></i>Réserver maintenant
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques rapides -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-blue-600 mb-2" data-target="99">0</div>
                    <p class="text-gray-700 font-medium">Ponctualité</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-green-600 mb-2" data-target="24">0</div>
                    <p class="text-gray-700 font-medium">Support 24h/24</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-purple-600 mb-2" data-target="45">0</div>
                    <p class="text-gray-700 font-medium">Services inclus</p>
                </div>
                <div>
                    <div class="counter text-4xl md:text-5xl font-bold text-yellow-600 mb-2" data-target="98">0</div>
                    <p class="text-gray-700 font-medium">Satisfaction clients</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grille des Services -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Nos <span class="text-blue-600">services</span> premium</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Découvrez tous les services conçus pour rendre votre voyage plus agréable, simple et sécurisé.</p>
            </div>
            
            <div class="stagger-animation grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 : Réservation en ligne -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-blue-100">
                        <i class="fas fa-calendar-check text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Réservation en ligne</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Réservez votre trajet en moins de 2 minutes depuis notre site ou application mobile.
                        Interface intuitive et confirmation immédiate.
                    </p>
                    <div class="text-center">
                        <span class="feature-badge feature-comfort">Disponible 24h/24</span>
                        <span class="feature-badge feature-security">Confirmation instantanée</span>
                    </div>
                </div>
                
                <!-- Service 2 : Billets digitaux avec QR Code -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-green-100">
                        <i class="fas fa-qrcode text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Billets digitaux QR Code</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Plus besoin d'imprimer ! Recevez votre billet numérique avec QR Code unique par email et WhatsApp.
                    </p>
                    <div class="flex justify-center mb-4">
                        <div class="grid grid-cols-5 gap-1" id="qr-service">
                            <!-- QR Code visuel -->
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="feature-badge feature-security">Anti-fraude</span>
                        <span class="feature-badge feature-comfort">Reçu par WhatsApp</span>
                    </div>
                </div>
                
                <!-- Service 3 : Paiement Mobile Money et carte bancaire -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-purple-100">
                        <i class="fas fa-credit-card text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Paiements sécurisés</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Payez facilement avec Orange Money, MTN Mobile Money, Visa, Mastercard ou PayPal.
                        Transactions 100% cryptées.
                    </p>
                    <div class="flex justify-center space-x-4 mb-4">
                        <div class="payment-method bg-orange-50">
                            <i class="fas fa-mobile-alt text-orange-600 text-2xl"></i>
                        </div>
                        <div class="payment-method bg-blue-50">
                            <i class="fab fa-cc-visa text-blue-600 text-2xl"></i>
                        </div>
                        <div class="payment-method bg-red-50">
                            <i class="fab fa-cc-paypal text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Service 4 : Choix de siège -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-yellow-100">
                        <i class="fas fa-couch text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Choix de siège interactif</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Visualisez le plan du bus en temps réel et sélectionnez votre place préférée avant de réserver.
                    </p>
                    <div class="bg-gray-100 rounded-xl p-4 mb-4">
                        <div class="flex justify-center space-x-2">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                                <span class="font-bold text-green-800">A1</span>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                <span class="font-bold text-blue-800">A2</span>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center">
                                <span class="font-bold text-gray-500">A3</span>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                                <span class="font-bold text-green-800">A4</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="feature-badge feature-comfort">Plan interactif</span>
                        <span class="feature-badge feature-security">Pas de double réservation</span>
                    </div>
                </div>
                
                <!-- Service 5 : Bus VIP et confort -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-red-100">
                        <i class="fas fa-crown text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Bus VIP et Confort</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Voyagez dans nos bus VIP avec sièges inclinables, Wi-Fi gratuit, climatisation et service à bord.
                    </p>
                    <div class="mb-4">
                        <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Bus VIP" class="w-full h-40 object-cover rounded-xl">
                    </div>
                    <div class="text-center">
                        <span class="feature-badge feature-vip">Wi-Fi gratuit</span>
                        <span class="feature-badge feature-vip">Climatisation</span>
                        <span class="feature-badge feature-vip">Service à bord</span>
                    </div>
                </div>
                
                <!-- Service 6 : Suivi de trajet -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="service-icon bg-indigo-100">
                        <i class="fas fa-satellite text-indigo-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Suivi de trajet en direct</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Suivez la position de votre bus en temps réel sur une carte et recevez des alertes sur l'heure d'arrivée.
                    </p>
                    <div class="bg-gray-100 rounded-xl p-4 mb-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                            <div class="flex-1 h-1 bg-gray-300 rounded"></div>
                            <div class="w-3 h-3 rounded-full bg-blue-500 ml-2"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 mt-2">
                            <span>Départ</span>
                            <span>En route</span>
                            <span>Arrivée</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="feature-badge feature-security">GPS temps réel</span>
                        <span class="feature-badge feature-comfort">Notifications</span>
                    </div>
                </div>
                
                <!-- Service 7 : Assistance client -->
                <div class="service-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8 md:col-span-2 lg:col-span-3">
                    <div class="flex flex-col lg:flex-row items-center">
                        <div class="lg:w-1/3 mb-8 lg:mb-0">
                            <div class="service-icon bg-teal-100 mx-auto lg:mx-0">
                                <i class="fas fa-headset text-teal-600 text-3xl"></i>
                            </div>
                        </div>
                        <div class="lg:w-2/3 lg:pl-8">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center lg:text-left">Assistance client 24h/24</h3>
                            <p class="text-gray-600 mb-6 text-center lg:text-left">
                                Notre équipe est disponible 24 heures sur 24, 7 jours sur 7 pour répondre à toutes vos questions.
                                Contactez-nous par téléphone, chat ou email pour une assistance immédiate.
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-blue-50 p-4 rounded-xl text-center">
                                    <i class="fas fa-phone text-blue-600 text-2xl mb-2"></i>
                                    <p class="font-bold">+225 27 22 44 55 66</p>
                                    <p class="text-sm text-gray-600">Appel gratuit</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-xl text-center">
                                    <i class="fab fa-whatsapp text-green-600 text-2xl mb-2"></i>
                                    <p class="font-bold">+225 07 07 77 88 99</p>
                                    <p class="text-sm text-gray-600">WhatsApp</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-xl text-center">
                                    <i class="fas fa-envelope text-purple-600 text-2xl mb-2"></i>
                                    <p class="font-bold">support@busconnect.ci</p>
                                    <p class="text-sm text-gray-600">Email</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pourquoi nos services font la différence -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-12">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Pourquoi nos services <span class="text-green-500">font la différence</span>
                    </h2>
                    <p class="text-gray-700 text-lg mb-8">
                        Chez BusConnect, nous ne nous contentons pas de vous transporter d'un point A à un point B.
                        Nous créons une expérience de voyage complète, où chaque détail est pensé pour votre confort,
                        votre sécurité et votre tranquillité d'esprit.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="benefit-card bg-gray-50 p-6 rounded-2xl">
                            <h4 class="text-xl font-bold text-gray-800 mb-3">Innovation technologique</h4>
                            <p class="text-gray-700">
                                Nous intégrons les dernières technologies pour simplifier votre expérience : 
                                réservation en 2 minutes, billets QR Code, suivi GPS en temps réel.
                            </p>
                        </div>
                        
                        <div class="benefit-card bg-gray-50 p-6 rounded-2xl">
                            <h4 class="text-xl font-bold text-gray-800 mb-3">Sécurité avant tout</h4>
                            <p class="text-gray-700">
                                Paiements cryptés, chauffeurs certifiés, bus inspectés régulièrement et 
                                assistance disponible 24h/24 pour votre sécurité absolue.
                            </p>
                        </div>
                        
                        <div class="benefit-card bg-gray-50 p-6 rounded-2xl">
                            <h4 class="text-xl font-bold text-gray-800 mb-3">Confort premium</h4>
                            <p class="text-gray-700">
                                Nos bus VIP offrent un niveau de confort exceptionnel avec Wi-Fi, climatisation, 
                                sièges inclinables et service à bord pour un voyage agréable.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2">
                    <div class="bg-gradient-to-br from-blue-500 to-green-500 rounded-2xl p-1">
                        <div class="bg-white rounded-2xl p-8">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Ce que disent nos voyageurs</h3>
                            
                            <div class="space-y-6">
                                <div class="flex items-start">
                                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                        <i class="fas fa-user text-blue-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Fatoumata K.</h4>
                                        <div class="flex text-yellow-500 mb-2">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <p class="text-gray-700 italic">
                                            "Le choix de siège interactif est révolutionnaire ! Je peux toujours choisir 
                                            une place près de la fenêtre. Et les billets QR Code m'ont sauvé plusieurs fois."
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mr-4 flex-shrink-0">
                                        <i class="fas fa-user text-green-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Jean-Paul D.</h4>
                                        <div class="flex text-yellow-500 mb-2">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                        <p class="text-gray-700 italic">
                                            "Le paiement par Mobile Money est si pratique. Plus besoin de courir chercher 
                                            de l'argent liquide. Et le suivi GPS me rassure sur l'heure d'arrivée."
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mr-4 flex-shrink-0">
                                        <i class="fas fa-user text-purple-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Aminata C.</h4>
                                        <div class="flex text-yellow-500 mb-2">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <p class="text-gray-700 italic">
                                            "Quand j'ai eu un problème avec ma réservation, le support m'a aidée en moins 
                                            de 5 minutes, même à 2h du matin ! Service client exceptionnel."
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-8 pt-8 border-t border-gray-200 text-center">
                                <p class="text-gray-700 font-bold">
                                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                                    4.8/5 note moyenne basée sur 2 458 avis
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Avantages exclusifs -->
    <section class="py-16 bg-gradient-to-r from-blue-50 to-green-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Avantages <span class="text-blue-600">exclusifs</span> BusConnect</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Des fonctionnalités uniques que vous ne trouverez nulle part ailleurs.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bolt text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Réservation ultra-rapide</h3>
                    <p class="text-gray-700">
                        Réservez votre trajet en moins de 2 minutes grâce à notre interface optimisée 
                        et notre processus de paiement simplifié.
                    </p>
                    <div class="mt-6">
                        <div class="flex items-center justify-center">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 95%"></div>
                            </div>
                            <span class="ml-4 font-bold text-blue-600">95%</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Réduction du temps de réservation</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Sécurité maximale</h3>
                    <p class="text-gray-700">
                        Cryptage SSL 256-bit pour les paiements, chauffeurs vérifiés, 
                        bus inspectés quotidiennement et assistance 24h/24.
                    </p>
                    <div class="mt-6">
                        <div class="flex items-center justify-center">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
                            </div>
                            <span class="ml-4 font-bold text-green-600">100%</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Transactions sécurisées</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                    <div class="w-20 h-20 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-smile text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Satisfaction garantie</h3>
                    <p class="text-gray-700">
                        Annulation gratuite jusqu'à 24h avant le départ, remboursement rapide 
                        et support client réactif pour une expérience sans stress.
                    </p>
                    <div class="mt-6">
                        <div class="flex items-center justify-center">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-600 h-2 rounded-full" style="width: 98%"></div>
                            </div>
                            <span class="ml-4 font-bold text-purple-600">98%</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Clients satisfaits</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-green-500 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Prêt à voyager <span class="text-yellow-300">autrement</span> ?</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Découvrez par vous-même pourquoi des milliers de voyageurs font confiance à nos services premium.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                <button class="px-10 py-5 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-search mr-3"></i>Rechercher un trajet
                </button>
                <button class="px-10 py-5 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-question-circle mr-3"></i>Poser une question
                </button>
            </div>
            
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold mb-2">2 min</div>
                    <p class="opacity-90">Réservation moyenne</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">24h/24</div>
                    <p class="opacity-90">Support disponible</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">100%</div>
                    <p class="opacity-90">Satisfaction garantie</p>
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
                element.textContent = Math.floor(current);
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
        
        // Créer un QR code visuel
        function createQRCode() {
            const container = document.getElementById('qr-service');
            if (!container) return;
            
            container.innerHTML = '';
            
            // Créer une grille 5x5 pour simuler un QR code
            for (let i = 0; i < 25; i++) {
                const cell = document.createElement('div');
                cell.className = Math.random() > 0.5 ? 'bg-black' : 'bg-white';
                cell.style.width = '12px';
                cell.style.height = '12px';
                container.appendChild(cell);
            }
        }
        
        // Animation au survol des cartes de service
        document.querySelectorAll('.service-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.service-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.service-icon');
                if (icon) {
                    icon.style.transform = 'scale(1)';
                }
            });
        });
        
        // Animation des badges de fonctionnalités
        document.querySelectorAll('.feature-badge').forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        // Bouton "Voir la démo"
        document.querySelector('.hero-services button:nth-child(1)').addEventListener('click', function() {
            // Simuler l'ouverture d'une vidéo de démo
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-2xl w-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-800">Démonstration des services BusConnect</h3>
                        <button class="close-modal text-gray-600 hover:text-gray-800">
                            <i class="fas fa-times text-2xl"></i>
                        </button>
                    </div>
                    <div class="bg-gray-800 h-64 md:h-96 rounded-lg flex items-center justify-center relative">
                        <i class="fas fa-play text-white text-6xl"></i>
                        <div class="absolute bottom-4 left-4 text-white">
                            <p class="text-sm">Vidéo de présentation • 2:45 min</p>
                        </div>
                    </div>
                    <p class="mt-4 text-gray-600">Découvrez comment utiliser tous nos services en moins de 3 minutes.</p>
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
        
        // Bouton "Réserver maintenant"
        document.querySelectorAll('.pulse-animation').forEach(button => {
            button.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Redirection...';
                this.classList.remove('pulse-animation');
                
                setTimeout(() => {
                    alert('Redirection vers la page de réservation...');
                    this.innerHTML = '<i class="fas fa-ticket-alt mr-2"></i>Réserver maintenant';
                    this.classList.add('pulse-animation');
                }, 1500);
            });
        });
        
        // Effet parallaxe sur la section hero
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-services');
            if (hero) {
                hero.style.backgroundPosition = `center ${scrolled * 0.5}px`;
            }
        });
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            createQRCode();
            
            // Message de bienvenue dans la console
            console.log("%c🚍 Bienvenue sur la page Services de BusConnect", "color: #3b82f6; font-size: 18px; font-weight: bold;");
            console.log("%cDécouvrez nos services premium pour une expérience de voyage exceptionnelle", "color: #10b981;");
            
            // Animation d'entrée pour les cartes de service
            setTimeout(() => {
                document.querySelectorAll('.service-card').forEach((card, index) => {
                    setTimeout(() => {
                        card.style.opacity = '1';
                    }, index * 100);
                });
            }, 500);
        });
    </script>
</body>
</html>
@endsection
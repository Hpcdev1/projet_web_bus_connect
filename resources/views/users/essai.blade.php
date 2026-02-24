<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Trajet | TransportPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #10b981;
            --accent-color: #8b5cf6;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .active-tab {
            background-color: #f0f9ff;
            color: #0ea5e9;
            border-left: 4px solid #0ea5e9;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .journey-line {
            position: relative;
        }
        
        .journey-line::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 40px;
            bottom: 40px;
            width: 2px;
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        }
        
        .service-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="hidden md:flex flex-col w-64 bg-white shadow-lg">
            <div class="p-6 border-b">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-bus text-white text-lg"></i>
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Transport<span class="text-blue-600">Pro</span></h1>
                </div>
            </div>
            
            <nav class="flex-1 p-4">
                <div class="space-y-1">
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-home text-gray-500 w-5"></i>
                        <span class="font-medium">Tableau de bord</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg active-tab">
                        <i class="fas fa-globe-americas text-blue-500 w-5"></i>
                        <span class="font-medium text-blue-600">Destinations</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-history text-gray-500 w-5"></i>
                        <span class="font-medium">Historique des réservations</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-ticket-alt text-gray-500 w-5"></i>
                        <span class="font-medium">Mon billet</span>
                    </a>
                </div>
                
                <div class="mt-10 p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800 font-medium">Prochain voyage</p>
                    <p class="text-sm text-blue-600 mt-1">Paris → Lyon</p>
                    <p class="text-xs text-blue-500 mt-2">15 Juin 2023 • 08:30</p>
                </div>
            </nav>
            
            <div class="p-4 border-t">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium">Alexandre Martin</p>
                        <p class="text-xs text-gray-500">Client Premium</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar -->
            <header class="bg-white shadow-sm p-4 sticky top-0 z-10">
                <div class="flex justify-between items-center">
                    <div class="md:hidden">
                        <button id="menuToggle" class="p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bars text-gray-700"></i>
                        </button>
                    </div>
                    
                    <div class="flex-1 md:flex-none">
                        <h1 class="text-xl font-bold text-gray-800 md:text-2xl">Détails du Trajet</h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button id="profileToggle" class="flex items-center space-x-2 p-1 rounded-lg hover:bg-gray-100">
                                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white font-medium">
                                    AM
                                </div>
                                <span class="hidden md:inline font-medium">Alexandre</span>
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Fil d'Ariane -->
                <div class="flex items-center text-sm text-gray-600 mt-4">
                    <a href="#" class="text-blue-600 hover:underline">Destinations</a>
                    <i class="fas fa-chevron-right mx-2 text-xs"></i>
                    <a href="#" class="text-blue-600 hover:underline">Paris → Lyon</a>
                    <i class="fas fa-chevron-right mx-2 text-xs"></i>
                    <span class="text-gray-800 font-medium">Détails du trajet</span>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Colonne gauche: Détails du trajet -->
                        <div class="lg:col-span-2 fade-in">
                            <!-- En-tête du trajet -->
                            <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
                                <div class="flex justify-between items-start mb-6">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-800">Paris → Lyon</h2>
                                        <p class="text-gray-600 mt-1">Trajet direct • Bus VIP</p>
                                        <div class="flex items-center mt-3">
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-bolt mr-1"></i> 4h30 de trajet
                                            </span>
                                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium ml-2">
                                                12 places disponibles
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-blue-600">68€</p>
                                        <p class="text-gray-500 text-sm">par personne</p>
                                    </div>
                                </div>
                                
                                <!-- Itinéraire détaillé -->
                                <div class="mb-8">
                                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-route text-blue-600 mr-2"></i>
                                        Itinéraire détaillé
                                    </h3>
                                    
                                    <div class="journey-line pl-12 relative">
                                        <!-- Point de départ -->
                                        <div class="flex items-start mb-8">
                                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center absolute left-0 z-10">
                                                <i class="fas fa-map-marker-alt text-white"></i>
                                            </div>
                                            <div class="pl-4">
                                                <p class="font-bold text-lg">Paris</p>
                                                <p class="text-gray-600">Gare routière Bercy</p>
                                                <p class="text-gray-800 font-medium mt-1">Départ: 08:30</p>
                                                <p class="text-sm text-gray-500">20 Boulevard de Bercy, 75012 Paris</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Arrêt intermédiaire (optionnel) -->
                                        <div class="flex items-start mb-8">
                                            <div class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center absolute left-1 z-10">
                                                <i class="fas fa-dot-circle text-white text-xs"></i>
                                            </div>
                                            <div class="pl-4">
                                                <p class="font-bold">Aire de repos</p>
                                                <p class="text-gray-600">Pause de 20 minutes</p>
                                                <p class="text-gray-800 font-medium mt-1">Vers 10:30</p>
                                                <p class="text-sm text-gray-500">Aire d'Auvergne - Services disponibles</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Point d'arrivée -->
                                        <div class="flex items-start">
                                            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center absolute left-0 z-10">
                                                <i class="fas fa-flag-checkered text-white"></i>
                                            </div>
                                            <div class="pl-4">
                                                <p class="font-bold text-lg">Lyon</p>
                                                <p class="text-gray-600">Gare de Perrache</p>
                                                <p class="text-gray-800 font-medium mt-1">Arrivée estimée: 13:00</p>
                                                <p class="text-sm text-gray-500">14 Cours de Verdun, 69002 Lyon</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Services inclus -->
                                <div class="mb-8">
                                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-concierge-bell text-blue-600 mr-2"></i>
                                        Services inclus
                                    </h3>
                                    
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        <div class="text-center p-4 border rounded-xl hover:border-blue-300 transition-colors">
                                            <div class="service-icon bg-blue-100 mx-auto">
                                                <i class="fas fa-wifi text-blue-600 text-xl"></i>
                                            </div>
                                            <p class="font-medium">Wi-Fi gratuit</p>
                                            <p class="text-xs text-gray-500 mt-1">Haute vitesse</p>
                                        </div>
                                        
                                        <div class="text-center p-4 border rounded-xl hover:border-blue-300 transition-colors">
                                            <div class="service-icon bg-green-100 mx-auto">
                                                <i class="fas fa-plug text-green-600 text-xl"></i>
                                            </div>
                                            <p class="font-medium">Prise USB</p>
                                            <p class="text-xs text-gray-500 mt-1">À chaque siège</p>
                                        </div>
                                        
                                        <div class="text-center p-4 border rounded-xl hover:border-blue-300 transition-colors">
                                            <div class="service-icon bg-purple-100 mx-auto">
                                                <i class="fas fa-glass-whiskey text-purple-600 text-xl"></i>
                                            </div>
                                            <p class="font-medium">Boissons offertes</p>
                                            <p class="text-xs text-gray-500 mt-1">Eau, café, thé</p>
                                        </div>
                                        
                                        <div class="text-center p-4 border rounded-xl hover:border-blue-300 transition-colors">
                                            <div class="service-icon bg-yellow-100 mx-auto">
                                                <i class="fas fa-snowflake text-yellow-600 text-xl"></i>
                                            </div>
                                            <p class="font-medium">Climatisation</p>
                                            <p class="text-xs text-gray-500 mt-1">Régulation individuelle</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Politique bagages -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-suitcase text-blue-600 mr-2"></i>
                                        Politique bagages
                                    </h3>
                                    
                                    <div class="bg-blue-50 rounded-xl p-5">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div>
                                                <div class="flex items-center mb-2">
                                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                                                        <i class="fas fa-suitcase text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-bold">Bagage en soute</p>
                                                        <p class="text-sm text-gray-600">1 × 20kg inclus</p>
                                                    </div>
                                                </div>
                                                <p class="text-sm text-gray-600">Dimensions max: 158 cm (L+l+h)</p>
                                            </div>
                                            
                                            <div>
                                                <div class="flex items-center mb-2">
                                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                                                        <i class="fas fa-briefcase text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-bold">Bagage à main</p>
                                                        <p class="text-sm text-gray-600">1 × 7kg inclus</p>
                                                    </div>
                                                </div>
                                                <p class="text-sm text-gray-600">Dimensions max: 55×40×20 cm</p>
                                            </div>
                                            
                                            <div>
                                                <div class="flex items-center mb-2">
                                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                                                        <i class="fas fa-euro-sign text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-bold">Suppléments</p>
                                                        <p class="text-sm text-gray-600">5€ par bagage</p>
                                                    </div>
                                                </div>
                                                <p class="text-sm text-gray-600">Au-delà de l'allocation incluse</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Colonne droite: Résumé et actions -->
                        <div class="lg:col-span-1 fade-in">
                            <div class="sticky top-24">
                                <!-- Carte de réservation -->
                                <div class="bg-white rounded-xl shadow-lg border p-6 mb-6">
                                    <h3 class="text-lg font-bold text-gray-800 mb-4">Résumé du trajet</h3>
                                    
                                    <div class="space-y-4 mb-6">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Trajet</span>
                                            <span class="font-medium">Paris → Lyon</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Date</span>
                                            <span class="font-medium">15 juin 2023</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Heure</span>
                                            <span class="font-medium">08:30 → 13:00</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Durée</span>
                                            <span class="font-medium">4h30</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Type de bus</span>
                                            <span class="font-medium">VIP</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Sièges disponibles</span>
                                            <span class="font-medium text-green-600">12</span>
                                        </div>
                                    </div>
                                    
                                    <div class="border-t pt-4 mb-6">
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-gray-800">Prix total</span>
                                            <span class="text-2xl font-bold text-blue-600">68€</span>
                                        </div>
                                        <p class="text-sm text-gray-500 mt-1">TVA incluse • Pas de frais cachés</p>
                                    </div>
                                    
                                    <button id="continueBookingBtn" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-colors text-lg flex items-center justify-center">
                                        <i class="fas fa-arrow-right mr-3"></i>
                                        Continuer la réservation
                                    </button>
                                    
                                    <p class="text-center text-sm text-gray-500 mt-4">
                                        <i class="fas fa-lock mr-1"></i>
                                        Paiement 100% sécurisé
                                    </p>
                                </div>
                                
                                <!-- Informations importantes -->
                                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                                    <h4 class="font-bold text-yellow-800 mb-3 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        Informations importantes
                                    </h4>
                                    <ul class="text-sm text-yellow-700 space-y-2">
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle mt-0.5 mr-2"></i>
                                            <span>Présentez-vous 30 minutes avant le départ</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle mt-0.5 mr-2"></i>
                                            <span>Pièce d'identité obligatoire</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle mt-0.5 mr-2"></i>
                                            <span>Annulation gratuite jusqu'à 24h avant</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Éléments DOM
        const continueBookingBtn = document.getElementById('continueBookingBtn');

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Continuer vers la réservation
            continueBookingBtn.addEventListener('click', function() {
                // Simulation de redirection vers la page passagers
                window.location.href = 'page-passagers.html';
            });
        }
    </script>
</body>
</html>
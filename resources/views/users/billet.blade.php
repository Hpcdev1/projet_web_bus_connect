@extends('users.app')

@section('content')
            
            <!-- Page Content -->
            <main class="main-content ">
                <!-- Top Bar -->
                <header class="sticky top-0 z-30 bg-white border-b border-gray-200 px-6 py-4">
                    <div class="flex justify-between items-center">
                        <!-- Left: Menu toggle & Search -->
                        <div class="flex items-center space-x-4">
                            <button id="menu-toggle" class="lg:hidden text-gray-700">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            
                            <!-- Search -->
                            <div class="relative">
                                <div class="flex items-center bg-gray-100 rounded-xl px-4 py-2 w-64 md:w-80">
                                    <i class="fas fa-search text-gray-400 mr-3"></i>
                                    <input type="text" placeholder="Rechercher une destination..." 
                                        class="bg-transparent outline-none w-full" id="search-destination">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right: Notifications & Profile -->
                        <div class="flex items-center space-x-6">
                            <!-- Notification Bell -->
                            <div class="relative">
                                <button id="notification-btn" class="text-gray-700 hover:text-blue-600 transition">
                                    <i class="fas fa-bell text-xl"></i>
                                </button>
                                <div class="notification-badge">2</div>
                            </div>
                            
                            <!-- Profile -->
                            <div class="relative">
                                <button id="profile-btn" class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-green-500 flex items-center justify-center">
                                        <span class="text-white font-bold">MK</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Header -->
                <div class="mb-8 fade-in">
                    <p class="text-gray-600 mb-2">Présentez ce billet lors de l'embarquement.</p>
                    <p class="text-sm text-gray-500">Votre billet actif est valable pour le voyage du jour.</p>
                    
                    <!-- Indicateur de statut -->
                    <div class="mt-6 mb-2 flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2 pulse-animation"></div>
                        <p class="text-green-600 font-medium">Billet actif • Voyage aujourd'hui</p>
                    </div>
                </div>
                
                <!-- Carte Billet -->
                <div class="max-w-2xl mx-auto fade-in">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                        <!-- En-tête du billet -->
                        <div class="ticket-gradient p-6 text-white">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h2 class="text-2xl font-bold">Transport<span class="font-light">Pro</span></h2>
                                    <p class="text-blue-100 mt-1">Votre billet électronique</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-blue-100">Référence</p>
                                    <p class="font-bold text-xl">TRP-789456</p>
                                </div>
                            </div>
                            
                            <div class="mt-6 flex items-center">
                                <div class="flex-1">
                                    <p class="text-blue-100 text-sm">Passager</p>
                                    <p class="font-bold text-xl">Alexandre MARTIN</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-blue-100 text-sm">Date d'émission</p>
                                    <p class="font-bold">14 juin 2023</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Corps du billet -->
                        <div class="p-6">
                            <!-- QR Code -->
                            <div class="flex flex-col md:flex-row items-center gap-8 mb-8">
                                <div class="flex-1">
                                    <div class="text-center mb-2">
                                        <p class="text-gray-500 text-sm">QR Code à présenter à l'embarquement</p>
                                    </div>
                                    <div class="bg-white border-2 border-gray-200 rounded-xl p-4 inline-block mx-auto">
                                        <!-- QR Code simulé -->
                                        <div class="grid grid-cols-8 gap-1 w-48 h-48">
                                            <!-- Ceci est une simulation simple d'un QR code -->
                                            <!-- En réalité, vous utiliseriez une bibliothèque comme qrcode.js -->
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-white"></div>
                                            <div class="bg-black"></div>
                                            <div class="bg-black"></div>
                                        </div>
                                        <p class="text-center mt-2 text-xs text-gray-500">TRP-789456</p>
                                    </div>
                                </div>
                                
                                <!-- Séparateur pour mobile -->
                                <div class="w-full h-px bg-gray-200 md:hidden"></div>
                                
                                <!-- Détails du trajet -->
                                <div class="flex-1">
                                    <div class="mb-6">
                                        <p class="text-gray-500 text-sm mb-1">Trajet</p>
                                        <div class="flex items-center">
                                            <div class="text-center">
                                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-bus text-blue-600"></i>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">Départ</p>
                                            </div>
                                            <div class="flex-1 mx-4">
                                                <div class="h-px bg-gray-300"></div>
                                                <div class="flex justify-between mt-1">
                                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                </div>
                                            </div>
                                            <div class="text-center">
                                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-map-marker-alt text-green-600"></i>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">Arrivée</p>
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>
                                                <p class="font-bold text-lg">Paris</p>
                                                <p class="text-gray-600">Gare routière Bercy</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-lg">Lyon</p>
                                                <p class="text-gray-600">Gare de Perrache</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div>
                                            <p class="text-gray-500 text-sm mb-1">Date et heure</p>
                                            <p class="font-bold">15 juin 2023 • 08:30</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500 text-sm mb-1">Durée</p>
                                            <p class="font-bold">4h 30min</p>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-gray-500 text-sm mb-1">Siège</p>
                                            <div class="flex items-center">
                                                <i class="fas fa-chair text-blue-600 mr-2"></i>
                                                <p class="font-bold text-lg">14A</p>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-gray-500 text-sm mb-1">Type de bus</p>
                                            <div class="flex items-center">
                                                <i class="fas fa-crown text-yellow-500 mr-2"></i>
                                                <p class="font-bold">VIP</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Perforation du billet (effet visuel) -->
                            <div class="relative my-6">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-dashed border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center">
                                    <span class="px-4 bg-white text-gray-500 text-sm">COUPON À CONSERVER</span>
                                </div>
                            </div>
                            
                            <!-- Instructions -->
                            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                                <p class="font-medium text-gray-800 mb-2"><i class="fas fa-info-circle text-blue-600 mr-2"></i>Instructions pour l'embarquement</p>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Présentez ce billet ou le QR Code au conducteur</li>
                                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Soyez présent au point d'embarquement 15 minutes avant le départ</li>
                                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Ayez une pièce d'identité à portée de main</li>
                                </ul>
                            </div>
                            
                            <!-- Actions -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <button id="downloadTicket" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-colors flex items-center justify-center">
                                    <i class="fas fa-download mr-3"></i>
                                    Télécharger le billet
                                </button>
                                
                                <button id="viewDetails" class="w-full py-4 border-2 border-blue-600 text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition-colors flex items-center justify-center">
                                    <i class="fas fa-eye mr-3"></i>
                                    Voir les détails du billet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Billet expiré/inactif (exemple) -->
                    <div class="mt-8 bg-white rounded-xl shadow-sm border p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">Vous n'avez pas de billet actif ?</p>
                                <p class="text-sm text-gray-500 mt-1">Réservez votre prochain voyage pour afficher votre billet ici</p>
                            </div>
                            <button class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Réserver un trajet
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Détails du Billet -->
                <div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto fade-in">
                        <div class="p-6 border-b sticky top-0 bg-white">
                            <div class="flex justify-between items-center">
                                <h3 class="text-xl font-bold text-gray-800">Détails complets du billet</h3>
                                <button id="closeModal" class="p-2 rounded-lg hover:bg-gray-100">
                                    <i class="fas fa-times text-gray-700"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-6 space-y-6">
                            <!-- Informations principales -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-gray-500 text-sm mb-1">Référence du billet</p>
                                    <p class="font-bold text-lg">TRP-789456</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm mb-1">Date de réservation</p>
                                    <p class="font-bold">10 juin 2023 à 14:32</p>
                                </div>
                            </div>
                            
                            <!-- Détails du trajet -->
                            <div class="border-t pt-6">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-route text-blue-600 mr-2"></i>
                                    Détails du trajet
                                </h4>
                                <div class="space-y-4">
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="text-gray-500 text-sm">Gare de départ</p>
                                            <p class="font-medium">Gare routière Bercy - Paris</p>
                                            <p class="text-sm text-gray-500">20 Boulevard de Bercy, 75012 Paris</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-gray-500 text-sm">Heure d'embarquement</p>
                                            <p class="font-medium">08:15 (15 min avant départ)</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="text-gray-500 text-sm">Gare d'arrivée</p>
                                            <p class="font-medium">Gare de Perrache - Lyon</p>
                                            <p class="text-sm text-gray-500">14 Cours de Verdun, 69002 Lyon</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-gray-500 text-sm">Heure d'arrivée estimée</p>
                                            <p class="font-medium">13:00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Détails du passager -->
                            <div class="border-t pt-6">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-user text-blue-600 mr-2"></i>
                                    Informations passager
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-gray-500 text-sm">Nom complet</p>
                                        <p class="font-medium">Alexandre MARTIN</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Type de billet</p>
                                        <p class="font-medium">Adulte • Plein tarif</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Détails du bus -->
                            <div class="border-t pt-6">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-bus text-blue-600 mr-2"></i>
                                    Informations sur le bus
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-gray-500 text-sm">Compagnie</p>
                                        <p class="font-medium">TransportPro Premium</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Type de bus</p>
                                        <p class="font-medium">VIP (Sièges inclinables, Wi-Fi, Prise USB)</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Numéro de bus</p>
                                        <p class="font-medium">TP-789</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Siège attribué</p>
                                        <p class="font-medium">14A (Fenêtre, étage supérieur)</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Conditions -->
                            <div class="border-t pt-6">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-file-contract text-blue-600 mr-2"></i>
                                    Conditions du billet
                                </h4>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <ul class="text-sm text-gray-600 space-y-2">
                                        <li class="flex items-start">
                                            <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                            <span>Le billet est valable uniquement pour la date et l'heure indiquées</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                            <span>Modification possible jusqu'à 24h avant le départ (frais applicables)</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check text-green-500 mr-2 mt-0.5"></i>
                                            <span>Annulation avec remboursement à 80% jusqu'à 48h avant le départ</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-6 border-t bg-gray-50 rounded-b-2xl sticky bottom-0">
                            <div class="flex flex-col md:flex-row gap-4">
                                <button class="flex-1 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                                    <i class="fas fa-print mr-2"></i>
                                    Imprimer les détails
                                </button>
                                <button class="flex-1 py-3 border border-blue-600 text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition-colors">
                                    Contacter le support
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Éléments DOM
        const menuToggle = document.getElementById('menuToggle');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const closeMenu = document.getElementById('closeMenu');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');
        const downloadTicket = document.getElementById('downloadTicket');
        const viewDetails = document.getElementById('viewDetails');
        const detailsModal = document.getElementById('detailsModal');
        const closeModal = document.getElementById('closeModal');

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
            
            // Simuler l'état actif du billet (pour la démo)
            const today = new Date();
            const travelDate = new Date('2023-06-15');
            
            if (today.toDateString() === travelDate.toDateString()) {
                // Afficher le badge "Voyage aujourd'hui"
                document.querySelector('.pulse-animation').classList.remove('hidden');
            }
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Menu mobile
            menuToggle.addEventListener('click', function() {
                mobileSidebar.classList.remove('hidden');
            });
            
            closeMenu.addEventListener('click', function() {
                mobileSidebar.classList.add('hidden');
            });
            
            sidebarOverlay.addEventListener('click', function() {
                mobileSidebar.classList.add('hidden');
            });
            
            // Menu profil
            profileToggle.addEventListener('click', function() {
                profileMenu.classList.toggle('hidden');
            });
            
            // Fermer le menu profil en cliquant en dehors
            document.addEventListener('click', function(e) {
                if (!profileToggle.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });
            
            // Téléchargement du billet
            downloadTicket.addEventListener('click', function() {
                // Simulation de téléchargement
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Téléchargement en cours...';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-check mr-3"></i>Billet téléchargé !';
                    
                    // Réinitialiser après 2 secondes
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-download mr-3"></i>Télécharger le billet';
                        this.disabled = false;
                    }, 2000);
                    
                    // Notification de succès
                    showNotification('Billet téléchargé avec succès !', 'success');
                }, 1500);
            });
            
            // Voir les détails
            viewDetails.addEventListener('click', function() {
                detailsModal.classList.remove('hidden');
            });
            
            // Fermer le modal
            closeModal.addEventListener('click', function() {
                detailsModal.classList.add('hidden');
            });
            
            // Fermer le modal en cliquant en dehors
            detailsModal.addEventListener('click', function(e) {
                if (e.target === detailsModal) {
                    detailsModal.classList.add('hidden');
                }
            });
        }

        // Fonction pour afficher une notification
        function showNotification(message, type = 'info') {
            // Créer l'élément de notification
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-40 transform translate-x-full transition-transform duration-300 ${type === 'success' ? 'bg-green-500' : 'bg-blue-500'} text-white`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} mr-3"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Afficher la notification
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 10);
            
            // Masquer et supprimer après 3 secondes
            setTimeout(() => {
                notification.classList.remove('translate-x-0');
                notification.classList.add('translate-x-full');
                
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
    </script>
</body>
</html>
@endsection
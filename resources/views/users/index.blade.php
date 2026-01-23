@extends('users.app')

@section('content')
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <!-- Left: Menu toggle & Search -->
                    <div class="flex items-center space-x-4">
                        <button id="menu-toggle" class="lg:hidden text-gray-700">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Search -->
                        <div class="hidden md:flex items-center bg-gray-100 rounded-xl px-4 py-2 w-64">
                            <i class="fas fa-search text-gray-400 mr-3"></i>
                            <input type="text" placeholder="Rechercher..." class="bg-transparent outline-none w-full">
                        </div>
                    </div>
                    
                    <!-- Right: Notifications & Profile -->
                    <div class="flex items-center space-x-6">
                        <!-- Notification Bell -->
                        <div class="relative">
                            <button id="notification-btn" class="text-gray-700 hover:text-blue-600 transition">
                                <i class="fas fa-bell text-xl"></i>
                            </button>
                            <div class="notification-badge">3</div>
                            
                            <!-- Notification Dropdown -->
                            <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-200 z-50">
                                <div class="p-4 border-b border-gray-200">
                                    <h4 class="font-bold text-gray-900">Notifications</h4>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <!-- Notification 1 -->
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">Réservation confirmée</p>
                                            <p class="text-sm text-gray-600">Votre trajet pour Yamoussoukro est confirmé</p>
                                            <p class="text-xs text-gray-500 mt-1">Il y a 2 heures</p>
                                        </div>
                                    </a>
                                    
                                    <!-- Notification 2 -->
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-gift text-blue-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">Promotion spéciale</p>
                                            <p class="text-sm text-gray-600">-20% sur les trajets vers San-Pédro cette semaine</p>
                                            <p class="text-xs text-gray-500 mt-1">Il y a 1 jour</p>
                                        </div>
                                    </a>
                                    
                                    <!-- Notification 3 -->
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50">
                                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">Rappel de voyage</p>
                                            <p class="text-sm text-gray-600">Votre bus pour Bouaké part dans 3 heures</p>
                                            <p class="text-xs text-gray-500 mt-1">Il y a 2 jours</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="p-4 border-t border-gray-200 text-center">
                                    <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Voir toutes les notifications
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative">
                            <button id="profile-btn" class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-green-500 flex items-center justify-center">
                                    <span class="text-white font-bold">MK</span>
                                </div>
                                <div class="hidden md:block">
                                    <p class="font-medium text-gray-900">Moussa Koné</p>
                                    <p class="text-sm text-gray-500">Compte VIP</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-500 hidden md:block"></i>
                            </button>
                            
                            <!-- Profile Dropdown Menu -->
                            <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 z-50">
                                <div class="p-4 border-b border-gray-200">
                                    <p class="font-bold text-gray-900">Moussa Koné</p>
                                    <p class="text-sm text-gray-600">moussa@email.com</p>
                                </div>
                                <div class="p-2">
                                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition">
                                        <i class="fas fa-user text-gray-500 w-5"></i>
                                        <span>Mon profil</span>
                                    </a>
                                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition">
                                        <i class="fas fa-cog text-gray-500 w-5"></i>
                                        <span>Paramètres</span>
                                    </a>
                                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition">
                                        <i class="fas fa-question-circle text-gray-500 w-5"></i>
                                        <span>Aide & Support</span>
                                    </a>
                                </div>
                                <div class="p-2 border-t border-gray-200">
                                    <button id="logout-btn" class="w-full flex items-center justify-center space-x-2 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Déconnexion</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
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

    <!-- Scripts JavaScript -->
    <script>
        // Menu Toggle for Mobile
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');
        });
        
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            this.classList.remove('active');
        });
        
        // Close sidebar when clicking a nav link on mobile
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('active');
                    
                    // Set active state
                    document.querySelectorAll('.nav-item').forEach(i => {
                        i.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // Notification Dropdown
        const notificationBtn = document.getElementById('notification-btn');
        const notificationDropdown = document.getElementById('notification-dropdown');
        
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('hidden');
            notificationDropdown.classList.toggle('slide-in-left');
        });
        
        // Profile Dropdown
        const profileBtn = document.getElementById('profile-btn');
        const profileDropdown = document.getElementById('profile-dropdown');
        
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
            profileDropdown.classList.toggle('slide-in-left');
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            notificationDropdown.classList.add('hidden');
            profileDropdown.classList.add('hidden');
        });
        
        // Prevent dropdowns from closing when clicking inside them
        notificationDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        // Logout Button
        document.getElementById('logout-btn').addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                // Simulation de déconnexion
                this.innerHTML = '<div class="loader" style="border-top-color: #ef4444; margin-right: 10px;"></div> Déconnexion...';
                this.disabled = true;
                
                setTimeout(() => {
                    alert('Déconnexion réussie. Redirection vers la page d\'accueil...');
                    // Dans une application réelle, ce serait une redirection
                    // window.location.href = '/';
                }, 1000);
            }
        });
        
        // Book Trip Button Animation
        document.querySelectorAll('button:contains("Rechercher un trajet")').forEach(button => {
            button.addEventListener('click', function() {
                // Animation de pulse
                this.classList.add('pulse-animation');
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Redirection...';
                
                setTimeout(() => {
                    alert('Redirection vers la page de recherche de trajets...');
                    this.classList.remove('pulse-animation');
                    this.innerHTML = '<i class="fas fa-search mr-2"></i>Rechercher un trajet';
                }, 1000);
            });
        });
        
        // View Ticket Button
        document.querySelector('button:contains("Voir le billet")').addEventListener('click', function() {
            // Simulation d'ouverture du billet
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Chargement...';
            
            setTimeout(() => {
                alert('Ouverture du billet QR Code en cours...');
                this.innerHTML = 'Voir le billet';
            }, 800);
        });
        
        // Track Trip Button
        document.querySelector('button:contains("Suivre")').addEventListener('click', function() {
            // Simulation de suivi GPS
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Localisation...';
            
            setTimeout(() => {
                alert('Ouverture du suivi GPS en temps réel...');
                this.innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i>Suivre';
            }, 800);
        });
        
        // Mobile responsiveness
        function handleResize() {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('open');
                sidebarOverlay.classList.remove('active');
            }
        }
        
        window.addEventListener('resize', handleResize);
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('%c🚍 Tableau de bord BusConnect chargé', 'color: #3b82f6; font-size: 16px; font-weight: bold;');
            console.log('%cInterface utilisateur prête - Frontend uniquement', 'color: #10b981;');
            
            // Simuler une notification toast pour les nouvelles fonctionnalités
            setTimeout(() => {
                showToast('Nouveau ! Vous pouvez maintenant suivre votre bus en temps réel.');
            }, 2000);
        });
        
        // Toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-white rounded-xl shadow-2xl p-4 border border-gray-200 z-50 max-w-sm transform translate-x-full opacity-0 transition-all duration-300';
            toast.innerHTML = `
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <i class="fas fa-bell text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Notification</p>
                        <p class="text-sm text-gray-700 mt-1">${message}</p>
                    </div>
                    <button class="text-gray-400 hover:text-gray-600 ml-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }, 10);
            
            // Close button
            toast.querySelector('button').addEventListener('click', function() {
                toast.style.transform = 'translateX(100%)';
                toast.style.opacity = '0';
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            });
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    toast.style.transform = 'translateX(100%)';
                    toast.style.opacity = '0';
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                }
            }, 5000);
        }
        
        // Mark notifications as read
        document.querySelectorAll('.notification-dropdown a').forEach(notification => {
            notification.addEventListener('click', function() {
                // Simuler la marque comme lu
                const badge = document.querySelector('.notification-badge');
                let count = parseInt(badge.textContent);
                if (count > 0) {
                    count--;
                    badge.textContent = count;
                    if (count === 0) {
                        badge.style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>
</html>
@endsection
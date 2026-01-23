@extends('users.app')

@section('content')
        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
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
            
            <!-- Mobile Sidebar -->
            <div id="mobileSidebar" class="hidden md:hidden fixed inset-0 z-20">
                <div class="fixed inset-0 bg-black bg-opacity-50" id="sidebarOverlay"></div>
                <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl">
                    <div class="p-6 border-b">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bus text-white text-lg"></i>
                                </div>
                                <h1 class="text-xl font-bold text-gray-800">Transport<span class="text-blue-600">Pro</span></h1>
                            </div>
                            <button id="closeMenu" class="p-2 rounded-lg hover:bg-gray-100">
                                <i class="fas fa-times text-gray-700"></i>
                            </button>
                        </div>
                    </div>
                    
                    <nav class="flex-1 p-4">
                        <div class="space-y-1">
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-home text-gray-500 w-5"></i>
                                <span class="font-medium">Tableau de bord</span>
                            </a>
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-globe-americas text-gray-500 w-5"></i>
                                <span class="font-medium">Destinations</span>
                            </a>
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg active-tab">
                                <i class="fas fa-history text-blue-500 w-5"></i>
                                <span class="font-medium text-blue-600">Historique des réservations</span>
                            </a>
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-ticket-alt text-gray-500 w-5"></i>
                                <span class="font-medium">Mon billet</span>
                            </a>
                        </div>
                    </nav>
                </div>
            </div>
            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <!-- Page Header -->
                <div class="mb-8 fade-in">
                    <p class="text-gray-600 mb-6">Consultez l'historique de vos voyages et le détail de vos réservations.</p>
                    
                    <!-- Stats Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-5 border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Total des réservations</p>
                                    <p class="text-2xl font-bold mt-1">24</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-5 border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Voyages terminés</p>
                                    <p class="text-2xl font-bold mt-1">18</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-5 border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Dépenses totales</p>
                                    <p class="text-2xl font-bold mt-1">1 245€</p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-euro-sign text-purple-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Toutes vos réservations</h2>
                        <p class="text-sm text-gray-500">Filtrez par statut ou période</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">Tous les statuts</option>
                            <option value="completed">Terminés</option>
                            <option value="cancelled">Annulés</option>
                            <option value="upcoming">À venir</option>
                        </select>
                        
                        <select id="periodFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">Toute période</option>
                            <option value="month">Ce mois</option>
                            <option value="year">Cette année</option>
                            <option value="last-year">L'année dernière</option>
                        </select>
                        
                        <button id="resetFilters" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-redo-alt mr-2"></i>
                            Réinitialiser
                        </button>
                    </div>
                </div>
                
                <!-- Desktop Table View -->
                <div class="hidden md:block bg-white rounded-xl shadow-sm border overflow-hidden fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="py-4 px-6 text-left font-semibold text-gray-700">Date</th>
                                    <th class="py-4 px-6 text-left font-semibold text-gray-700">Trajet</th>
                                    <th class="py-4 px-6 text-left font-semibold text-gray-700">Prix</th>
                                    <th class="py-4 px-6 text-left font-semibold text-gray-700">Statut</th>
                                    <th class="py-4 px-6 text-left font-semibold text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="reservationsTable">
                                <!-- Les réservations seront insérées ici par JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="p-4 border-t bg-gray-50 flex justify-between items-center">
                        <p class="text-sm text-gray-600" id="resultsCount">Affichage de 8 réservations</p>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed" id="prevPage">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="px-3 py-1 border rounded-lg bg-blue-600 text-white">1</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">2</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">3</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100" id="nextPage">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile Card View -->
                <div class="md:hidden space-y-4" id="reservationsCards">
                    <!-- Les cartes de réservation seront insérées ici par JavaScript -->
                </div>
                
                <!-- No Results Message -->
                <div id="noResults" class="hidden text-center py-12">
                    <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-receipt text-gray-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mb-2">Aucune réservation trouvée</h3>
                    <p class="text-gray-500 mb-6">Essayez de modifier vos filtres pour voir plus de résultats.</p>
                    <button id="clearFiltersBtn" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Réinitialiser les filtres
                    </button>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal pour les détails de réservation -->
    <div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md fade-in">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">Détails de la réservation</h3>
                    <button id="closeModal" class="p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-gray-700"></i>
                    </button>
                </div>
                <p class="text-gray-600 text-sm mt-1">Référence: <span id="modalRef" class="font-medium">TR-789456</span></p>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="flex justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Trajet</p>
                        <p id="modalRoute" class="font-medium">Paris → Lyon</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Date</p>
                        <p id="modalDate" class="font-medium">15 juin 2023</p>
                    </div>
                </div>
                
                <div class="flex justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Heure de départ</p>
                        <p id="modalTime" class="font-medium">08:30</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Durée</p>
                        <p id="modalDuration" class="font-medium">4h 30min</p>
                    </div>
                </div>
                
                <div class="pt-4 border-t">
                    <p class="text-sm text-gray-500">Passagers</p>
                    <p id="modalPassengers" class="font-medium">1 adulte</p>
                </div>
                
                <div class="flex justify-between pt-4 border-t">
                    <div>
                        <p class="text-sm text-gray-500">Prix total</p>
                        <p id="modalPrice" class="text-2xl font-bold text-blue-600">68€</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Statut</p>
                        <span id="modalStatus" class="inline-block px-3 py-1 rounded-full text-sm font-medium badge-completed">Terminé</span>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 rounded-b-2xl">
                <button class="w-full py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    Imprimer le reçu
                </button>
                <button class="w-full py-3 border border-blue-600 text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition-colors mt-3">
                    <i class="fas fa-redo-alt mr-2"></i>
                    Refaire ce trajet
                </button>
            </div>
        </div>
    </div>

    <script>
        // Données de réservations
        const reservations = [
            { id: 1, date: "15 juin 2023", route: "Paris → Lyon", price: "68€", status: "completed", 
              departureTime: "08:30", duration: "4h 30min", passengers: "1 adulte", reference: "TR-789456" },
            { id: 2, date: "10 mai 2023", route: "Lyon → Marseille", price: "52€", status: "completed", 
              departureTime: "14:15", duration: "3h 45min", passengers: "2 adultes", reference: "TR-123789" },
            { id: 3, date: "28 avril 2023", route: "Paris → Bordeaux", price: "45€", status: "cancelled", 
              departureTime: "10:00", duration: "5h 15min", passengers: "1 adulte", reference: "TR-456123" },
            { id: 4, date: "12 avril 2023", route: "Lille → Paris", price: "32€", status: "completed", 
              departureTime: "16:45", duration: "2h 30min", passengers: "1 adulte", reference: "TR-987321" },
            { id: 5, date: "5 avril 2023", route: "Marseille → Nice", price: "28€", status: "completed", 
              departureTime: "09:20", duration: "2h 10min", passengers: "1 adulte", reference: "TR-654987" },
            { id: 6, date: "22 mars 2023", route: "Paris → Strasbourg", price: "58€", status: "completed", 
              departureTime: "12:10", duration: "4h 50min", passengers: "2 adultes", reference: "TR-321654" },
            { id: 7, date: "8 mars 2023", route: "Bordeaux → Toulouse", price: "35€", status: "completed", 
              departureTime: "17:30", duration: "3h 20min", passengers: "1 adulte", reference: "TR-147258" },
            { id: 8, date: "25 février 2023", route: "Paris → Nantes", price: "48€", status: "cancelled", 
              departureTime: "11:45", duration: "4h 05min", passengers: "1 adulte", reference: "TR-369258" },
            { id: 9, date: "18 juillet 2023", route: "Lyon → Paris", price: "72€", status: "upcoming", 
              departureTime: "15:20", duration: "4h 40min", passengers: "1 adulte", reference: "TR-852741" },
            { id: 10, date: "5 juillet 2023", route: "Nice → Marseille", price: "31€", status: "upcoming", 
              departureTime: "08:00", duration: "2h 30min", passengers: "2 adultes", reference: "TR-963852" }
        ];

        // Éléments DOM
        const reservationsTable = document.getElementById('reservationsTable');
        const reservationsCards = document.getElementById('reservationsCards');
        const statusFilter = document.getElementById('statusFilter');
        const periodFilter = document.getElementById('periodFilter');
        const resetFilters = document.getElementById('resetFilters');
        const clearFiltersBtn = document.getElementById('clearFiltersBtn');
        const noResults = document.getElementById('noResults');
        const resultsCount = document.getElementById('resultsCount');
        const detailsModal = document.getElementById('detailsModal');
        const closeModal = document.getElementById('closeModal');
        const menuToggle = document.getElementById('menuToggle');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const closeMenu = document.getElementById('closeMenu');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');

        // Variables d'état
        let filteredReservations = [...reservations];
        let currentStatusFilter = 'all';
        let currentPeriodFilter = 'all';

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            renderReservations();
            setupEventListeners();
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Filtres
            statusFilter.addEventListener('change', function() {
                currentStatusFilter = this.value;
                applyFilters();
            });
            
            periodFilter.addEventListener('change', function() {
                currentPeriodFilter = this.value;
                applyFilters();
            });
            
            resetFilters.addEventListener('click', resetAllFilters);
            clearFiltersBtn.addEventListener('click', resetAllFilters);
            
            // Modal
            closeModal.addEventListener('click', function() {
                detailsModal.classList.add('hidden');
            });
            
            // Fermer le modal en cliquant en dehors
            detailsModal.addEventListener('click', function(e) {
                if (e.target === detailsModal) {
                    detailsModal.classList.add('hidden');
                }
            });
            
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
        }

        // Rendu des réservations
        function renderReservations() {
            // Vider les conteneurs
            reservationsTable.innerHTML = '';
            reservationsCards.innerHTML = '';
            
            // Mettre à jour le compteur
            resultsCount.textContent = `Affichage de ${filteredReservations.length} réservation${filteredReservations.length > 1 ? 's' : ''}`;
            
            // Afficher/masquer le message "aucun résultat"
            if (filteredReservations.length === 0) {
                noResults.classList.remove('hidden');
                document.querySelector('.hidden.md\\:block').style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                document.querySelector('.hidden.md\\:block').style.display = 'block';
            }
            
            // Rendre chaque réservation
            filteredReservations.forEach(reservation => {
                // Rendu pour desktop (tableau)
                const statusClass = reservation.status === 'completed' ? 'badge-completed' : 
                                  reservation.status === 'cancelled' ? 'badge-cancelled' : 'badge-upcoming';
                const statusText = reservation.status === 'completed' ? 'Terminé' : 
                                 reservation.status === 'cancelled' ? 'Annulé' : 'À venir';
                
                const tableRow = document.createElement('tr');
                tableRow.className = 'border-b hover:bg-gray-50';
                tableRow.innerHTML = `
                    <td class="py-4 px-6">
                        <p class="font-medium">${reservation.date}</p>
                    </td>
                    <td class="py-4 px-6">
                        <p class="font-medium">${reservation.route}</p>
                    </td>
                    <td class="py-4 px-6">
                        <p class="font-bold text-blue-600">${reservation.price}</p>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium ${statusClass}">${statusText}</span>
                    </td>
                    <td class="py-4 px-6">
                        <button class="view-details-btn px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm" data-id="${reservation.id}">
                            Voir détails
                        </button>
                    </td>
                `;
                reservationsTable.appendChild(tableRow);
                
                // Rendu pour mobile (cartes)
                const card = document.createElement('div');
                card.className = 'bg-white rounded-xl shadow-sm border card-hover p-5';
                card.innerHTML = `
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="font-medium text-gray-800">${reservation.date}</p>
                            <p class="text-lg font-bold mt-1">${reservation.route}</p>
                        </div>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium ${statusClass}">${statusText}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Prix</p>
                            <p class="text-xl font-bold text-blue-600">${reservation.price}</p>
                        </div>
                        <button class="view-details-btn px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" data-id="${reservation.id}">
                            Voir détails
                        </button>
                    </div>
                `;
                reservationsCards.appendChild(card);
            });
            
            // Ajouter des écouteurs d'événements aux boutons "Voir détails"
            document.querySelectorAll('.view-details-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    showReservationDetails(id);
                });
            });
        }

        // Appliquer les filtres
        function applyFilters() {
            filteredReservations = reservations.filter(reservation => {
                // Filtre par statut
                if (currentStatusFilter !== 'all' && reservation.status !== currentStatusFilter) {
                    return false;
                }
                
                // Filtre par période (simplifié pour la démo)
                if (currentPeriodFilter !== 'all') {
                    // Pour la démo, on filtre simplement par mois (juin = 6)
                    if (currentPeriodFilter === 'month') {
                        // Supposons que nous sommes en juin pour la démo
                        return reservation.date.includes('juin') || reservation.date.includes('juillet');
                    }
                    // Autres filtres de période non implémentés pour la démo
                }
                
                return true;
            });
            
            renderReservations();
        }

        // Réinitialiser tous les filtres
        function resetAllFilters() {
            statusFilter.value = 'all';
            periodFilter.value = 'all';
            currentStatusFilter = 'all';
            currentPeriodFilter = 'all';
            filteredReservations = [...reservations];
            renderReservations();
        }

        // Afficher les détails d'une réservation dans le modal
        function showReservationDetails(id) {
            const reservation = reservations.find(r => r.id === id);
            if (!reservation) return;
            
            // Mettre à jour le modal avec les données de la réservation
            document.getElementById('modalRef').textContent = reservation.reference;
            document.getElementById('modalRoute').textContent = reservation.route;
            document.getElementById('modalDate').textContent = reservation.date;
            document.getElementById('modalPrice').textContent = reservation.price;
            document.getElementById('modalTime').textContent = reservation.departureTime;
            document.getElementById('modalDuration').textContent = reservation.duration;
            document.getElementById('modalPassengers').textContent = reservation.passengers;
            
            // Mettre à jour le statut
            const statusText = reservation.status === 'completed' ? 'Terminé' : 
                             reservation.status === 'cancelled' ? 'Annulé' : 'À venir';
            const statusClass = reservation.status === 'completed' ? 'badge-completed' : 
                              reservation.status === 'cancelled' ? 'badge-cancelled' : 'badge-upcoming';
            
            const modalStatus = document.getElementById('modalStatus');
            modalStatus.textContent = statusText;
            modalStatus.className = `inline-block px-3 py-1 rounded-full text-sm font-medium ${statusClass}`;
            
            // Afficher le modal
            detailsModal.classList.remove('hidden');
        }
    </script>
</body>
</html>
@endsection
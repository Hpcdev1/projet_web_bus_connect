<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | TransportPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #0f766e;
            --accent-color: #7c3aed;
            --danger-color: #dc2626;
            --warning-color: #d97706;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .active-menu {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left: 4px solid #1d4ed8;
        }
        
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Badges */
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        /* Statut réservation */
        .status-confirmed { background-color: #d1fae5; color: #065f46; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-cancelled { background-color: #fee2e2; color: #991b1b; }
        .status-completed { background-color: #dbeafe; color: #1e40af; }
        
        /* Chart simulation */
        .chart-bar {
            transition: height 0.5s ease;
        }
        
        /* Scrollbar personnalisée */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* Toggle switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 26px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: #10b981;
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }

        /*Bus*/
        .active-menu {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left: 4px solid #1d4ed8;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .bus-card {
            transition: all 0.2s ease;
        }
        
        .bus-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .badge-active {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-maintenance {
            background-color: #fed7aa;
            color: #92400e;
        }
        
        .badge-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .tab-button {
            padding: 12px 24px;
            border-bottom: 3px solid transparent;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .tab-button:hover {
            color: #3b82f6;
            border-bottom-color: #93c5fd;
        }
        
        .tab-button.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
        }
        
        .form-section {
            border-left: 4px solid #3b82f6;
        }
        
        .feature-tag {
            background-color: #f3f4f6;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            color: #374151;
            display: inline-flex;
            align-items: center;
        }

        /* chauffeur*/
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .active-menu {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left: 4px solid #1d4ed8;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .driver-card {
            transition: all 0.2s ease;
        }
        
        .driver-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .badge-active {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-on-leave {
            background-color: #fed7aa;
            color: #92400e;
        }
        
        .badge-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge-training {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .tab-button {
            padding: 12px 24px;
            border-bottom: 3px solid transparent;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .tab-button:hover {
            color: #3b82f6;
            border-bottom-color: #93c5fd;
        }
        
        .tab-button.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
        }
        
        .form-section {
            border-left: 4px solid #3b82f6;
        }
        
        .driver-avatar {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        }
        
        .rating-stars {
            color: #fbbf24;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 28px;
        }
        
        .timeline-item:before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #3b82f6;
        }
        
        .timeline-item:after {
            content: '';
            position: absolute;
            left: 5px;
            top: 24px;
            width: 2px;
            height: calc(100% - 24px);
            background-color: #e5e7eb;
        }
        
        .timeline-item:last-child:after {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sidebar Admin -->
        <div class="hidden md:flex flex-col w-64 bg-gray-900 text-white shadow-xl">
            <div class="p-6 border-b border-gray-800">
                <!-- Logo -->
                <div class="  ">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center">
                            <i class="fas fa-bus text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Bus<span class="text-green-500">Connect</span></h2>
                            <p class="text-xs text-gray-500">Tableau de bord</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 p-4">
                <div class="mb-8">
                    <p class="text-xs uppercase text-gray-500 font-semibold mb-3">Tableau de bord</p>
                    <div class="space-y-1">
                        <a href="{{ route('admins.destinations.index') }}" class="flex items-center space-x-3 p-3 rounded-lg active-menu">
                            <i class="fas fa-tachometer-alt text-blue-400 w-5"></i>
                            <span class="font-medium">Vue d'ensemble</span>
                        </a>
                    </div>
                </div>
                
                <div class="mb-8">
                    <p class="text-xs uppercase text-gray-500 font-semibold mb-3">Gestion</p>
                    <div class="space-y-1">
                        <a href="{{ route('admins.destinations.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                            <i class="fas fa-route text-gray-400 w-5"></i>
                            <span>Destinations</span>
                        </a>
                        
                        <a href="{{ route('admins.bus.index') }}" class="flex items-center space-x-3 p-3 rounded-lg active-menu">
                            <i class="fas fa-bus text-blue-400 w-5"></i>
                            <span>Gestion des bus</span>
                        </a>

                        <a href="{{ route('admins.chauffeurs.index') }}" class="flex items-center space-x-3 p-3 rounded-lg active-menu">
                            <i class="fas fa-user-tie text-blue-400 w-5"></i>
                            <span>Gestion des chauffeurs</span>
                        </a>

                        <a href="{{ route('admins.reservations') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                            <i class="fas fa-ticket-alt text-gray-400 w-5"></i>
                            <span>Réservations</span>
                        </a>
                        
                        <a href="{{ route('admins.users') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                            <i class="fas fa-users text-gray-400 w-5"></i>
                            <span>Utilisateurs</span>
                        </a>
                    </div>
                </div>
                
                <div class="mb-8">
                    <p class="text-xs uppercase text-gray-500 font-semibold mb-3">Rapports</p>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                            <i class="fas fa-chart-bar text-gray-400 w-5"></i>
                            <span>Analytiques</span>
                        </a>
                        
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                            <i class="fas fa-file-invoice-dollar text-gray-400 w-5"></i>
                            <span>Revenus</span>
                        </a>
                    </div>

                    <div class="mt-10 p-4 bg-gray-800 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                            <p class="text-sm text-gray-300">Système en ligne</p>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">24 bus actifs • 8 en maintenance</p>
                    </div>
                </div>
                <!--- Déconnexion --->
                <div class="mb-8">
                    <div class="space-y-1">
                        <form action="{{ route('admins.logout') }}" method="post">
                            @csrf
                            <button class="flex items-center space-x-3 p-3 w-full rounded-lg bg-red-500 hover:bg-red-800">
                                <i class="fas fa-sign-out-alt text-white w-5"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
            <div class="p-4 border-t border-gray-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">AD</span>
                    </div>
                    <div>
                        <p class="font-medium">Admin Principal</p>
                        <p class="text-xs text-gray-400">admin@transportpro.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar Admin -->
            <header class="bg-white shadow-sm p-4 sticky top-0 z-10">
                <div class="flex justify-between items-center">
                    <div class="md:hidden">
                        <button id="menuToggle" class="p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bars text-gray-700"></i>
                        </button>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center">
                            <h1 class="text-xl font-bold text-gray-800 md:text-2xl">Dashboard Administrateur</h1>
                            
                        </div>
                        
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="relative p-2 rounded-full hover:bg-gray-100">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                            
                            <!-- Dropdown Notifications -->
                            <div class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border py-2 z-20">
                                <div class="px-4 py-2 border-b">
                                    <p class="font-medium">Notifications (3)</p>
                                </div>
                                <div class="max-h-64 overflow-y-auto">
                                    <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b">
                                        <div class="flex">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user-plus text-blue-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-sm">Nouvel utilisateur inscrit</p>
                                                <p class="text-xs text-gray-500">Marie Dupont s'est inscrite il y a 5 min</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b">
                                        <div class="flex">
                                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-ticket-alt text-green-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-sm">Nouvelle réservation VIP</p>
                                                <p class="text-xs text-gray-500">Paris → Lyon pour 450€</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                        <div class="flex">
                                            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-sm">Problème de paiement</p>
                                                <p class="text-xs text-gray-500">Réservation #TR-789456 en échec</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-4 py-2 border-t">
                                    <a href="#" class="text-blue-600 text-sm font-medium">Voir toutes les notifications</a>
                                </div>
                            </div>
                        </div>
                        
                        
                        <!--- Profile Admin -->
                        <details class="relative">
                            <!-- Bouton -->
                            <summary class="list-none cursor-pointer flex items-center focus:outline-none">
                                <img src="{{ asset('images/avatar/avatar.webp') }}"
                                    class="w-8 h-8 rounded-full"
                                    alt="Admin">
                            </summary>

                            <!-- Dropdown -->
                            <div class="absolute w-72 right-0 mt-2 bg-white rounded-lg shadow-lg border py-2 z-20">
                                <div class="px-4 py-2 border-b">
                                    <p class="font-medium">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                                    <p class="text-sm text-gray-900">{{ auth()->user()->email }}</p>
                                    <p class="text-sm text-gray-500">Niveau d'accès: Complet</p>
                                </div>

                                <a href="#" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-user-cog mr-2 text-gray-500"></i>
                                    Mon profil admin
                                </a>

                                <a href="#" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2 text-gray-500"></i>
                                    Paramètres système
                                </a>

                                <div class="border-t my-2"></div>

                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 text-red-600">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Déconnexion
                                </a>
                            </div>
                        </details>

                    </div>
                </div>
            </header>
            
            <!-- Mobile Sidebar -->
            <div id="mobileSidebar" class="hidden md:hidden fixed inset-0 z-20">
                <div class="fixed inset-0 bg-black bg-opacity-50" id="sidebarOverlay"></div>
                <div class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white shadow-xl">
                    <div class="p-6 border-b border-gray-800">
                        <!-- Logo -->
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                                    <i class="fas fa-bus text-white text-xl"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">Bus<span class="text-green-500">Connect</span></h2>
                                    <p class="text-xs text-gray-500">Tableau de bord</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <nav class="flex-1 p-4 overflow-y-auto">
                        <div class="space-y-1">
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg active-menu">
                                <i class="fas fa-tachometer-alt text-blue-400 w-5"></i>
                                <span class="font-medium">Vue d'ensemble</span>
                            </a>
                            
                            <a href="#destinations" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                                <i class="fas fa-route text-gray-400 w-5"></i>
                                <span>Destinations</span>
                            </a>
                            
                            <a href="#reservations" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                                <i class="fas fa-ticket-alt text-gray-400 w-5"></i>
                                <span>Réservations</span>
                            </a>
                            
                            <a href="#utilisateurs" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 transition-colors">
                                <i class="fas fa-users text-gray-400 w-5"></i>
                                <span>Utilisateurs</span>
                            </a>
                        </div>
                    </nav>
                </div>
            </div>

        <!-- Contenu principal -->
        <main>
            @yield('content')
        </main>
        <br>
        <footer class="bg-dark text-white py-5 mt-auto">
        <div class="container text-center">
            <h4>Footer toujours visible</h4>
            <p>Année : {{ now()->year }}</p>
        </div>
    
        <script>
        // Données simulées
        const destinations = [
            { id: 1, departure: "Paris", arrival: "Lyon", price: "68€", time: "08:30", duration: "4h30", type: "VIP", status: "active" },
            { id: 2, departure: "Lyon", arrival: "Marseille", price: "52€", time: "14:15", duration: "3h45", type: "Premium", status: "active" },
            { id: 3, departure: "Paris", arrival: "Bordeaux", price: "45€", time: "10:00", duration: "5h15", type: "Standard", status: "inactive" },
            { id: 4, departure: "Lille", arrival: "Paris", price: "32€", time: "16:45", duration: "2h30", type: "Standard", status: "active" },
            { id: 5, departure: "Marseille", arrival: "Nice", price: "28€", time: "09:20", duration: "2h10", type: "Premium", status: "active" },
            { id: 6, departure: "Paris", arrival: "Strasbourg", price: "58€", time: "12:10", duration: "4h50", type: "VIP", status: "active" },
            { id: 7, departure: "Bordeaux", arrival: "Toulouse", price: "35€", time: "17:30", duration: "3h20", type: "Standard", status: "active" },
            { id: 8, departure: "Paris", arrival: "Nantes", price: "48€", time: "11:45", duration: "4h05", type: "Premium", status: "inactive" }
        ];

        const users = [
            { id: 1, name: "Alexandre Martin", email: "alex.martin@email.com", joinDate: "15/01/2022", reservations: 24, status: "active" },
            { id: 2, name: "Marie Dubois", email: "marie.dubois@email.com", joinDate: "22/03/2022", reservations: 12, status: "active" },
            { id: 3, name: "Pierre Bernard", email: "pierre.bernard@email.com", joinDate: "05/06/2022", reservations: 8, status: "suspended" },
            { id: 4, name: "Sophie Leroy", email: "sophie.leroy@email.com", joinDate: "18/08/2022", reservations: 31, status: "active" },
            { id: 5, name: "Thomas Petit", email: "thomas.petit@email.com", joinDate: "30/11/2022", reservations: 5, status: "active" },
            { id: 6, name: "Julie Moreau", email: "julie.moreau@email.com", joinDate: "12/02/2023", reservations: 17, status: "active" }
        ];

        const reservations = [
            { id: 1, destination: "Paris → Lyon", user: "Alexandre Martin", date: "15/06/2023", amount: "68€", status: "confirmed" },
            { id: 2, destination: "Lyon → Marseille", user: "Marie Dubois", date: "10/06/2023", amount: "52€", status: "completed" },
            { id: 3, destination: "Paris → Bordeaux", user: "Pierre Bernard", date: "05/06/2023", amount: "45€", status: "cancelled" },
            { id: 4, destination: "Lille → Paris", user: "Sophie Leroy", date: "01/06/2023", amount: "32€", status: "completed" },
            { id: 5, destination: "Marseille → Nice", user: "Thomas Petit", date: "28/05/2023", amount: "28€", status: "confirmed" }
        ];

        // Éléments DOM
        const menuToggle = document.getElementById('menuToggle');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const closeMenu = document.getElementById('closeMenu');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const destinationModal = document.getElementById('destinationModal');
        const confirmationModal = document.getElementById('confirmationModal');
        const successNotification = document.getElementById('successNotification');
        const destinationsTable = document.getElementById('destinationsTable');
        const usersTable = document.getElementById('usersTable');
        const reservationsTable = document.getElementById('reservationsTable');
        const addDestinationBtn = document.getElementById('addDestinationBtn');
        const destinationForm = document.getElementById('destinationForm');
        const imageUrlInput = document.getElementById('imageUrl');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');

        // Variables d'état
        let currentAction = null;
        let currentDestinationId = null;
        let currentUserId = null;

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
            renderDestinations();
            renderUsers();
            renderReservations();
            updateCurrentDate();
            
            // Mettre à jour la date toutes les minutes
            setInterval(updateCurrentDate, 60000);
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
            
            // Ouvrir / fermer le menu
            adminProfileToggle.addEventListener('click', function (event) {
                event.stopPropagation(); // ⛔ empêche la fermeture immédiate
                adminProfileMenu.classList.toggle('hidden');
            });

            // Empêcher le clic dans le menu de le fermer
            adminProfileMenu.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            // Fermer en cliquant à l'extérieur
            document.addEventListener('click', function () {
                adminProfileMenu.classList.add('hidden');
            });

        });
            
            // Ajouter une destination
            addDestinationBtn.addEventListener('click', openDestinationModal);
            
            // Formulaire destination
            destinationForm.addEventListener('submit', saveDestination);
            document.getElementById('cancelDestinationBtn').addEventListener('click', function() {
                destinationModal.classList.add('hidden');
            });
            document.getElementById('closeModal').addEventListener('click', function() {
                destinationModal.classList.add('hidden');
            });
            
            // Aperçu de l'image
            imageUrlInput.addEventListener('input', function() {
                if (this.value) {
                    previewImage.src = this.value;
                    imagePreview.classList.remove('hidden');
                } else {
                    imagePreview.classList.add('hidden');
                }
            });
            
            // Modal confirmation
            document.getElementById('cancelConfirmBtn').addEventListener('click', function() {
                confirmationModal.classList.add('hidden');
            });
            
            document.getElementById('confirmActionBtn').addEventListener('click', executeAction);
            
            // Fermer les modaux en cliquant en dehors
            destinationModal.addEventListener('click', function(e) {
                if (e.target === destinationModal) {
                    destinationModal.classList.add('hidden');
                }
            });
            
            confirmationModal.addEventListener('click', function(e) {
                if (e.target === confirmationModal) {
                    confirmationModal.classList.add('hidden');
                }
            });
        }

        // Mettre à jour la date et l'heure actuelles
        function updateCurrentDate() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('fr-FR', options);
        }

        // Rendre les destinations dans le tableau
        function renderDestinations() {
            destinationsTable.innerHTML = '';
            
            destinations.forEach(destination => {
                const statusClass = destination.status === 'active' ? 'badge-success' : 'badge-danger';
                const statusText = destination.status === 'active' ? 'Actif' : 'Inactif';
                
                const row = document.createElement('tr');
                row.className = 'border-b hover:bg-gray-50';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <p class="font-medium">${destination.departure} → ${destination.arrival}</p>
                        <p class="text-xs text-gray-500">${destination.type} • ${destination.duration}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-bold text-blue-600">${destination.price}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-medium">${destination.time}</p>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            <button class="edit-destination-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="${destination.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="toggle-destination-btn p-2 ${destination.status === 'active' ? 'text-yellow-600 hover:bg-yellow-50' : 'text-green-600 hover:bg-green-50'} rounded" data-id="${destination.id}" data-status="${destination.status}">
                                <i class="fas fa-power-off"></i>
                            </button>
                            <button class="delete-destination-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="${destination.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                destinationsTable.appendChild(row);
            });
            
            // Ajouter les écouteurs d'événements aux boutons
            document.querySelectorAll('.edit-destination-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    editDestination(id);
                });
            });
            
            document.querySelectorAll('.toggle-destination-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    const status = this.getAttribute('data-status');
                    toggleDestinationStatus(id, status);
                });
            });
            
            document.querySelectorAll('.delete-destination-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    deleteDestination(id);
                });
            });
        }

        // Rendre les utilisateurs dans le tableau
        function renderUsers() {
            usersTable.innerHTML = '';
            
            users.forEach(user => {
                const statusClass = user.status === 'active' ? 'badge-success' : 
                                  user.status === 'suspended' ? 'badge-warning' : 'badge-danger';
                const statusText = user.status === 'active' ? 'Actif' : 
                                  user.status === 'suspended' ? 'Suspendu' : 'Inactif';
                
                const row = document.createElement('tr');
                row.className = 'border-b hover:bg-gray-50';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 text-xs font-medium">${user.name.split(' ').map(n => n[0]).join('')}</span>
                            </div>
                            <div>
                                <p class="font-medium">${user.name}</p>
                                <p class="text-xs text-gray-500">${user.email}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <p class="text-sm">${user.joinDate}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-medium">${user.reservations}</p>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            <button class="view-user-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="${user.id}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="toggle-user-btn p-2 ${user.status === 'active' ? 'text-yellow-600 hover:bg-yellow-50' : 'text-green-600 hover:bg-green-50'} rounded" data-id="${user.id}" data-status="${user.status}">
                                <i class="fas fa-user-cog"></i>
                            </button>
                        </div>
                    </td>
                `;
                usersTable.appendChild(row);
            });
            
            // Ajouter les écouteurs d'événements aux boutons
            document.querySelectorAll('.toggle-user-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    const status = this.getAttribute('data-status');
                    toggleUserStatus(id, status);
                });
            });
        }

        // Rendre les réservations dans le tableau
        function renderReservations() {
            reservationsTable.innerHTML = '';
            
            reservations.forEach(reservation => {
                const statusClass = reservation.status === 'confirmed' ? 'status-confirmed' :
                                  reservation.status === 'pending' ? 'status-pending' :
                                  reservation.status === 'cancelled' ? 'status-cancelled' : 'status-completed';
                const statusText = reservation.status === 'confirmed' ? 'Confirmé' :
                                 reservation.status === 'pending' ? 'En attente' :
                                 reservation.status === 'cancelled' ? 'Annulé' : 'Terminé';
                
                const row = document.createElement('tr');
                row.className = 'border-b hover:bg-gray-50';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <p class="font-medium">${reservation.destination}</p>
                        <p class="text-xs text-gray-500">#TR-${String(reservation.id).padStart(6, '0')}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="text-sm">${reservation.user}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="text-sm">${reservation.date}</p>
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-bold">${reservation.amount}</p>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
                    </td>
                `;
                reservationsTable.appendChild(row);
            });
        }

        // Ouvrir le modal pour ajouter/modifier une destination
        function openDestinationModal(destinationId = null) {
            const modalTitle = document.getElementById('modalTitle');
            const form = document.getElementById('destinationForm');
            
            if (destinationId) {
                // Mode édition
                modalTitle.textContent = 'Modifier la destination';
                const destination = destinations.find(d => d.id === destinationId);
                
                if (destination) {
                    document.getElementById('departureCity').value = destination.departure;
                    document.getElementById('arrivalCity').value = destination.arrival;
                    document.getElementById('price').value = parseFloat(destination.price);
                    document.getElementById('departureTime').value = destination.time;
                    document.getElementById('busType').value = destination.type.toLowerCase();
                    document.getElementById('duration').value = parseInt(destination.duration);
                    document.getElementById('isActive').checked = destination.status === 'active';
                    
                    currentDestinationId = destinationId;
                }
            } else {
                // Mode création
                modalTitle.textContent = 'Nouvelle destination';
                form.reset();
                imagePreview.classList.add('hidden');
                currentDestinationId = null;
            }
            
            destinationModal.classList.remove('hidden');
        }

        // Éditer une destination
        function editDestination(id) {
            openDestinationModal(id);
        }

        // Basculer le statut d'une destination
        function toggleDestinationStatus(id, currentStatus) {
            currentAction = {
                type: 'toggleDestination',
                id: id,
                currentStatus: currentStatus
            };
            
            const destination = destinations.find(d => d.id === id);
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            
            showConfirmation(
                `Activer/Désactiver la destination`,
                `Êtes-vous sûr de vouloir ${newStatus === 'active' ? 'activer' : 'désactiver'} la destination ${destination.departure} → ${destination.arrival} ?`,
                newStatus === 'active' ? 'Activer' : 'Désactiver',
                'toggle-switch'
            );
        }

        // Supprimer une destination
        function deleteDestination(id) {
            currentAction = {
                type: 'deleteDestination',
                id: id
            };
            
            const destination = destinations.find(d => d.id === id);
            
            showConfirmation(
                'Supprimer la destination',
                `Êtes-vous sûr de vouloir supprimer définitivement la destination ${destination.departure} → ${destination.arrival} ? Cette action est irréversible.`,
                'Supprimer',
                'trash'
            );
        }

        // Basculer le statut d'un utilisateur
        function toggleUserStatus(id, currentStatus) {
            currentAction = {
                type: 'toggleUser',
                id: id,
                currentStatus: currentStatus
            };
            
            const user = users.find(u => u.id === id);
            const newStatus = currentStatus === 'active' ? 'suspended' : 'active';
            
            showConfirmation(
                `Modifier le statut de l'utilisateur`,
                `Êtes-vous sûr de vouloir ${newStatus === 'active' ? 'réactiver' : 'suspendre'} l'utilisateur ${user.name} ?`,
                newStatus === 'active' ? 'Réactiver' : 'Suspendre',
                'user-cog'
            );
        }

        // Sauvegarder une destination
        function saveDestination(e) {
            e.preventDefault();
            
            // Validation simple
            const departureCity = document.getElementById('departureCity').value;
            const arrivalCity = document.getElementById('arrivalCity').value;
            
            if (departureCity === arrivalCity) {
                alert('Les villes de départ et d\'arrivée doivent être différentes');
                return;
            }
            
            // Simuler l'enregistrement
            const saveBtn = document.getElementById('saveDestinationBtn');
            const originalText = saveBtn.innerHTML;
            
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
            saveBtn.disabled = true;
            
            setTimeout(() => {
                // Réinitialiser le formulaire et fermer le modal
                destinationForm.reset();
                destinationModal.classList.add('hidden');
                
                // Mettre à jour l'interface
                if (currentDestinationId) {
                    // Mode édition
                    showSuccess('Destination modifiée', 'La destination a été modifiée avec succès.');
                } else {
                    // Mode création
                    showSuccess('Destination créée', 'La nouvelle destination a été ajoutée avec succès.');
                }
                
                // Réinitialiser le bouton
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            }, 1500);
        }

        // Afficher le modal de confirmation
        function showConfirmation(title, message, confirmText, icon) {
            document.getElementById('confirmTitle').textContent = title;
            document.getElementById('confirmMessage').textContent = message;
            document.getElementById('confirmActionBtn').textContent = confirmText;
            
            // Changer l'icône selon l'action
            const confirmIcon = document.getElementById('confirmIcon');
            confirmIcon.className = 'w-12 h-12 rounded-full flex items-center justify-center mr-4';
            
            if (icon === 'trash') {
                confirmIcon.classList.add('bg-red-100');
                confirmIcon.innerHTML = '<i class="fas fa-trash-alt text-red-600 text-xl"></i>';
            } else if (icon === 'toggle-switch') {
                confirmIcon.classList.add('bg-yellow-100');
                confirmIcon.innerHTML = '<i class="fas fa-exchange-alt text-yellow-600 text-xl"></i>';
            } else if (icon === 'user-cog') {
                confirmIcon.classList.add('bg-blue-100');
                confirmIcon.innerHTML = '<i class="fas fa-user-cog text-blue-600 text-xl"></i>';
            } else {
                confirmIcon.classList.add('bg-blue-100');
                confirmIcon.innerHTML = '<i class="fas fa-exclamation-triangle text-blue-600 text-xl"></i>';
            }
            
            confirmationModal.classList.remove('hidden');
        }

        // Exécuter l'action confirmée
        function executeAction() {
            if (!currentAction) return;
            
            confirmationModal.classList.add('hidden');
            
            // Simuler l'action
            setTimeout(() => {
                if (currentAction.type === 'toggleDestination') {
                    // Trouver et mettre à jour la destination
                    const destinationIndex = destinations.findIndex(d => d.id === currentAction.id);
                    if (destinationIndex !== -1) {
                        const newStatus = currentAction.currentStatus === 'active' ? 'inactive' : 'active';
                        destinations[destinationIndex].status = newStatus;
                        renderDestinations();
                        
                        showSuccess(
                            'Statut modifié',
                            `La destination a été ${newStatus === 'active' ? 'activée' : 'désactivée'} avec succès.`
                        );
                    }
                } else if (currentAction.type === 'deleteDestination') {
                    // Supprimer la destination
                    const destinationIndex = destinations.findIndex(d => d.id === currentAction.id);
                    if (destinationIndex !== -1) {
                        const deletedDestination = destinations[destinationIndex];
                        destinations.splice(destinationIndex, 1);
                        renderDestinations();
                        
                        showSuccess(
                            'Destination supprimée',
                            `La destination ${deletedDestination.departure} → ${deletedDestination.arrival} a été supprimée.`
                        );
                    }
                } else if (currentAction.type === 'toggleUser') {
                    // Trouver et mettre à jour l'utilisateur
                    const userIndex = users.findIndex(u => u.id === currentAction.id);
                    if (userIndex !== -1) {
                        const newStatus = currentAction.currentStatus === 'active' ? 'suspended' : 'active';
                        users[userIndex].status = newStatus;
                        renderUsers();
                        
                        showSuccess(
                            'Statut utilisateur modifié',
                            `L'utilisateur a été ${newStatus === 'active' ? 'réactivé' : 'suspendu'} avec succès.`
                        );
                    }
                }
                
                currentAction = null;
            }, 500);
        }

        // Afficher une notification de succès
        function showSuccess(title, message) {
            document.getElementById('successTitle').textContent = title;
            document.getElementById('successMessage').textContent = message;
            
            successNotification.classList.remove('hidden');
            successNotification.classList.add('slide-in');
            
            // Masquer après 3 secondes
            setTimeout(() => {
                successNotification.classList.remove('slide-in');
                successNotification.classList.add('hidden');
            }, 3000);
        }
    </script>
</body>
</html>
        
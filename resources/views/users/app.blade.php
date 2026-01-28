<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord | BusConnect - Votre espace voyageur</title>

        <!-- Stylesheets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #10b981;
            --accent: #f59e0b;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
        }

        .active-tab {
            background-color: #f0f9ff;
            color: #0ea5e9;
            border-left: 4px solid #0ea5e9;
        }
        
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .ticket-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }
        
        .ticket-border {
            border: 2px dashed #d1d5db;
        }
        
        .ticket-perforation {
            position: relative;
        }
        
        .ticket-perforation:before,
        .ticket-perforation:after {
            content: "";
            position: absolute;
            width: 24px;
            height: 24px;
            background-color: #f9fafb;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .ticket-perforation:before {
            left: -12px;
            box-shadow: inset 0 0 0 2px #d1d5db;
        }
        
        .ticket-perforation:after {
            right: -12px;
            box-shadow: inset 0 0 0 2px #d1d5db;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in-left {
            animation: slideInLeft 0.3s ease-out;
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-10px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        
        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: white;
            border-right: 1px solid #e5e7eb;
            transition: transform 0.3s ease;
            z-index: 40;
        }
        
        .sidebar-mobile {
            transform: translateX(-100%);
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-mobile.open {
            transform: translateX(0);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            background-color: #f9fafb;
            min-height: 100vh;
        }
        
        /* Card Styles */
        .dashboard-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        /* Active Tab */
        .nav-item.active {
            background-color: #eff6ff;
            color: var(--primary);
            border-right: 4px solid var(--primary);
        }
        
        .nav-item.active i {
            color: var(--primary);
        }
        
        /* Status Badges */
        .status-active {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .status-upcoming {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-completed {
            background-color: #e0e7ff;
            color: #3730a3;
        }
        
        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 30;
            display: none;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        /* Trip Status */
        .trip-status {
            height: 6px;
            border-radius: 3px;
            background-color: #e5e7eb;
            position: relative;
            overflow: hidden;
        }
        
        .trip-status::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 75%;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 3px;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100vh;
                top: 0;
                left: 0;
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
                z-index: 50;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }

            
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebar-overlay"></div>
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar  bg-gray-900 text-white shadow-xl" id="sidebar">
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
        
            
            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('users.index') }}" class="nav-item active flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-gray-50 transition">
                            <i class="fas fa-home text-gray-500 w-5"></i>
                            <span class="font-medium">Tableau de bord</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.destinations') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:text-gray-900 hover:bg-gray-50 transition">
                            <i class="fas fa-map-marked-alt text-gray-500 w-5"></i>
                            <span class="font-medium">Destinations</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.historiques') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:text-gray-900 hover:bg-gray-50 transition">
                            <i class="fas fa-history text-gray-500 w-5"></i>
                            <span class="font-medium">Historique</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.billet') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:text-gray-900 hover:bg-gray-50 transition">
                            <i class="fas fa-ticket-alt text-gray-500 w-5"></i>
                            <span class="font-medium">Mes billets</span>
                            <span class="ml-auto bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:text-gray-900 hover:bg-gray-50 transition">
                            <i class="fas fa-user text-gray-500 w-5"></i>
                            <span class="font-medium">Mon profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl hover:text-gray-900 hover:bg-gray-50 transition">
                            <i class="fas fa-cog text-gray-500 w-5"></i>
                            <span class="font-medium">Paramètres</span>
                        </a>
                    </li>
                </ul>
            </nav>
            

            
            <!-- Promotion Banner -->
            <div class="mt-auto mx-4 mb-6">
                <div class="bg-gradient-to-r from-blue-500 to-green-500 rounded-2xl p-4 text-white">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mr-3">
                            <i class="fas fa-gift text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold">-15% sur votre prochain trajet</p>
                            <p class="text-sm opacity-90">Code: WELCOME15</p>
                        </div>
                    </div>
                </div>
            </div>

            <!--- Déconnexion --->
                <div class="mb-8 mt-auto mx-4">
                    <div class="space-y-1">
                        <form action="{{ route('users.logout') }}" method="post">
                            @csrf
                            <button class="flex items-center space-x-3 p-3 w-full rounded-lg bg-red-500 hover:bg-red-800">
                                <i class="fas fa-sign-out-alt text-white w-5"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                        
                    </div>
                </div>
        </aside>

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

        <!-- Main Content Area -->
            @yield('content')  
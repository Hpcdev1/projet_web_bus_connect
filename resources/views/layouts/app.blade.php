<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusConnect | Réservation de billets de bus en ligne</title>
    <meta name="description" content="BusConnect est la première plateforme de réservation de billets de bus en ligne offrant une expérience utilisateur révolutionnaire. Réservez vos trajets en toute simplicité.">

    <!-- Stylesheets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


    <!-- Tailwind CSS CDN -->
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
        
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        
        .slide-in-left {
            animation: slideInLeft 1s ease-out;
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .slide-in-right {
            animation: slideInRight 1s ease-out;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .fade-in {
            animation: fadeIn 1.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--primary);
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 17px;
            width: 2px;
            height: calc(100% + 13px);
            background-color: #e5e7eb;
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
        
        .seat {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 600;
            font-size: 14px;
        }
        
        .seat:hover {
            transform: scale(1.1);
        }
        
        .seat.available {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .seat.selected {
            background-color: var(--primary);
            color: white;
        }
        
        .seat.booked {
            background-color: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }
        
        .bus-outline {
            border: 3px solid #e5e7eb;
            border-radius: 20px;
            position: relative;
        }
        
        .bus-outline::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            width: 30px;
            height: 60px;
            background-color: #9ca3af;
            border-radius: 10px 0 0 10px;
        }
        
        .stat-card {
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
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
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navigation -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-bus text-white text-xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-blue-600">Bus<span class="text-green-500">Connect</span></h1>
            </div>
            
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="font-medium text-blue-600 hover:text-blue-800 transition">Accueil</a>
                <a href="{{ route('destinations') }}" class="font-medium text-gray-600 hover:text-blue-600 transition">Destinations</a>
                <a href="{{ route('services') }}" class="font-medium text-gray-600 hover:text-blue-600 transition">Services</a>
                <a href="{{ route('a-propos') }}" class="font-medium text-gray-600 hover:text-blue-600 transition">À propos</a>
                <a href="{{ route('contact') }}" class="font-medium text-gray-600 hover:text-blue-600 transition">Contact</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}">
                    <button class="hidden md:inline-block px-5 py-2 rounded-lg font-medium text-blue-600 hover:bg-blue-50 transition">
                        <i class="fas fa-user mr-2"></i>Connexion
                    </button>
                </a>
                <button class="px-5 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                    <i class="fas fa-ticket-alt mr-2"></i>Réserver
                </button>
                <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </nav>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden bg-white border-t shadow-lg hidden">
            <div class="flex flex-col p-4 space-y-4">
                <a href="#" class="font-medium text-blue-600 py-2">Accueil</a>
                <a href="#" class="font-medium text-gray-600 py-2 hover:text-blue-600">Destinations</a>
                <a href="#" class="font-medium text-gray-600 py-2 hover:text-blue-600">Services</a>
                <a href="#" class="font-medium text-gray-600 py-2 hover:text-blue-600">À propos</a>
                <a href="#" class="font-medium text-gray-600 py-2 hover:text-blue-600">Contact</a>
                <button class="px-5 py-2 text-blue-600 border border-blue-600 rounded-lg font-medium mt-4">
                    <i class="fas fa-user mr-2"></i>Connexion
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

        <!-- Footer -->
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
                    <h3 class="text-xl font-bold mb-6">Liens rapides</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Rechercher un trajet</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Destinations populaires</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Promotions</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Conditions générales</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Politique de confidentialité</a></li>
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
                <p>&copy;  {{ date('Y') }} BusConnect. Tous droits réservés. | Conçu avec <i class="fas fa-heart text-red-500 mx-1"></i> pour révolutionner le transport en bus.</p>
            </div>
        </div>
    </footer>
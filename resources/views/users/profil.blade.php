<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Paramètres | TransportPro</title>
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
        
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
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
        
        /* Style pour les switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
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
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: #3b82f6;
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Barre de force du mot de passe */
        .password-strength-bar {
            height: 6px;
            border-radius: 3px;
            margin-top: 8px;
            transition: all 0.3s ease;
        }
        
        .strength-weak { width: 25%; background-color: #ef4444; }
        .strength-fair { width: 50%; background-color: #f59e0b; }
        .strength-good { width: 75%; background-color: #3b82f6; }
        .strength-strong { width: 100%; background-color: #10b981; }
        
        /* Style pour les onglets */
        .tab-button {
            padding: 12px 24px;
            border-bottom: 3px solid transparent;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .tab-button:hover {
            color: #3b82f6;
            border-bottom: 3px solid #93c5fd;
        }
        
        .tab-button.active {
            color: #3b82f6;
            border-bottom: 3px solid #3b82f6;
            font-weight: 600;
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
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-globe-americas text-gray-500 w-5"></i>
                        <span class="font-medium">Destinations</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-history text-gray-500 w-5"></i>
                        <span class="font-medium">Historique des réservations</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-ticket-alt text-gray-500 w-5"></i>
                        <span class="font-medium">Mon billet</span>
                    </a>
                    
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg active-tab">
                        <i class="fas fa-user-cog text-blue-500 w-5"></i>
                        <span class="font-medium text-blue-600">Profil & Paramètres</span>
                    </a>
                </div>
                
                <div class="mt-10 p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800 font-medium">Statut du compte</p>
                    <div class="flex items-center mt-2">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                        <p class="text-sm text-blue-600">Actif • Premium</p>
                    </div>
                </div>
            </nav>
            
            <div class="p-4 border-t">
                <div class="flex items-center space-x-3">
                    <div id="profileAvatar" class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                        AM
                    </div>
                    <div>
                        <p class="font-medium" id="profileName">Alexandre Martin</p>
                        <p class="text-xs text-gray-500">Membre depuis 2022</p>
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
                        <h1 class="text-xl font-bold text-gray-800 md:text-2xl">Profil & Paramètres</h1>
                        <p class="text-gray-600 text-sm mt-1">Gérez vos informations personnelles et vos préférences.</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <button class="relative p-2 rounded-full hover:bg-gray-100">
                            <i class="fas fa-bell text-gray-600"></i>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        
                        <div class="relative">
                            <button id="profileToggle" class="flex items-center space-x-2 p-1 rounded-lg hover:bg-gray-100">
                                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white font-medium">
                                    AM
                                </div>
                                <span class="hidden md:inline font-medium">Alexandre</span>
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </button>
                            
                            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-2 z-20">
                                <div class="px-4 py-2 border-b">
                                    <p class="font-medium">Alexandre Martin</p>
                                    <p class="text-sm text-gray-500">alex.martin@email.com</p>
                                </div>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 text-blue-600">
                                    <i class="fas fa-user-cog mr-2"></i>
                                    Mon profil
                                </a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 text-red-600">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Déconnexion
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglets de navigation -->
                <div class="mt-4 border-b">
                    <div class="flex space-x-1 overflow-x-auto">
                        <button class="tab-button active" data-tab="profile">Profil</button>
                        <button class="tab-button" data-tab="security">Sécurité</button>
                        <button class="tab-button" data-tab="preferences">Préférences</button>
                        <button class="tab-button" data-tab="notifications">Notifications</button>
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
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-history text-gray-500 w-5"></i>
                                <span class="font-medium">Historique des réservations</span>
                            </a>
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-ticket-alt text-gray-500 w-5"></i>
                                <span class="font-medium">Mon billet</span>
                            </a>
                            
                            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg active-tab">
                                <i class="fas fa-user-cog text-blue-500 w-5"></i>
                                <span class="font-medium text-blue-600">Profil & Paramètres</span>
                            </a>
                        </div>
                    </nav>
                </div>
            </div>
            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <!-- Onglet Profil -->
                <div id="profileTab" class="tab-content fade-in">
                    <div class="max-w-4xl mx-auto">
                        <!-- Section Profil Utilisateur -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6 card-hover">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                                        <i class="fas fa-user-circle text-blue-600 mr-3"></i>
                                        Profil Utilisateur
                                    </h2>
                                    <p class="text-gray-600 mt-1">Gérez vos informations personnelles</p>
                                </div>
                                <button id="editProfileBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-edit mr-2"></i>
                                    Modifier
                                </button>
                            </div>
                            
                            <!-- Photo de profil -->
                            <div class="flex flex-col md:flex-row items-start md:items-center gap-6 mb-8">
                                <div class="relative">
                                    <div id="profileImage" class="w-32 h-32 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-4xl font-bold">
                                        AM
                                    </div>
                                    <button id="changePhotoBtn" class="absolute bottom-0 right-0 w-10 h-10 bg-white rounded-full border flex items-center justify-center hover:bg-gray-50">
                                        <i class="fas fa-camera text-gray-700"></i>
                                    </button>
                                </div>
                                
                                <div class="flex-1">
                                    <p class="text-gray-500 mb-2">Photo de profil</p>
                                    <p class="text-sm text-gray-600">Format JPG, PNG ou GIF. Taille max : 5 MB</p>
                                    <input type="file" id="photoUpload" class="hidden" accept="image/*">
                                </div>
                            </div>
                            
                            <!-- Formulaire Profil -->
                            <form id="profileForm" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="fullName">
                                            Nom complet <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="fullName" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="Alexandre Martin" readonly>
                                        <p class="text-xs text-gray-500 mt-1">Votre nom complet tel qu'il apparaîtra sur vos billets</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="email">
                                            Adresse email
                                        </label>
                                        <input type="email" id="email" class="w-full px-4 py-3 border border-gray-300 bg-gray-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="alex.martin@email.com" readonly>
                                        <p class="text-xs text-gray-500 mt-1">Adresse email principale de votre compte</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="phone">
                                            Numéro de téléphone
                                        </label>
                                        <input type="tel" id="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="+33 6 12 34 56 78" readonly>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="country">
                                            Pays
                                        </label>
                                        <select id="country" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled>
                                            <option value="FR" selected>France</option>
                                            <option value="BE">Belgique</option>
                                            <option value="CH">Suisse</option>
                                            <option value="LU">Luxembourg</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="city">
                                            Ville
                                        </label>
                                        <input type="text" id="city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="Paris" readonly>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="birthDate">
                                            Date de naissance
                                        </label>
                                        <input type="date" id="birthDate" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="1990-05-15" readonly>
                                    </div>
                                </div>
                                
                                <!-- Boutons d'action -->
                                <div class="flex justify-end space-x-4 pt-6 border-t" id="profileActions" style="display: none;">
                                    <button type="button" id="cancelProfileBtn" class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                        Annuler
                                    </button>
                                    <button type="submit" id="saveProfileBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                        <i class="fas fa-save mr-2"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Section Informations supplémentaires -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                                Informations supplémentaires
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">
                                        Type de compte
                                    </label>
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                        <span class="font-medium">Premium</span>
                                        <span class="ml-2 text-sm text-gray-500">(Actif)</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">
                                        Membre depuis
                                    </label>
                                    <p class="font-medium">Janvier 2022</p>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">
                                        Dernière connexion
                                    </label>
                                    <p class="font-medium">Aujourd'hui, 10:24</p>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">
                                        Nombre de voyages
                                    </label>
                                    <p class="font-medium">24 voyages effectués</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Sécurité -->
                <div id="securityTab" class="tab-content hidden">
                    <div class="max-w-4xl mx-auto">
                        <!-- Section Mot de passe -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-lock text-blue-600 mr-3"></i>
                                Sécurité du compte
                            </h2>
                            
                            <form id="passwordForm" class="space-y-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Modifier le mot de passe</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-gray-700 text-sm font-medium mb-2" for="currentPassword">
                                                Mot de passe actuel
                                            </label>
                                            <div class="relative">
                                                <input type="password" id="currentPassword" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <button type="button" class="absolute right-3 top-3 text-gray-500 toggle-password" data-target="currentPassword">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-gray-700 text-sm font-medium mb-2" for="newPassword">
                                                Nouveau mot de passe
                                            </label>
                                            <div class="relative">
                                                <input type="password" id="newPassword" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <button type="button" class="absolute right-3 top-3 text-gray-500 toggle-password" data-target="newPassword">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div id="passwordStrength" class="password-strength-bar strength-weak"></div>
                                            <p class="text-xs text-gray-500 mt-2">Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.</p>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-gray-700 text-sm font-medium mb-2" for="confirmPassword">
                                                Confirmer le nouveau mot de passe
                                            </label>
                                            <div class="relative">
                                                <input type="password" id="confirmPassword" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <button type="button" class="absolute right-3 top-3 text-gray-500 toggle-password" data-target="confirmPassword">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <p id="passwordMatch" class="text-xs mt-2"></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pt-4 border-t">
                                    <button type="submit" id="updatePasswordBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                        <i class="fas fa-key mr-2"></i>
                                        Mettre à jour le mot de passe
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Section Authentification à deux facteurs -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Authentification à deux facteurs (2FA)</h3>
                                    <p class="text-gray-600">Ajoutez une couche de sécurité supplémentaire à votre compte</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="twoFactorToggle">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div id="twoFactorSettings" class="mt-6 p-4 bg-blue-50 rounded-lg hidden">
                                <p class="text-blue-800 font-medium mb-3">Configurer l'authentification à deux facteurs</p>
                                <div class="flex items-start">
                                    <div class="bg-white p-3 rounded-lg border mr-4">
                                        <!-- Code QR simulé -->
                                        <div class="grid grid-cols-6 gap-1 w-32 h-32">
                                            <div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div>
                                            <div class="bg-black"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-black"></div>
                                            <div class="bg-black"></div><div class="bg-white"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-white"></div><div class="bg-black"></div>
                                            <div class="bg-black"></div><div class="bg-white"></div><div class="bg-black"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-black"></div>
                                            <div class="bg-black"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-black"></div><div class="bg-black"></div>
                                            <div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div><div class="bg-black"></div>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-700 mb-3">Scannez ce QR code avec votre application d'authentification (Google Authenticator, Authy, etc.)</p>
                                        <p class="text-sm font-medium text-gray-800 mb-2">Code de secours : <span class="font-mono">XK7D 9F2P 8R3M</span></p>
                                        <p class="text-xs text-gray-600">Conservez ce code en lieu sûr. Il vous permettra de récupérer l'accès à votre compte si vous perdez votre téléphone.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Préférences -->
                <div id="preferencesTab" class="tab-content hidden">
                    <div class="max-w-4xl mx-auto">
                        <!-- Section Paramètres généraux -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-cog text-blue-600 mr-3"></i>
                                Paramètres généraux
                            </h2>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Langue de l'application</p>
                                        <p class="text-sm text-gray-600">Choisissez la langue d'affichage de l'interface</p>
                                    </div>
                                    <select id="languageSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="fr" selected>Français</option>
                                        <option value="en">English</option>
                                        <option value="es">Español</option>
                                        <option value="de">Deutsch</option>
                                    </select>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Mode sombre</p>
                                        <p class="text-sm text-gray-600">Activez le thème sombre pour plus de confort visuel</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="darkModeToggle">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Format de date</p>
                                        <p class="text-sm text-gray-600">Choisissez votre format de date préféré</p>
                                    </div>
                                    <select id="dateFormatSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="dd/mm/yyyy">DD/MM/YYYY</option>
                                        <option value="mm/dd/yyyy">MM/DD/YYYY</option>
                                        <option value="yyyy-mm-dd">YYYY-MM-DD</option>
                                    </select>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Fuseau horaire</p>
                                        <p class="text-sm text-gray-600">Ajustez l'affichage des heures selon votre localisation</p>
                                    </div>
                                    <select id="timezoneSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="Europe/Paris" selected>Europe/Paris (UTC+2)</option>
                                        <option value="Europe/London">Europe/London (UTC+1)</option>
                                        <option value="America/New_York">America/New_York (UTC-4)</option>
                                        <option value="Asia/Tokyo">Asia/Tokyo (UTC+9)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Section Préférences de notifications -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-bell text-blue-600 mr-3"></i>
                                Préférences de notifications
                            </h2>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications par email</p>
                                        <p class="text-sm text-gray-600">Recevez des mails pour vos réservations et rappels</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="emailNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications SMS</p>
                                        <p class="text-sm text-gray-600">Recevez des SMS pour vos rappels de voyage</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="smsNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications internes</p>
                                        <p class="text-sm text-gray-600">Recevez des notifications dans l'application</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="pushNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="pt-6 mt-6 border-t">
                                <button id="savePreferencesBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                    <i class="fas fa-save mr-2"></i>
                                    Enregistrer les préférences
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Notifications -->
                <div id="notificationsTab" class="tab-content hidden">
                    <div class="max-w-4xl mx-auto">
                        <!-- Section Types de notifications -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-envelope text-blue-600 mr-3"></i>
                                Paramètres des notifications
                            </h2>
                            
                            <div class="space-y-8">
                                <!-- Rappels de voyage -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                                        Rappels de voyage
                                    </h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Rappel 24h avant le départ</p>
                                                <p class="text-sm text-gray-600">Recevez un rappel la veille de votre voyage</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="reminder24h" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Rappel 2h avant le départ</p>
                                                <p class="text-sm text-gray-600">Recevez un dernier rappel avant votre voyage</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="reminder2h" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Rappel d'embarquement</p>
                                                <p class="text-sm text-gray-600">Recevez une notification lors de l'ouverture de l'embarquement</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="boardingReminder" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Confirmations de réservation -->
                                <div class="pt-6 border-t">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        Confirmations de réservation
                                    </h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Confirmation de réservation</p>
                                                <p class="text-sm text-gray-600">Recevez une confirmation après chaque réservation</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="bookingConfirmation" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Confirmation de paiement</p>
                                                <p class="text-sm text-gray-600">Recevez une confirmation après chaque paiement</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="paymentConfirmation" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Modification de réservation</p>
                                                <p class="text-sm text-gray-600">Recevez une notification en cas de modification</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="bookingModification" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Promotions et offres -->
                                <div class="pt-6 border-t">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                        <i class="fas fa-percentage text-yellow-500 mr-2"></i>
                                        Promotions et offres
                                    </h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Offres promotionnelles</p>
                                                <p class="text-sm text-gray-600">Recevez nos offres spéciales et promotions</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="promotionalOffers" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Newsletter</p>
                                                <p class="text-sm text-gray-600">Recevez notre newsletter mensuelle</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="newsletter" checked>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-800">Recommandations personnalisées</p>
                                                <p class="text-sm text-gray-600">Recevez des recommandations basées sur vos voyages</p>
                                            </div>
                                            <label class="switch">
                                                <input type="checkbox" id="personalizedRecommendations">
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pt-6 mt-6 border-t">
                                    <button id="saveNotificationsBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                        <i class="fas fa-save mr-2"></i>
                                        Enregistrer les paramètres
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            
            <!-- Section Actions du compte (toujours visible) -->
            <div class="p-4 md:p-6 border-t bg-white">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                            Actions du compte
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="font-medium text-gray-800 mb-3">Déconnexion</h3>
                                <p class="text-sm text-gray-600 mb-4">Déconnectez-vous de votre compte sur cet appareil</p>
                                <button id="logoutBtn" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Déconnexion
                                </button>
                            </div>
                            
                            <div>
                                <h3 class="font-medium text-gray-800 mb-3">Supprimer le compte</h3>
                                <p class="text-sm text-gray-600 mb-4">Cette action est irréversible. Toutes vos données seront supprimées.</p>
                                <button id="deleteAccountBtn" class="px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors">
                                    <i class="fas fa-trash-alt mr-2"></i>
                                    Supprimer le compte
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de suppression de compte -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md fade-in">
            <div class="p-6 border-b">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Supprimer votre compte</h3>
                        <p class="text-gray-600 text-sm mt-1">Cette action est irréversible</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <p class="text-gray-700 mb-4">Êtes-vous sûr de vouloir supprimer votre compte ? Toutes vos données seront définitivement effacées :</p>
                
                <ul class="text-sm text-gray-600 space-y-2 mb-6">
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Toutes vos réservations et historique de voyages</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Vos informations personnelles et préférences</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Vos billets actifs et futurs voyages</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Votre abonnement premium (non remboursable)</span>
                    </li>
                </ul>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="confirmDelete">
                        Tapez "SUPPRIMER" pour confirmer
                    </label>
                    <input type="text" id="confirmDelete" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="SUPPRIMER">
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 rounded-b-2xl flex justify-end space-x-4">
                <button id="cancelDeleteBtn" class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    Annuler
                </button>
                <button id="confirmDeleteBtn" class="px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    Supprimer définitivement
                </button>
            </div>
        </div>
    </div>

    <!-- Modal succès -->
    <div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm fade-in">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2" id="successTitle">Modifications enregistrées</h3>
                <p class="text-gray-600 mb-6" id="successMessage">Vos modifications ont été enregistrées avec succès.</p>
                <button id="closeSuccessBtn" class="w-full py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Fermer
                </button>
            </div>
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
        const deleteModal = document.getElementById('deleteModal');
        const successModal = document.getElementById('successModal');
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        // Variables d'état
        let isEditingProfile = false;
        let originalProfileData = {};

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
            initializeProfileData();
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
            
            // Onglets
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });
            
            // Profil
            document.getElementById('editProfileBtn').addEventListener('click', toggleProfileEdit);
            document.getElementById('cancelProfileBtn').addEventListener('click', cancelProfileEdit);
            document.getElementById('profileForm').addEventListener('submit', saveProfile);
            document.getElementById('changePhotoBtn').addEventListener('click', function() {
                document.getElementById('photoUpload').click();
            });
            document.getElementById('photoUpload').addEventListener('change', handlePhotoUpload);
            
            // Sécurité
            document.getElementById('passwordForm').addEventListener('submit', updatePassword);
            document.getElementById('newPassword').addEventListener('input', checkPasswordStrength);
            document.getElementById('confirmPassword').addEventListener('input', checkPasswordMatch);
            document.getElementById('twoFactorToggle').addEventListener('change', toggleTwoFactor);
            
            // Afficher/masquer les mots de passe
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Préférences
            document.getElementById('savePreferencesBtn').addEventListener('click', savePreferences);
            
            // Notifications
            document.getElementById('saveNotificationsBtn').addEventListener('click', saveNotifications);
            
            // Actions du compte
            document.getElementById('logoutBtn').addEventListener('click', logout);
            document.getElementById('deleteAccountBtn').addEventListener('click', openDeleteModal);
            document.getElementById('cancelDeleteBtn').addEventListener('click', closeDeleteModal);
            document.getElementById('confirmDelete').addEventListener('input', function() {
                const confirmBtn = document.getElementById('confirmDeleteBtn');
                confirmBtn.disabled = this.value !== 'SUPPRIMER';
            });
            document.getElementById('confirmDeleteBtn').addEventListener('click', deleteAccount);
            
            // Modaux
            document.getElementById('closeSuccessBtn').addEventListener('click', function() {
                successModal.classList.add('hidden');
            });
            
            // Fermer les modaux en cliquant en dehors
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteModal();
                }
            });
            
            successModal.addEventListener('click', function(e) {
                if (e.target === successModal) {
                    successModal.classList.add('hidden');
                }
            });
        }

        // Initialiser les données du profil
        function initializeProfileData() {
            const form = document.getElementById('profileForm');
            originalProfileData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                city: document.getElementById('city').value,
                birthDate: document.getElementById('birthDate').value,
                country: document.getElementById('country').value
            };
        }

        // Changer d'onglet
        function switchTab(tabId) {
            // Mettre à jour les boutons d'onglet
            tabButtons.forEach(button => {
                if (button.getAttribute('data-tab') === tabId) {
                    button.classList.add('active');
                } else {
                    button.classList.remove('active');
                }
            });
            
            // Afficher le contenu de l'onglet
            tabContents.forEach(content => {
                if (content.id === tabId + 'Tab') {
                    content.classList.remove('hidden');
                    content.classList.add('fade-in');
                } else {
                    content.classList.add('hidden');
                    content.classList.remove('fade-in');
                }
            });
        }

        // Activer/désactiver l'édition du profil
        function toggleProfileEdit() {
            isEditingProfile = !isEditingProfile;
            const editBtn = document.getElementById('editProfileBtn');
            const profileActions = document.getElementById('profileActions');
            const inputs = document.querySelectorAll('#profileForm input, #profileForm select');
            
            if (isEditingProfile) {
                // Activer l'édition
                inputs.forEach(input => {
                    if (input.id !== 'email') { // Ne pas activer l'email
                        input.removeAttribute('readonly');
                        input.removeAttribute('disabled');
                    }
                });
                
                editBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Annuler';
                editBtn.classList.remove('bg-blue-600');
                editBtn.classList.add('bg-gray-600');
                profileActions.style.display = 'flex';
            } else {
                // Désactiver l'édition
                inputs.forEach(input => {
                    if (input.id !== 'email') {
                        input.setAttribute('readonly', true);
                        if (input.tagName === 'SELECT') {
                            input.setAttribute('disabled', true);
                        }
                    }
                });
                
                editBtn.innerHTML = '<i class="fas fa-edit mr-2"></i>Modifier';
                editBtn.classList.remove('bg-gray-600');
                editBtn.classList.add('bg-blue-600');
                profileActions.style.display = 'none';
            }
        }

        // Annuler l'édition du profil
        function cancelProfileEdit() {
            // Restaurer les valeurs originales
            document.getElementById('fullName').value = originalProfileData.fullName;
            document.getElementById('phone').value = originalProfileData.phone;
            document.getElementById('city').value = originalProfileData.city;
            document.getElementById('birthDate').value = originalProfileData.birthDate;
            document.getElementById('country').value = originalProfileData.country;
            
            toggleProfileEdit();
        }

        // Enregistrer le profil
        function saveProfile(e) {
            e.preventDefault();
            
            // Simuler un enregistrement
            const saveBtn = document.getElementById('saveProfileBtn');
            const originalText = saveBtn.innerHTML;
            
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
            saveBtn.disabled = true;
            
            // Mettre à jour les données originales
            originalProfileData.fullName = document.getElementById('fullName').value;
            originalProfileData.phone = document.getElementById('phone').value;
            originalProfileData.city = document.getElementById('city').value;
            originalProfileData.birthDate = document.getElementById('birthDate').value;
            originalProfileData.country = document.getElementById('country').value;
            
            // Mettre à jour l'affichage dans la sidebar
            document.getElementById('profileName').textContent = originalProfileData.fullName;
            document.getElementById('profileAvatar').textContent = getInitials(originalProfileData.fullName);
            
            setTimeout(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
                toggleProfileEdit();
                showSuccess('Profil mis à jour', 'Vos informations personnelles ont été enregistrées avec succès.');
            }, 1500);
        }

        // Gérer le téléchargement de photo
        function handlePhotoUpload(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            if (!file.type.match('image.*')) {
                alert('Veuillez sélectionner une image valide (JPG, PNG ou GIF)');
                return;
            }
            
            if (file.size > 5 * 1024 * 1024) {
                alert('L\'image est trop volumineuse. Taille maximale : 5 MB');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                // Simuler le changement de photo
                const profileImage = document.getElementById('profileImage');
                profileImage.style.backgroundImage = `url(${event.target.result})`;
                profileImage.style.backgroundSize = 'cover';
                profileImage.style.backgroundPosition = 'center';
                profileImage.innerHTML = '';
                
                showSuccess('Photo mise à jour', 'Votre photo de profil a été changée avec succès.');
            };
            
            reader.readAsDataURL(file);
        }

        // Vérifier la force du mot de passe
        function checkPasswordStrength() {
            const password = document.getElementById('newPassword').value;
            const strengthBar = document.getElementById('passwordStrength');
            
            // Calculer la force (simplifié pour la démo)
            let strength = 0;
            let className = 'strength-weak';
            
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            if (strength === 4) {
                className = 'strength-strong';
            } else if (strength === 3) {
                className = 'strength-good';
            } else if (strength === 2) {
                className = 'strength-fair';
            }
            
            strengthBar.className = `password-strength-bar ${className}`;
        }

        // Vérifier la correspondance des mots de passe
        function checkPasswordMatch() {
            const password = document.getElementById('newPassword').value;
            const confirm = document.getElementById('confirmPassword').value;
            const matchElement = document.getElementById('passwordMatch');
            
            if (confirm === '') {
                matchElement.textContent = '';
                matchElement.className = 'text-xs mt-2';
                return;
            }
            
            if (password === confirm) {
                matchElement.textContent = 'Les mots de passe correspondent';
                matchElement.className = 'text-xs mt-2 text-green-600';
            } else {
                matchElement.textContent = 'Les mots de passe ne correspondent pas';
                matchElement.className = 'text-xs mt-2 text-red-600';
            }
        }

        // Mettre à jour le mot de passe
        function updatePassword(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validation simple
            if (!currentPassword || !newPassword || !confirmPassword) {
                showError('Veuillez remplir tous les champs');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                showError('Les mots de passe ne correspondent pas');
                return;
            }
            
            if (newPassword.length < 8) {
                showError('Le mot de passe doit contenir au moins 8 caractères');
                return;
            }
            
            // Simuler la mise à jour
            const updateBtn = document.getElementById('updatePasswordBtn');
            const originalText = updateBtn.innerHTML;
            
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mise à jour...';
            updateBtn.disabled = true;
            
            setTimeout(() => {
                // Réinitialiser le formulaire
                document.getElementById('passwordForm').reset();
                document.getElementById('passwordStrength').className = 'password-strength-bar strength-weak';
                document.getElementById('passwordMatch').textContent = '';
                
                updateBtn.innerHTML = originalText;
                updateBtn.disabled = false;
                showSuccess('Mot de passe mis à jour', 'Votre mot de passe a été changé avec succès.');
            }, 1500);
        }

        // Activer/désactiver l'authentification à deux facteurs
        function toggleTwoFactor() {
            const isChecked = document.getElementById('twoFactorToggle').checked;
            const settings = document.getElementById('twoFactorSettings');
            
            if (isChecked) {
                settings.classList.remove('hidden');
                showSuccess('2FA activé', 'L\'authentification à deux facteurs a été activée.');
            } else {
                settings.classList.add('hidden');
                showSuccess('2FA désactivé', 'L\'authentification à deux facteurs a été désactivée.');
            }
        }

        // Enregistrer les préférences
        function savePreferences() {
            const saveBtn = document.getElementById('savePreferencesBtn');
            const originalText = saveBtn.innerHTML;
            
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
            saveBtn.disabled = true;
            
            setTimeout(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
                showSuccess('Préférences enregistrées', 'Vos paramètres ont été enregistrés avec succès.');
            }, 1000);
        }

        // Enregistrer les paramètres de notifications
        function saveNotifications() {
            const saveBtn = document.getElementById('saveNotificationsBtn');
            const originalText = saveBtn.innerHTML;
            
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
            saveBtn.disabled = true;
            
            setTimeout(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
                showSuccess('Paramètres enregistrés', 'Vos préférences de notifications ont été enregistrées.');
            }, 1000);
        }

        // Déconnexion
        function logout() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                // Simuler la déconnexion
                showSuccess('Déconnexion', 'Vous avez été déconnecté avec succès.');
                // Redirection simulée
                setTimeout(() => {
                    alert('Redirection vers la page de connexion...');
                }, 1500);
            }
        }

        // Ouvrir le modal de suppression
        function openDeleteModal() {
            deleteModal.classList.remove('hidden');
            document.getElementById('confirmDelete').value = '';
            document.getElementById('confirmDeleteBtn').disabled = true;
        }

        // Fermer le modal de suppression
        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
        }

        // Supprimer le compte
        function deleteAccount() {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const originalText = confirmBtn.innerHTML;
            
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Suppression...';
            confirmBtn.disabled = true;
            
            setTimeout(() => {
                closeDeleteModal();
                showSuccess('Compte supprimé', 'Votre compte a été supprimé avec succès. Redirection...');
                
                // Simulation de redirection
                setTimeout(() => {
                    alert('Redirection vers la page d\'accueil...');
                }, 2000);
            }, 2000);
        }

        // Afficher une notification de succès
        function showSuccess(title, message) {
            document.getElementById('successTitle').textContent = title;
            document.getElementById('successMessage').textContent = message;
            successModal.classList.remove('hidden');
        }

        // Afficher une erreur
        function showError(message) {
            alert('Erreur : ' + message);
        }

        // Obtenir les initiales d'un nom
        function getInitials(name) {
            return name.split(' ').map(word => word[0]).join('').toUpperCase().substring(0, 2);
        }
    </script>
</body>
</html>
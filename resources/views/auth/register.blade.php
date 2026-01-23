<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | BusConnect - Rejoignez notre communauté</title>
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
        
        .signup-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5); }
            70% { box-shadow: 0 0 0 15px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Animations pour les inputs */
        .form-input {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }
        
        .form-input.valid {
            border-color: var(--secondary);
        }
        
        .form-input.error {
            border-color: #ef4444;
        }
        
        .password-toggle {
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .password-toggle:hover {
            color: var(--primary);
        }
        
        .submit-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        
        .submit-btn.loading {
            cursor: not-allowed;
        }
        
        .google-btn {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        
        .google-btn:hover {
            border-color: #db4437;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(219, 68, 55, 0.1);
        }
        
        /* Style pour la sélection du code pays */
        .country-code {
            border-right: 2px solid #e5e7eb;
        }
        
        .country-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
        }
        
        /* Animation de chargement */
        .loader {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            display: inline-block;
            margin-right: 10px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .success-message {
            animation: slideInUp 0.5s ease-out;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .security-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            margin-right: 8px;
            margin-bottom: 8px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 4px;
            transition: all 0.3s ease;
        }
        
        .password-strength.weak {
            background-color: #ef4444;
            width: 25%;
        }
        
        .password-strength.medium {
            background-color: #f59e0b;
            width: 50%;
        }
        
        .password-strength.strong {
            background-color: #10b981;
            width: 75%;
        }
        
        .password-strength.very-strong {
            background-color: #10b981;
            width: 100%;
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


    <!-- Page principale -->
    <main class="min-h-screen flex flex-col lg:flex-row">
        <!-- Colonne gauche : Formulaire d'inscription -->
        <div class="lg:w-1/2 p-6 md:p-12 flex items-center justify-center">
            <div class="w-full max-w-md fade-in">
                <div class="mb-8">
                    <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour à l'accueil
                    </a>
                    
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                        Créez votre <span class="text-blue-600">compte</span>
                    </h1>
                    <p class="text-gray-600">
                        Rejoignez notre communauté et profitez d'une expérience de voyage optimisée.
                    </p>
                </div>
                
                <!-- Carte du formulaire -->
                <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 card-hover">
                    <!-- Avantages -->
                    <div class="mb-6 p-4 bg-green-50 rounded-xl">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-gift text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Bienvenue offert !</p>
                                <p class="text-sm text-gray-600">10% de réduction sur votre première réservation</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Formulaire d'inscription -->
                    <form id="signup-form" class="space-y-6">
                        <!-- Champ Nom et Prénom -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="fullname">
                                Nom et prénom <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="fullname" name="fullname" 
                                       class="form-input w-full pl-10 pr-4 py-3 rounded-lg focus:outline-none"
                                       placeholder="Jean Dupont"
                                       required>
                            </div>
                            <div class="text-sm text-red-500 mt-1 hidden" id="fullname-error">
                                Veuillez entrer votre nom complet
                            </div>
                        </div>
                        
                        <!-- Champ Numéro de téléphone -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="phone">
                                Numéro de téléphone <span class="text-red-500">*</span>
                            </label>
                            <div class="flex">
                                <div class="relative flex-shrink-0 w-32 mr-3">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-flag text-gray-400"></i>
                                    </div>
                                    <select id="country-code" name="country-code" 
                                            class="form-input w-full pl-10 pr-8 py-3 rounded-lg focus:outline-none country-select">
                                        <option value="+225">🇨🇮 +225</option>
                                        <option value="+221">🇸🇳 +221</option>
                                        <option value="+223">🇲🇱 +223</option>
                                        <option value="+226">🇧🇫 +226</option>
                                        <option value="+227">🇳🇪 +227</option>
                                        <option value="+228">🇹🇬 +228</option>
                                        <option value="+229">🇧🇯 +229</option>
                                        <option value="+33">🇫🇷 +33</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <input type="tel" id="phone" name="phone" 
                                           class="form-input w-full px-4 py-3 rounded-lg focus:outline-none"
                                           placeholder="07 12 34 56 78"
                                           required>
                                </div>
                            </div>
                            <div class="text-sm text-red-500 mt-1 hidden" id="phone-error">
                                Veuillez entrer un numéro de téléphone valide
                            </div>
                        </div>
                        
                        <!-- Champ Email -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="email">
                                Adresse email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="email" name="email" 
                                       class="form-input w-full pl-10 pr-4 py-3 rounded-lg focus:outline-none"
                                       placeholder="votre@email.com"
                                       required>
                            </div>
                            <div class="text-sm text-red-500 mt-1 hidden" id="email-error">
                                Veuillez entrer une adresse email valide
                            </div>
                        </div>
                        
                        <!-- Champ Mot de passe -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="password">
                                Mot de passe <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="password" name="password" 
                                       class="form-input w-full pl-10 pr-12 py-3 rounded-lg focus:outline-none"
                                       placeholder="Créez un mot de passe sécurisé"
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye password-toggle text-gray-400" id="toggle-password"></i>
                                </div>
                            </div>
                            <!-- Indicateur de force du mot de passe -->
                            <div class="password-strength weak" id="password-strength"></div>
                            <div class="text-sm text-gray-600 mt-1 flex justify-between">
                                <span id="password-hint">Au moins 8 caractères</span>
                                <span id="password-score"></span>
                            </div>
                            <div class="text-sm text-red-500 mt-1 hidden" id="password-error">
                                Le mot de passe doit contenir au moins 8 caractères
                            </div>
                        </div>
                        
                        <!-- Conditions générales -->
                        <div class="flex items-start">
                            <input type="checkbox" id="terms" name="terms" 
                                   class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3 mt-1"
                                   required>
                            <label for="terms" class="text-gray-700 text-sm">
                                J'accepte les 
                                <a href="#" class="text-blue-600 hover:text-blue-800">conditions générales</a>
                                et la 
                                <a href="#" class="text-blue-600 hover:text-blue-800">politique de confidentialité</a>
                                de BusConnect.
                            </label>
                        </div>
                        
                        <!-- Bouton d'inscription -->
                        <button type="submit" id="signup-btn" 
                                class="submit-btn w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-300 flex items-center justify-center">
                            <span id="btn-text">Créer mon compte</span>
                        </button>
                        
                        <!-- Séparateur -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500">Ou inscrivez-vous avec</span>
                            </div>
                        </div>
                        
                        <!-- Bouton Google -->
                        <button type="button" id="google-btn" 
                                class="google-btn w-full py-3 bg-white hover:bg-gray-50 text-gray-700 font-medium rounded-lg flex items-center justify-center">
                            <img src="https://www.google.com/favicon.ico" alt="Google" class="w-5 h-5 mr-3">
                            Continuer avec Google
                        </button>
                        
                        <!-- Message de sécurité -->
                        <div class="pt-6 border-t border-gray-200">
                            <div class="flex flex-wrap items-center justify-center mb-4">
                                <span class="security-badge">
                                    <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                                    Données sécurisées
                                </span>
                                <span class="security-badge">
                                    <i class="fas fa-lock text-blue-500 mr-2"></i>
                                    Cryptage SSL
                                </span>
                                <span class="security-badge">
                                    <i class="fas fa-user-shield text-purple-500 mr-2"></i>
                                    Vie privée protégée
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 text-center">
                                Vos informations sont cryptées et ne seront jamais partagées sans votre consentement.
                            </p>
                        </div>
                    </form>
                    
                    <!-- Message de succès (caché par défaut) -->
                    <div id="success-message" class="hidden success-message mt-6 p-6 bg-green-50 border border-green-200 rounded-2xl">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mr-4">
                                <i class="fas fa-check text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">Compte créé avec succès !</h4>
                                <p class="text-gray-700 mt-1">Vérifiez votre email pour activer votre compte...</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lien de connexion -->
                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                        <p class="text-gray-700">
                            Vous avez déjà un compte ?
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium ml-1">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </div>
                
                <!-- Avantages du compte -->
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-xl shadow-sm">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-bolt text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Réservation rapide</p>
                                <p class="text-xs text-gray-600">Enregistrez vos données</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-percentage text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Réductions</p>
                                <p class="text-xs text-gray-600">Promotions exclusives</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Colonne droite : Image immersive -->
        <div class="lg:w-1/2 hidden lg:block relative">
            <div class="signup-bg h-full w-full"></div>
            
            <!-- Overlay avec contenu -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 to-green-500/30 flex items-center justify-center p-12">
                <div class="max-w-lg text-white slide-in-right">
                    <div class="mb-8">
                        <div class="w-20 h-20 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center mb-6 border border-white/20 float-animation">
                            <i class="fas fa-users text-white text-3xl"></i>
                        </div>
                        
                        <h2 class="text-4xl font-bold mb-4">
                            Rejoignez <span class="text-yellow-300">50 000 voyageurs</span>
                        </h2>
                        <p class="text-lg opacity-90 mb-8">
                            Créez votre compte et découvrez tous les avantages de notre plateforme premium.
                        </p>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-star text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Programme de fidélité</h4>
                                <p class="opacity-90">Cumulez des points à chaque voyage et échangez-les contre des trajets gratuits.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-calendar-check text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Gestion simplifiée</h4>
                                <p class="opacity-90">Retrouvez toutes vos réservations dans un espace unique et gérez facilement vos voyages.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-bell text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Alertes personnalisées</h4>
                                <p class="opacity-90">Soyez informé des promotions, des retards et des nouvelles destinations en temps réel.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-headset text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Support prioritaire</h4>
                                <p class="opacity-90">Bénéficiez d'un support client dédié et d'un temps de réponse accéléré.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-white/20">
                        <p class="text-lg italic opacity-90 mb-4">
                            "Depuis que j'ai créé mon compte, je gagne un temps considérable sur mes réservations. 
                            Les réductions membres sont un vrai plus !"
                        </p>
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold">Amadou S.</p>
                                <p class="text-sm opacity-80">Voyageur depuis 2021</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
        
        // Toggle visibilité du mot de passe
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('password-strength');
        const passwordScore = document.getElementById('password-score');
        const passwordHint = document.getElementById('password-hint');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Changer l'icône
            if (type === 'text') {
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
                this.classList.add('text-blue-600');
            } else {
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
                this.classList.remove('text-blue-600');
                this.classList.add('text-gray-400');
            }
        });
        
        // Analyse de la force du mot de passe en temps réel
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let score = 0;
            let hint = '';
            
            if (password.length >= 8) score += 1;
            if (password.length >= 12) score += 1;
            if (/[A-Z]/.test(password)) score += 1;
            if (/[0-9]/.test(password)) score += 1;
            if (/[^A-Za-z0-9]/.test(password)) score += 1;
            
            // Mettre à jour l'indicateur visuel
            passwordStrength.className = 'password-strength';
            
            if (password.length === 0) {
                passwordStrength.classList.add('weak');
                passwordScore.textContent = '';
                passwordHint.textContent = 'Au moins 8 caractères';
            } else if (score <= 1) {
                passwordStrength.classList.add('weak');
                passwordScore.textContent = 'Faible';
                passwordScore.className = 'text-red-500';
                passwordHint.textContent = 'Ajoutez des majuscules et chiffres';
            } else if (score <= 3) {
                passwordStrength.classList.add('medium');
                passwordScore.textContent = 'Moyen';
                passwordScore.className = 'text-yellow-500';
                passwordHint.textContent = 'Ajoutez des caractères spéciaux';
            } else if (score <= 4) {
                passwordStrength.classList.add('strong');
                passwordScore.textContent = 'Fort';
                passwordScore.className = 'text-green-500';
                passwordHint.textContent = 'Très bon mot de passe';
            } else {
                passwordStrength.classList.add('very-strong');
                passwordScore.textContent = 'Très fort';
                passwordScore.className = 'text-green-600';
                passwordHint.textContent = 'Mot de passe excellent';
            }
            
            // Validation basique
            if (password.length >= 8) {
                this.classList.add('valid');
                this.classList.remove('error');
                document.getElementById('password-error').classList.add('hidden');
            } else if (password.length > 0) {
                this.classList.add('error');
                this.classList.remove('valid');
            } else {
                this.classList.remove('valid', 'error');
            }
        });
        
        // Validation des champs
        const form = document.getElementById('signup-form');
        const fullnameInput = document.getElementById('fullname');
        const phoneInput = document.getElementById('phone');
        const emailInput = document.getElementById('email');
        const termsCheckbox = document.getElementById('terms');
        
        // Validation du nom complet
        fullnameInput.addEventListener('blur', function() {
            validateFullname(this);
        });
        
        // Validation du téléphone
        phoneInput.addEventListener('blur', function() {
            validatePhone(this);
        });
        
        // Validation de l'email
        emailInput.addEventListener('blur', function() {
            validateEmail(this);
        });
        
        // Validation en temps réel pour l'email
        emailInput.addEventListener('input', function() {
            if (this.value && isValidEmail(this.value)) {
                this.classList.add('valid');
                this.classList.remove('error');
                document.getElementById('email-error').classList.add('hidden');
            } else if (this.value) {
                this.classList.add('error');
                this.classList.remove('valid');
            } else {
                this.classList.remove('valid', 'error');
            }
        });
        
        // Fonctions de validation
        function validateFullname(field) {
            const errorElement = document.getElementById('fullname-error');
            
            if (!field.value.trim() || field.value.trim().split(' ').length < 2) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Veuillez entrer votre nom et prénom complets";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            errorElement.classList.add('hidden');
            return true;
        }
        
        function validatePhone(field) {
            const errorElement = document.getElementById('phone-error');
            const phoneRegex = /^[0-9\s\-\.]{8,15}$/;
            
            if (!field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Le numéro de téléphone est requis";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            // Nettoyer le numéro pour la validation
            const cleanedPhone = field.value.replace(/[\s\-\.]/g, '');
            
            if (!phoneRegex.test(field.value) || cleanedPhone.length < 8) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Veuillez entrer un numéro de téléphone valide";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            errorElement.classList.add('hidden');
            return true;
        }
        
        function validateEmail(field) {
            const errorElement = document.getElementById('email-error');
            
            if (!field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "L'adresse email est requise";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            if (!isValidEmail(field.value)) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Veuillez entrer une adresse email valide";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            errorElement.classList.add('hidden');
            return true;
        }
        
        function validatePassword(field) {
            const errorElement = document.getElementById('password-error');
            
            if (!field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Le mot de passe est requis";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            if (field.value.length < 8) {
                field.classList.add('error');
                field.classList.remove('valid');
                errorElement.textContent = "Le mot de passe doit contenir au moins 8 caractères";
                errorElement.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            errorElement.classList.add('hidden');
            return true;
        }
        
        // Fonction de validation d'email
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Soumission du formulaire
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const isFullnameValid = validateFullname(fullnameInput);
            const isPhoneValid = validatePhone(phoneInput);
            const isEmailValid = validateEmail(emailInput);
            const isPasswordValid = validatePassword(passwordInput);
            const isTermsAccepted = termsCheckbox.checked;
            
            if (isFullnameValid && isPhoneValid && isEmailValid && isPasswordValid && isTermsAccepted) {
                // Simulation d'inscription
                const signupBtn = document.getElementById('signup-btn');
                const btnText = document.getElementById('btn-text');
                const originalText = btnText.textContent;
                
                // Mettre en état de chargement
                signupBtn.classList.add('loading');
                btnText.innerHTML = '<div class="loader"></div> Création du compte...';
                signupBtn.disabled = true;
                
                // Récupérer les données du formulaire (simulation)
                const formData = {
                    fullname: fullnameInput.value,
                    phone: document.getElementById('country-code').value + ' ' + phoneInput.value,
                    email: emailInput.value,
                    password: '********' // Ne jamais afficher le vrai mot de passe
                };
                
                // Simuler un délai d'inscription
                setTimeout(() => {
                    // Afficher le message de succès
                    document.getElementById('success-message').classList.remove('hidden');
                    
                    // Afficher les données dans la console (simulation)
                    console.log('🎉 Inscription simulée avec succès !');
                    console.log('📋 Données du formulaire (simulation):', formData);
                    
                    // Réinitialiser le formulaire (sauf email pour UX)
                    fullnameInput.value = '';
                    phoneInput.value = '';
                    passwordInput.value = '';
                    termsCheckbox.checked = false;
                    passwordStrength.className = 'password-strength weak';
                    passwordScore.textContent = '';
                    passwordHint.textContent = 'Au moins 8 caractères';
                    
                    // Réinitialiser le bouton
                    signupBtn.classList.remove('loading');
                    btnText.innerHTML = originalText;
                    signupBtn.disabled = false;
                    
                    // Animation de succès
                    createSuccessAnimation();
                    
                    // Redirection simulée après 3 secondes
                    setTimeout(() => {
                        alert(`Bienvenue ${formData.fullname} ! Votre compte a été créé avec succès. Un email de confirmation vous a été envoyé à ${formData.email}.`);
                        // Dans une application réelle, ce serait une redirection vers le tableau de bord
                        // window.location.href = '/dashboard';
                    }, 3000);
                    
                }, 2000); // Simulation d'un délai de 2 secondes
            } else {
                // Vérifier les conditions générales
                if (!termsCheckbox.checked) {
                    alert('Veuillez accepter les conditions générales pour continuer.');
                    termsCheckbox.focus();
                }
                
                // Scroll vers le premier champ erroné
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    firstError.focus();
                }
            }
        });
        
        // Bouton Google (simulation)
        document.getElementById('google-btn').addEventListener('click', function() {
            const googleBtn = this;
            const originalText = googleBtn.innerHTML;
            
            // Simuler le chargement
            googleBtn.innerHTML = '<div class="loader" style="border-top-color: #db4437; margin-right: 10px;"></div> Inscription avec Google...';
            googleBtn.disabled = true;
            
            // Simuler un délai
            setTimeout(() => {
                alert('Fonctionnalité d\'inscription avec Google (simulation frontend)\n\nCette fonctionnalité nécessiterait une intégration avec l\'API Google OAuth en backend.');
                
                // Réinitialiser le bouton
                googleBtn.innerHTML = originalText;
                googleBtn.disabled = false;
            }, 1500);
        });
        
        // Animation de succès
        function createSuccessAnimation() {
            // Ajouter une animation visuelle simple
            const successIcon = document.createElement('div');
            successIcon.className = 'fixed z-50 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2';
            successIcon.innerHTML = `
                <div class="w-32 h-32 rounded-full bg-green-500/20 flex items-center justify-center border-8 border-green-500/30 animate-ping">
                    <div class="w-24 h-24 rounded-full bg-green-500 flex items-center justify-center">
                        <i class="fas fa-user-plus text-white text-4xl"></i>
                    </div>
                </div>
            `;
            
            document.body.appendChild(successIcon);
            
            // Supprimer après l'animation
            setTimeout(() => {
                document.body.removeChild(successIcon);
            }, 1000);
        }
        
        // Animation des champs au focus
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('relative');
                
                // Ajouter un effet subtil
                const icon = this.previousElementSibling;
                if (icon && icon.classList.contains('text-gray-400')) {
                    icon.classList.remove('text-gray-400');
                    icon.classList.add('text-blue-600');
                }
            });
            
            input.addEventListener('blur', function() {
                // Réinitialiser l'icône si le champ est vide
                if (!this.value) {
                    const icon = this.previousElementSibling;
                    if (icon && icon.classList.contains('text-blue-600')) {
                        icon.classList.remove('text-blue-600');
                        icon.classList.add('text-gray-400');
                    }
                }
            });
        });
        
        // Animation pour le sélecteur de pays
        const countrySelect = document.getElementById('country-code');
        countrySelect.addEventListener('change', function() {
            this.classList.add('ring-2', 'ring-blue-500');
            setTimeout(() => {
                this.classList.remove('ring-2', 'ring-blue-500');
            }, 500);
        });
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Message de bienvenue dans la console
            console.log("%c🚍 Bienvenue sur la page d'inscription de BusConnect", "color: #3b82f6; font-size: 18px; font-weight: bold;");
            console.log("%cInscription sécurisée - Frontend uniquement (simulation)", "color: #10b981;");
            
            // Pré-sélectionner le code pays basé sur la géolocalisation (simulation)
            // Dans un cas réel, on pourrait utiliser une API de géolocalisation
            // Pour cette démo, on garde +225 (Côte d'Ivoire) par défaut
        });
    </script>
</body>
</html>
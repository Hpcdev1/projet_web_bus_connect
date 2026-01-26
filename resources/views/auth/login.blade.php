<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | BusConnect - Votre espace voyageur</title>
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
        
        .login-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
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
        
        .submit-btn.loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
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
    </style>
</head>
<body class="bg-gray-50 text-gray-800">


    <!-- Page principale -->
    <main class="min-h-screen flex flex-col lg:flex-row">
        <!-- Colonne gauche : Formulaire de connexion -->
        <div class="lg:w-1/2 p-6 md:p-12 flex items-center justify-center">
            <div class="w-full max-w-md fade-in">
                <div class="mb-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour à l'accueil
                    </a>
                    
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                        Connectez-vous à votre <span class="text-blue-600">compte</span>
                    </h1>
                    <p class="text-gray-600">
                        Accédez à vos réservations, votre historique de voyages et vos préférences.
                    </p>
                </div>
                
                <!-- Carte du formulaire -->
                <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 card-hover">
                    <!-- Message de bienvenue -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-xl">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user-check text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Bienvenue de retour !</p>
                                <p class="text-sm text-gray-600">50 000 voyageurs nous font déjà confiance</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Formulaire de connexion -->
                    <form id="login-form" class="space-y-6" action="{{ route('login.post') }}" method="POST">
                        @csrf
                            <!-- Message de succès  -->
                            @if (session('success'))
                                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                                    <ul class="mb-0 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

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
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-gray-700 font-medium" for="password">
                                    Mot de passe <span class="text-red-500">*</span>
                                </label>
                                <a href="#" id="forgot-password" class="text-sm text-blue-600 hover:text-blue-800">
                                    Mot de passe oublié ?
                                </a>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="password" name="password" 
                                       class="form-input w-full pl-10 pr-12 py-3 rounded-lg focus:outline-none"
                                       placeholder="Votre mot de passe"
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye password-toggle text-gray-400" id="toggle-password"></i>
                                </div>
                            </div>
                            <div class="text-sm text-red-500 mt-1 hidden" id="password-error">
                                Le mot de passe doit contenir au moins 8 caractères
                            </div>
                        </div>
                        
                        <!-- Options de connexion -->
                        <div class="flex items-center">
                            <input type="checkbox" id="remember" name="remember" 
                                   class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3">
                            <label for="remember" class="text-gray-700 text-sm">
                                Se souvenir de moi sur cet appareil
                            </label>
                        </div>
                        
                        <!-- Bouton de connexion -->
                        <button type="submit" id="login-btn" 
                                class="submit-btn w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-300 flex items-center justify-center">
                            <span id="btn-text">Se connecter</span>
                        </button>
                        
                        <!-- Séparateur -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500">Ou connectez-vous avec</span>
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
                                    Connexion sécurisée
                                </span>
                                <span class="security-badge">
                                    <i class="fas fa-lock text-blue-500 mr-2"></i>
                                    SSL 256-bit
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 text-center">
                                Vos informations de connexion sont cryptées et protégées. 
                                Nous ne partageons jamais vos données personnelles.
                            </p>
                        </div>
                    </form>
                    

                    <!-- Lien d'inscription -->
                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                        <p class="text-gray-700">
                            Vous n'avez pas encore de compte ?
                            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium ml-1">
                                Créer un compte
                            </a>
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Colonne droite : Image immersive -->
        <div class="lg:w-1/2 hidden lg:block relative">
            <div class="login-bg h-full w-full"></div>
            
            <!-- Overlay avec contenu -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-green-500/20 flex items-center justify-center p-12">
                <div class="max-w-lg text-white slide-in-right">
                    <div class="mb-8">
                        <div class="w-20 h-20 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center mb-6 border border-white/20">
                            <i class="fas fa-bus text-white text-3xl"></i>
                        </div>
                        
                        <h2 class="text-4xl font-bold mb-4">
                            Rejoignez la communauté <span class="text-yellow-300">BusConnect</span>
                        </h2>
                        <p class="text-lg opacity-90 mb-8">
                            Accédez à vos avantages exclusifs : historique de voyages, 
                            réductions personnalisées et réservations encore plus rapides.
                        </p>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-bolt text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Réservation ultra-rapide</h4>
                                <p class="opacity-90">Réservez votre prochain trajet en moins d'une minute grâce à vos données enregistrées.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-star text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Programme de fidélité</h4>
                                <p class="opacity-90">Cumulez des points à chaque voyage et bénéficiez de réductions exclusives.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mr-4 flex-shrink-0 border border-white/20">
                                <i class="fas fa-bell text-yellow-300"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-1">Notifications personnalisées</h4>
                                <p class="opacity-90">Soyez informé en temps réel des promotions, retards et nouvelles destinations.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-white/20">
                        <p class="text-lg italic opacity-90 mb-4">
                            "Grâce à mon compte BusConnect, je gère tous mes voyages en un seul endroit. 
                            Un gain de temps considérable !"
                        </p>
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold">Fatoumata K.</p>
                                <p class="text-sm opacity-80">Voyageuse fréquente</p>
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
        
        // Validation des champs en temps réel
        const form = document.getElementById('login-form');
        const emailInput = document.getElementById('email');
        const passwordInputField = document.getElementById('password');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');
        
        // Validation de l'email
        emailInput.addEventListener('blur', function() {
            validateEmail(this);
        });
        
        emailInput.addEventListener('input', function() {
            if (this.value && isValidEmail(this.value)) {
                this.classList.add('valid');
                this.classList.remove('error');
                emailError.classList.add('hidden');
            } else if (this.value) {
                this.classList.add('error');
                this.classList.remove('valid');
            } else {
                this.classList.remove('valid', 'error');
            }
        });
        
        // Validation du mot de passe
        passwordInputField.addEventListener('blur', function() {
            validatePassword(this);
        });
        
        passwordInputField.addEventListener('input', function() {
            if (this.value && this.value.length >= 8) {
                this.classList.add('valid');
                this.classList.remove('error');
                passwordError.classList.add('hidden');
            } else if (this.value) {
                this.classList.add('error');
                this.classList.remove('valid');
            } else {
                this.classList.remove('valid', 'error');
            }
        });
        
        // Fonction de validation d'email
        function validateEmail(field) {
            if (!field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                emailError.textContent = "L'adresse email est requise";
                emailError.classList.remove('hidden');
                return false;
            }
            
            if (!isValidEmail(field.value)) {
                field.classList.add('error');
                field.classList.remove('valid');
                emailError.textContent = "Veuillez entrer une adresse email valide";
                emailError.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            emailError.classList.add('hidden');
            return true;
        }
        
        // Fonction de validation de mot de passe
        function validatePassword(field) {
            if (!field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                passwordError.textContent = "Le mot de passe est requis";
                passwordError.classList.remove('hidden');
                return false;
            }
            
            if (field.value.length < 8) {
                field.classList.add('error');
                field.classList.remove('valid');
                passwordError.textContent = "Le mot de passe doit contenir au moins 8 caractères";
                passwordError.classList.remove('hidden');
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            passwordError.classList.add('hidden');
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
            
            const isEmailValid = validateEmail(emailInput);
            const isPasswordValid = validatePassword(passwordInputField);
            
            if (isEmailValid && isPasswordValid) {
                // Simulation de connexion
                const loginBtn = document.getElementById('login-btn');
                const btnText = document.getElementById('btn-text');
                const originalText = btnText.textContent;
                
                // Mettre en état de chargement
                loginBtn.classList.add('loading');
                btnText.innerHTML = '<div class="loader"></div> Connexion en cours...';
                loginBtn.disabled = true;
                
                // Simuler un délai d'authentification
                setTimeout(() => {
                    // Afficher le message de succès
                    document.getElementById('success-message').classList.remove('hidden');
                    
                    // Réinitialiser le bouton
                    loginBtn.classList.remove('loading');
                    btnText.innerHTML = originalText;
                    loginBtn.disabled = false;
                    
                    // Animation de succès
                    createSuccessAnimation();
                    
                    // Redirection simulée après 2 secondes
                    setTimeout(() => {
                        alert('Redirection vers votre espace personnel...');
                        // Dans une application réelle, ce serait une redirection vers le tableau de bord
                        // window.location.href = '/dashboard';
                    }, 2000);
                    
                }, 1500); // Simulation d'un délai de 1.5 secondes
            } else {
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
            googleBtn.innerHTML = '<div class="loader" style="border-top-color: #db4437; margin-right: 10px;"></div> Connexion avec Google...';
            googleBtn.disabled = true;
            
            // Simuler un délai
            setTimeout(() => {
                alert('Fonctionnalité de connexion avec Google (simulation frontend)');
                
                // Réinitialiser le bouton
                googleBtn.innerHTML = originalText;
                googleBtn.disabled = false;
            }, 1000);
        });
        
        // Mot de passe oublié
        document.getElementById('forgot-password').addEventListener('click', function(e) {
            e.preventDefault();
            
            // Ouvrir une modale de simulation
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-md w-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-800">Mot de passe oublié</h3>
                        <button class="close-modal text-gray-600 hover:text-gray-800">
                            <i class="fas fa-times text-2xl"></i>
                        </button>
                    </div>
                    <p class="text-gray-700 mb-6">
                        Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
                    </p>
                    <div class="mb-6">
                        <input type="email" id="reset-email" 
                               class="form-input w-full px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="votre@email.com">
                    </div>
                    <button id="send-reset-link" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg">
                        Envoyer le lien de réinitialisation
                    </button>
                </div>
            `;
            
            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
            
            // Gérer la fermeture
            modal.querySelector('.close-modal').addEventListener('click', function() {
                document.body.removeChild(modal);
                document.body.style.overflow = 'auto';
            });
            
            // Gérer l'envoi du lien
            modal.querySelector('#send-reset-link').addEventListener('click', function() {
                const email = modal.querySelector('#reset-email').value;
                
                if (email && isValidEmail(email)) {
                    this.innerHTML = '<div class="loader" style="margin-right: 10px;"></div> Envoi en cours...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        alert(`Lien de réinitialisation envoyé à ${email} (simulation)`);
                        document.body.removeChild(modal);
                        document.body.style.overflow = 'auto';
                    }, 1000);
                } else {
                    alert('Veuillez entrer une adresse email valide');
                }
            });
            
            // Fermer en cliquant à l'extérieur
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                    document.body.style.overflow = 'auto';
                }
            });
        });
        
        // Animation de succès
        function createSuccessAnimation() {
            // Ajouter une animation visuelle simple
            const successIcon = document.createElement('div');
            successIcon.className = 'fixed z-50 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2';
            successIcon.innerHTML = `
                <div class="w-32 h-32 rounded-full bg-green-500/20 flex items-center justify-center border-8 border-green-500/30 animate-ping">
                    <i class="fas fa-check text-white text-5xl"></i>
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
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Message de bienvenue dans la console
            console.log("%c🚍 Bienvenue sur la page de connexion de BusConnect", "color: #3b82f6; font-size: 18px; font-weight: bold;");
            console.log("%cConnexion sécurisée - Frontend uniquement (simulation)", "color: #10b981;");
            
            // Pré-remplir avec un email de démonstration (optionnel, pour la démo)
            // emailInput.value = 'demo@busconnect.ci';
            // emailInput.classList.add('valid');
        });
    </script>
</body>
</html>
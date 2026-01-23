@extends('layouts.app')

@section('content')
    <!-- Hero Section Contact -->
    <section class="hero-contact text-white py-20 md:py-28">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Nous sommes <span class="text-yellow-300">à votre écoute</span>
                </h1>
                <p class="text-xl mb-10 opacity-90">
                    Une question, un problème, une suggestion ? Notre équipe d'assistance est disponible 
                    24h/24 et 7j/7 pour vous accompagner.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="px-8 py-4 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg">
                        <i class="fas fa-headset mr-2"></i>Contacter le support
                    </button>
                    <button class="px-8 py-4 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-1 shadow-lg pulse-animation">
                        <i class="fas fa-ticket-alt mr-2"></i>Réserver un trajet
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section "Besoin d'aide ?" -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Besoin d'<span class="text-blue-600">aide</span> ?
                </h2>
                <p class="text-xl text-gray-700 mb-8">
                    Notre équipe d'assistance est là pour vous aider, que vous soyez voyageur, 
                    partenaire transporteur ou futur collaborateur. Nous répondons à la plupart 
                    des demandes en moins de 2 heures.
                </p>
                
                <div class="flex flex-wrap justify-center gap-4 mb-10">
                    <span class="support-badge support-urgent">
                        <i class="fas fa-exclamation-circle mr-2"></i>Urgent
                    </span>
                    <span class="support-badge support-available">
                        <i class="fas fa-check-circle mr-2"></i>Disponible 24h/24
                    </span>
                    <span class="support-badge support-general">
                        <i class="fas fa-clock mr-2"></i>Réponse sous 2h
                    </span>
                </div>
                
                <div class="bg-blue-50 rounded-2xl p-6 max-w-2xl mx-auto">
                    <p class="text-gray-700">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <strong>Conseil :</strong> Pour les problèmes urgents liés à une réservation en cours, 
                        appelez directement notre support téléphonique pour une assistance immédiate.
                    </p>
                </div>
            </div>
            
            <!-- Grille des contacts -->
            <div class="stagger-animation grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div class="contact-card bg-gray-50 p-8 rounded-2xl shadow-lg">
                    <div class="contact-icon bg-blue-100">
                        <i class="fas fa-user-headset text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Support voyageurs</h3>
                    <p class="text-gray-700 mb-6 text-center">
                        Pour toute question concernant vos réservations, billets, annulations ou remboursements.
                    </p>
                    <div class="text-center">
                        <a href="tel:+2252722445566" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-phone mr-2"></i>+225 27 22 44 55 66
                        </a>
                        <p class="text-sm text-gray-600 mt-2">Appel gratuit depuis la Côte d'Ivoire</p>
                    </div>
                </div>
                
                <div class="contact-card bg-gray-50 p-8 rounded-2xl shadow-lg">
                    <div class="contact-icon bg-green-100">
                        <i class="fas fa-handshake text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Partenaires transporteurs</h3>
                    <p class="text-gray-700 mb-6 text-center">
                        Pour les compagnies de transport souhaitant rejoindre notre plateforme ou gérer leurs services.
                    </p>
                    <div class="text-center">
                        <a href="mailto:partenaires@busconnect.ci" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                            <i class="fas fa-envelope mr-2"></i>partenaires@busconnect.ci
                        </a>
                        <p class="text-sm text-gray-600 mt-2">Réponse sous 24h ouvrées</p>
                    </div>
                </div>
                
                <div class="contact-card bg-gray-50 p-8 rounded-2xl shadow-lg">
                    <div class="contact-icon bg-purple-100">
                        <i class="fas fa-briefcase text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Carrières & presse</h3>
                    <p class="text-gray-700 mb-6 text-center">
                        Pour les candidatures spontanées, demandes de stage ou demandes des médias.
                    </p>
                    <div class="text-center">
                        <a href="mailto:contact@busconnect.ci" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                            <i class="fas fa-envelope mr-2"></i>contact@busconnect.ci
                        </a>
                        <p class="text-sm text-gray-600 mt-2">Nous vous répondrons rapidement</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulaire de contact et coordonnées -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Formulaire de contact -->
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-3xl font-bold text-gray-800 mb-2">Envoyez-nous un message</h3>
                        <p class="text-gray-600 mb-8">Remplissez ce formulaire et nous vous répondrons dans les plus brefs délais.</p>
                        
                        <form id="contact-form" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2" for="name">
                                        Nom complet <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" 
                                           class="form-input w-full px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="Votre nom"
                                           required>
                                    <div class="text-sm text-gray-500 mt-1 hidden error-message" id="name-error">
                                        Veuillez entrer votre nom
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2" for="email">
                                        Adresse email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" 
                                           class="form-input w-full px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="votre@email.com"
                                           required>
                                    <div class="text-sm text-gray-500 mt-1 hidden error-message" id="email-error">
                                        Veuillez entrer une adresse email valide
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2" for="subject">
                                    Sujet <span class="text-red-500">*</span>
                                </label>
                                <select id="subject" name="subject" 
                                        class="form-input w-full px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                    <option value="" disabled selected>Sélectionnez un sujet</option>
                                    <option value="reservation">Problème de réservation</option>
                                    <option value="billet">Question sur un billet</option>
                                    <option value="paiement">Problème de paiement</option>
                                    <option value="annulation">Demande d'annulation</option>
                                    <option value="partenariat">Demande de partenariat</option>
                                    <option value="autre">Autre demande</option>
                                </select>
                                <div class="text-sm text-gray-500 mt-1 hidden error-message" id="subject-error">
                                    Veuillez sélectionner un sujet
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2" for="message">
                                    Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" name="message" rows="6"
                                          class="form-input w-full px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                                          placeholder="Décrivez-nous votre demande en détail..."
                                          required></textarea>
                                <div class="text-sm text-gray-500 mt-1 hidden error-message" id="message-error">
                                    Veuillez entrer votre message
                                </div>
                                <div class="text-sm text-gray-500 mt-1 flex justify-between">
                                    <span id="char-count">0</span> / 500 caractères
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" id="consent" name="consent" 
                                       class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3"
                                       required>
                                <label for="consent" class="text-gray-700 text-sm">
                                    J'accepte que BusConnect traite mes données personnelles dans le cadre de cette demande de contact.
                                </label>
                            </div>
                            
                            <button type="submit" 
                                    class="submit-btn w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-300 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-3"></i>
                                Envoyer mon message
                            </button>
                        </form>
                        
                        <!-- Message de succès (caché par défaut) -->
                        <div id="success-message" class="hidden success-message mt-6 p-6 bg-green-50 border border-green-200 rounded-2xl">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-check text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Message envoyé avec succès !</h4>
                                    <p class="text-gray-700 mt-1">Nous vous répondrons dans les plus brefs délais. Merci de nous avoir contactés.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Coordonnées et informations -->
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                        <h3 class="text-3xl font-bold text-gray-800 mb-6">Nos coordonnées</h3>
                        
                        <div class="space-y-8">
                            <div class="flex items-start">
                                <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-phone text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 mb-2">Support téléphonique</h4>
                                    <div class="space-y-2">
                                        <p class="text-gray-700">
                                            <strong>Voyageurs :</strong> 
                                            <a href="tel:+2252722445566" class="text-blue-600 hover:text-blue-800 ml-2">
                                                +225 27 22 44 55 66
                                            </a>
                                        </p>
                                        <p class="text-gray-700">
                                            <strong>WhatsApp :</strong> 
                                            <a href="https://wa.me/2250707778899" class="text-green-600 hover:text-green-800 ml-2">
                                                +225 07 07 77 88 99
                                            </a>
                                        </p>
                                        <p class="text-sm text-gray-600 mt-2">
                                            <i class="fas fa-clock mr-1"></i>Disponible 24h/24, 7j/7
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 mb-2">Emails</h4>
                                    <div class="space-y-2">
                                        <p class="text-gray-700">
                                            <strong>Support général :</strong> 
                                            <a href="mailto:support@busconnect.ci" class="text-blue-600 hover:text-blue-800 ml-2">
                                                support@busconnect.ci
                                            </a>
                                        </p>
                                        <p class="text-gray-700">
                                            <strong>Partenariats :</strong> 
                                            <a href="mailto:partenaires@busconnect.ci" class="text-green-600 hover:text-green-800 ml-2">
                                                partenaires@busconnect.ci
                                            </a>
                                        </p>
                                        <p class="text-gray-700">
                                            <strong>Presse :</strong> 
                                            <a href="mailto:presse@busconnect.ci" class="text-purple-600 hover:text-purple-800 ml-2">
                                                presse@busconnect.ci
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 mb-2">Horaires de support</h4>
                                    <div class="space-y-2">
                                        <p class="text-gray-700">
                                            <strong>Support téléphonique :</strong> 24h/24, 7j/7
                                        </p>
                                        <p class="text-gray-700">
                                            <strong>Support email :</strong> Réponse sous 2h (jour ouvré)
                                        </p>
                                        <p class="text-gray-700">
                                            <strong>Bureaux administratifs :</strong> Lun-Ven, 8h-18h
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte illustrative -->
                    <div class="map-container">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-6">
                            <div class="text-center mb-6">
                                <h4 class="text-2xl font-bold mb-2">Notre siège social</h4>
                                <p class="opacity-90">Plateau, Abidjan, Côte d'Ivoire</p>
                            </div>
                            <div class="map-pin">
                                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                                </div>
                            </div>
                            <div class="absolute bottom-6 text-center">
                                <p class="text-sm opacity-80">📍 Immeuble Le Plateau, Avenue Lamblin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Rapide -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Questions <span class="text-green-500">fréquentes</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Retrouvez les réponses aux questions les plus courantes.</p>
            </div>
            
            <div class="max-w-3xl mx-auto space-y-6">
                <div class="bg-gray-50 rounded-2xl p-6">
                    <button class="faq-question w-full flex justify-between items-center text-left">
                        <h4 class="text-lg font-bold text-gray-800">Comment annuler une réservation ?</h4>
                        <i class="fas fa-chevron-down text-blue-600"></i>
                    </button>
                    <div class="faq-answer mt-4 hidden">
                        <p class="text-gray-700">
                            Vous pouvez annuler votre réservation depuis votre compte utilisateur ou en contactant 
                            notre support. Les annulations sont gratuites jusqu'à 24h avant le départ. 
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium ml-1">En savoir plus</a>
                        </p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-6">
                    <button class="faq-question w-full flex justify-between items-center text-left">
                        <h4 class="text-lg font-bold text-gray-800">Mon bus a du retard, que faire ?</h4>
                        <i class="fas fa-chevron-down text-blue-600"></i>
                    </button>
                    <div class="faq-answer mt-4 hidden">
                        <p class="text-gray-700">
                            Nous vous enverrons automatiquement une notification en cas de retard. 
                            Vous pouvez également suivre la position de votre bus en temps réel depuis votre compte. 
                            Pour toute question, contactez notre support téléphonique.
                        </p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-6">
                    <button class="faq-question w-full flex justify-between items-center text-left">
                        <h4 class="text-lg font-bold text-gray-800">Comment fonctionne le paiement par Mobile Money ?</h4>
                        <i class="fas fa-chevron-down text-blue-600"></i>
                    </button>
                    <div class="faq-answer mt-4 hidden">
                        <p class="text-gray-700">
                            Sélectionnez "Orange Money" ou "MTN Mobile Money" à l'étape de paiement. 
                            Vous recevrez un code USSD à composer ou un lien de paiement sécurisé. 
                            La confirmation est instantanée une fois le paiement validé.
                        </p>
                    </div>
                </div>
                
                <div class="text-center mt-10">
                    <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-lg">
                        <i class="fas fa-question-circle mr-2"></i>
                        Voir toutes les questions fréquentes
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-green-500 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Besoin d'une réponse <span class="text-yellow-300">immédiate</span> ?</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Notre équipe d'assistance est disponible 24h/24 pour vous aider.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                <button class="px-10 py-5 bg-white text-blue-600 hover:bg-gray-100 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fas fa-phone mr-3"></i>Appeler le support
                </button>
                <button class="px-10 py-5 bg-yellow-400 text-gray-900 hover:bg-yellow-300 rounded-xl font-bold text-lg transition transform hover:-translate-y-2 shadow-2xl">
                    <i class="fab fa-whatsapp mr-3"></i>Discuter sur WhatsApp
                </button>
            </div>
            
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold mb-2">24h/24</div>
                    <p class="opacity-90">Support disponible</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">2h</div>
                    <p class="opacity-90">Réponse moyenne par email</p>
                </div>
                <div>
                    <div class="text-3xl font-bold mb-2">98%</div>
                    <p class="opacity-90">Satisfaction client support</p>
                </div>
            </div>
        </div>
    </section>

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
        
        // Gestion du compteur de caractères
        const messageInput = document.getElementById('message');
        const charCount = document.getElementById('char-count');
        
        messageInput.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > 500) {
                this.value = this.value.substring(0, 500);
                charCount.textContent = 500;
            }
            
            // Changement de couleur selon la longueur
            if (length > 450) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-500');
            } else if (length > 300) {
                charCount.classList.add('text-yellow-500');
                charCount.classList.remove('text-gray-500', 'text-red-500');
            } else {
                charCount.classList.remove('text-red-500', 'text-yellow-500');
                charCount.classList.add('text-gray-500');
            }
        });
        
        // Validation des champs en temps réel
        const form = document.getElementById('contact-form');
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            // Validation au blur
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Retirer la classe d'erreur au focus
            input.addEventListener('focus', function() {
                this.classList.remove('error');
                const errorElement = document.getElementById(`${this.id}-error`);
                if (errorElement) {
                    errorElement.classList.add('hidden');
                }
            });
            
            // Validation en temps réel pour l'email
            if (input.type === 'email') {
                input.addEventListener('input', function() {
                    if (this.value && !isValidEmail(this.value)) {
                        this.classList.add('error');
                        this.classList.remove('valid');
                    } else if (this.value) {
                        this.classList.add('valid');
                        this.classList.remove('error');
                    } else {
                        this.classList.remove('valid', 'error');
                    }
                });
            }
        });
        
        // Validation du formulaire à la soumission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            
            // Valider chaque champ
            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (isValid) {
                // Simulation d'envoi du formulaire
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i> Envoi en cours...';
                submitBtn.disabled = true;
                
                // Simuler un délai d'envoi
                setTimeout(() => {
                    // Afficher le message de succès
                    document.getElementById('success-message').classList.remove('hidden');
                    
                    // Réinitialiser le formulaire
                    form.reset();
                    charCount.textContent = '0';
                    charCount.classList.remove('text-red-500', 'text-yellow-500');
                    charCount.classList.add('text-gray-500');
                    
                    // Réinitialiser le bouton
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    
                    // Scroll vers le message de succès
                    document.getElementById('success-message').scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    
                    // Cacher le message après 10 secondes
                    setTimeout(() => {
                        document.getElementById('success-message').classList.add('hidden');
                    }, 10000);
                    
                    // Animation de confetti (visuelle seulement)
                    createConfetti();
                    
                }, 1500);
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
        
        // Fonction de validation d'un champ
        function validateField(field) {
            const errorElement = document.getElementById(`${field.id}-error`);
            
            if (field.hasAttribute('required') && !field.value.trim()) {
                field.classList.add('error');
                field.classList.remove('valid');
                if (errorElement) {
                    errorElement.classList.remove('hidden');
                }
                return false;
            }
            
            if (field.type === 'email' && field.value && !isValidEmail(field.value)) {
                field.classList.add('error');
                field.classList.remove('valid');
                if (errorElement) {
                    errorElement.textContent = "Veuillez entrer une adresse email valide";
                    errorElement.classList.remove('hidden');
                }
                return false;
            }
            
            // Validation spécifique pour le message
            if (field.id === 'message' && field.value.trim().length < 10) {
                field.classList.add('error');
                field.classList.remove('valid');
                if (errorElement) {
                    errorElement.textContent = "Votre message doit contenir au moins 10 caractères";
                    errorElement.classList.remove('hidden');
                }
                return false;
            }
            
            field.classList.add('valid');
            field.classList.remove('error');
            if (errorElement) {
                errorElement.classList.add('hidden');
            }
            return true;
        }
        
        // Fonction de validation d'email
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Gestion des FAQ
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const icon = this.querySelector('i');
                
                if (answer.classList.contains('hidden')) {
                    // Fermer toutes les autres réponses
                    document.querySelectorAll('.faq-answer').forEach(a => {
                        a.classList.add('hidden');
                    });
                    document.querySelectorAll('.faq-question i').forEach(i => {
                        i.classList.remove('fa-chevron-up');
                        i.classList.add('fa-chevron-down');
                    });
                    
                    // Ouvrir cette réponse
                    answer.classList.remove('hidden');
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    answer.classList.add('hidden');
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });
        
        // Effet parallaxe sur la section hero
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-contact');
            if (hero) {
                hero.style.backgroundPosition = `center ${scrolled * 0.5}px`;
            }
        });
        
        // Animation des cartes de contact au survol
        document.querySelectorAll('.contact-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.contact-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1) rotate(5deg)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.contact-icon');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0)';
                }
            });
        });
        
        // Effet visuel de confetti (simulation)
        function createConfetti() {
            const colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.width = '10px';
                confetti.style.height = '10px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.borderRadius = '50%';
                confetti.style.left = `${Math.random() * 100}vw`;
                confetti.style.top = '-10px';
                confetti.style.zIndex = '9999';
                confetti.style.pointerEvents = 'none';
                
                document.body.appendChild(confetti);
                
                // Animation
                const animation = confetti.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                    { transform: `translateY(${window.innerHeight}px) rotate(${Math.random() * 360}deg)`, opacity: 0 }
                ], {
                    duration: 1000 + Math.random() * 2000,
                    easing: 'cubic-bezier(0.215, 0.61, 0.355, 1)'
                });
                
                // Supprimer après l'animation
                animation.onfinish = () => {
                    document.body.removeChild(confetti);
                };
            }
        }
        
        // Boutons d'appel et WhatsApp
        document.querySelectorAll('button:contains("Appeler"), button:contains("WhatsApp")').forEach(button => {
            button.addEventListener('click', function() {
                if (this.textContent.includes('Appeler')) {
                    // Simuler un appel
                    alert('Appel en cours vers le support BusConnect...');
                } else if (this.textContent.includes('WhatsApp')) {
                    // Simuler l'ouverture de WhatsApp
                    alert('Ouverture de WhatsApp pour discuter avec notre support...');
                }
            });
        });
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Message de bienvenue dans la console
            console.log("%c🚍 Bienvenue sur la page Contact de BusConnect", "color: #3b82f6; font-size: 18px; font-weight: bold;");
            console.log("%cNotre équipe d'assistance est à votre disposition 24h/24", "color: #10b981;");
            
            // Pré-remplir le champ email si un email est stocké (simulation)
            const storedEmail = localStorage.getItem('user_email');
            if (storedEmail) {
                document.getElementById('email').value = storedEmail;
                document.getElementById('email').classList.add('valid');
            }
            
            // Sauvegarder l'email à la soumission (simulation)
            form.addEventListener('submit', function() {
                const email = document.getElementById('email').value;
                if (email && isValidEmail(email)) {
                    localStorage.setItem('user_email', email);
                }
            });
        });
    </script>
</body>
</html>
@endsection
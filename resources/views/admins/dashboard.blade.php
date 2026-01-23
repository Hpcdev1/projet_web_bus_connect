@extends('admins.app')

@section('content')
        
            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6 overflow-y-auto custom-scrollbar">
                <!-- SECTION 1: Vue Globale - Statistiques -->
                <section class="mb-8 fade-in">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Vue d'ensemble de la plateforme</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">
                        <!-- Carte: Total des réservations -->
                        <div class="bg-white rounded-xl shadow-sm border p-5 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-500 text-sm">Total des réservations</p>
                                    <p class="text-3xl font-bold mt-2">1,248</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-green-600 text-sm font-medium flex items-center">
                                            <i class="fas fa-arrow-up mr-1"></i> 12.5%
                                        </span>
                                        <span class="text-gray-500 text-sm ml-2">vs mois dernier</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte: Billets actifs -->
                        <div class="bg-white rounded-xl shadow-sm border p-5 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-500 text-sm">Billets actifs (aujourd'hui)</p>
                                    <p class="text-3xl font-bold mt-2">47</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-green-600 text-sm font-medium flex items-center">
                                            <i class="fas fa-arrow-up mr-1"></i> 8.2%
                                        </span>
                                        <span class="text-gray-500 text-sm ml-2">vs hier</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-ticket-alt text-green-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte: Revenus générés -->
                        <div class="bg-white rounded-xl shadow-sm border p-5 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-500 text-sm">Revenus (ce mois)</p>
                                    <p class="text-3xl font-bold mt-2">24,580€</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-green-600 text-sm font-medium flex items-center">
                                            <i class="fas fa-arrow-up mr-1"></i> 18.3%
                                        </span>
                                        <span class="text-gray-500 text-sm ml-2">vs mois dernier</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-euro-sign text-purple-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte: Destinations disponibles -->
                        <div class="bg-white rounded-xl shadow-sm border p-5 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-500 text-sm">Destinations actives</p>
                                    <p class="text-3xl font-bold mt-2">18</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-blue-600 text-sm font-medium flex items-center">
                                            <i class="fas fa-plus mr-1"></i> 2 nouvelles
                                        </span>
                                        <span class="text-gray-500 text-sm ml-2">ce mois</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-route text-yellow-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte: Utilisateurs inscrits -->
                        <div class="bg-white rounded-xl shadow-sm border p-5 card-hover">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-500 text-sm">Utilisateurs inscrits</p>
                                    <p class="text-3xl font-bold mt-2">892</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-green-600 text-sm font-medium flex items-center">
                                            <i class="fas fa-arrow-up mr-1"></i> 5.2%
                                        </span>
                                        <span class="text-gray-500 text-sm ml-2">ce mois</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-red-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Graphique simulé (activité des 7 derniers jours) -->
                    <div class="bg-white rounded-xl shadow-sm border p-6 mb-8 card-hover">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Activité des réservations (7 derniers jours)</h3>
                                <p class="text-gray-600 text-sm">Nombre de réservations par jour</p>
                            </div>
                            <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm">
                                <option>7 derniers jours</option>
                                <option>30 derniers jours</option>
                                <option>Ce mois</option>
                                <option>Ce trimestre</option>
                            </select>
                        </div>
                        
                        <div class="h-64 flex items-end justify-between pt-8">
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 120px;"></div>
                                <p class="text-sm text-gray-600">Lun</p>
                                <p class="text-sm font-medium">42</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 90px;"></div>
                                <p class="text-sm text-gray-600">Mar</p>
                                <p class="text-sm font-medium">38</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 150px;"></div>
                                <p class="text-sm text-gray-600">Mer</p>
                                <p class="text-sm font-medium">56</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 180px;"></div>
                                <p class="text-sm text-gray-600">Jeu</p>
                                <p class="text-sm font-medium">68</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 140px;"></div>
                                <p class="text-sm text-gray-600">Ven</p>
                                <p class="text-sm font-medium">52</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 200px;"></div>
                                <p class="text-sm text-gray-600">Sam</p>
                                <p class="text-sm font-medium">78</p>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="chart-bar bg-blue-500 w-10 rounded-t-lg mb-2" style="height: 160px;"></div>
                                <p class="text-sm text-gray-600">Dim</p>
                                <p class="text-sm font-medium">62</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- SECTION 2: Activité récente et SECTION 3: Gestion des destinations -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Activité récente -->
                    <section>
                        <div class="bg-white rounded-xl shadow-sm border p-6 h-full card-hover">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold text-gray-800">Activité récente</h2>
                                <a href="#" class="text-blue-600 text-sm font-medium">Voir tout</a>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Dernières réservations -->
                                <div class="mb-6">
                                    <h3 class="font-medium text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-clock text-blue-500 mr-2"></i>
                                        Dernières réservations
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="font-medium">Paris → Lyon</p>
                                                <p class="text-sm text-gray-500">Jean Dupont • 68€</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium status-confirmed">Confirmé</span>
                                                <p class="text-xs text-gray-500 mt-1">10:24</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="font-medium">Lyon → Marseille</p>
                                                <p class="text-sm text-gray-500">Marie Martin • 52€</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium status-pending">En attente</span>
                                                <p class="text-xs text-gray-500 mt-1">09:45</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="font-medium">Paris → Bordeaux</p>
                                                <p class="text-sm text-gray-500">Pierre Bernard • 45€</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium status-cancelled">Annulé</span>
                                                <p class="text-xs text-gray-500 mt-1">Hier, 16:32</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Nouveaux utilisateurs -->
                                <div>
                                    <h3 class="font-medium text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-user-plus text-green-500 mr-2"></i>
                                        Nouveaux utilisateurs
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-blue-600 font-medium">SD</span>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium">Sophie Dubois</p>
                                                <p class="text-sm text-gray-500">sophie.dubois@email.com</p>
                                            </div>
                                            <span class="text-xs text-gray-500">Aujourd'hui</span>
                                        </div>
                                        
                                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-green-600 font-medium">TL</span>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium">Thomas Leroy</p>
                                                <p class="text-sm text-gray-500">thomas.leroy@email.com</p>
                                            </div>
                                            <span class="text-xs text-gray-500">Hier</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                    
                </div>
                
                <!-- SECTION 4: Utilisateurs et SECTION 5: Réservations -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- SECTION 4: Utilisateurs -->
                    <section id="utilisateurs">
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold text-gray-800">Utilisateurs</h2>
                                <div class="flex space-x-2">
                                    <select class="px-3 py-1 border border-gray-300 rounded-lg text-sm">
                                        <option>Tous les statuts</option>
                                        <option>Actif</option>
                                        <option>Suspendu</option>
                                        <option>Inactif</option>
                                    </select>
                                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 border-b">
                                        <tr>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Utilisateur</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Inscription</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Réservations</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Statut</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTable">
                                        <!-- Les utilisateurs seront insérés par JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-4 flex justify-between items-center">
                                <p class="text-sm text-gray-500">Affichage de 6 utilisateurs sur 892</p>
                                <button class="text-blue-600 text-sm font-medium">Voir tous les utilisateurs</button>
                            </div>
                        </div>
                    </section>
                    
                    <!-- SECTION 5: Réservations & Billets -->
                    <section id="reservations">
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold text-gray-800">Réservations récentes</h2>
                                <div class="flex space-x-2">
                                    <select class="px-3 py-1 border border-gray-300 rounded-lg text-sm">
                                        <option>Tous les statuts</option>
                                        <option>Confirmé</option>
                                        <option>En attente</option>
                                        <option>Annulé</option>
                                        <option>Terminé</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 border-b">
                                        <tr>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Réservation</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Utilisateur</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Date</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Montant</th>
                                            <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reservationsTable">
                                        <!-- Les réservations seront insérées par JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-4 flex justify-between items-center">
                                <p class="text-sm text-gray-500">Affichage de 5 réservations sur 1,248</p>
                                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                    Gérer toutes les réservations
                                </button>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>

    

    <!-- Modal Ajout/Modification Destination -->
    <div id="destinationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto fade-in">
            <div class="p-6 border-b sticky top-0 bg-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Nouvelle destination</h3>
                    <button id="closeModal" class="p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-gray-700"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <form id="destinationForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="departureCity">
                                Ville de départ <span class="text-red-500">*</span>
                            </label>
                            <select id="departureCity" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Sélectionner une ville</option>
                                <option value="Paris">Paris</option>
                                <option value="Lyon">Lyon</option>
                                <option value="Marseille">Marseille</option>
                                <option value="Bordeaux">Bordeaux</option>
                                <option value="Lille">Lille</option>
                                <option value="Toulouse">Toulouse</option>
                                <option value="Nice">Nice</option>
                                <option value="Nantes">Nantes</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="arrivalCity">
                                Ville d'arrivée <span class="text-red-500">*</span>
                            </label>
                            <select id="arrivalCity" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Sélectionner une ville</option>
                                <option value="Paris">Paris</option>
                                <option value="Lyon">Lyon</option>
                                <option value="Marseille">Marseille</option>
                                <option value="Bordeaux">Bordeaux</option>
                                <option value="Lille">Lille</option>
                                <option value="Toulouse">Toulouse</option>
                                <option value="Nice">Nice</option>
                                <option value="Nantes">Nantes</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="price">
                                Prix (€) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="price" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pl-10" placeholder="0.00" step="0.01" min="0" required>
                                <div class="absolute left-3 top-3 text-gray-500">
                                    <i class="fas fa-euro-sign"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="departureTime">
                                Heure de départ <span class="text-red-500">*</span>
                            </label>
                            <input type="time" id="departureTime" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="busType">
                                Type de bus <span class="text-red-500">*</span>
                            </label>
                            <select id="busType" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Sélectionner un type</option>
                                <option value="standard">Standard</option>
                                <option value="premium">Premium</option>
                                <option value="vip">VIP</option>
                                <option value="luxe">Luxe</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2" for="duration">
                                Durée (heures) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="duration" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pl-10" placeholder="0" min="1" max="24" required>
                                <div class="absolute left-3 top-3 text-gray-500">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="description">
                            Description (optionnel)
                        </label>
                        <textarea id="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Description du trajet, services inclus..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="imageUrl">
                            URL de l'image illustrative (optionnel)
                        </label>
                        <input type="url" id="imageUrl" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="https://example.com/image.jpg">
                        <p class="text-xs text-gray-500 mt-1">L'image doit être au format JPG, PNG ou WebP. Taille recommandée: 800x400px.</p>
                    </div>
                    
                    <!-- Aperçu de l'image -->
                    <div id="imagePreview" class="hidden">
                        <p class="text-sm font-medium text-gray-700 mb-2">Aperçu de l'image</p>
                        <div class="border border-gray-300 rounded-lg p-4 flex justify-center">
                            <img id="previewImage" class="max-w-full h-auto max-h-48 rounded" src="" alt="Aperçu de l'image">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" id="isActive" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="isActive" class="ml-2 text-sm text-gray-700">Destination active</label>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button type="button" id="cancelDestinationBtn" class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                Annuler
                            </button>
                            <button type="submit" id="saveDestinationBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                <i class="fas fa-save mr-2"></i>
                                Enregistrer la destination
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Confirmation -->
    <div id="confirmationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md fade-in">
            <div class="p-6 border-b">
                <div class="flex items-center">
                    <div id="confirmIcon" class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800" id="confirmTitle">Confirmation</h3>
                        <p class="text-gray-600 text-sm mt-1" id="confirmMessage">Êtes-vous sûr de vouloir effectuer cette action ?</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex justify-end space-x-4">
                    <button id="cancelConfirmBtn" class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <button id="confirmActionBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification de succès -->
    <div id="successNotification" class="hidden fixed top-4 right-4 p-4 bg-green-500 text-white rounded-lg shadow-lg z-40 slide-in">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3 text-xl"></i>
            <div>
                <p class="font-medium" id="successTitle">Action réussie</p>
                <p class="text-sm" id="successMessage">L'opération a été effectuée avec succès.</p>
            </div>
        </div>
    </div>
@endsection

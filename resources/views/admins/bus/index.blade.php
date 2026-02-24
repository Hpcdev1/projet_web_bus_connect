@extends('admins.app')

@section('content')

    <!-- Main Content -->
            <!-- Topbar -->
            <header class="bg-white shadow-sm p-4 sticky top-0 z-10">
                <div class="flex justify-between items-center">
                    <div class="md:hidden">
                        <button class="p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bars text-gray-700"></i>
                        </button>
                    </div>
                    
                    <div class="flex-1">
                        <h1 class="text-xl font-bold text-gray-800 md:text-2xl">Gestion des Bus</h1>
                        <p class="text-gray-600 text-sm mt-1">Gérez votre flotte de bus et leurs caractéristiques</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="relative p-2 rounded-full hover:bg-gray-100">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium">AD</span>
                            </div>
                            <span class="hidden md:inline font-medium">Admin</span>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <div class="max-w-7xl mx-auto">
                    <!-- Onglets -->
                    <div class="border-b mb-6">
                        <div class="flex space-x-4">
                            <button class="tab-button active" id="tabList">
                                <i class="fas fa-list mr-2"></i>
                                Liste des bus
                            </button>
                            <button class="tab-button" id="tabAdd">
                                <i class="fas fa-plus-circle mr-2"></i>
                                Ajouter un bus
                            </button>
                        </div>
                    </div>
                    
                    <!-- Section: Liste des bus -->
                    <div id="busListSection" class="fade-in">
                        <!-- Filtres et recherche -->
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                            <div class="relative w-full md:w-96">
                                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                <input type="text" id="searchBus" placeholder="Rechercher un bus (immatriculation, modèle...)" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="flex flex-wrap gap-3 w-full md:w-auto">
                                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all">Tous les statuts</option>
                                    <option value="active">Actifs</option>
                                    <option value="maintenance">En maintenance</option>
                                    <option value="inactive">Inactifs</option>
                                </select>
                                
                                <select id="typeFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all">Tous les types</option>
                                    <option value="standard">Standard</option>
                                    <option value="premium">Premium</option>
                                    <option value="vip">VIP</option>
                                    <option value="luxury">Luxe</option>
                                </select>
                                
                                <button id="resetFilters" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-redo-alt mr-2"></i>
                                    Réinitialiser
                                </button>
                            </div>
                        </div>
                        
                        <!-- Statistiques rapides -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Total bus</p>
                                        <p class="text-2xl font-bold">24</p>
                                    </div>
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-bus text-blue-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Bus actifs</p>
                                        <p class="text-2xl font-bold text-green-600">16</p>
                                    </div>
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-check-circle text-green-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">En maintenance</p>
                                        <p class="text-2xl font-bold text-yellow-600">5</p>
                                    </div>
                                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-tools text-yellow-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Inactifs</p>
                                        <p class="text-2xl font-bold text-red-600">3</p>
                                    </div>
                                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-ban text-red-600"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Grille des bus -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="busGrid">
                            <!-- Les bus seront insérés ici par JavaScript -->
                        </div>
                        
                        <!-- Pagination -->
                        <div class="flex justify-between items-center mt-8">
                            <p class="text-sm text-gray-600" id="paginationInfo">Affichage de 1 à 6 bus sur 24</p>
                            <div class="flex space-x-2">
                                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100 disabled:opacity-50">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="px-4 py-2 border rounded-lg bg-blue-600 text-white">1</button>
                                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">2</button>
                                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">3</button>
                                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">4</button>
                                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section: Formulaire d'ajout -->
                    <div id="busAddSection" class="hidden fade-in">
                        <div class="max-w-3xl mx-auto">
                            <div class="bg-white rounded-xl shadow-lg border p-8">
                                <div class="flex items-center mb-8">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-bus text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-800">Ajouter un nouveau bus</h2>
                                        <p class="text-gray-600 mt-1">Remplissez les informations du bus pour l'ajouter à votre flotte</p>
                                    </div>
                                </div>
                                
                                <form id="busForm" class="space-y-8">
                                    <!-- Informations générales -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                                            Informations générales
                                        </h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="immatriculation">
                                                    Immatriculation <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" id="immatriculation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="AB-123-CD" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="modele">
                                                    Modèle <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" id="modele" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Mercedes-Benz Tourismo" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="marque">
                                                    Marque <span class="text-red-500">*</span>
                                                </label>
                                                <select id="marque" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                                    <option value="">Sélectionner une marque</option>
                                                    <option value="mercedes">Mercedes-Benz</option>
                                                    <option value="volvo">Volvo</option>
                                                    <option value="scania">Scania</option>
                                                    <option value="man">MAN</option>
                                                    <option value="iveco">Iveco</option>
                                                    <option value="setra">Setra</option>
                                                    <option value="vanhool">Van Hool</option>
                                                </select>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="annee">
                                                    Année de fabrication <span class="text-red-500">*</span>
                                                </label>
                                                <input type="number" id="annee" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="2023" min="2000" max="2024" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Capacité et configuration -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-chair text-blue-600 mr-2"></i>
                                            Capacité et configuration
                                        </h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="capacite">
                                                    Capacité totale <span class="text-red-500">*</span>
                                                </label>
                                                <input type="number" id="capacite" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="53" min="20" max="70" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="etage">
                                                    Type
                                                </label>
                                                <select id="etage" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="standard">Standard (1 étage)</option>
                                                    <option value="double">Double étage</option>
                                                </select>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="classe">
                                                    Classe <span class="text-red-500">*</span>
                                                </label>
                                                <select id="classe" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                                    <option value="standard">Standard</option>
                                                    <option value="premium">Premium</option>
                                                    <option value="vip">VIP</option>
                                                    <option value="luxury">Luxe</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-6">
                                            <label class="block text-gray-700 text-sm font-medium mb-3">
                                                Configuration des sièges
                                            </label>
                                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                                <div>
                                                    <label class="block text-sm text-gray-600 mb-1">Sièges standards</label>
                                                    <input type="number" id="siegesStandard" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="45" min="0">
                                                </div>
                                                <div>
                                                    <label class="block text-sm text-gray-600 mb-1">Sièges Premium</label>
                                                    <input type="number" id="siegesPremium" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="8" min="0">
                                                </div>
                                                <div>
                                                    <label class="block text-sm text-gray-600 mb-1">Sièges VIP</label>
                                                    <input type="number" id="siegesVIP" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="4" min="0">
                                                </div>
                                                <div>
                                                    <label class="block text-sm text-gray-600 mb-1">Places PMR</label>
                                                    <input type="number" id="siegesPMR" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="2" min="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Équipements et services -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-concierge-bell text-blue-600 mr-2"></i>
                                            Équipements et services
                                        </h3>
                                        
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="wifi" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">Wi-Fi</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="climatisation" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">Climatisation</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="toilettes" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">Toilettes</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="prises" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">Prises USB</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="divertissement" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Écrans individuels</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="prise220v" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">Prise 220V</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="climatisation_individuelle" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Climatisation individuelle</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="lecteur_dvd" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Lecteur DVD</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="micro_ondes" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Micro-ondes</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="frigo" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Réfrigérateur</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="cafe" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="text-gray-700">Machine à café</span>
                                            </label>
                                            
                                            <label class="flex items-center space-x-3">
                                                <input type="checkbox" id="gps" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                                                <span class="text-gray-700">GPS</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Statut et informations supplémentaires -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-cog text-blue-600 mr-2"></i>
                                            Statut et informations
                                        </h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="statut">
                                                    Statut du bus <span class="text-red-500">*</span>
                                                </label>
                                                <select id="statut" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                                    <option value="active">Actif - En service</option>
                                                    <option value="maintenance">En maintenance</option>
                                                    <option value="inactive">Inactif - Hors service</option>
                                                </select>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="chauffeur">
                                                    Chauffeur attitré (optionnel)
                                                </label>
                                                <select id="chauffeur" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="">Non assigné</option>
                                                    <option value="1">Jean Dupont</option>
                                                    <option value="2">Marie Martin</option>
                                                    <option value="3">Pierre Bernard</option>
                                                    <option value="4">Sophie Leroy</option>
                                                </select>
                                            </div>
                                            
                                            <div class="md:col-span-2">
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="notes">
                                                    Notes supplémentaires
                                                </label>
                                                <textarea id="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Informations complémentaires sur le bus..."></textarea>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="date_maintenance">
                                                    Prochaine maintenance
                                                </label>
                                                <input type="date" id="date_maintenance" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="kilometrage">
                                                    Kilométrage actuel (km)
                                                </label>
                                                <input type="number" id="kilometrage" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="150000" min="0">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Photo du bus -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-image text-blue-600 mr-2"></i>
                                            Photo du bus
                                        </h3>
                                        
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                            <div class="mb-4">
                                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                            </div>
                                            <p class="text-gray-600 mb-2">Glissez-déposez une image ici ou</p>
                                            <label class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors cursor-pointer">
                                                <i class="fas fa-folder-open mr-2"></i>
                                                Parcourir
                                                <input type="file" class="hidden" accept="image/*">
                                            </label>
                                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF jusqu'à 10 Mo</p>
                                        </div>
                                        
                                        <div id="imagePreview" class="hidden mt-4">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Aperçu</p>
                                            <img src="" alt="Aperçu du bus" class="w-full max-w-md h-auto rounded-lg border">
                                        </div>
                                    </div>
                                    
                                    <!-- Boutons d'action -->
                                    <div class="flex justify-end space-x-4 pt-6 border-t">
                                        <button type="button" id="cancelAddBus" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                            Annuler
                                        </button>
                                        <button type="submit" id="saveBusBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                            <i class="fas fa-save mr-2"></i>
                                            Enregistrer le bus
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Détails du Bus -->
    <div id="busDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto fade-in">
            <div class="p-6 border-b sticky top-0 bg-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Détails du bus</h3>
                    <button id="closeModal" class="p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-gray-700"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-bus text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Immatriculation</p>
                        <p class="font-bold text-xl" id="modalImmatriculation">AB-123-CD</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Modèle</p>
                        <p class="font-medium" id="modalModele">Mercedes-Benz Tourismo</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Année</p>
                        <p class="font-medium" id="modalAnnee">2023</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Capacité</p>
                        <p class="font-medium" id="modalCapacite">53 places</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <span id="modalStatut" class="inline-block px-3 py-1 rounded-full text-sm font-medium badge-active">Actif</span>
                    </div>
                </div>
                
                <div class="border-t pt-6">
                    <h4 class="font-bold text-gray-800 mb-4">Équipements</h4>
                    <div class="flex flex-wrap gap-2" id="modalEquipements">
                        <span class="feature-tag"><i class="fas fa-wifi text-blue-600 mr-1"></i> Wi-Fi</span>
                        <span class="feature-tag"><i class="fas fa-wind text-blue-600 mr-1"></i> Climatisation</span>
                        <span class="feature-tag"><i class="fas fa-plug text-blue-600 mr-1"></i> Prises USB</span>
                    </div>
                </div>
                
                <div class="border-t pt-6 mt-6">
                    <h4 class="font-bold text-gray-800 mb-4">Configuration des sièges</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Sièges standard</p>
                            <p class="font-medium" id="modalStandard">45</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Sièges premium</p>
                            <p class="font-medium" id="modalPremium">8</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Sièges VIP</p>
                            <p class="font-medium" id="modalVIP">4</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Places PMR</p>
                            <p class="font-medium" id="modalPMR">2</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-t bg-gray-50 rounded-b-2xl flex justify-end space-x-4">
                <button class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier
                </button>
                <button class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div id="confirmationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md fade-in">
            <div class="p-6 border-b">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Confirmation</h3>
                        <p class="text-gray-600 text-sm mt-1" id="confirmMessage">Êtes-vous sûr de vouloir supprimer ce bus ?</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 flex justify-end space-x-4">
                <button id="cancelDelete" class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    Annuler
                </button>
                <button id="confirmDelete" class="px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors">
                    Supprimer
                </button>
            </div>
        </div>
    </div>

    <!-- Notification de succès -->
    <div id="successNotification" class="hidden fixed top-4 right-4 p-4 bg-green-500 text-white rounded-lg shadow-lg z-40 slide-in">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3 text-xl"></i>
            <div>
                <p class="font-medium" id="successTitle">Bus ajouté</p>
                <p class="text-sm" id="successMessage">Le bus a été ajouté avec succès.</p>
            </div>
        </div>
    </div>

    <script>
        // Données simulées des bus
        const busData = [
            {
                id: 1,
                immatriculation: "AB-123-CD",
                modele: "Mercedes-Benz Tourismo",
                marque: "Mercedes-Benz",
                annee: "2023",
                capacite: 53,
                classe: "VIP",
                statut: "active",
                chauffeur: "Jean Dupont",
                equipements: ["wifi", "climatisation", "toilettes", "prises"],
                siegeStandard: 45,
                siegePremium: 8,
                siegeVIP: 4,
                siegePMR: 2
            },
            {
                id: 2,
                immatriculation: "XY-456-ZT",
                modele: "Volvo 9700",
                marque: "Volvo",
                annee: "2022",
                capacite: 59,
                classe: "Premium",
                statut: "active",
                chauffeur: "Marie Martin",
                equipements: ["wifi", "climatisation", "toilettes", "prises", "divertissement"],
                siegeStandard: 51,
                siegePremium: 8,
                siegeVIP: 0,
                siegePMR: 2
            },
            {
                id: 3,
                immatriculation: "RT-789-PO",
                modele: "Scania Interlink",
                marque: "Scania",
                annee: "2021",
                capacite: 57,
                classe: "Standard",
                statut: "maintenance",
                chauffeur: null,
                equipements: ["wifi", "climatisation", "prises"],
                siegeStandard: 55,
                siegePremium: 2,
                siegeVIP: 0,
                siegePMR: 2
            },
            {
                id: 4,
                immatriculation: "FG-321-LK",
                modele: "Setra ComfortClass",
                marque: "Setra",
                annee: "2023",
                capacite: 51,
                classe: "Luxe",
                statut: "active",
                chauffeur: "Pierre Bernard",
                equipements: ["wifi", "climatisation", "toilettes", "prises", "divertissement", "prise220v", "climatisation_individuelle"],
                siegeStandard: 35,
                siegePremium: 12,
                siegeVIP: 6,
                siegePMR: 2
            },
            {
                id: 5,
                immatriculation: "HJ-654-WE",
                modele: "MAN Lion's Coach",
                marque: "MAN",
                annee: "2020",
                capacite: 55,
                classe: "Premium",
                statut: "inactive",
                chauffeur: null,
                equipements: ["wifi", "climatisation", "prises"],
                siegeStandard: 48,
                siegePremium: 7,
                siegeVIP: 0,
                siegePMR: 2
            },
            {
                id: 6,
                immatriculation: "PL-987-YU",
                modele: "Iveco Crossway",
                marque: "Iveco",
                annee: "2022",
                capacite: 49,
                classe: "Standard",
                statut: "active",
                chauffeur: "Sophie Leroy",
                equipements: ["wifi", "climatisation", "toilettes", "prises"],
                siegeStandard: 47,
                siegePremium: 2,
                siegeVIP: 0,
                siegePMR: 2
            }
        ];

        // Éléments DOM
        const tabList = document.getElementById('tabList');
        const tabAdd = document.getElementById('tabAdd');
        const busListSection = document.getElementById('busListSection');
        const busAddSection = document.getElementById('busAddSection');
        const busGrid = document.getElementById('busGrid');
        const searchBus = document.getElementById('searchBus');
        const statusFilter = document.getElementById('statusFilter');
        const typeFilter = document.getElementById('typeFilter');
        const resetFilters = document.getElementById('resetFilters');
        const paginationInfo = document.getElementById('paginationInfo');
        const busForm = document.getElementById('busForm');
        const cancelAddBus = document.getElementById('cancelAddBus');
        const successNotification = document.getElementById('successNotification');
        const busDetailsModal = document.getElementById('busDetailsModal');
        const closeModal = document.getElementById('closeModal');
        const confirmationModal = document.getElementById('confirmationModal');
        const cancelDelete = document.getElementById('cancelDelete');
        const confirmDelete = document.getElementById('confirmDelete');

        // Variables d'état
        let filteredBuses = [...busData];
        let currentDeleteId = null;

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            renderBuses();
            setupEventListeners();
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Changement d'onglet
            tabList.addEventListener('click', function() {
                tabList.classList.add('active');
                tabAdd.classList.remove('active');
                busListSection.classList.remove('hidden');
                busAddSection.classList.add('hidden');
            });
            
            tabAdd.addEventListener('click', function() {
                tabAdd.classList.add('active');
                tabList.classList.remove('active');
                busAddSection.classList.remove('hidden');
                busListSection.classList.add('hidden');
            });
            
            // Filtres
            searchBus.addEventListener('input', filterBuses);
            statusFilter.addEventListener('change', filterBuses);
            typeFilter.addEventListener('change', filterBuses);
            resetFilters.addEventListener('click', resetAllFilters);
            
            // Formulaire
            busForm.addEventListener('submit', saveBus);
            cancelAddBus.addEventListener('click', function() {
                busForm.reset();
                tabList.click();
            });
            
            // Modals
            closeModal.addEventListener('click', function() {
                busDetailsModal.classList.add('hidden');
            });
            
            cancelDelete.addEventListener('click', function() {
                confirmationModal.classList.add('hidden');
                currentDeleteId = null;
            });
            
            confirmDelete.addEventListener('click', function() {
                if (currentDeleteId) {
                    // Supprimer le bus
                    const index = busData.findIndex(b => b.id === currentDeleteId);
                    if (index !== -1) {
                        busData.splice(index, 1);
                        filteredBuses = [...busData];
                        renderBuses();
                        showNotification('Bus supprimé', 'Le bus a été supprimé avec succès.');
                    }
                }
                confirmationModal.classList.add('hidden');
            });
            
            // Fermer les modals en cliquant en dehors
            busDetailsModal.addEventListener('click', function(e) {
                if (e.target === busDetailsModal) {
                    busDetailsModal.classList.add('hidden');
                }
            });
            
            confirmationModal.addEventListener('click', function(e) {
                if (e.target === confirmationModal) {
                    confirmationModal.classList.add('hidden');
                }
            });
        }

        // Rendre les bus dans la grille
        function renderBuses() {
            busGrid.innerHTML = '';
            
            filteredBuses.forEach(bus => {
                const statusClass = bus.statut === 'active' ? 'badge-active' : 
                                   bus.statut === 'maintenance' ? 'badge-maintenance' : 'badge-inactive';
                const statusText = bus.statut === 'active' ? 'Actif' : 
                                  bus.statut === 'maintenance' ? 'Maintenance' : 'Inactif';
                
                const classeBadge = bus.classe === 'VIP' ? 'bg-purple-100 text-purple-800' :
                                   bus.classe === 'Premium' ? 'bg-blue-100 text-blue-800' :
                                   bus.classe === 'Luxe' ? 'bg-yellow-100 text-yellow-800' :
                                   'bg-gray-100 text-gray-800';
                
                const card = document.createElement('div');
                card.className = 'bus-card bg-white rounded-xl shadow-sm border overflow-hidden';
                card.innerHTML = `
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${classeBadge} ml-2">${bus.classe}</span>
                            </div>
                            <div class="flex space-x-2">
                                <button class="view-bus-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="${bus.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="edit-bus-btn p-2 text-yellow-600 hover:bg-yellow-50 rounded" data-id="${bus.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="delete-bus-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="${bus.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-bus text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">${bus.immatriculation}</p>
                                <p class="text-sm text-gray-600">${bus.modele} (${bus.annee})</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-xs text-gray-500">Capacité</p>
                                <p class="font-medium">${bus.capacite} places</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Chauffeur</p>
                                <p class="font-medium">${bus.chauffeur || 'Non assigné'}</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-1">
                            ${bus.equipements.slice(0, 3).map(eq => {
                                const icons = {
                                    wifi: '<i class="fas fa-wifi text-blue-600 text-xs"></i>',
                                    climatisation: '<i class="fas fa-wind text-blue-600 text-xs"></i>',
                                    toilettes: '<i class="fas fa-toilet text-blue-600 text-xs"></i>',
                                    prises: '<i class="fas fa-plug text-blue-600 text-xs"></i>',
                                    divertissement: '<i class="fas fa-tv text-blue-600 text-xs"></i>',
                                    prise220v: '<i class="fas fa-bolt text-blue-600 text-xs"></i>'
                                };
                                return `<span class="feature-tag text-xs">${icons[eq] || ''} ${eq.charAt(0).toUpperCase() + eq.slice(1)}</span>`;
                            }).join('')}
                            ${bus.equipements.length > 3 ? `<span class="feature-tag text-xs">+${bus.equipements.length - 3}</span>` : ''}
                        </div>
                    </div>
                `;
                busGrid.appendChild(card);
            });
            
            // Mettre à jour les informations de pagination
            paginationInfo.textContent = `Affichage de 1 à ${filteredBuses.length} bus sur ${busData.length}`;
            
            // Ajouter les écouteurs d'événements aux boutons
            document.querySelectorAll('.view-bus-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    viewBusDetails(id);
                });
            });
            
            document.querySelectorAll('.edit-bus-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    editBus(id);
                });
            });
            
            document.querySelectorAll('.delete-bus-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    deleteBus(id);
                });
            });
        }

        // Filtrer les bus
        function filterBuses() {
            const searchTerm = searchBus.value.toLowerCase();
            const statusValue = statusFilter.value;
            const typeValue = typeFilter.value;
            
            filteredBuses = busData.filter(bus => {
                // Recherche
                if (searchTerm && !bus.immatriculation.toLowerCase().includes(searchTerm) && 
                    !bus.modele.toLowerCase().includes(searchTerm) && 
                    !bus.marque.toLowerCase().includes(searchTerm)) {
                    return false;
                }
                
                // Filtre statut
                if (statusValue !== 'all' && bus.statut !== statusValue) {
                    return false;
                }
                
                // Filtre type/classe
                if (typeValue !== 'all' && bus.classe.toLowerCase() !== typeValue) {
                    return false;
                }
                
                return true;
            });
            
            renderBuses();
        }

        // Réinitialiser tous les filtres
        function resetAllFilters() {
            searchBus.value = '';
            statusFilter.value = 'all';
            typeFilter.value = 'all';
            filteredBuses = [...busData];
            renderBuses();
        }

        // Sauvegarder un bus
        function saveBus(e) {
            e.preventDefault();
            
            // Récupérer les valeurs du formulaire
            const newBus = {
                id: busData.length + 1,
                immatriculation: document.getElementById('immatriculation').value,
                modele: document.getElementById('modele').value,
                marque: document.getElementById('marque').value,
                annee: document.getElementById('annee').value,
                capacite: document.getElementById('capacite').value,
                classe: document.getElementById('classe').value,
                statut: document.getElementById('statut').value,
                chauffeur: document.getElementById('chauffeur').value || null,
                equipements: getSelectedEquipements(),
                siegeStandard: document.getElementById('siegesStandard').value,
                siegePremium: document.getElementById('siegesPremium').value,
                siegeVIP: document.getElementById('siegesVIP').value,
                siegePMR: document.getElementById('siegesPMR').value
            };
            
            // Ajouter le bus
            busData.push(newBus);
            filteredBuses = [...busData];
            
            // Afficher la notification
            showNotification('Bus ajouté', `Le bus ${newBus.immatriculation} a été ajouté avec succès.`);
            
            // Réinitialiser le formulaire et retourner à la liste
            busForm.reset();
            renderBuses();
            tabList.click();
        }

        // Récupérer les équipements sélectionnés
        function getSelectedEquipements() {
            const equipements = [];
            const checkboxes = document.querySelectorAll('#busForm input[type="checkbox"]:checked');
            checkboxes.forEach(cb => {
                equipements.push(cb.id);
            });
            return equipements;
        }

        // Voir les détails d'un bus
        function viewBusDetails(id) {
            const bus = busData.find(b => b.id === id);
            if (!bus) return;
            
            document.getElementById('modalImmatriculation').textContent = bus.immatriculation;
            document.getElementById('modalModele').textContent = bus.modele;
            document.getElementById('modalAnnee').textContent = bus.annee;
            document.getElementById('modalCapacite').textContent = bus.capacite + ' places';
            
            const statusClass = bus.statut === 'active' ? 'badge-active' : 
                               bus.statut === 'maintenance' ? 'badge-maintenance' : 'badge-inactive';
            const statusText = bus.statut === 'active' ? 'Actif' : 
                              bus.statut === 'maintenance' ? 'En maintenance' : 'Inactif';
            
            const modalStatut = document.getElementById('modalStatut');
            modalStatut.textContent = statusText;
            modalStatut.className = `inline-block px-3 py-1 rounded-full text-sm font-medium ${statusClass}`;
            
            // Équipements
            const equipementsContainer = document.getElementById('modalEquipements');
            equipementsContainer.innerHTML = '';
            
            const icons = {
                wifi: '<i class="fas fa-wifi text-blue-600 mr-1"></i> Wi-Fi',
                climatisation: '<i class="fas fa-wind text-blue-600 mr-1"></i> Climatisation',
                toilettes: '<i class="fas fa-toilet text-blue-600 mr-1"></i> Toilettes',
                prises: '<i class="fas fa-plug text-blue-600 mr-1"></i> Prises USB',
                divertissement: '<i class="fas fa-tv text-blue-600 mr-1"></i> Écrans individuels',
                prise220v: '<i class="fas fa-bolt text-blue-600 mr-1"></i> Prise 220V',
                climatisation_individuelle: '<i class="fas fa-wind text-blue-600 mr-1"></i> Clim individuelle',
                lecteur_dvd: '<i class="fas fa-compact-disc text-blue-600 mr-1"></i> Lecteur DVD',
                micro_ondes: '<i class="fas fa-microphone text-blue-600 mr-1"></i> Micro-ondes',
                frigo: '<i class="fas fa-thermometer-half text-blue-600 mr-1"></i> Réfrigérateur',
                cafe: '<i class="fas fa-mug-hot text-blue-600 mr-1"></i> Machine à café',
                gps: '<i class="fas fa-map-marker-alt text-blue-600 mr-1"></i> GPS'
            };
            
            bus.equipements.forEach(eq => {
                const span = document.createElement('span');
                span.className = 'feature-tag';
                span.innerHTML = icons[eq] || eq;
                equipementsContainer.appendChild(span);
            });
            
            // Configuration des sièges
            document.getElementById('modalStandard').textContent = bus.siegeStandard;
            document.getElementById('modalPremium').textContent = bus.siegePremium;
            document.getElementById('modalVIP').textContent = bus.siegeVIP;
            document.getElementById('modalPMR').textContent = bus.siegePMR;
            
            busDetailsModal.classList.remove('hidden');
        }

        // Éditer un bus
        function editBus(id) {
            const bus = busData.find(b => b.id === id);
            if (!bus) return;
            
            // Basculer vers l'onglet d'ajout avec les données pré-remplies
            tabAdd.click();
            
            // Remplir le formulaire avec les données du bus
            document.getElementById('immatriculation').value = bus.immatriculation;
            document.getElementById('modele').value = bus.modele;
            document.getElementById('marque').value = bus.marque;
            document.getElementById('annee').value = bus.annee;
            document.getElementById('capacite').value = bus.capacite;
            document.getElementById('classe').value = bus.classe;
            document.getElementById('statut').value = bus.statut;
            document.getElementById('chauffeur').value = bus.chauffeur || '';
            
            // Équipements
            const checkboxes = document.querySelectorAll('#busForm input[type="checkbox"]');
            checkboxes.forEach(cb => {
                cb.checked = bus.equipements.includes(cb.id);
            });
            
            // Configuration des sièges
            document.getElementById('siegesStandard').value = bus.siegeStandard || 0;
            document.getElementById('siegesPremium').value = bus.siegePremium || 0;
            document.getElementById('siegesVIP').value = bus.siegeVIP || 0;
            document.getElementById('siegesPMR').value = bus.siegePMR || 0;
            
            // Changer le titre du formulaire
            document.querySelector('#busAddSection h2').textContent = 'Modifier le bus';
        }

        // Supprimer un bus
        function deleteBus(id) {
            currentDeleteId = id;
            const bus = busData.find(b => b.id === id);
            document.getElementById('confirmMessage').textContent = `Êtes-vous sûr de vouloir supprimer le bus ${bus.immatriculation} ? Cette action est irréversible.`;
            confirmationModal.classList.remove('hidden');
        }

        // Afficher une notification de succès
        function showNotification(title, message) {
            document.getElementById('successTitle').textContent = title;
            document.getElementById('successMessage').textContent = message;
            
            successNotification.classList.remove('hidden');
            
            setTimeout(() => {
                successNotification.classList.add('hidden');
            }, 3000);
        }
    </script>
@endsection
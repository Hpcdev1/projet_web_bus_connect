@extends('admins.app')

@section('content')

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-6">
            <div class="max-w-7xl mx-auto">
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <div class="max-w-7xl mx-auto">

                    <!-- Section: Formulaire d'ajout -->
                    <div  class="fade-in">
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

@endsection
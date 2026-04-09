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
                                        <h2 class="text-2xl font-bold text-gray-800">Modifier un bus</h2>
                                        <p class="text-gray-600 mt-1">Modifiez les informations du bus</p>
                                    </div>
                                </div>
                                
                                <form  class="space-y-8" action="{{ route('admins.bus.update', $bus->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <!-- Affichage des erreurs de validation et message de succès-->
                                    <div class="w-full">
                                        @if ($errors->any())
                                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                                <strong>Erreur!</strong> Veuillez corriger les erreurs suivantes :
                                                <ul class="mt-2 list-disc list-inside">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        @if (session('success'))
                                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                                {{ session('success') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Informations générales -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                                            Informations générales
                                        </h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="modele">
                                                    Marque <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="marque" 
                                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                                        placeholder="Mercedes-Benz Tourismo"
                                                        value="{{ old('marque', $bus->marque) }}"
                                                        required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="modele">
                                                    Modèle <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="modele" 
                                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                                        placeholder="Diesel" 
                                                        value="{{ old('modele', $bus->modele) }}"
                                                        required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="annee">
                                                    Nbres de places <span class="text-red-500">*</span>
                                                </label>
                                                <input type="number" name="places" 
                                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                                        value="{{ old('places', $bus->places) }}"
                                                        required>
                                            </div>

                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="annee">
                                                    Chauffeur a Assigné  <span class="text-red-500">*</span>
                                                </label>
                                                <select name="chauffeur_id" id="" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="">Sélectionnez un chauffeur</option>
                                                    @foreach($chauffeurs as $chauffeur)
                                                        <option value="{{ $chauffeur->id }}" {{ old('chauffeur_id', $bus->chauffeur_id) == $chauffeur->id ? 'selected' : '' }}>
                                                            {{ $chauffeur->nom }} {{ $chauffeur->prenom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Boutons d'action -->
                                    <div class="flex justify-end space-x-4 pt-6 border-t">
                                        
                                        <button type="submit" id="saveBusBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                            <i class="fas fa-save mr-2"></i>
                                            Modifier le bus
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
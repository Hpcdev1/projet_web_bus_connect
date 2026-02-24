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
                        <h1 class="text-xl font-bold text-gray-800 md:text-2xl">Gestion des Chauffeurs</h1>
                        <p class="text-gray-600 text-sm mt-1">Gérez votre équipe de chauffeurs et leurs affectations</p>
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
                                Liste des chauffeurs
                            </button>
                            <button class="tab-button" id="tabAdd">
                                <i class="fas fa-user-plus mr-2"></i>
                                Ajouter un chauffeur
                            </button>
                            <button class="tab-button" id="tabSchedule">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                Planning
                            </button>
                        </div>
                    </div>
                    
                    <!-- Section: Liste des chauffeurs -->
                    <div id="driverListSection" class="fade-in">
                        <!-- Filtres et recherche -->
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                            <div class="relative w-full md:w-96">
                                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                <input type="text" id="searchDriver" placeholder="Rechercher un chauffeur (nom, prénom, téléphone...)" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="flex flex-wrap gap-3 w-full md:w-auto">
                                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all">Tous les statuts</option>
                                    <option value="active">Actifs</option>
                                    <option value="on-leave">En congés</option>
                                    <option value="training">En formation</option>
                                    <option value="inactive">Inactifs</option>
                                </select>
                                
                                <select id="experienceFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all">Toutes expériences</option>
                                    <option value="junior">Junior (< 2 ans)</option>
                                    <option value="intermediaire">Intermédiaire (2-5 ans)</option>
                                    <option value="senior">Senior (5-10 ans)</option>
                                    <option value="expert">Expert (> 10 ans)</option>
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
                                        <p class="text-sm text-gray-500">Total chauffeurs</p>
                                        <p class="text-2xl font-bold">24</p>
                                    </div>
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-id-card text-blue-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Chauffeurs actifs</p>
                                        <p class="text-2xl font-bold text-green-600">18</p>
                                    </div>
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-check-circle text-green-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">En congés</p>
                                        <p class="text-2xl font-bold text-yellow-600">3</p>
                                    </div>
                                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-umbrella-beach text-yellow-600"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg shadow-sm border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">En formation</p>
                                        <p class="text-2xl font-bold text-blue-600">3</p>
                                    </div>
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-blue-600"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Grille des chauffeurs -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" >
                            <!-- Les chauffeurs seront insérés ici par JavaScript -->
                            @if($chauffeurs->isEmpty())
                                <p class="text-center text-gray-600 col-span-full">Aucun chauffeur disponible.</p>
                            @else
                                @foreach ($chauffeurs as $chauffeur)
                                    <div class="p-5 driver-card bg-white rounded-xl shadow-sm border overflow-hidden">
                                        <div class="flex justify-between items-start mb-4">
                                            
                                            <div class="flex space-x-2">
                                                <button class="view-driver-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="1">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="edit-driver-btn p-2 text-yellow-600 hover:bg-yellow-50 rounded" data-id="1">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="delete-driver-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="1">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center mb-4">
                                            <div class="driver-avatar w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                <img src="{{ asset('storage/' . $chauffeur->photo) }}" alt="Photo de {{ $chauffeur->nom }}" class="rounded-pill">
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">{{ $chauffeur->nom }} {{ $chauffeur->prenom }}</p>
                                                <p class="text-sm text-gray-600">{{ $chauffeur->matricule }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-3 mb-4">
                                            <div>
                                                <p class="text-xs text-gray-500">Téléphone</p>
                                                <p class="text-sm font-medium">{{ $chauffeur->telephone }}</p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3 mb-4">
                                            <div>
                                                <p class="text-xs text-gray-500">Email</p>
                                                <p class="text-sm font-medium">{{ $chauffeur->email }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fas fa-bus text-gray-400 mr-1"></i>
                                                <span class="text-sm text-gray-600">${driver.busAssigne || 'Non assigné'}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        
                        <!-- Pagination -->
                        <div class="flex justify-between items-center mt-8">
                            <p class="text-sm text-gray-600" id="paginationInfo">Affichage de 1 à 6 chauffeurs sur 24</p>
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
                    <div id="driverAddSection" class="hidden fade-in">
                        <div class="max-w-4xl mx-auto">
                            <div class="bg-white rounded-xl shadow-lg border p-8">
                                <div class="flex items-center mb-8">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user-plus text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-800">Ajouter un nouveau chauffeur</h2>
                                        <p class="text-gray-600 mt-1">Remplissez les informations du chauffeur pour l'ajouter à votre équipe</p>
                                    </div>
                                </div>
                                
                                <form id="driverForm"  action="{{ route('admins.chauffeurs.index.store') }}"  method="POST" enctype="multipart/form-data" class="space-y-8">
                                    @csrf
                                    <!-- Affichage des erreurs de validation et message de succès-->
                                    <div class="w-full">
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
                                    
                                    <!-- Informations personnelles -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                                            Informations personnelles
                                        </h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="prenom">
                                                    Prénom <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="prenom" id="prenom" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Jean" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="nom">
                                                    Nom <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="nom" id="nom" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Dupont" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="email">
                                                    Adresse email <span class="text-red-500">*</span>
                                                </label>
                                                <input type="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="jean.dupont@email.com" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="telephone">
                                                    Téléphone <span class="text-red-500">*</span>
                                                </label>
                                                <input type="tel" name="telephone" id="telephone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="+33 6 12 34 56 78" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="dateNaissance">
                                                    Date de naissance <span class="text-red-500">*</span>
                                                </label>
                                                <input type="date" name="date_naissance" id="dateNaissance" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            </div>
                                            
                                            <div>
                                                <label class="block text-gray-700 text-sm font-medium mb-2" for="ville">
                                                    Ville
                                                </label>
                                                <input type="text" name="adresse" id="ville" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Paris">
                                            </div>
                                           
                                        </div>
                                    </div>
                                    
                                    <!-- Photo du chauffeur -->
                                    <div class="form-section pl-4">
                                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                            <i class="fas fa-camera text-blue-600 mr-2"></i>
                                            Photo du chauffeur
                                        </h3>
                                        
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                            <div class="mb-4">
                                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                            </div>
                                            <p class="text-gray-600 mb-2">Glissez-déposez une photo ici ou</p>
                                            <label class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors cursor-pointer">
                                                <i class="fas fa-folder-open mr-2"></i>
                                                Parcourir
                                                <input type="file" name="photo" class="hidden" accept="image/*">
                                            </label>
                                            <p class="text-xs text-gray-500 mt-2">PNG, JPG jusqu'à 5 Mo</p>
                                        </div>
                                        
                                        <div id="imagePreview" class="hidden mt-4">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Aperçu</p>
                                            <img src="" alt="Aperçu du chauffeur" class="w-32 h-32 rounded-full object-cover border-4 border-blue-100">
                                        </div>
                                    </div>
                                    
                                    <!-- Boutons d'action -->
                                    <div class="flex justify-end space-x-4 pt-6 border-t">
                                        <button type="button" id="cancelAddDriver" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                                            Annuler
                                        </button>
                                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                            <i class="fas fa-save mr-2"></i>
                                            Enregistrer le chauffeur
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

    <!-- Modal Détails du Chauffeur -->
    <div id="driverDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-30">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto fade-in">
            <div class="p-6 border-b sticky top-0 bg-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Détails du chauffeur</h3>
                    <button id="closeModal" class="p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-gray-700"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="driver-avatar w-20 h-20 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-4">
                        JD
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Matricule</p>
                        <p class="font-bold text-xl" id="modalMatricule">CHF-2023-001</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Nom complet</p>
                        <p class="font-medium" id="modalNom">Jean DUPONT</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date d'embauche</p>
                        <p class="font-medium" id="modalEmbauche">15/01/2022</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Téléphone</p>
                        <p class="font-medium" id="modalTelephone">+33 6 12 34 56 78</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium" id="modalEmail">jean.dupont@email.com</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <span id="modalStatut" class="inline-block px-3 py-1 rounded-full text-sm font-medium badge-active">Actif</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Permis</p>
                        <p class="font-medium" id="modalPermis">D (Valide jusqu'au 31/12/2025)</p>
                    </div>
                </div>
                
                <div class="border-t pt-6">
                    <h4 class="font-bold text-gray-800 mb-4">Affectation actuelle</h4>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-bus text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium" id="modalBus">Mercedes-Benz Tourismo</p>
                                <p class="text-sm text-gray-600" id="modalImmatriculation">AB-123-CD</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="border-t pt-6 mt-6">
                    <h4 class="font-bold text-gray-800 mb-4">Statistiques</h4>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600">156</p>
                            <p class="text-xs text-gray-500">Trajets effectués</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-green-600">98%</p>
                            <p class="text-xs text-gray-500">Satisfaction</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-purple-600">8</p>
                            <p class="text-xs text-gray-500">Années d'exp.</p>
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
                        <p class="text-gray-600 text-sm mt-1" id="confirmMessage">Êtes-vous sûr de vouloir supprimer ce chauffeur ?</p>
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
                <p class="font-medium" id="successTitle">Chauffeur ajouté</p>
                <p class="text-sm" id="successMessage">Le chauffeur a été ajouté avec succès.</p>
            </div>
        </div>
    </div>

    <script>
        // Données simulées des chauffeurs
        const driverData = [
            {
                id: 1,
                prenom: "Jean",
                nom: "Dupont",
                email: "jean.dupont@email.com",
                telephone: "+33 6 12 34 56 78",
                dateNaissance: "1985-03-15",
                adresse: "15 Rue de la Paix",
                ville: "Paris",
                codePostal: "75002",
                matricule: "CHF-2023-001",
                dateEmbauche: "2022-01-15",
                typePermis: "D",
                fimo: "oui",
                experience: 8,
                specialisation: "tourisme",
                numeroPermis: "12 34 56 78 901 23",
                dateValiditePermis: "2025-12-31",
                statut: "active",
                busAssigne: "AB-123-CD",
                typeContrat: "cdi",
                salaire: 2800,
                notes: "Excellent chauffeur, ponctuel et professionnel",
                trajets: 156,
                satisfaction: 98
            },
            {
                id: 2,
                prenom: "Marie",
                nom: "Martin",
                email: "marie.martin@email.com",
                telephone: "+33 6 23 45 67 89",
                dateNaissance: "1990-07-22",
                adresse: "8 Boulevard Haussmann",
                ville: "Lyon",
                codePostal: "69002",
                matricule: "CHF-2023-002",
                dateEmbauche: "2022-03-10",
                typePermis: "DE",
                fimo: "oui",
                experience: 5,
                specialisation: "lignes-regulieres",
                numeroPermis: "23 45 67 89 012 34",
                dateValiditePermis: "2026-06-30",
                statut: "active",
                busAssigne: "XY-456-ZT",
                typeContrat: "cdi",
                salaire: 2600,
                notes: "Très bonne conduite, appréciée des clients",
                trajets: 128,
                satisfaction: 100
            },
            {
                id: 3,
                prenom: "Pierre",
                nom: "Bernard",
                email: "pierre.bernard@email.com",
                telephone: "+33 6 34 56 78 90",
                dateNaissance: "1978-11-03",
                adresse: "25 Rue de la République",
                ville: "Marseille",
                codePostal: "13001",
                matricule: "CHF-2022-045",
                dateEmbauche: "2022-06-20",
                typePermis: "D",
                fimo: "oui",
                experience: 12,
                specialisation: "international",
                numeroPermis: "34 56 78 90 123 45",
                dateValiditePermis: "2024-09-30",
                statut: "on-leave",
                busAssigne: null,
                typeContrat: "cdi",
                salaire: 3200,
                notes: "Expert en conduite internationale",
                trajets: 245,
                satisfaction: 95
            },
            {
                id: 4,
                prenom: "Sophie",
                nom: "Leroy",
                email: "sophie.leroy@email.com",
                telephone: "+33 6 45 67 89 01",
                dateNaissance: "1988-09-12",
                adresse: "12 Avenue Jean Médecin",
                ville: "Nice",
                codePostal: "06000",
                matricule: "CHF-2023-018",
                dateEmbauche: "2023-02-05",
                typePermis: "D1",
                fimo: "oui",
                experience: 3,
                specialisation: "scolaire",
                numeroPermis: "45 67 89 01 234 56",
                dateValiditePermis: "2025-03-31",
                statut: "active",
                busAssigne: "FG-321-LK",
                typeContrat: "cdi",
                salaire: 2400,
                notes: "Spécialiste du transport scolaire",
                trajets: 75,
                satisfaction: 97
            },
            {
                id: 5,
                prenom: "Thomas",
                nom: "Petit",
                email: "thomas.petit@email.com",
                telephone: "+33 6 56 78 90 12",
                dateNaissance: "1992-05-28",
                adresse: "5 Rue Sainte-Catherine",
                ville: "Bordeaux",
                codePostal: "33000",
                matricule: "CHF-2023-032",
                dateEmbauche: "2023-05-15",
                typePermis: "D",
                fimo: "expire",
                experience: 2,
                specialisation: "vip",
                numeroPermis: "56 78 90 12 345 67",
                dateValiditePermis: "2024-12-31",
                statut: "training",
                busAssigne: null,
                typeContrat: "cdd",
                salaire: 2200,
                notes: "En formation FIMO",
                trajets: 42,
                satisfaction: 96
            },
            {
                id: 6,
                prenom: "Isabelle",
                nom: "Moreau",
                email: "isabelle.moreau@email.com",
                telephone: "+33 6 67 89 01 23",
                dateNaissance: "1982-12-17",
                adresse: "18 Rue Nationale",
                ville: "Lille",
                codePostal: "59000",
                matricule: "CHF-2022-089",
                dateEmbauche: "2022-09-01",
                typePermis: "DE",
                fimo: "oui",
                experience: 10,
                specialisation: "tourisme",
                numeroPermis: "67 89 01 234 56 78",
                dateValiditePermis: "2026-11-30",
                statut: "active",
                busAssigne: "PL-987-YU",
                typeContrat: "cdi",
                salaire: 2900,
                notes: "Excellente pour les circuits touristiques",
                trajets: 182,
                satisfaction: 99
            }
        ];

        // Éléments DOM
        const tabList = document.getElementById('tabList');
        const tabAdd = document.getElementById('tabAdd');
        const tabSchedule = document.getElementById('tabSchedule');
        const driverListSection = document.getElementById('driverListSection');
        const driverAddSection = document.getElementById('driverAddSection');
        const scheduleSection = document.getElementById('scheduleSection');
        const driverGrid = document.getElementById('driverGrid');
        const searchDriver = document.getElementById('searchDriver');
        const statusFilter = document.getElementById('statusFilter');
        const experienceFilter = document.getElementById('experienceFilter');
        const resetFilters = document.getElementById('resetFilters');
        const paginationInfo = document.getElementById('paginationInfo');
        const driverForm = document.getElementById('driverForm');
        const cancelAddDriver = document.getElementById('cancelAddDriver');
        const successNotification = document.getElementById('successNotification');
        const driverDetailsModal = document.getElementById('driverDetailsModal');
        const closeModal = document.getElementById('closeModal');
        const confirmationModal = document.getElementById('confirmationModal');
        const cancelDelete = document.getElementById('cancelDelete');
        const confirmDelete = document.getElementById('confirmDelete');

        // Variables d'état
        let filteredDrivers = [...driverData];
        let currentDeleteId = null;

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            renderDrivers();
            setupEventListeners();
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Changement d'onglet
            tabList.addEventListener('click', function() {
                tabList.classList.add('active');
                tabAdd.classList.remove('active');
                tabSchedule.classList.remove('active');
                driverListSection.classList.remove('hidden');
                driverAddSection.classList.add('hidden');
                scheduleSection.classList.add('hidden');
            });
            
            tabAdd.addEventListener('click', function() {
                tabAdd.classList.add('active');
                tabList.classList.remove('active');
                tabSchedule.classList.remove('active');
                driverAddSection.classList.remove('hidden');
                driverListSection.classList.add('hidden');
                scheduleSection.classList.add('hidden');
            });
            
            tabSchedule.addEventListener('click', function() {
                tabSchedule.classList.add('active');
                tabList.classList.remove('active');
                tabAdd.classList.remove('active');
                scheduleSection.classList.remove('hidden');
                driverListSection.classList.add('hidden');
                driverAddSection.classList.add('hidden');
            });
            
            // Filtres
            searchDriver.addEventListener('input', filterDrivers);
            statusFilter.addEventListener('change', filterDrivers);
            experienceFilter.addEventListener('change', filterDrivers);
            resetFilters.addEventListener('click', resetAllFilters);
            
            // Formulaire
            driverForm.addEventListener('submit', saveDriver);
            cancelAddDriver.addEventListener('click', function() {
                driverForm.reset();
                tabList.click();
            });
            
            // Modals
            closeModal.addEventListener('click', function() {
                driverDetailsModal.classList.add('hidden');
            });
            
            cancelDelete.addEventListener('click', function() {
                confirmationModal.classList.add('hidden');
                currentDeleteId = null;
            });
            
            confirmDelete.addEventListener('click', function() {
                if (currentDeleteId) {
                    // Supprimer le chauffeur
                    const index = driverData.findIndex(d => d.id === currentDeleteId);
                    if (index !== -1) {
                        driverData.splice(index, 1);
                        filteredDrivers = [...driverData];
                        renderDrivers();
                        showNotification('Chauffeur supprimé', 'Le chauffeur a été supprimé avec succès.');
                    }
                }
                confirmationModal.classList.add('hidden');
            });
            
            // Fermer les modals en cliquant en dehors
            driverDetailsModal.addEventListener('click', function(e) {
                if (e.target === driverDetailsModal) {
                    driverDetailsModal.classList.add('hidden');
                }
            });
            
            confirmationModal.addEventListener('click', function(e) {
                if (e.target === confirmationModal) {
                    confirmationModal.classList.add('hidden');
                }
            });
        }

        // Rendre les chauffeurs dans la grille
        function renderDrivers() {
            driverGrid.innerHTML = '';
            
            filteredDrivers.forEach(driver => {
                const statusClass = driver.statut === 'active' ? 'badge-active' : 
                                   driver.statut === 'on-leave' ? 'badge-on-leave' :
                                   driver.statut === 'training' ? 'badge-training' : 'badge-inactive';
                const statusText = driver.statut === 'active' ? 'Actif' : 
                                  driver.statut === 'on-leave' ? 'En congés' :
                                  driver.statut === 'training' ? 'En formation' : 'Inactif';
                
                const initials = driver.prenom.charAt(0) + driver.nom.charAt(0);
                
                const card = document.createElement('div');
                card.className = 'driver-card bg-white rounded-xl shadow-sm border overflow-hidden';
                card.innerHTML = `
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
                            </div>
                            <div class="flex space-x-2">
                                <button class="view-driver-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="${driver.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="edit-driver-btn p-2 text-yellow-600 hover:bg-yellow-50 rounded" data-id="${driver.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="delete-driver-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="${driver.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center mb-4">
                            <div class="driver-avatar w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                ${initials}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">${driver.prenom} ${driver.nom}</p>
                                <p class="text-sm text-gray-600">${driver.matricule}</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-xs text-gray-500">Téléphone</p>
                                <p class="text-sm font-medium">${driver.telephone}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Expérience</p>
                                <p class="text-sm font-medium">${driver.experience} ans</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-bus text-gray-400 mr-1"></i>
                                <span class="text-sm text-gray-600">${driver.busAssigne || 'Non assigné'}</span>
                            </div>
                            <div class="rating-stars">
                                ${getStars(driver.satisfaction)}
                            </div>
                        </div>
                    </div>
                `;
                driverGrid.appendChild(card);
            });
            
            // Mettre à jour les informations de pagination
            paginationInfo.textContent = `Affichage de 1 à ${filteredDrivers.length} chauffeurs sur ${driverData.length}`;
            
            // Ajouter les écouteurs d'événements aux boutons
            document.querySelectorAll('.view-driver-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    viewDriverDetails(id);
                });
            });
            
            document.querySelectorAll('.edit-driver-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    editDriver(id);
                });
            });
            
            document.querySelectorAll('.delete-driver-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    deleteDriver(id);
                });
            });
        }

        // Générer les étoiles de satisfaction
        function getStars(satisfaction) {
            const fullStars = Math.floor(satisfaction / 20);
            const halfStar = satisfaction % 20 >= 10 ? 1 : 0;
            let stars = '';
            
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fas fa-star"></i>';
            }
            if (halfStar) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            }
            return stars;
        }

        // Filtrer les chauffeurs
        function filterDrivers() {
            const searchTerm = searchDriver.value.toLowerCase();
            const statusValue = statusFilter.value;
            const experienceValue = experienceFilter.value;
            
            filteredDrivers = driverData.filter(driver => {
                // Recherche
                if (searchTerm && !driver.prenom.toLowerCase().includes(searchTerm) && 
                    !driver.nom.toLowerCase().includes(searchTerm) && 
                    !driver.telephone.includes(searchTerm) &&
                    !driver.matricule.toLowerCase().includes(searchTerm)) {
                    return false;
                }
                
                // Filtre statut
                if (statusValue !== 'all' && driver.statut !== statusValue) {
                    return false;
                }
                
                // Filtre expérience
                if (experienceValue !== 'all') {
                    if (experienceValue === 'junior' && driver.experience >= 2) return false;
                    if (experienceValue === 'intermediaire' && (driver.experience < 2 || driver.experience > 5)) return false;
                    if (experienceValue === 'senior' && (driver.experience < 5 || driver.experience > 10)) return false;
                    if (experienceValue === 'expert' && driver.experience < 10) return false;
                }
                
                return true;
            });
            
            renderDrivers();
        }

        // Réinitialiser tous les filtres
        function resetAllFilters() {
            searchDriver.value = '';
            statusFilter.value = 'all';
            experienceFilter.value = 'all';
            filteredDrivers = [...driverData];
            renderDrivers();
        }

        // Sauvegarder un chauffeur
        function saveDriver(e) {
            e.preventDefault();
            
            // Récupérer les valeurs du formulaire
            const newDriver = {
                id: driverData.length + 1,
                prenom: document.getElementById('prenom').value,
                nom: document.getElementById('nom').value,
                email: document.getElementById('email').value,
                telephone: document.getElementById('telephone').value,
                dateNaissance: document.getElementById('dateNaissance').value,
                ville: document.getElementById('ville').value,
                adresse: document.getElementById('adresse').value,
                codePostal: document.getElementById('codePostal').value,
                matricule: document.getElementById('matricule').value,
                dateEmbauche: document.getElementById('dateEmbauche').value,
                typePermis: document.getElementById('typePermis').value,
                fimo: document.getElementById('fimo').value,
                experience: document.getElementById('experience').value,
                specialisation: document.getElementById('specialisation').value,
                numeroPermis: document.getElementById('numeroPermis').value,
                dateValiditePermis: document.getElementById('dateValiditePermis').value,
                statut: document.getElementById('statut').value,
                typeContrat: document.getElementById('typeContrat').value,
                salaire: document.getElementById('salaire').value,
                notes: document.getElementById('notes').value,
                busAssigne: document.getElementById('busAssigne').value || null,
                trajets: 0,
                satisfaction: 0
            };
            
            // Ajouter le chauffeur
            driverData.push(newDriver);
            filteredDrivers = [...driverData];
            
            // Afficher la notification
            showNotification('Chauffeur ajouté', `Le chauffeur ${newDriver.prenom} ${newDriver.nom} a été ajouté avec succès.`);
            
            // Réinitialiser le formulaire et retourner à la liste
            driverForm.reset();
            renderDrivers();
            tabList.click();
        }

        // Voir les détails d'un chauffeur
        function viewDriverDetails(id) {
            const driver = driverData.find(d => d.id === id);
            if (!driver) return;
            
            document.getElementById('modalMatricule').textContent = driver.matricule;
            document.getElementById('modalNom').textContent = `${driver.prenom} ${driver.nom.toUpperCase()}`;
            document.getElementById('modalEmbauche').textContent = formatDate(driver.dateEmbauche);
            document.getElementById('modalTelephone').textContent = driver.telephone;
            document.getElementById('modalEmail').textContent = driver.email;
            
            const statusClass = driver.statut === 'active' ? 'badge-active' : 
                               driver.statut === 'on-leave' ? 'badge-on-leave' :
                               driver.statut === 'training' ? 'badge-training' : 'badge-inactive';
            const statusText = driver.statut === 'active' ? 'Actif' : 
                              driver.statut === 'on-leave' ? 'En congés' :
                              driver.statut === 'training' ? 'En formation' : 'Inactif';
            
            const modalStatut = document.getElementById('modalStatut');
            modalStatut.textContent = statusText;
            modalStatut.className = `inline-block px-3 py-1 rounded-full text-sm font-medium ${statusClass}`;
            
            document.getElementById('modalPermis').textContent = `${driver.typePermis} (Valide jusqu'au ${formatDate(driver.dateValiditePermis)})`;
            document.getElementById('modalBus').textContent = driver.busAssigne ? 'Bus assigné' : 'Aucun bus assigné';
            document.getElementById('modalImmatriculation').textContent = driver.busAssigne || 'Non assigné';
            
            driverDetailsModal.classList.remove('hidden');
        }

        // Éditer un chauffeur
        function editDriver(id) {
            const driver = driverData.find(d => d.id === id);
            if (!driver) return;
            
            // Basculer vers l'onglet d'ajout avec les données pré-remplies
            tabAdd.click();
            
            // Remplir le formulaire avec les données du chauffeur
            document.getElementById('prenom').value = driver.prenom;
            document.getElementById('nom').value = driver.nom;
            document.getElementById('email').value = driver.email;
            document.getElementById('telephone').value = driver.telephone;
            document.getElementById('dateNaissance').value = driver.dateNaissance;
            document.getElementById('ville').value = driver.ville || '';
            document.getElementById('adresse').value = driver.adresse || '';
            document.getElementById('codePostal').value = driver.codePostal || '';
            document.getElementById('matricule').value = driver.matricule;
            document.getElementById('dateEmbauche').value = driver.dateEmbauche;
            document.getElementById('typePermis').value = driver.typePermis;
            document.getElementById('fimo').value = driver.fimo;
            document.getElementById('experience').value = driver.experience;
            document.getElementById('specialisation').value = driver.specialisation || '';
            document.getElementById('numeroPermis').value = driver.numeroPermis;
            document.getElementById('dateValiditePermis').value = driver.dateValiditePermis;
            document.getElementById('statut').value = driver.statut;
            document.getElementById('typeContrat').value = driver.typeContrat || 'cdi';
            document.getElementById('salaire').value = driver.salaire || '';
            document.getElementById('notes').value = driver.notes || '';
            
            // Changer le titre du formulaire
            document.querySelector('#driverAddSection h2').textContent = 'Modifier le chauffeur';
        }

        // Supprimer un chauffeur
        function deleteDriver(id) {
            currentDeleteId = id;
            const driver = driverData.find(d => d.id === id);
            document.getElementById('confirmMessage').textContent = `Êtes-vous sûr de vouloir supprimer le chauffeur ${driver.prenom} ${driver.nom} ? Cette action est irréversible.`;
            confirmationModal.classList.remove('hidden');
        }

        // Formater une date
        function formatDate(dateString) {
            const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('fr-FR', options);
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
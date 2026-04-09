@extends('admins.app')

@section('content')

            
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6 bg-white rounded-lg">
                <div class="max-w-7xl mx-auto">
                    <!-- Onglets -->
                    <div class="flex justify-between mb-6">
                        <div class="bg-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h1 class="text-3xl font-bold">Gestion des chauffeurs</h1>
                                    <p class="text-sm text-gray-500">Liste de tous les chauffeurs</p>
                                </div>
                            </div>
                        </div>
                        
                        
                        <div class="bg-white">
                            <a href="{{ route('admins.chauffeurs.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-user-plus mr-2"></i>
                                Ajouter un chauffeur
                            </a>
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
                                
                            </div>
                        </div>
                        
                        <!-- Statistiques rapides -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-gray-100 rounded-lg shadow-sm border p-4">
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
                            
                            <div class="bg-gray-100 rounded-lg shadow-sm border p-4">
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
                            
                            <div class="bg-gray-100 rounded-lg shadow-sm border p-4">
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
                            
                            <div class="bg-gray-100 rounded-lg shadow-sm border p-4">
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
                                                <button 
                                                    type="button"
                                                    class="edit-driver-btn p-2 text-yellow-600 hover:bg-yellow-50 rounded"
                                                    data-id="{{ $chauffeur->id }}"
                                                    data-nom="{{ $chauffeur->nom }}"
                                                    data-prenom="{{ $chauffeur->prenom }}"
                                                    data-email="{{ $chauffeur->email }}"
                                                    data-telephone="{{ $chauffeur->telephone }}"
                                                    data-date_naissance="{{ $chauffeur->date_naissance }}"
                                                    data-adresse="{{ $chauffeur->adresse }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <!-- bouton de suppression -->
                                                <form action="{{ route('admins.chauffeurs.delete', $chauffeur->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce chauffeur ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                        <button class="delete-driver-btn p-2 text-red-600 hover:bg-red-50 rounded" >
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                </form>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center mb-4">
                                            <div class="driver-avatar w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                <img src="{{ asset('storage/' . $chauffeur->photo) }}" alt="Photo de {{ $chauffeur->nom }}" class="rounded-full w-full h-full object-cover">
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
                            
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <div id="editDriverModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
        <div class="bg-white p-6 rounded-lg w-full max-w-md">
            <h2 class="text-lg font-bold mb-4">Modifier le chauffeur</h2>

            <form  id="editDriverForm"  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" id="driver_id" name="id">

                <input type="text" id="nom" name="nom" class="w-full mb-2 border p-2 rounded">
                <input type="text" id="prenom" name="prenom" placeholder="Prénom" class="w-full mb-2 border p-2 rounded">
                <input type="email" id="email" name="email" placeholder="Email" class="w-full mb-2 border p-2 rounded">
                <input type="text" id="telephone" name="telephone" placeholder="Téléphone" class="w-full mb-2 border p-2 rounded">
                <input type="date" id="date_naissance" name="date_naissance" class="w-full mb-2 border p-2 rounded">
                <input type="text" id="adresse" name="adresse" placeholder="Adresse" class="w-full mb-2 border p-2 rounded">
                <input type="file"  name="photo"  class="w-full mb-2 border p-2 rounded">
                <div class="flex justify-end space-x-2">
                    <button type="button" id="closeModal" class="px-4 py-2 bg-gray-300 rounded">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editDriverModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h2 class="text-lg font-bold mb-4">Modifier le chauffeur</h2>

        <form id="editDriverForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" id="driver_id" name="id">

            <input type="text" id="nom" name="nom" class="w-full mb-2 border p-2 rounded" required>
            <input type="text" id="prenom" name="prenom" class="w-full mb-2 border p-2 rounded" required>
            <input type="email" id="email" name="email" class="w-full mb-2 border p-2 rounded" required>
            <input type="text" id="telephone" name="telephone" class="w-full mb-2 border p-2 rounded" required>
            <input type="date" id="date_naissance" name="date_naissance" class="w-full mb-2 border p-2 rounded" required>
            <input type="text" id="adresse" name="adresse" class="w-full mb-2 border p-2 rounded" required>

            <input type="file" name="photo" class="w-full mb-2 border p-2 rounded">

            <div class="flex justify-end space-x-2">
                <button type="button" id="closeModal" class="px-4 py-2 bg-gray-300 rounded">Annuler</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Ouvrir modal + remplir champs
    document.querySelectorAll('.edit-driver-btn').forEach(button => {
        button.addEventListener('click', function () {

            let id = this.dataset.id;

            document.getElementById('driver_id').value = id;
            document.getElementById('nom').value = this.dataset.nom || '';
            document.getElementById('prenom').value = this.dataset.prenom || '';
            document.getElementById('email').value = this.dataset.email || '';
            document.getElementById('telephone').value = this.dataset.telephone || '';
            document.getElementById('date_naissance').value = this.dataset.date_naissance || '';
            document.getElementById('adresse').value = this.dataset.adresse || '';

            // route dynamique Laravel
            document.getElementById('editDriverForm').action = "/admins/chauffeurs/" + id;

            // afficher modal
            document.getElementById('editDriverModal').classList.remove('hidden');
            document.getElementById('editDriverModal').classList.add('flex');
        });
    });

    // fermer modal
    document.getElementById('closeModal').addEventListener('click', function () {
        document.getElementById('editDriverModal').classList.add('hidden');
    });

});

   
    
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

    </script>
@endsection
@extends('admins.app')

@section('content')

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-6 bg-white rounded-lg">
            <div class="max-w-7xl mx-auto">

            <div class="flex justify-between mb-6">
                <div class="bg-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold">Gestion des Bus</h1>
                            <p class="text-sm text-gray-500">Liste de tous les bus</p>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-white">
                    <a href="{{ route('admins.bus.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>
                        Ajouter un bus
                    </a>
                </div>
            </div>
            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-6">
                <div class="max-w-7xl mx-auto">

                    <!-- Section: Liste des bus -->
                    <div  class="fade-in">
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

                        <!-- message de succès -->
                        @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <!-- Grille des bus -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" >
                            @if($bus->isEmpty())
                                <p class="text-center text-gray-500 col-span-full">Aucun bus trouvé.</p>
                            @else
                                @foreach($bus as $bus)
                                    <div class="p-5 bus-card bg-[#f3f4f6] rounded-xl shadow-sm border overflow-hidden">
                                        <div class="flex justify-between items-start mb-4">
                                            <div class="flex space-x-2">
                                                
                                                <a href="{{ route('admins.bus.edit', $bus->id) }}" class="edit-bus-btn p-2 text-yellow-600 hover:bg-yellow-50 rounded" >
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admins.bus.delete', $bus->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce bus ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                        <button type="submit" class="delete-bus-btn p-2 text-red-600 hover:bg-red-50 rounded">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                </form>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center mb-4">
                                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-bus text-blue-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">{{ $bus->matricule }}</p>
                                                <div class="grid grid-cols-2 gap-2 mb-4">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-3 mb-4">
                                            <div>
                                                <p class="text-xs text-gray-500">Modèle</p>
                                                <p class="font-medium">{{  $bus->modele }} </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">Marque</p>
                                                <p class="font-medium">{{ $bus->marque }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">Capacité</p>
                                                <p class="font-medium">{{  $bus->places }} places</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">Chauffeur</p>
                                                <p class="font-medium">{{ $bus->chauffeur->nom .' '. $bus->chauffeur->prenom ?? 'Non assigné' }}</p>
                                            </div>
                                        </div>
                                        

                                    </div>
                                @endforeach
                            @endif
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

                </div>
            </main>
        </div>
    </div>


    <script>

    </script>
@endsection
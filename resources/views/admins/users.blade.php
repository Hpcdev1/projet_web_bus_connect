@extends('admins.app')

@section('content')
    <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            
            <main class="flex-1 p-4 md:p-6 overflow-y-auto custom-scrollbar">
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
            </main>
        </div>
@endsection
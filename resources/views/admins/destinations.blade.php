@extends('admins.app')

@section('content')
    <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <main class="flex-1 p-4 md:p-6 overflow-y-auto custom-scrollbar">
            <!-- SECTION 3: Gestion des destinations -->
                <section id="destinations">
                    <div class="bg-white rounded-xl shadow-sm border p-6 h-full card-hover">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold text-gray-800">Gestion des destinations</h2>
                            <button id="addDestinationBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Nouvelle destination
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Trajet</th>
                                        <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Prix</th>
                                        <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Horaires</th>
                                        <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Statut</th>
                                        <th class="py-3 px-4 text-left font-semibold text-gray-700 text-sm">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="destinationsTable">
                                    <!-- Les destinations seront insérées par JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <p class="text-sm text-gray-500">Affichage de 8 destinations sur 18</p>
                            <div class="flex justify-center space-x-2 mt-2">
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">1</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">2</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">3</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
@endsection
@extends('admins.app')

@section('content')
    <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            
            <main class="flex-1 p-4 md:p-6 overflow-y-auto custom-scrollbar">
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
            </main>
        </div>
@endsection
@extends('admins.app')

@section('content')
<!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <main class="flex-1 p-4 md:p-6 overflow-y-auto custom-scrollbar">
            <!-- SECTION 3: Gestion des destinations -->
                <!--  Ajout/Modification Destination -->
                <div  class="  bg-opacity-50 flex items-center justify-center p-4 z-30">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl ">
                        <div class="p-6 border-b sticky top-0 bg-white">
                            <div class="flex justify-between items-center">
                                <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Modification de la ligne {{ $destination->ville_depart }} → {{ $destination->ville_arrivee }}</h3> 
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <form id="destinationForm" class="space-y-6" method="post" action="{{ route('admins.destinations.update', $destination) }}">
                                @csrf
                                @method('PUT')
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
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="departureCity">
                                            Ville de départ <span class="text-red-500">*</span>
                                        </label>
                                        <select id="departureCity" name="ville_depart" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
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
                                        <select id="arrivalCity" name="ville_arrivee" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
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
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="departureTime">
                                            Heure de départ <span class="text-red-500">*</span>
                                        </label>
                                        <input type="time" name="heures_depart" value="{{ old('heures_depart', $destination->heures_depart) }}" id="departureTime" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>

                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="departureTime">
                                            Heure d'arrivée <span class="text-red-500">*</span>
                                        </label>
                                        <input type="time" name="heures_arrivee" value="{{ old('heures_arrivee', $destination->heures_arrivee) }}" id="departureTime" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>

                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="price">
                                            Prix (FCFA) <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="prix" value="{{ old('prix', $destination->prix) }}" id="price" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pl-10" placeholder="0.00" step="0.01" min="0" required>
                                            <div class="absolute left-3 top-3 text-gray-500">
                                                <i class="fa-solid fa-franc-sign"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-700 text-sm font-medium mb-2" for="duration">
                                            Durée (heures) <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="duree" value="{{ old('duree', $destination->duree) }}" id="duration" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pl-10" placeholder="0" min="1" max="24" required>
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
                                    <textarea id="description" name="description" value="{{ old('description', $destination->description) }}" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Description du trajet, services inclus..."></textarea>
                                </div>
                                

                                
                                <div class="flex items-center justify-between">
                                    
                                    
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
            </main>
        </div>
@endsection
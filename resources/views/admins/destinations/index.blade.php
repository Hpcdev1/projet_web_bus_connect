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
                            <a href="{{ route('admins.destinations.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Nouvelle destination
                            </a>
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
                                    @if($destinations->isEmpty())
                                        <p class="text-center">Aucune destination disponible.</p>
                                    @else
                                        @foreach ($destinations as $destination)
                                            <tr>
                                                <td class="py-3 px-4">
                                                    <p class="font-medium">{{ $destination->ville_depart }} → {{ $destination->ville_arrivee }}</p>
                                                    <p class="text-xs text-gray-500">Bus • {{ $destination->duree }}h</p>
                                                </td>
                                                <td class="py-3 px-4">
                                                    <p class="font-bold text-blue-600">{{ $destination->prix }}€</p>
                                                </td>
                                                <td class="py-3 px-4">
                                                    <p class="font-medium">{{ $destination->heures_depart }} → {{ $destination->heures_arrivee }}</p>
                                                </td>
                                                <td class="py-3 px-4">
                                                    @if ($destination->status)
                                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Actif
                                                        </span>
                                                    @else
                                                        <span class="text-red-600 font-semibold">
                                                            Bloqué
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-3 px-4">
                                                    <div class="flex space-x-2">
                                                        <button class="edit-destination-btn p-2 text-blue-600 hover:bg-blue-50 rounded" data-id="{{ $destination->id }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                        @if($destination->status)
                                                            <form action="{{ route('admins.destinations.block', $destination) }}" method="post"
                                                                onsubmit="return confirm('Etes-vous sûr de vouloir bloquer cette destinations ?');"
                                                                class="inline">
                                                                @csrf
                                                                @method('patch')
                                                                    <button class="toggle-destination-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="{{ $destination->id }}" data-status="{{ $destination->status }}">
                                                                        <i class="fas fa-power-off"></i>
                                                                    </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('admins.destinations.unblock', $destination) }}" method="post"
                                                                onsubmit="return confirm('Etes-vous sûr de vouloir débloquer cette destinations ?');"
                                                                class="inline">
                                                                @csrf
                                                                @method('patch')
                                                                    <button class="toggle-destination-btn p-2 text-green-600 hover:bg-green-50 rounded" data-id="{{ $destination->id }}" data-status="{{ $destination->status }}">
                                                                        <i class="fas fa-power-off"></i>
                                                                    </button>
                                                            </form>
                                                        @endif

                                                        <form action="{{ route('admins.destinations.delete', $destination) }}" 
                                                            method="POST"
                                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette destination ? Cette action est irréversible.');"
                                                            class="inline">
                                                            @csrf 
                                                            @method('delete')
                                                                <button class="delete-destination-btn p-2 text-red-600 hover:bg-red-50 rounded" data-id="{{ $destination->id }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                        @endforeach
                                        
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 text-center ">
                            @if(!$destinations->isEmpty())
                                <div class="border-t border-gray-200 p-4 flex justify-center">
                                    <div class="flex items-center justify-between text-sm text-gray-600">
                                        <div>
                                            Affichage de <span class="font-medium">1</span> à <span class="font-medium">{{ count($destinations) }}</span> 
                                            sur <span class="font-medium">{{ count($destinations) }}</span> destinations
                                        </div>
                                    </div>
                                </div>
                                @endif
                        </div>
                    </div>
                </section>
            </main>
        </div>
@endsection
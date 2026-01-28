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
                                    @if($users->isEmpty())
                                        <p class="text-center">Aucun utilisateur disponible.</p>
                                    @else
                                        @foreach ($users as $user)
                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="py-3 px-4">
                                                    <div class="flex items-center">
                                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                            <span class="text-blue-600 text-xs font-medium">
                                                                <img
                                                                    height="50" width="50"
                                                                    src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('images/avatar/avatar.webp') }}"
                                                                    alt="{{ $user->first_name }} {{ $user->last_name }}"
                                                                    class=" rounded-full object-cover"
                                                                />

                                                            </span>
                                                        </div>
                                                        <div>
                                                            <p class="font-medium">{{ $user->first_name }} {{ $user->last_name }}</p>
                                                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3 px-4">
                                                    <p class="text-sm text-gray-600">{{ $user->created_at->format('d M Y') }}</p>
                                                </td>
                                                <td class="py-3 px-4">
                                                    <p class="font-medium text-gray-800">
                                                        @if($user->reservations_count)
                                                            {{ $user->reservations_count }} Réservation{{ $user->reservations_count > 1 ? 's' : '' }}
                                                        @else
                                                            Aucune réservation
                                                        @endif
                                                    </p>
                                                </td>
                                                <td class="py-3 px-4">
                                                    @if ($user->status)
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
                                                        @if($user->status)
                                                            <form action="{{ route('admins.users.block', $user) }}" method="post"
                                                                onsubmit="return confirm('Etes-vous sûr de vouloir bloquer cet utilisateur ?');"
                                                                class="inline">
                                                                @csrf
                                                                @method('patch')
                                                                    <!-- Disable button for superadmin  -->
                                                                    @if ($user->role === 'admin')
                                                                        <button disabled class="toggle-user-btn p-2 text-gray-400 cursor-not-allowed rounded "  data-id="{{ $user->id }}" data-status="{{ $user->is_active }}">
                                                                            <i class="fas fa-power-off"></i>
                                                                        </button>
                                                                    @else
                                                                        <button class="toggle-user-btn p-2 text-red-600 hover:bg-red-50 rounded "  data-id="{{ $user->id }}" data-status="{{ $user->is_active }}">
                                                                            <i class="fas fa-power-off"></i>
                                                                        </button>
                                                                    @endif
                                                            </form>
                                                        @else
                                                            <form action="{{ route('admins.users.unblock', $user) }}" method="post"
                                                                onsubmit="return confirm('Etes-vous sûr de vouloir désactiver cet utilisateur ?');"
                                                                class="inline">
                                                                @csrf
                                                                @method('patch')
                                                                    <button class="toggle-user-btn p-2 text-green-600 hover:bg-green-50 rounded" data-id="{{ $user->id }}" data-status="{{ $user->is_active }}">
                                                                        <i class="fas fa-power-off"></i>
                                                                    </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 text-center ">
                            @if(!$users->isEmpty())
                                <div class="border-t border-gray-200 p-4 flex justify-center">
                                    <div class="flex items-center justify-between text-sm text-gray-600">
                                        <div>
                                            Affichage de <span class="font-medium">1</span> à <span class="font-medium">{{ count($users) }}</span> 
                                            sur <span class="font-medium">{{ count($users) }}</span> utilisateurs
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
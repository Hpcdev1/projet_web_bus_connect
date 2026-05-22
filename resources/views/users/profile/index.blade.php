@extends('users.app')

@section('title', 'Mon Profil')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Mon Profil</h1>

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-5 py-3 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow p-8">
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prénom</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mt-10 border-t pt-8">
                <h3 class="text-lg font-semibold mb-4">Changer le mot de passe</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" 
                               class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" 
                               class="form-input w-full px-4 py-3 border border-gray-300 rounded-2xl">
                    </div>
                </div>
            </div>

            <div class="mt-10 flex justify-end">
                <button type="submit"
                        class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-2xl transition">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    {{-- Informations compte --}}
    <div class="mt-8 bg-white rounded-3xl p-6 text-sm text-gray-600">
        <p><strong>Date d'inscription :</strong> {{ $user->created_at->format('d M Y') }}</p>
        <p><strong>Statut :</strong> <span class="text-emerald-600 font-medium">Actif</span></p>
    </div>
</div>
@endsection
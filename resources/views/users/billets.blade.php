@extends('users.app')

@section('title', 'Mes Billets')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Mes Billets</h1>

    @if($billets->isEmpty())
        <div class="text-center py-20 bg-white rounded-3xl">
            <i class="fas fa-ticket-alt text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Vous n'avez encore aucun billet</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($billets as $billet)
            <a href="{{ route('billet', $billet->id) }}" 
               class="block bg-white rounded-3xl p-6 hover:shadow-xl transition-all border border-transparent hover:border-blue-200">
                
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-mono text-sm text-gray-400">{{ $billet->numero_billet }}</p>
                        <p class="font-semibold text-lg mt-2">
                            {{ $billet->trip->from ?? '' }} → {{ $billet->trip->to ?? '' }}
                        </p>
                    </div>
                    <span class="px-4 py-2 bg-emerald-100 text-emerald-700 text-sm font-bold rounded-2xl">
                        {{ $billet->seat_formatted }}
                    </span>
                </div>

                <div class="mt-6 grid grid-cols-2 text-sm">
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="font-medium">{{ $billet->trip->date_depart?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Paiement</p>
                        <p class="font-medium">
                            {{ ucfirst($billet->methode_paiement) }}
                            @if($billet->reseau_mobile)
                                <span class="text-xs">({{ $billet->reseau_mobile }})</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="text-xs text-gray-400 mt-6">
                    Payé le {{ $billet->created_at->format('d M Y à H:i') }}
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $billets->links() }}
        </div>
    @endif
</div>
@endsection
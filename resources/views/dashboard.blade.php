<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard - Pointage AUDEX') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- TITRE --}}
                    <h3 class="text-lg font-bold mb-4">
                        📅 Présence du jour : {{ now()->toDateString() }}
                    </h3>

                    @php
                        // récupérer la présence du jour
                        $presence = $presences->where('date', now()->toDateString())->first();
                    @endphp

                    {{-- INFOS ARRIVÉE --}}
                    <div style="margin-bottom:15px;">
                        <p>
                            <strong>🟢 Heure d'arrivée :</strong>
                            {{ $presence->heure_arrivee ?? 'Non enregistrée' }}
                        </p>

                        <p>
                            <strong>🔴 Heure de départ :</strong>
                            {{ $presence->heure_depart ?? 'En cours' }}
                        </p>
                    </div>

                    <hr style="margin:20px 0;">

                    {{-- BOUTON DÉPART --}}
                    @if(!$presence || !$presence->heure_depart)
                        <form method="POST" action="{{ route('depart') }}">
                            @csrf
                            <button style="background:red;color:white;padding:10px 20px;border:none;border-radius:5px;">
                                🔴 Enregistrer mon départ
                            </button>
                        </form>
                    @else
                        <p style="color:green; font-weight:bold;">
                            ✔ Journée terminée
                        </p>
                    @endif

                    <hr style="margin:20px 0;">

                    {{-- HISTORIQUE --}}
                    <h3 class="text-lg font-bold mb-3">
                        📊 Historique des présences
                    </h3>

                    <table border="1" cellpadding="10" style="width:100%; text-align:center;">
                        <tr style="background:#f3f4f6;">
                            <th>Date</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                        </tr>

                        @foreach($presences as $p)
                            <tr>
                                <td>{{ $p->date }}</td>
                                <td>{{ $p->heure_arrivee }}</td>
                                <td>{{ $p->heure_depart }}</td>
                            </tr>
                        @endforeach
                    </table>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   PV - Reprises - Réclamations
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url('{{ asset('images/img_bolore2.jpg') }}');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

@section('title')
  Résultats
@endsection

@section('links')
@endsection

@section('styles')
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-bottom: 30px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px 12px;
        text-align: left;
    }
    th {
        background-color: #2c3e50;
        color: white;
    }
    .validé {
        color: green;
        font-weight: bold;
    }
    .échoué {
        color: red;
        font-weight: bold;
    }
    .ue-title {
        background-color: #ecf0f1;
        font-weight: bold;
        padding: 10px;
        margin-top: 20px;
    }
</style>
@endsection

@section('content')
<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">DELIBERATIONS</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div>

        <div class="bg-white p-5 shadow-md rounded">
            <p><strong>Nom :</strong> {{ $etudiant['nom'] }}<br>
            <strong>Matricule :</strong> {{ $etudiant['matricule'] }}<br>
            <strong>Filière :</strong> {{ $etudiant['filiere'] }} | <strong>Niveau :</strong> {{ $etudiant['niveau'] }} | <strong>Semestre :</strong> {{ $etudiant['semestre'] }}</p>
        </div>

        @foreach ($ues as $ue)
            <div class="ue-title">
                UE : {{ $ue['nom'] }} ({{ $ue['code'] }}) — Moyenne : <strong>{{ $ue['moyenne'] }}/20</strong>
                — 
                @if ($ue['moyenne'] >= 10)
                    <span class="validé">✅ Validée</span>
                @else
                    <span class="échoué">❌ Non validée</span>
                @endif
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ECUE</th>
                        <th>Note</th>
                        <th>Crédits</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ue['ecues'] as $ecue)
                        <tr>
                            <td>{{ $ecue['nom'] }}</td>
                            <td>{{ $ecue['note'] }}</td>
                            <td>{{ $ecue['credit'] }}</td>
                            <td>
                                @if ($ecue['note'] >= 10)
                                    <span class="validé">Validé</span>
                                @else
                                    <span class="échoué">Echoué</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div class="flex font-Poppins my-5">
            <a href="{{ route('welcome') }}"
                class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                Retour
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@endsection

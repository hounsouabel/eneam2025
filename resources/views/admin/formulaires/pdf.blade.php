{{-- filepath: resources/views/admin/formulaires/rapport_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport des réclamations - {{ $classe }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; }
        .header {
            background: #0a3d62;
            color: #fff;
            padding: 24px 32px 16px 32px;
            border-bottom: 4px solid #3c6382;
        }
        .header h2 { margin: 0 0 8px 0; font-size: 2rem; }
        .header .info { margin-top: 8px; font-size: 1rem; }
        .table-title {
            background: #3c6382;
            color: #fff;
            font-weight: bold;
            padding: 8px;
            margin-top: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
            font-weight: bold;
        }
        .footer {
            margin-top: 32px;
            text-align: right;
            font-size: 0.95rem;
        }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <!-- <div style="width: 120px; margin: 24px 0 0 32px;">
        {{-- Remplace le chemin par le tien, par exemple public_path('images/logo.png') --}}
        <img src="http://127.0.0.1:8000/images/logo.png" alt="Logo" style="max-width: 100%; max-height: 90px;">
    </div> -->
    <div class="header">
        <h2>Rapport des réclamations</h2>
        <div class="info">
            <strong>Classe :</strong> {{ $classe }}<br>
            <strong>Date de la délibération :</strong> 
                {{ $formulaires->first()['date_delibaration'] ?? '-' }}<br>
            <strong>Date du rapport :</strong> {{ date('d/m/Y') }}
        </div>
    </div>

    <div class="table-title">Liste des réclamations</div>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Matricule</th>
                <th>Date de la demande</th>
                <th>Matière</th>
                <th>Note</th>
                <th>Type de réclamation</th>
                <th>Problème</th>
                <th>Date délibération</th>
            </tr>
        </thead>
        <tbody>
        @foreach($formulaires as $formulaire)
            @php
                $count = max(count($formulaire['matieres']), count($formulaire['types']), count($formulaire['problemes']));
            @endphp
            @for($i = 0; $i < $count; $i++)
                <tr>
                    @if($i === 0)
                        <td rowspan="{{ $count }}">{{ $formulaire['nom'] }}</td>
                        <td rowspan="{{ $count }}">{{ $formulaire['prenom'] }}</td>
                        <td rowspan="{{ $count }}">{{ $formulaire['matricule'] }}</td>
                        <td rowspan="{{ $count }}">{{ $formulaire['date_demande'] }}</td>
                    @endif
                    <td>{{ $formulaire['matieres'][$i] ?? '' }}</td>
                    <td>{{ $formulaire['notes'][$i] ?? '-' }}</td>
                    <td>{{ $formulaire['types'][$i] ?? '' }}</td>
                    <td>{{ $formulaire['problemes'][$i] ?? '' }}</td>
                    @if($i === 0)
                        <td rowspan="{{ $count }}">{{ $formulaire['date_delibaration'] ?? '' }}</td>
                    @endif
                </tr>
            @endfor
            {{-- Saut de page toutes les 20 lignes --}}
            @if(($loop->iteration % 20) === 0)
                </tbody></table>
                <div class="page-break"></div>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Matricule</th>
                            <th>Date de la demande</th>
                            <th>Matière</th>
                            <th>Note</th>
                            <th>Type de réclamation</th>
                            <th>Problème</th>
                            <th>Date délibération</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif
        @endforeach
        </tbody>
    </table>

    <div class="footer">
        Rapport généré le {{ date('d/m/Y à H:i') }}
    </div>
</body>
</html>
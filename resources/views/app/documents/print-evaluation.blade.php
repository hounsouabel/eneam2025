<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Grille d'Évaluation</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
            color: #333;
        }

        .header-table {
            width: 100%;
            border: none;
            margin-bottom: 10px;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .header-info {
            padding-left: 0;
            text-align: center;
        }

        .header-info h2 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        .header-info p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        .report-title {
            text-align: center;
            margin: 15px 0 10px 0;
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #3e60d5;
            padding-bottom: 5px;
        }

        .section-title {
            margin: 15px 0 10px 0;
            font-size: 13px;
            font-weight: bold;
            color: #2c3e50;
            padding-bottom: 3px;
            text-align: center;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 11px;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            color: #2c3e50;
        }

        .forme-column {
            width: 110px;
        }

        .empty-column {
            width: 100px;
        }

        .student-info {
            margin: 10px 0;
        }

        ul {
            padding-left: 20px;
            list-style: none;
            margin: 10px 0;
        }

        li {
            position: relative;
            padding-left: 15px;
        }

        li::before {
            content: "-";
            position: absolute;
            left: 0;
        }

        .signature {
            margin-top: 5px;
        }

        .center {
            text-align: center;
        }

        .end {
            text-align: center;
            margin-left: 40%;
        }

        @media print {
            body {
                padding: 0;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>

<body>
     <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('images/logo.png') }}" style="height: 80px;" alt="">
            </td>
            <td class="header-info">
                <h2>École Nationale d'Économie Appliquée et de Management</h2>
                <p>Département Informatique</p>
            </td>
            {{-- <td class="logo-cell">
                <img src="{{ public_path('images/logo.png') }}" style="height: 80px;" alt="">
            </td> --}}
            {{-- <td class="logo-lg">
                <img src="{{ URL::asset('images/logo.png')}}" alt="" style="height: 80px;">
            </td> --}}
        </tr>
    </table>
    
    {{-- <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="header-info">
                <h2>ÉCOLE NATIONALE D'ÉCONOMIE APPLIQUÉE ET DE MANAGEMENT</h2>
                <p>DIRECTION GENERALE ACADEMIQUE</p>
                <p>SERVICE DE LA PROGRAMMATION ET DES EXAMENS</p>
            </td>
        </tr>
    </table> --}}

    <!-- Report Title -->
    <h2 class="report-title">GRILLE D'EVALUATION ET PROCES VERBAL DES SOUTENANCES DE MEMOIRE DE FIN DE CYCLE ET DE PRESENTATION DE RAPPORT DE FIN DE STAGE</h2>

    <!-- Instructions -->
    <p>
        Conformément aux directives du Conseil Pédagogique de l'École Nationale d'Économie Appliquée et de Management, toute note de soutenance supérieure à seize (16/20), doit faire l'objet d'un rapport circonstancié des membres du jury et indiquant :
    </p>

    <ul>
        <li>soit les qualités scientifiques intrinsèques du rapport ;</li>
        <li>soit sa contribution spécifique à l'amélioration de la performance dans les entreprises ;</li>
        <li>soit tous autres éléments justifiant la note portée.</li>
    </ul>
    
    <p>
        La note de soutenance compte pour 75% dans la note générale du rapport.
        L'appréciation de l'entreprise ou service de stage compte pour 25%.
    </p>

    <!-- Student Information -->
    <div class="student-info">
        <p>Nom & Prénoms : <em>{{ $binome->etudiant1->nom ?? '' }} {{ $binome->etudiant1->prenoms ?? '' }}</em></p>
        <p>Filière/Année/Cycle : <em>{{ $binome->etudiant1->classe->filiere->nom . ' - ' . $binome->etudiant1->classe->code . ' - ' . $binome->etudiant1->classe->filiere->cycle->nom ?? '.................................................................................' }}</em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;SALLE : <em>{{ $binome->etudiant1->soutenance->salle->nom ?? '' }} </em></p>
        <p>Titre du Mémoire ou du Rapport : <em>{{ $binome->memoire?->theme ?? '.................................................................................................................................................................' }}</em></p>
    </div>

    <!-- Jury Appreciation -->
    <h3 class="section-title">APPRÉCIATION DU JURY</h3>
    <table>
        <tr>
            <td rowspan="2" class="forme-column">Forme (4)</td>
            <td>Plan (équilibre, cohérence...)</td>
            <td>2</td>
            <td class="empty-column"></td>
        </tr>
        <tr>
            <td>Rédaction (fautes, inorrections...)</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td rowspan="4">Fond (12)</td>
            <td>Maîtrise de la problématique et conduite du sujet</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td>Dimension recherche (survey, enquête...)</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td>Analyse et apport personnel en outil d'analyse</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td>Pertinence des solutions préconisées</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td rowspan="2">Soutenance (4)</td>
            <td>Expression Orale</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td>Logique et originalité des arguments</td>
            <td>2</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center">TOTAL</td>
            <td>20</td>
            <td></td>
        </tr>
    </table>

    <!-- Jury Observations -->
    <h3 class="section-title">OBSERVATIONS GÉNÉRALES DU JURY</h3>
    <p>..............................................................................................................................................................................................................................</p>
    <p>..............................................................................................................................................................................................................................</p>

    <!-- Signatures -->
    <h3 class="section-title">ONT SIGNE</h3>
    <div class="signature">
    @if($binome->etudiant1->classe->filiere->cycle->code == 'L')
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <p>Président : </p>
                <p>Nom et prénom : {{ $binome->soutenance->president->nom . ' ' . $binome->soutenance->president->prenom  ?? '...................................................' }}</p>
            </div>
            <div>
                <p>Vice-Président : </p>
                <p>Nom et prénom : {{ $binome->soutenance->vice_president->nom . ' ' . $binome->soutenance->vice_president->prenom  ?? '...................................................' }}</p>
            </div>
        </div>
    @endif
    @if($binome->etudiant1->classe->filiere->cycle->code == 'M')
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <p>Président : </p>
                <p>Nom et prénom : {{ $binome->soutenance->president->nom . ' ' . $binome->soutenance->president->prenom  ?? '...................................................' }}</p>
            </div>
            <div>
                <p>Examinateur : </p>
                <p>Nom et prénom : {{ $binome->soutenance->examinateur->nom . ' ' . $binome->soutenance->examinateur->prenom  ?? '...................................................' }}</p>
            </div>
            <div>
                <p>Rapporteur : </p>
                <p>Nom et prénom : {{ $binome->soutenance->rapporteur->nom . ' ' . $binome->soutenance->rapporteur->prenom  ?? '...................................................' }}</p>
            </div>
        </div>
    @endif
        <p class="center">Fait à Cotonou, le {{ $viewData['dateGeneration'] ?? '' }}</p>
        <p class="end">Le Directeur-Adjoint,<br></p>
        <p style="text-align: right; margin-right: 100px;">Pr AGADAME Jean Théophile</p>
    </div>
</body>
</html>

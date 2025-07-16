<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmation des examens</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 15mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            font-size: 11px;
        }

        h6 {
            margin: 0;
            opacity: 0.7;
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
            margin-top: 15px;
            page-break-inside: auto; /* Permet la division du tableau */
        }

        thead {
            display: table-header-group; /* Répète l'en-tête sur chaque page */
        }

        tbody {
            display: table-row-group;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
            font-size: 10px;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        tr {
            page-break-inside: avoid; /* Évite de couper une ligne */
        }

        /* Styles pour les autres éléments... */
        .signature {
            text-align: center;
            opacity: 0.7;
            margin-top: 20px;
            font-size: 11px;
        }

        .directeur {
            text-align: center;
            opacity: 0.7;
            margin-top: 15px;
            font-size: 11px;
        }

        .nom-directeur {
            text-align: right;
            margin-top: 60px;
            font-size: 11px;
        }

        .note {
            text-align: center;
            opacity: 0.7;
            font-size: 9px;
            position: absolute;
            bottom: 10px;
            width: 100%;
        }

        .header-info {
            text-align: center;
            margin-bottom: 15px;
        }

        .header-table {
            max-width: 100%;
            border: none;
            margin-bottom: 10px;
        }

        .header-table td {
            border: none;
            padding: 2px;
        }
    </style>
</head>

<body>
    <header>
        <div class="row">
            <table class="header-table">
                <tr>
                    <td style="width: 40%; vertical-align: top;">
                        <h6>REPUBLIQUE DU BENIN</h6>
                        <div style="border: 1px inset grey; width: 80px; margin: 0 auto 3px;"></div>
                        <h6>MINISTERE DE L'ENSEIGNEMENT SUPERIEUR </h6>
                        <h6>ET DE LA RECHERCHE SCIENTIFIQUE</h6>
                        <div style="border: 1px inset grey; width: 80px; margin: 0 auto 3px;"></div>
                        <h6>UNIVERSITE D'ABOMEY-CALAVI</h6>
                        <div style="border: 1px inset grey; width: 80px; margin: 0 auto 3px;"></div>
                        <h6> Ecole Nationale d'Economie </h6>
                        <h6>Appliquée et de Management (Ex-INE)</h6>
                        <div style="border: 1px inset grey; width: 80px; margin: 0 auto 3px;"></div>
                        <h6>CABINET DU DIRECTEUR-ADJOINT</h6>
                        <div style="border: 1px inset grey; width: 80px; margin: 0 auto 3px;"></div>
                        <h6>----------------------------------------------</h6>
                        <h6>Service de Programmation et Examen</h6>
                    </td>
                    <td style="width: 30%;"></td>
                    <td style="width: 30%; text-align: center; vertical-align: top;">
                        @php
                            $logoPath = public_path('/images/logo.png');
                            $logoBase64 = '';
                            if (file_exists($logoPath)) {
                                $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                                $logoData = file_get_contents($logoPath);
                                $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
                            }
                        @endphp

                        @if($logoBase64)
                            <img src="{{ $logoBase64 }}" alt="Logo ENEAM" style="width: 120px; height: 120px;">
                        @else
                            <img src="logo.png" alt="Logo ENEAM" style="width: 120px; height: 120px;">
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </header>

    <section class="contenu">
        <div class="header-info">
            <h2 style="font-size: 16px; text-align: center; text-decoration: underline;">
                Programmation des cours en {{$cycle}} au titre de l'année académique {{ getAnnee()->nom }}
            </h2>
            <h3 style="font-size: 14px; text-align: center; margin: 8px 0;">
                {{ $classe->nom }} - Semestre {{ $semestre }}
            </h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 18%;">Unités d'Enseignement (UE)</th>
                    <th style="width: 22%;">Éléments Constitutifs d'Unités d'Enseignements (ECUE) / Matières</th>
                    <th style="width: 8%;">Masses horaires</th>
                    <th style="width: 16%;">Périodes</th>
                    <th style="width: 12%;">Horaires</th>
                    <th style="width: 12%;">Salle de classe</th>
                    <th style="width: 12%;">Enseignants</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Grouper par UE
                    $groupedByUe = $programmations->groupBy('ue_id');
                    
                    // Récupérer la salle de classe (pas de composition)
                    $salleClasse = $classe->salle ?? 'Non définie';
                @endphp

                @foreach ($groupedByUe as $ue_id => $programmationsUe)
                    @php
                        $firstProgrammation = $programmationsUe->first();
                        $ueNom = $firstProgrammation->ue->nom ?? '';
                        $totalRows = $programmationsUe->count();
                        $first = true;
                    @endphp

                    @foreach ($programmationsUe as $index => $programmation)
                        <tr>
                            {{-- Colonne UE avec fusion de lignes (gardée car plus petite fusion) --}}
                            @if ($first)
                                <td rowspan="{{ $totalRows }}" style="vertical-align: middle; text-align: left; padding-left: 5px;">
                                    <strong>{{ $ueNom }}</strong>
                                </td>
                                @php $first = false; @endphp
                            @endif

                            {{-- Colonne ECUE --}}
                            <td style="text-align: left; padding-left: 5px;">
                                {{ $programmation->_ecue->nom ?? 'ECUE non défini' }}
                            </td>

                            {{-- Colonne Masse horaire --}}
                            <td>
                                {{ $programmation->heure_theorique ?? '--' }}h
                            </td>

                            {{-- Colonne Période --}}
                            <td>
                                @if($programmation->date_debut && $programmation->date_fin)
                                    {{ \Carbon\Carbon::parse($programmation->date_debut)->format('d/m/Y') }}
                                    <br>
                                    <small>au</small>
                                    <br>
                                    {{ \Carbon\Carbon::parse($programmation->date_fin)->format('d/m/Y') }}
                                @else
                                    Non programmé
                                @endif
                            </td>

                            {{-- Colonne Horaire --}}
                            <td>
                                @if($programmation->plage_debut && $programmation->plage_fin)
                                    {{ $programmation->plage_debut }}
                                    <br>
                                    <small>à</small>
                                    <br>
                                    {{ $programmation->plage_fin }}
                                @else
                                    --
                                @endif
                            </td>

                            {{-- Colonne Salle de classe (SANS fusion - répétée sur chaque ligne) --}}
                            <td style="vertical-align: middle;">
                                {{ $salleClasse }}
                            </td>

                            {{-- Colonne Enseignant --}}
                            <td style="text-align: left; padding-left: 5px;">
                                @if($programmation->enseignantRelation)
                                    {{ $programmation->enseignantRelation->nom }}
                                    {{ $programmation->enseignantRelation->prenom }}
                                @else
                                    Non assigné
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        <p class="signature">Fait à Cotonou, le {{ date('d/m/Y') }}</p>

        <p class="directeur">Le Directeur-adjoint,</p>

        <p class="nom-directeur">Professeur Jean Théophile AGADAME</p>

        <p class="note">
            NB: Pour les compositions, les étudiants doivent se munir de leurs fiches de préinscription
            portant la mention "VALIDEE", cartes d'étudiants, cartes d'identité nationale ou passeports en cours de
            validité.
        </p>
    </section>
</body>

</html>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmation des examens</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h6 {
            margin: 0;
            opacity: 0.7;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        .signature {
            text-align: center;
            opacity: 0.7;
        }

        .directeur {
            text-align: center;
            opacity: 0.7;
        }

        .nom-directeur {
            text-align: right;
            /* opacity: 0.7; */
        }

        .note {
            text-align: center;
            opacity: 0.7;
            font-size: 10px;
            position: absolute;
            bottom: 20px;
            width: 100%;
        }
    </style>
</head>

<body>
    <header>
        <div class="row" style="max-width: 300px; margin-left: 0px; padding-left:0px;">
            <table style="max-width: 1000px; border: none">
                <tr style="border: none">
                    <td style="border: none; min-width: 300px;">
                        <h6>REPUBLIQUE DU BENIN</h6>
                        <div style="border: 1px inset grey; width: 100px; margin-left: 100px; margin-bottom: 5px"></div>
                        <h6>MINISTERE DE L'ENSEIGNEMENT SUPERIEUR </h6>
                        <h6>ET DE LA RECHERCHE SCIENTIFIQUE</h6>
                        <div style="border: 1px inset grey; width: 100px; margin-left: 100px; margin-bottom: 5px"></div>
                        <h6>UNIVERSITE D'ABOMEY-CALAVI</h6>
                        <div style="border: 1px inset grey; width: 100px; margin-left: 100px; margin-bottom: 5px"></div>
                        <h6> Ecole Nationale d'Economie </h6>
                        <h6>Appliquée et de Management (Ex-INE)</h6>
                        <div style="border: 1px inset grey; width: 100px; margin-left: 100px; margin-bottom: 5px"></div>
                        <h6>CABINET DU DIRECTEUR-ADJOINT</h6>
                        <div style="border: 1px inset grey; width: 100px; margin-left: 100px; margin-bottom: 5px"></div>
                        <h6>----------------------------------------------</h6>
                        <h6>Service de Programmation et Examen</h6>
                    </td>
                    <td style="min-width: 200px; border: none; "></td>
                    {{-- <td style="border: none; margin-right: 100px;">
                        <img src="logo.png" alt="Logo ENEAM" style="width: 150px; height: 150px;">
                    </td> --}}
                    <td style="border: none; margin-right: 100px;">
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
                            <img src="{{ $logoBase64 }}" alt="Logo ENEAM" style="width: 150px; height: 150px;">
                        @else
                            <img src="logo.png" alt="Logo ENEAM" style="width: 150px; height: 150px;">
                        @endif
                    </td>
                </tr>

            </table>
        </div>


    </header>
    <br>
    <section class="contenu">
        <h2 style="font-size: 18px; text-align: center; text-decoration: underline;">Programmation des examens de
            session des rattrapages de {{$cycle}}</h2>
        <p style="font-size: 16px; text-align: center;">Année académique: <?php echo date('Y') - 1 . '-' . date('Y'); ?>
        </p>
        <table>
            <thead>
                <tr>
                    <th>FILIERES</th>
                    <th>UE/ECUE (MATIERES)</th>
                    <th>ENSEIGNANTS</th>
                    <th style="width: 120px;">Date de composition</th>
                    <th style="width: 120px;">Heure de démarrage</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Grouper uniquement par le jour, sans les heures
                    $grouped = $programmations->groupBy(function ($item) {
                        return \Carbon\Carbon::parse($item->date_composition)->format('Y-m-d');
                    });
                @endphp

                @foreach ($grouped as $date => $items)
                    @php
                        $rowspan = $items->count();
                        $formattedDate = \Carbon\Carbon::parse($date)->format('d/m/Y');
                        $first = true;
                    @endphp

                    @foreach ($items as $programmation)
                        <tr>
                            <td>{{ $programmation->classe->nom ?? '' }}</td>
                            <td>{{ $programmation->_ecue->nom ?? '' }}</td>
                            <td>
                                {{ $programmation->enseignantRelation->nom ?? '' }}
                                {{ $programmation->enseignantRelation->prenom ?? '' }}
                            </td>

                            @if ($first)
                                <td rowspan="{{ $rowspan }}">{{ $formattedDate }}</td>
                                @php $first = false; @endphp
                            @else
                                {{-- insère une cellule vide pour garder l’alignement des colonnes --}}
                                {{-- on ne met rien ici car la cellule date est déjà fusionnée --}}
                            @endif

                            <td>{{ \Carbon\Carbon::parse($programmation->date_composition)->format('H:i') }}</td>
                        </tr>
                    @endforeach
                @endforeach

            </tbody>
        </table>
        <p class="signature">Fait à Cotonou, le <?php echo date('d/m/Y'); ?></p>

        <p class="directeur">Le Directeur-adjoint,</p>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <p class="nom-directeur">Professeur Jean Théophile AGADAME</p>
        <p class="note">NB: Pour les compositions, les étudiants doivent se munir de leurs fiches de préinscription
            portant la mention "VALIDEE", cartes d'étudiants, cartes d'identité nationale ou passeports en cours de
            validité.</p>
    </section>
</body>

</html>
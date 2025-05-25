<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire - {{ $formulaire->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Détails du formulaire</h2>
    <table>
        <tr>
            <th>Nom</th>
            <td>{{ $formulaire->nom }}</td>
        </tr>
        <tr>
            <th>Prénom</th>
            <td>{{ $formulaire->prenom }}</td>
        </tr>
        <tr>
            <th>Matricule</th>
            <td>{{ $formulaire->matricule }}</td>
        </tr>
        <tr>
            <th>Classe</th>
            <td>{{ $formulaire->classe }}</td>
        </tr>
        <tr>
            <th>Année académique</th>
            <td>{{ $formulaire->annee }}</td>
        </tr>
        <tr>
            <th>Date de délibération</th>
            <td>{{ $formulaire->date_delibaration }}</td>
        </tr>
        <tr>
            <th>Date de la demande</th>
            <td>{{ $formulaire->date_demande }}</td>
        </tr>
        <tr>
            <th>Type de réclamation</th>
            <td>{{ $formulaire->type_reclamation }}</td>
        </tr>
        <tr>
            <th>Matière</th>
            <td>{{ $formulaire->matiere }}</td>
        </tr>
        <tr>
            <th>Problème</th>
            <td>{{ $formulaire->probleme }}</td>
        </tr>
        <tr>
            <th>Décision du jury</th>
            <td>{{ $formulaire->decision_jury }}</td>
        </tr>
        <tr>
            <th>Semestre concerné</th>
            <td>{{ $formulaire->semestre_concerne }}</td>
        </tr>
    </table>
</body>
</html>
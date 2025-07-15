<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport détaillé enseignant</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
            color: #333;
        }

        /* Header styling */
        .header-table {
            width: 100%;
            border: none;
            margin-bottom: 30px;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo-cell {
            width: 90px;
            text-align: center;
            padding-right: 15px;
        }

        .header-info {
            padding-left: 0;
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

        /* Report title */
        .report-title {
            text-align: center;
            margin: 25px 0 20px 0;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #3e60d5;
            padding-bottom: 8px;
        }

        /* Teacher info section */
        .teacher-info {
            background-color: #f8f9fa;
            padding: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #3e60d5;
        }

        .teacher-info p {
            margin: 3px 0;
            display: flex;
            align-items: center;
        }

        .teacher-info strong {
            display: inline-block;
            width: 100px;
            color: #2c3e50;
        }

        /* Section titles */
        .section-title {
            margin: 20px 0 15px 0;
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        /* Cards container */
        .cards-container {
            text-align: center;
            font-size: 0;
            /* supprime les espaces blancs entre inline-block */
        }

        .card {
            display: inline-block;
            width: 20%;
            vertical-align: top;
            margin: 0;
            /* ou petit margin si tu veux, par ex: 2px */
            font-size: 12px;
            /* rétablit la taille du texte à l’intérieur */
        }

        .card p {
            margin: 0 0 8px 0;
            color: #6c757d;
            font-size: 11px;
            font-weight: 500;
        }

        .card h2 {
            margin: 0;
            font-weight: 600;
            font-size: 18px;
            color: #2c3e50;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: auto;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: center;
            font-size: 11px;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            color: #2c3e50;
        }

        /* Left align course name column */
        td:nth-child(2) {
            text-align: left;
            padding-left: 10px;
        }

        /* Badge styling */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .bg-success {
            background-color: #28a745;
            color: white;
        }

        .bg-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .bg-danger {
            background-color: #dc3545;
            color: white;
        }

        /* Footer */
        .footer {
            text-align: right;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            color: #666;
            font-style: italic;
        }

        /* Page break utilities */
        .avoid-page-break {
            page-break-inside: avoid;
        }

        /* Responsive adjustments for PDF */
        @media print {
            .cards-container {
                display: block;
                text-align: center;
            }

            .card {
                display: inline-block;
                width: 22%;
                margin: 1%;
                vertical-align: top;
            }
        }
    </style>
</head>

<body>
    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('images/logo.png') }}" style="height: 80px;" alt="Logo">
            </td>
            <td class="header-info">
                <h2>École Nationale d'Économie Appliquée et de Management</h2>
                <p>Département Informatique</p>
            </td>
        </tr>
    </table>

    <!-- Report Title -->
    <h2 class="report-title">Fiche détaillée de l'enseignant</h2>

    <!-- Teacher Information -->
    <div class="teacher-info">
        <p><strong>Nom :</strong> {{ $enseignantData['prenom'] }} {{ $enseignantData['nom'] }}</p>
    </div>

    <!-- Global Statistics -->
    <h3 class="section-title">Statistiques globales</h3>
    <div class="cards-container">
        <div class="card">
            <p>Cours enseignés</p>
            <h2>{{ $enseignantData['total_cours'] }}</h2>
        </div>
        <div class="card">
            <p>Nombre de soumissions</p>
            <h2>{{ $enseignantData['total_submissions'] }}</h2>
        </div>
        <div class="card">
            <p>Soumissions attendues</p>
            <h2>{{ $enseignantData['expected_submissions'] }}</h2>
        </div>
        <div class="card">
            <p>Taux participation</p>
            <h2>{{ $enseignantData['overall_participation_rate'] }}%</h2>
        </div>
        <div class="card">
            <p>Note globale</p>
            <h2>
                @if ($enseignantData['teacher_rating'])
                    {{ $enseignantData['teacher_rating'] }} / 10
                @else
                    -
                @endif
            </h2>
        </div>
    </div>

    <!-- Course Details -->
    <h3 class="section-title">Détails par cours</h3>
    <table class="avoid-page-break">
        <thead>
            <tr>
                <th>#</th>
                <th>Cours</th>
                <th>Classe</th>
                <th>Étudiants</th>
                <th>Soumissions</th>
                <th>Participation</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($coursDetail as $index => $cours)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $cours['cours_nom'] }}</td>
                    <td>{{ $cours['classe_nom'] }}</td>
                    <td>{{ $cours['total_students'] }}</td>
                    <td>{{ $cours['submissions'] }}</td>
                    <td>
                        @php
                            $color =
                                $cours['participation_rate'] >= 80
                                    ? 'bg-success'
                                    : ($cours['participation_rate'] >= 60
                                        ? 'bg-warning'
                                        : 'bg-danger');
                        @endphp
                        <span class="badge {{ $color }}">
                            {{ $cours['participation_rate'] }}%
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        @if ($cours['course_rating'])
                            {{ $cours['course_rating'] }} / 10
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Fait le {{ $date }}</p>
    </div>
</body>

</html>

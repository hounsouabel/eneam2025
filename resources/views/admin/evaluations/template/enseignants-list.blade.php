<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport Enseignants</title>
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

        /* Section titles */
        .section-title {
            margin: 20px 0 15px 0;
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        /* Cards container */
        .cards-container {
            text-align: center;
        }

        .card {
            display: inline-block;
            width: 23%;
            min-width: 120px;
            max-width: 150px;
            vertical-align: top;
            margin: 5px;

            /*
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1px 0px;
            background-color: #fafafa;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            */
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
            /*page-break-inside: avoid;*/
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

        /* Column widths */
        td:first-child,
        th:first-child {
            width: 5%;
        }

        /* Left align teacher name column */
        td:nth-child(2) {
            text-align: left;
            padding-left: 10px;
        }

        /* Center align numeric columns */
        td:nth-child(3),
        td:nth-child(4),
        td:nth-child(5) {
            text-align: center;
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
            /*page-break-inside: avoid;*/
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

        /* Highlight rows for better readability */
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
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
        </tr>
    </table>

    <!-- Report Title -->
    <h2 class="report-title">Fiche d'appréciation de la performance des enseignants</h2>

    <!-- Global Statistics -->
    <h2 class="section-title">Statistiques globales</h2>
    <div class="cards-container">
        <div class="card">
            <p>Total enseignants</p>
            <h2>{{ $globalStats['total_teachers'] }}</h2>
        </div>
        <div class="card">
            <p>Enseignants évalués</p>
            <h2>{{ $globalStats['teachers_with_evaluations'] }}</h2>
        </div>
        <div class="card">
            <p>Formulaires remplis</p>
            <h2>{{ $globalStats['total_submissions'] }}</h2>
        </div>
        <div class="card">
            <p>Taux de participation</p>
            <h2>{{ number_format($globalStats['average_participation_rate'], 1) }}%</h2>
        </div>
    </div>

    <!-- Teachers Performance -->
    <h3 class="section-title">Performances des enseignants</h3>
    <table class="avoid-page-break">
        <thead>
            <tr>
                <th>#</th>
                <th>Enseignant</th>
                <th>Cours enseignés</th>
                <th>Formulaires remplis</th>
                <th>Note Globale</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($enseignants as $enseignant)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $enseignant->prenom }} {{ $enseignant->nom }}</td>
                    <td>{{ $enseignant->total_cours }} cours</td>
                    <td>{{ $enseignant->total_submissions }} / {{ $enseignant->total_students }} formulaires</td>
                    <td>
                        @if ($enseignant->teacher_rating !== null)
                            {{ number_format($enseignant->teacher_rating, 2, ',', '') }} / 10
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

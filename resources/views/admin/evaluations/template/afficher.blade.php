<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport d'évaluation</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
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

        /* Course info section */
        .course-info {
            background-color: #f8f9fa;
            padding: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #3e60d5;
        }

        .course-info p {
            margin: 3px 0;
            display: flex;
            align-items: center;
        }

        .course-info strong {
            display: inline-block;
            width: 200px;
            color: #2c3e50;
        }

        /* Question sections */
        .question-section {
            page-break-inside: avoid;
            margin-bottom: 15px;
        }

        .question-title {
            margin: 15px 0 8px 0;
            font-size: 13px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 3px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px 4px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            color: #2c3e50;
        }

        .bar-container {
            width: 100%;
            background-color: #eee;
            margin-top: 3px;
            border-radius: 3px;
            overflow: hidden;
        }

        .bar {
            height: 10px;
            background-color: #3e60d5;
            border-radius: 3px;
        }

        /* Open responses */
        .open-responses {
            page-break-inside: avoid;
            margin-bottom: 10px;
        }

        .open-responses p {
            margin: 8px 0 5px 0;
            font-weight: bold;
            color: #2c3e50;
        }

        .open-responses ul {
            margin: 8px 0;
            padding-left: 20px;
        }

        .open-responses li {
            margin: 3px 0;
            padding: 3px;
            background-color: #f8f9fa;
            border-left: 2px solid #3e60d5;
            list-style: none;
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
        .page-break-before {
            page-break-before: always;
        }

        .page-break-after {
            page-break-after: always;
        }

        .avoid-page-break {
            page-break-inside: avoid;
        }

        /* Statistics row styling */
        .stats-row td:first-child {
            text-align: left;
            padding-left: 10px;
        }

        .stats-row td:nth-child(3) {
            text-align: left;
            padding-left: 10px;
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
    <h2 class="report-title">Rapport d'évaluation du cours</h2>

    <!-- Course Information -->
    <div class="course-info">
        <p><strong>Classe :</strong> {{ $classeNom }}</p>
        <p><strong>Cours :</strong> {{ $coursNom }}</p>
        <p><strong>Professeur :</strong> {{ $professeur }}</p>
        <p><strong>Total étudiants :</strong> {{ $totalStudents }}</p>
        <p><strong>Soumissions :</strong> {{ $submissionCount }}</p>
        <p><strong>Taux de participation :</strong> {{ $participationRate }}%</p>
    </div>

    <!-- Questions Section -->
    @foreach ($questionStats as $question)
        <div class="question-section">
            <h3 class="question-title">{{ $question['intitule'] }}</h3>

            @if ($question['type'] === 'checkbox' && count($question['stats']) > 0)
                <table class="avoid-page-break">
                    <thead>
                        <tr>
                            <th>Option</th>
                            <th>Nombre</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($question['stats'] as $stat)
                            <tr class="stats-row">
                                <td>{{ $stat['choice'] }}</td>
                                <td>{{ $stat['count'] }}</td>
                                <td>
                                    {{ $stat['percentage'] }}%
                                    <div class="bar-container">
                                        <div class="bar" style="width: {{ $stat['percentage'] }}%;"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="open-responses">
                    <p>Réponses ouvertes ({{ count($question['reponses']) }} réponses)</p>
                    <ul>
                        @foreach ($question['reponses'] as $response)
                            <li>{{ $response }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endforeach

    <!-- Footer -->
    <div class="footer">
        <p>Fait le {{ $date }}</p>
    </div>
</body>

</html>

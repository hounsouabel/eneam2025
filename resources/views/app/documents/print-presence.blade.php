<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Fiche de Présence des Jurys</title>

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
    <h2 class="report-title">Fiche de présence des membres des jurys</h2>



    <!-- Session Info -->
    <div>
        <p><strong>SOUTENANCE OCTOBRE 2022 DE :</strong></p>
        <p class="info-block">Étudiant(s) :</p>
        <p class="info-black">1) {{ $binome->etudiant1->nom ?? 'N/A' }} {{ $binome->etudiant1->prenoms ?? 'N/A' }}</p>
        <p class="info-black">2) {{ $binome->etudiant2->nom ?? 'N/A' }} {{ $binome->etudiant2->prenoms ?? 'N/A' }}</p>
        <p class="info-block">Cycle / Filières : {{ $binome->etudiant1->cycle ?? 'N/A' }} / {{ $binome->etudiant1->filiere ?? 'N/A' }}</p>
    </div>

    <!-- Jury Attendance Table -->
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>NOM ET PRÉNOMS</th>
                <th>QUALITÉ</th>
                <th>N° JURY</th>
                <th>SALLE</th>
                <th>ÉMARGEMENT</th>
            </tr>
        </thead>
        <tbody>
            @if($binome->jury)
                <tr>
                    <td>1</td>
                    <td>{{ $binome->jury->president->name ?? 'Donald Trump' }}</td>
                    <td>PRÉSIDENT</td>
                    <td>{{ $binome->jury->numero_jury ?? '' }}</td>
                    <td>{{ $binome->jury->salle ?? '' }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>{{ $binome->jury->vice_president->name ?? 'Non défini' }}</td>
                    <td>VICE-PRÉSIDENT</td>
                    <td>{{ $binome->jury->numero_jury ?? '' }}</td>
                    <td>{{ $binome->jury->salle ?? '' }}</td>
                    <td></td>
                </tr>
            @else
                <tr><td>1</td><td>Non défini</td><td>PRÉSIDENT</td><td></td><td></td><td></td></tr>
                <tr><td>2</td><td></td><td></td><td></td><td></td><td></td></tr>
            @endif
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p class="organization">Le C/SPE</p>
        <p>Fait à Cotonou, le {{ $dateGeneration ?? '' }}</p>
    </div>
</body>
</html>
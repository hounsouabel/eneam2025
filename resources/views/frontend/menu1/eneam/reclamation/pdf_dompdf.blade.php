<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Formulaire de Réclamation Académique</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
            color: #333;
        }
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
        .report-title {
            text-align: center;
            margin: 25px 0 20px 0;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #3e60d5;
            padding-bottom: 8px;
        }
        .section-title {
            margin: 20px 0 15px 0;
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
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
        td:first-child, th:first-child {
            width: 5%;
        }
        td:nth-child(2) {
            text-align: left;
            padding-left: 10px;
        }
        .footer {
            text-align: right;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            color: #666;
            font-style: italic;
        }
        .qr-container {
            margin-top: 30px;
            text-align: center;
        }
        .qr-label {
            font-size: 12px;
            margin-top: 8px;
            color: #333;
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
                <p>Université d'Abomey-Calavi, Bénin</p>
            </td>
        </tr>
    </table>

    <!-- Title -->
    <h2 class="report-title">Formulaire de Réclamation Académique</h2>

    <!-- Infos étudiant -->
    <h2 class="section-title">Informations de l'étudiant</h2>
    <table>
        <tr>
            <th>Nom</th>
            <td>{{ $formulaire->nom }}</td>
        </tr>
        <tr>
            <th>Prénom(s)</th>
            <td>{{ $formulaire->prenom }}</td>
        </tr>
        <tr>
            <th>Matricule</th>
            <td>{{ $formulaire->matricule }}</td>
        </tr>
        <tr>
            <th>Filière</th>
            <td>{{ $formulaire->classe }}</td>
        </tr>
    </table>

    <!-- Réclamations -->
    <h2 class="section-title">Détail des réclamations</h2>
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Matière</th>
                <th>Motif</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reclamations as $i => $rec)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $rec['matiere'] }}</td>
                    <td>{{ $rec['motif'] }}</td>
                    <td>{{ $rec['commentaire'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- QR Code -->
    <div class="qr-container">
        <h2 class="section-title" style="border-bottom:none;">Suivi de votre réclamation</h2>
        @if(!empty($formulaire->qr_code_data))
    @if(!empty($qrCodeBase64))
        <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" style="width:90px; height:90px; display:inline-block; margin:0 auto;" />
    @else
        <div style="color:red;">QR code non disponible.</div>
    @endif
    <div class="qr-label">
        Code de suivi : <b>{{ $formulaire->qr_code_token }}</b><br>
        Scannez ce QR code ou saisissez ce code sur la plateforme de suivi.
    </div>
@else
    <div style="color:red;">QR code non disponible.</div>
@endif
    </div>

    <!-- Footer -->
    <div class="footer">
        Fait à Cotonou, le {{ \Carbon\Carbon::parse($formulaire->created_at)->format('d/m/Y') }}<br>
        Signature de l'étudiant : ______________________
    </div>
</body>
</html>
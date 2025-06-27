<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Délibération publiée - Résultats disponibles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007bff;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .title {
            color: #007bff;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .content {
            margin-bottom: 30px;
        }
        .deliberation-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .deliberation-info h3 {
            color: #007bff;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .deliberation-info p {
            margin: 8px 0;
        }
        .access-info {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">ENEAM</div>
            <div>École Nationale d'Économie Appliquée et de Management</div>
        </div>        <h2 class="title">Délibération publiée - Résultats disponibles</h2>

        <div class="content">
            <p><strong>Cher(e) {{ $etudiant->nom }} {{ $etudiant->prenoms }},</strong></p>
            
            <p>Nous avons le plaisir de vous informer que les résultats de votre délibération ont été officiellement publiés et sont maintenant disponibles pour consultation.</p>

            <div class="deliberation-info">
                <h3>📋 Détails de la délibération</h3>
                <p><strong>Nom de la délibération :</strong> {{ $deliberation->nom }}</p>
                <p><strong>Semestre :</strong> 
                    @if($deliberation->semestre == '0')
                        Annuel (S1&S2, S3&S4, ou S5&S6)
                    @elseif($deliberation->semestre == '1')
                        Semestre Impair (S1, S3, S5)
                    @elseif($deliberation->semestre == '2')
                        Semestre Pair (S2, S4, S6)
                    @else
                        {{ $deliberation->semestre }}
                    @endif
                </p>
                <p><strong>Année académique :</strong> {{ $deliberation->annee->nom ?? 'Non définie' }}</p>
                <p><strong>Date de publication :</strong> {{ $deliberation->created_at->format('d/m/Y à H:i') }}</p>
                
                @if($deliberation->debut_reclamation && $deliberation->fin_reclamation)
                <div class="warning">
                    <strong>⚠️ Période de réclamation :</strong><br>
                    Du {{ \Carbon\Carbon::parse($deliberation->debut_reclamation)->format('d/m/Y') }} 
                    au {{ \Carbon\Carbon::parse($deliberation->fin_reclamation)->format('d/m/Y') }}
                </div>
                @endif
            </div>

            <div class="access-info">
                <h3>🔐 Comment accéder à vos résultats</h3>
                <p>Pour consulter vos résultats, rendez-vous sur la plateforme des résultats avec votre numéro de matricule :</p>
                <p><strong>Votre matricule :</strong> {{ $etudiant->matricule }}</p>
                <p><strong>Votre email :</strong> {{ $etudiant->email }}</p>
                
                <a href="{{ route('deliberation.index') }}" class="btn">🔍 Consulter mes résultats</a>
            </div>

            <p>Un code de vérification sera envoyé à cette adresse email ({{ $etudiant->email }}) lors de votre connexion pour garantir la sécurité de vos données.</p>

            @if($deliberation->debut_reclamation && $deliberation->fin_reclamation)
            <p><strong>Important :</strong> Si vous souhaitez faire une réclamation concernant vos résultats, vous avez jusqu'au {{ \Carbon\Carbon::parse($deliberation->fin_reclamation)->format('d/m/Y') }} pour le faire.</p>
            @endif

            <p>En cas de difficulté d'accès ou de questions concernant vos résultats, n'hésitez pas à contacter l'administration académique.</p>

            <p>Cordialement,<br>
            <strong>L'Administration de l'ENEAM</strong></p>
        </div>

        <div class="footer">
            <p>Ce message a été envoyé automatiquement. Merci de ne pas répondre à cet email.</p>
            <p>&copy;
                
            {{ date('Y') }} ENEAM - École Nationale d'Économie Appliquée et de Management</p>
        </div>
    </div>
</body>
</html>
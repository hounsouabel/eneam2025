<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Code de vérification</title>
</head>
<body>
    <p>Bonjour {{ $etudiant->preneom }},</p>

    <p>Voici votre code de vérification :</p>

    <h2 style="color: #1a73e8;">{{ $code_attendu }}</h2>

    <p>Ce code est valide pour une durée limitée. Ne le partagez avec personne.</p>

    <p>Cordialement,</p>
    <p>L’équipe pédagogique</p>
</body>
</html>
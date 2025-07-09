<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réclamation traitée</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 650px; margin: auto; background: #fff; border-radius: 10px; padding: 32px; box-shadow: 0 2px 8px #0001;">
        <h2 style="color: #1a56db; margin-bottom: 10px;">Votre réclamation a été traitée</h2>
        <p style="font-size: 16px; margin-bottom: 10px;">
            Bonjour <strong style="color:rgb(158, 85, 171);">{{ $formulaire->nom }} {{ $formulaire->prenom }}</strong>,
        </p>
        <p style="margin-bottom: 18px;">
            Votre réclamation (code de suivi <b>{{ $formulaire->code_suivi }}</b>) a été traitée par le service académique.<br>
            Vous pouvez immédiatement consulter le détail de la décision en cliquant sur le bouton ci-dessous.
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/consultations/reclamations/suivie') }}" style="color: #fff; background: #1a56db; padding: 14px 36px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 16px;">Consulter ma réclamation</a>
        </div>

        <p style="color: #888; font-size: 13px; margin-top: 30px;">
            Ceci est un message automatique, merci de ne pas répondre à cet email.<br>
            ENEAM - Service académique
        </p>
    </div>
</body>
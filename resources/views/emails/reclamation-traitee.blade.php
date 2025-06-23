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
            Bonjour <strong style="color: #7c2d8a;">{{ $formulaire->nom }} {{ $formulaire->prenom }}</strong>,
        </p>
        <p style="margin-bottom: 18px;">
            Votre réclamation (code de suivi <b>{{ $formulaire->code_suivi }}</b>) a été traitée par le service académique.<br>
            Voici le détail pour chaque matière concernée :
        </p>

        @php
            $matieres = array_map('trim', explode(',', $formulaire->matiere));
            $motifs = array_map('trim', explode(',', $formulaire->type_reclamation));
            $commentaires = array_map('trim', explode(',', $formulaire->probleme));
            $notes_avant = $formulaire->note_avant ? array_map('trim', explode(',', $formulaire->note_avant)) : [];
            $notes_apres = $formulaire->note_apres ? array_map('trim', explode(',', $formulaire->note_apres)) : [];
            $decisions = $formulaire->decision_jury ? array_map('trim', explode(';', $formulaire->decision_jury)) : [];
            $count = count($matieres);
        @endphp

        <table style="width:100%; border-collapse:collapse; margin-bottom: 25px;">
            <thead>
                <tr style="background:#f1f5fa; color:#1a56db;">
                    <th style="padding:8px; border:1px solid #e3e3e3;">Matière</th>
                    <th style="padding:8px; border:1px solid #e3e3e3;">Motif</th>
                    <th style="padding:8px; border:1px solid #e3e3e3;">Commentaire</th>
                    <th style="padding:8px; border:1px solid #e3e3e3;">Note avant</th>
                    <th style="padding:8px; border:1px solid #e3e3e3;">Note après</th>
                    <th style="padding:8px; border:1px solid #e3e3e3;">Décision du jury</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 0; $i < $count; $i++)
                <tr style="background:{{ $i%2==0 ? '#fff' : '#f9f9f9' }};">
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $matieres[$i] ?? '-' }}</td>
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $motifs[$i] ?? '-' }}</td>
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $commentaires[$i] ?? '-' }}</td>
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $notes_avant[$i] ?? '-' }}</td>
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $notes_apres[$i] ?? '-' }}</td>
                    <td style="padding:8px; border:1px solid #e3e3e3;">{{ $decisions[$i] ?? 'Non renseignée' }}</td>
                </tr>
                @endfor
            </tbody>
        </table>

        <p style="margin-bottom: 20px;">
            Vous pouvez suivre l’évolution de votre dossier sur la plateforme de suivi des réclamations.<br>
            <a href="{{ url('/consultations/reclamations/suivie') }}" style="color: #fff; background: #1a56db; padding: 12px 28px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 10px;">Suivre ma réclamation</a>
        </p>
        <p style="color: #888; font-size: 13px; margin-top: 30px;">
            Ceci est un message automatique, merci de ne pas répondre à cet email.<br>
            ENEAM - Service académique
        </p>
    </div>
</body>
</html>
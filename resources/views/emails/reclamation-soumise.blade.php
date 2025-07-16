<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réclamation soumise</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 650px; margin: auto; background: #fff; border-radius: 10px; padding: 32px; box-shadow: 0 2px 8px #0001;">
        <h2 style="color: #1a56db; margin-bottom: 10px;">Votre réclamation a bien été soumise</h2>
        <p style="font-size: 16px; margin-bottom: 10px;">
            Bonjour <strong style="color:rgb(158, 85, 171);">{{ $formulaire->nom }} {{ $formulaire->prenom }}</strong>,
        </p>
        <p style="margin-bottom: 18px;">
            Votre réclamation académique a été enregistrée.<br>
            Vous trouverez en pièce jointe le PDF de votre soumission.<br>
            <br>
            <b>Code de suivi :</b> <span style="color:#1a56db;">{{ $formulaire->qr_code_token }}</span>
        </p>
        {{-- Message dynamique et bouton de suivi --}}
        @php
            $showQuittance = false;
            foreach($reclamations ?? [] as $rec) {
                if(($rec['motif'] ?? '') === "L'effort fourni ne reflète pas la note obtenue") {
                    $showQuittance = true;
                    break;
                }
            }
        @endphp
        @if($showQuittance)
            <div style="margin-bottom:16px; padding:12px; background:#eff6ff; border-radius:8px; border:1px solid #3b82f6;">
                <p style="font-weight:bold; color:#1a56db;">📱 Suivi de votre réclamation :</p>
                <p style="color:#2563eb; font-size:14px;">Le QR code présent sur votre formulaire vous permet de suivre l'état de votre réclamation en temps réel.</p>
            </div>
            <div style="padding:12px; background:#fee2e2; border-radius:8px; border:1px solid #ef4444;">
                <span style="font-weight:bold; color:#dc2626;">Important :</span>
                Merci de déposer le formulaire de réclamation <b>accompagné de la quittance de paiement</b> (2000 F CFA au Trésor Public sur le compte de l'ENEAM) auprès du service examen.
            </div>
        @else
            <div style="margin-bottom:16px; padding:12px; background:#eff6ff; border-radius:8px; border:1px solid #3b82f6;">
                <p style="font-weight:bold; color:#1a56db;">📱 Suivi de votre réclamation :</p>
                <p style="color:#2563eb; font-size:14px;">Le QR code présent sur votre formulaire vous permet de suivre l'état de votre réclamation en temps réel.</p>
            </div>
            <p>Merci de déposer le formulaire de réclamation auprès du service examen.</p>
        @endif
        <div style="text-align:center; margin-top:24px;">
            <a
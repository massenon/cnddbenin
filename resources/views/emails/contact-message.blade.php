<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message depuis le site</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #222; line-height: 1.5;">
    <h2 style="margin: 0 0 12px;">Nouveau message depuis le formulaire de contact</h2>

    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse;">
        <tr><td><strong>Nom</strong></td><td>{{ $contact->name }}</td></tr>
        <tr><td><strong>E-mail</strong></td><td>{{ $contact->email }}</td></tr>
        @if($contact->phone)
            <tr><td><strong>Téléphone</strong></td><td>{{ $contact->phone }}</td></tr>
        @endif
        @if($contact->subject)
            <tr><td><strong>Sujet</strong></td><td>{{ $contact->subject }}</td></tr>
        @endif
        <tr><td><strong>Reçu le</strong></td><td>{{ $contact->created_at?->format('d/m/Y H:i') }}</td></tr>
    </table>

    <h3 style="margin: 20px 0 8px;">Message</h3>
    <div style="padding: 12px; border-left: 3px solid #1a7e00; background: #f6f6f6;">
        {!! nl2br(e($contact->message)) !!}
    </div>

    <p style="color: #777; font-size: 12px; margin-top: 24px;">
        Vous pouvez répondre directement à cet e-mail : la réponse sera adressée au visiteur.
        Le message est aussi consultable dans l'espace d'administration.
    </p>
</body>
</html>

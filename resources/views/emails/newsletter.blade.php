<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .footer { font-size: 12px; color: #888; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <!-- On utilise {!! !!} car Quill génère du HTML -->
        {!! \App\Support\HtmlSanitizer::clean($bodyContent) !!}
        
        <div class="footer">
            <p>© {{ date('Y') }} ONG CNDD - Communautés Nature & Développement Durable</p>
            <p>Vous recevez cet email car vous êtes inscrit à notre newsletter.</p>
            @if(!empty($unsubscribeUrl))
                <p><a href="{{ $unsubscribeUrl }}" style="color:#555;">Se désinscrire</a></p>
            @endif
        </div>
    </div>
</body>
</html>
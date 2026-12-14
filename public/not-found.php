<?php
http_response_code(404);
$adresse = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Page introuvable</title>
    <link href="/css/fonts.css" rel="stylesheet" />
    <link href="/css/main.css" rel="stylesheet" />
</head>

<body class="login not-found">
    <div class="contenaire">
        <p class="code-erreur">404</p>
        <h1>Page introuvable</h1>
        <p class="message-erreur">
            La page que vous cherchez n'existe pas ou a été déplacée.
        </p>

        <a class="btn-primary login-button" href="/">
            Retour à l'accueil
        </a>
    </div>

    <div class="details">
        <p>Adresse demandée : <code class="adresse-demandee"><?= $adresse ?></code></p>
        <p class="login-note">Vérifiez l'adresse, ou revenez à la page de connexion.</p>
    </div>
</body>

</html>

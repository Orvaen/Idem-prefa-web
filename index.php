<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Prefa</title>
    <link href="./css/fonts.css" rel="stylesheet" />
    <link href="./css/main.css" rel="stylesheet" />
</head>

<body class="login">
    <div class="contenaire">
        <form class="form-group">
            <h1>Idem Préfabrication - Login</h1>
            <!-- User name -->
            <div>
                <label class="text-label">User name</label>
                <input type="text" class="form-control" placeholder="n.prenom"></input>
            </div>

            <!-- Password -->
            <div>
                <label class="text-label">Password</label>
                <input type="password" class="form-control" placeholder="••••••••••••••••"></input>
            </div>

            <button class="btn-primary login-button">
                Connexion
            </button>

        </form>
    </div>

    <div class="details" id="login-details">
        <p>
            <label class="control-label">
                <span translate="yes">Serveur</span>:
                <?php
                echo "<b id='server-name'>" . htmlspecialchars($_SERVER['SERVER_NAME']) . "</b>";
                ?>
            </label>
        </p>
        <p id="login-note" class="login-note">Connectez-vous avec votre compte d'utilisateur du serveur.</p>
    </div>
</body>

</html>
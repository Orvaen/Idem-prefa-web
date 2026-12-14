<?php
require(__DIR__ . '/../bootstrap.php');
session_start();

use App\Models\Utilisateur;

$erreure = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = strtolower(trim($_POST['nom'] ?? ''));
    $password = $_POST['password'] ?? '';

    $utilisateur = Utilisateur::where('nom', $nom)->first();

    if ($utilisateur == null) {
        $erreure = "Vérifier le mot de passe et le nom d'utilisateur. constituer de n.prenom";
    } else {
        if (password_verify($password, $utilisateur->password_hash)) {
            $_SESSION["UTILISATEUR_NAME"] = $utilisateur->name;
            $_SESSION["UTILISATEUR_ID"] = $utilisateur->id;

            header('Location: /dashboard.php');
            exit();
        } else {
            $erreure = "Vérifier le mot de passe et le nom d'utilisateur. constituer de n.prenom";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Prefa</title>
    <link href="./css/fonts.css" rel="stylesheet" />
    <link href="./css/main.css" rel="stylesheet" />
    <link href="./assets/cropped-picto-logo-idem-192x192.png" rel="icon" />
</head>

<body class="login">
    <div class="contenaire">
        <?php if ($erreure !== ''): ?>
            <div class="contenaire-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14px">
                    <circle cx="256" cy="256" r="256" fill="#F04444" />
                    <path d="M223 128 C220 91 292 91 289 128 L279 324 C277 356 235 356 233 324 Z" fill="#FFFFFF" />
                    <circle cx="256" cy="389" r="23" fill="#FFFFFF" />
                </svg>

                <p>
                    <?php
                    echo "<span id='server-error'>" . htmlspecialchars($erreure) . "</span>";
                    ?>

                </p>
            </div>
        <?php endif; ?>

        <form class="form-group" method="post">
            <h1>Idem Préfabrication - Login</h1>
            <!-- User name -->
            <div>
                <label class="text-label">User name</label>
                <input type="text" class="form-control" placeholder="p.prenom" name="nom"></input>
            </div>

            <!-- Password -->
            <div>
                <label class="text-label">Password</label>
                <input type="password" class="form-control" placeholder="••••••••••••••••" name="password" />
            </div>

            <button class="btn-primary login-button">
                Connexion
            </button>
        </form>
    </div>

    <div class="details" id="login-details">
        <label class="control-label">
            <span translate="yes">Serveur</span>:
            <?php
            echo "<b id='server-name'>" . htmlspecialchars($_SERVER['SERVER_NAME']) . "</b>";
            ?>
        </label>

        <p id="login-note" class="login-note">Connectez-vous avec votre compte d'utilisateur du serveur.</p>
    </div>
</body>

</html>
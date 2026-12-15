<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Dashboard</title>
    <link href="/css/components/btn.css" rel="stylesheet" />
    <link href="./css/dashboard.css"  rel="stylesheet" />
    <link href="./css/fonts.php" rel="stylesheet" />

</head>

<body>
        <?php
        echo "<b id='utilisateur-name'>" . htmlspecialchars($_SESSION['UTILISATEUR_NAME']) . "</b>";
        ?>
    <form method="post" action="/logout.php">
        <button>Déconnexion</button>
    </form>
</body>

</html>
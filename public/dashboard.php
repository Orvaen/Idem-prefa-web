<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Dashboard</title>
</head>

<body>
    <p>
        <?php
        echo "<b id='utilisateur-name'>" . htmlspecialchars($_SESSION['UTILISATEUR_NAME']) . "</b>";
        ?>
    </p>
</body>

</html>
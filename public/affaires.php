<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr" class="h-full w-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Affaires</title>
    <link href="./css/fonts.php" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primaire: #06c;
            --color-primaire-fonce: #004080;
            --color-danger: #c9190b;
            --font-display: 'Idem Display', system-ui, sans-serif;
            --font-sans: 'Idem Text', system-ui, sans-serif;
        }
    </style>
</head>

<body class="flex bg-[#F6F6F6] flex-1 h-full w-full">
    <div class="flex flex-1 flex-col h-full">
        <?php include './components/header.php'; ?>

        <main class="flex flex-1">
            <?php include './components/sidebar.php'; ?>

        </main>

    </div>
</body>

</html>
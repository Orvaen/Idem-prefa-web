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
    <title>Idem - Dashboard</title>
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

<body class="flex bg-[#e8e8e8] flex-1 ">
    <div class="flex flex-1">
        <header class="bg-[#fffefe] w-full min-h-[52px] top-0 flex items-center">
            <!-- TODO: Future croix -->
            <a href="/">
                <img src="./assets/logo-idem.svg" alt="Idem" class="p-2" height="24px" width="153px">
            </a>

            <div class="ml-auto text-center flex mr-3">
                <p class="bg-[var(--color-primaire)] w-[24px] h-[24px] text-white rounded-full font-sans mr-1 flex items-center text-center">
                    <span class="text-xs w-full">
                        RE
                    </span>
                </p>

                <?php
                echo $_SESSION['UTILISATEUR_NAME']
                ?>
            </div>
        </header>
    </div>

</body>

</html>
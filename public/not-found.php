<?php
http_response_code(404);
$adresse = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Page introuvable</title>
    <link href="./css/fonts.php" rel="stylesheet" />
    <!-- cdn tailwindcss 4 -->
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

<body class="grid h-full leading-[normal] bg-[#333] bg-[url(/assets/bg-plain.jpg)] bg-cover bg-top bg-no-repeat gap-x-16 grid-rows-[1fr_auto_auto_1fr] grid-cols-[minmax(0,1fr)_repeat(2,minmax(auto,34rem))_minmax(0,1fr)]">
    <div class="col-start-2 row-start-2 w-full bg-white p-8 text-[#333]">
        <p class="font-display text-8xl font-bold text-primaire">404</p>
        <h1 class="mt-4 mb-2 font-display text-[18pt] font-normal">Page introuvable</h1>

        <p class="message-erreur">
            La page que vous cherchez n'existe pas ou a été déplacée.
        </p>

        <a class="mt-8 flex w-full cursor-pointer items-center justify-center rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce" href="/dashboard.php">
            Retour à l'accueil
        </a>
    </div>
</body>

</html>

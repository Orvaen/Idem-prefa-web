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

<body class="flex bg-[#F6F6F6] flex-1 h-full w-full flex-col">
    <?php include './components/header.php'; ?>
    <div class="flex flex-1 flex-col h-full">

        <main class="flex flex-1 ">
            <?php include './components/sidebar.php'; ?>

            <div class="w-full">
                <!-- Card de bienvenue -->
                <div class="bg-[#07529e] text-white font-sans">
                    <p class="p-2 text-xs">
                        Tableau de bord > Affaires
                    </p>

                    <h1 class="p-2 text-2xl">
                        Affaires
                    </h1>

                    <div class="bg-[#fffefe] text-black p-1 flex ml-auto">
                        <div class="w-full"></div>

                        <div class="flex gap-2">
                            <div class="relative w-80 text-[#626262] focus-within:text-primaire ml-auto">
                                <!-- Loupe -->
                                <svg class="pointer-events-none absolute top-1/2 left-2 size-4 -translate-y-1/2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>

                                <input
                                    type="search"
                                    name="q"
                                    aria-label="Rechercher une affaire"
                                    placeholder="Rechercher..."
                                    class="block h-full w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white py-1 pr-2 pl-8 text-[.875rem] text-[#151515] outline-none transition-[border-color] duration-150 ease-in-out placeholder:text-[#8a8d90] hover:border-b-primaire focus:border-b-2 focus:border-b-primaire focus:pb-[calc(.25rem-1px)]" />
                            </div>


                            <button class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce disabled:cursor-not-allowed disabled:opacity-70">Ajouter</button>
                        </div>
                    </div>
                </div>


        </main>

    </div>
</body>

</html>
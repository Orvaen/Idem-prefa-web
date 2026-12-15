<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}


// on récupére l'identifiant utilisateur
$avatarname = $_SESSION['UTILISATEUR_IDENTIFIANT'];

$avatar_first = mb_substr($avatarname, 0, 1);

// identifiant = r.e ON PREND DONC LE 3 CARACTERE
$avatar_second = mb_substr($avatarname, 0, 3);
$COMPLETE_AVATAR_NAME = $avatar_first . '' . $avatar_second[2];


$navigation = [
    [
        'titre' => 'Tableau de bord',
        'lien' => '/dashboard.php',
        'icone' => 'M74.7 125.6l0 276.8c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-277.4c0-8.3 3.3-16.3 9.2-22.2s13.9-9.2 22.2-9.2l102.7 0c6.7 0 13.3 2.2 18.7 6.2c0 0 0 0 0 0l53.4 40 133.3 0c8.3 0 16.3 3.3 22.2 9.2s9.2 13.9 9.2 22.2l0 46.2c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-45.6-132.9 0-.1 0c-6.7 0-13.3-2.2-18.7-6.2c0 0 0 0 0 0l-53.4-40-101.9 0zm57.2 107.9l-51 152.9 305.3 0 51-152.9-305.2 0zm-18.8-26c5.4-3.9 11.8-6 18.4-6l306.4 0c5 0 9.9 1.2 14.3 3.4c4.4 2.3 8.3 5.5 11.2 9.6c2.9 4 4.8 8.7 5.6 13.6s.3 9.9-1.2 14.6c0 0 0 0 0 .1L412.8 407.5c-2.2 6.5-8.3 10.9-15.2 10.9l-339 0c-5.1 0-10-2.5-13-6.6s-3.8-9.5-2.2-14.4l58.1-174.2c0 0 0 0 0 0c2.1-6.3 6.1-11.7 11.4-15.6z'
    ],
    [
        'titre' => 'Affaires',
        'lien' => '/affaires.php',
        'icone' => 'M74.7 125.6l0 276.8c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-277.4c0-8.3 3.3-16.3 9.2-22.2s13.9-9.2 22.2-9.2l102.7 0c6.7 0 13.3 2.2 18.7 6.2c0 0 0 0 0 0l53.4 40 133.3 0c8.3 0 16.3 3.3 22.2 9.2s9.2 13.9 9.2 22.2l0 46.2c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-45.6-132.9 0-.1 0c-6.7 0-13.3-2.2-18.7-6.2c0 0 0 0 0 0l-53.4-40-101.9 0zm57.2 107.9l-51 152.9 305.3 0 51-152.9-305.2 0zm-18.8-26c5.4-3.9 11.8-6 18.4-6l306.4 0c5 0 9.9 1.2 14.3 3.4c4.4 2.3 8.3 5.5 11.2 9.6c2.9 4 4.8 8.7 5.6 13.6s.3 9.9-1.2 14.6c0 0 0 0 0 .1L412.8 407.5c-2.2 6.5-8.3 10.9-15.2 10.9l-339 0c-5.1 0-10-2.5-13-6.6s-3.8-9.5-2.2-14.4l58.1-174.2c0 0 0 0 0 0c2.1-6.3 6.1-11.7 11.4-15.6z'
    ]
];

$page_courante = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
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

<body class="flex bg-[#F6F6F6] flex-1 h-full">
    <div class="flex flex-1 flex-col h-full">
        <header class="bg-[#fffefe] w-full min-h-[52px] top-0 flex items-center border-[#ededed]  border-b">
            <!-- TODO: Future croix -->
            <a href="/">
                <img src="./assets/logo-idem.svg" alt="Idem" class="p-2" height="24px" width="153px">
            </a>

            <div class="ml-auto text-center flex mr-3">
                <p class="bg-[var(--color-primaire)] w-[24px] h-[24px] text-white rounded-full font-sans mr-1 flex items-center text-center">
                    <span class="text-xs w-full">
                        <?php echo strtoupper($COMPLETE_AVATAR_NAME); ?>
                    </span>
                </p>

                <?php echo $_SESSION['UTILISATEUR_PRENOM'] . ' ' . $_SESSION['UTILISATEUR_NAME'] ?>
            </div>
        </header>

        <main class="flex flex-1">
            <!-- left sidebar -->
            <div class="flex bg-[#fffefe] border-[#ededed] border-r w-67">
                <ul class="flex w-full flex-col gap-1 p-2">
                    <?php foreach ($navigation as $entree): ?>
                        <?php $active = $entree['lien'] === $page_courante; ?>
                        <li>
                            <a href="<?= htmlspecialchars($entree['lien']) ?>"
                                class="flex min-h-12 items-center gap-3 rounded px-2 py-1 <?= $active ? 'bg-primaire/12 text-primaire' : 'hover:bg-black/4' ?>">
                                <svg class="size-5 shrink-0" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
                                    <path d="<?= $entree['icone'] ?>" />
                                </svg>
                                <span><?= htmlspecialchars($entree['titre']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>

            <div class="w-full p-2">
                <!-- Card de bienvenue -->
                <div class="bg-[#07529e] rounded-xl text-white font-sans ">
                    <h1 class="text-3xl font-semibold px-4 pt-4 pb-2 ">
                        Bonjour <?php echo $_SESSION['UTILISATEUR_PRENOM']; ?>
                    </h1>

                    <div class="px-4 pt-2 pb-4">

                        <span>Bienvenue sur votre gestionaire d'affaire Idem.</span>
                    </div>

                </div>

            </div>

        </main>
    </div>

</body>

</html>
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
        'icone' => 'M76.5 74.2l130.6 0 0 205-130.6 0 0-205zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 226.3c0 11.8 9.6 21.3 21.3 21.3l151.9 0c11.8 0 21.3-9.6 21.3-21.3l0-226.3c0-11.8-9.6-21.3-21.3-21.3l-151.9 0zM306.1 237l131.3 0 0 200.5-131.3 0 0-200.5zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 221.8c0 11.8 9.6 21.3 21.3 21.3l152.7 0c11.8 0 21.3-9.6 21.3-21.3l0-221.8c0-11.8-9.6-21.3-21.3-21.3l-152.7 0zM306.1 74.2l131.3 0 0 64.5-131.3 0 0-64.5zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 85.8c0 11.8 9.6 21.3 21.3 21.3l152.7 0c11.8 0 21.3-9.6 21.3-21.3l0-85.8c0-11.8-9.6-21.3-21.3-21.3l-152.7 0zM76.5 373l130.6 0 0 64.5-130.6 0 0-64.5zM65.8 341c-11.8 0-21.3 9.6-21.3 21.3l0 85.8c0 11.8 9.6 21.3 21.3 21.3l151.9 0c11.8 0 21.3-9.6 21.3-21.3l0-85.8c0-11.8-9.6-21.3-21.3-21.3L65.8 341z'
    ],
    [
        'titre' => 'Affaires',
        'lien' => '/affaires.php',
        'icone' => 'M74.7 125.6l0 276.8c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-277.4c0-8.3 3.3-16.3 9.2-22.2s13.9-9.2 22.2-9.2l102.7 0c6.7 0 13.3 2.2 18.7 6.2c0 0 0 0 0 0l53.4 40 133.3 0c8.3 0 16.3 3.3 22.2 9.2s9.2 13.9 9.2 22.2l0 46.2c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-45.6-132.9 0-.1 0c-6.7 0-13.3-2.2-18.7-6.2c0 0 0 0 0 0l-53.4-40-101.9 0zm57.2 107.9l-51 152.9 305.3 0 51-152.9-305.2 0zm-18.8-26c5.4-3.9 11.8-6 18.4-6l306.4 0c5 0 9.9 1.2 14.3 3.4c4.4 2.3 8.3 5.5 11.2 9.6c2.9 4 4.8 8.7 5.6 13.6s.3 9.9-1.2 14.6c0 0 0 0 0 .1L412.8 407.5c-2.2 6.5-8.3 10.9-15.2 10.9l-339 0c-5.1 0-10-2.5-13-6.6s-3.8-9.5-2.2-14.4l58.1-174.2c0 0 0 0 0 0c2.1-6.3 6.1-11.7 11.4-15.6z'
    ],
    [
        'titre' => 'Profil',
        'lien' => '/profil.php',
        'icone' => 'M108 74.7c-.1 0-.2 0-.3 .1s-.1 .2-.1 .3l0 361.8c0 .1 0 .2 .1 .3s.2 .1 .3 .1l296 0c.1 0 .2 0 .3-.1s.1-.2 .1-.3l0-256.5L298.7 74.7 108 74.7zM85 52.2c6.1-6.1 14.3-9.5 22.9-9.5l197.3 0c4.2 0 8.3 1.7 11.3 4.7L431.7 162.5c3 3 4.7 7.1 4.7 11.3l0 263.1c0 8.6-3.4 16.9-9.5 22.9s-14.3 9.5-22.9 9.5l-296 0c-8.6 0-16.9-3.4-22.9-9.5s-9.5-14.3-9.5-22.9l0-361.8c0-8.6 3.4-16.9 9.5-22.9zm220.3-9.5c8.8 0 16 7.2 16 16l0 99.1 99.1 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-115.1 0c-8.8 0-16-7.2-16-16l0-115.1c0-8.8 7.2-16 16-16zM256 220.1a25.9 25.9 0 1 0 0 51.9 25.9 25.9 0 1 0 0-51.9zm57.9 25.9a57.9 57.9 0 1 1 -115.9 0 57.9 57.9 0 1 1 115.9 0zm-57.4 98.5c-28.3 0-51.3 23-51.3 51.3c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-46 37.3-83.3 83.3-83.3s83.3 37.3 83.3 83.3c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-28.3-23-51.3-51.3-51.3z'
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
            <!-- Idem logo -->
            <a href="/">
                <img src="./assets/logo-idem.svg" alt="Idem" class="p-2" height="24px" width="153px">
            </a>

            <!-- Avatar et identifiant -->
            <button class="ml-auto text-center flex hover:bg-black/4 p-5" id="profil-users" popovertarget="menu-profil">
                <p class="bg-[var(--color-primaire)] w-[24px] h-[24px] text-white rounded-full font-sans mr-1 flex items-center text-center">
                    <span class="text-xs w-full">
                        <?php echo strtoupper($COMPLETE_AVATAR_NAME); ?>
                    </span>
                </p>

                <?php echo $_SESSION['UTILISATEUR_PRENOM'] . ' ' . $_SESSION['UTILISATEUR_NAME'] ?>
            </button>


            <div id="menu-profil" popover
                class="inset-auto top-14 right-3 w-56 rounded border border-[#ededed] bg-white p-1 shadow-lg mt-2">
                <a href="/profil.php" class="block rounded px-3 py-2 hover:bg-black/4">Mon profil</a>
                <form method="post" action="/logout.php">
                    <button class="block w-full cursor-pointer rounded px-3 py-2 text-left hover:bg-black/4">
                        Déconnexion
                    </button>
                </form>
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
                                class="flex min-h-8 items-center gap-3 rounded px-2 py-1 <?= $active ? 'bg-primaire/12 text-primaire' : 'hover:bg-black/4' ?>">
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
                    <h1 class="text-3xl font-semibold px-4 pt-4 pb-2 font-display ">
                        Bonjour <?php echo $_SESSION['UTILISATEUR_PRENOM']; ?>
                    </h1>

                    <div class="px-4 pt-2 pb-4">

                        <span>Bienvenue sur votre gestionaire d'affaire Idem.</span>
                    </div>
                </div>

                <div class="p-2 flex ">
                    <button class="flex min-w-35 bg-[#fffefe] p-4 rounded-xl ">
                        <svg class="svg-inline--fa fa-file" aria-hidden="true" focusable="false" data-prefix="fak" data-icon="file" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 1em;">
                            <path class="" fill="currentColor" d="M107.9 74.7c-.1 0-.2 0-.3 .1s-.1 .2-.1 .3l0 361.8c0 .1 0 .2 .1 .3s.2 .1 .3 .1l296 0c.1 0 .2 0 .3-.1s.1-.2 .1-.3l0-256.5L298.6 74.7l-190.7 0zM85 52.2c6.1-6.1 14.3-9.5 22.9-9.5l197.3 0c4.2 0 8.3 1.7 11.3 4.7L431.7 162.5c3 3 4.7 7.1 4.7 11.3l0 263.1c0 8.6-3.4 16.9-9.5 22.9s-14.3 9.5-22.9 9.5l-296 0c-8.6 0-16.9-3.4-22.9-9.5s-9.5-14.3-9.5-22.9l0-361.8c0-8.6 3.4-16.9 9.5-22.9zm220.3-9.5c8.8 0 16 7.2 16 16l0 99.1 99.1 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-115.1 0c-8.8 0-16-7.2-16-16l0-115.1c0-8.8 7.2-16 16-16zM174.2 272.4c0-8.8 7.2-16 16-16l131.6 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-131.6 0c-8.8 0-16-7.2-16-16zm0 65.8c0-8.8 7.2-16 16-16l131.6 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-131.6 0c-8.8 0-16-7.2-16-16z"></path>
                        </svg>
                        <a href="/affaires.php" class="font-sans ml-2">Ajouter une affaire</a>
                    </button>
                </div>


            </div>
        </main>
    </div>

</body>

</html>
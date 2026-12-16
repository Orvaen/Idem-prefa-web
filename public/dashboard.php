<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}
$loginSuccess = $_SESSION['login_success'] ?? false;
unset($_SESSION['login_success']);

?>

<!DOCTYPE html>
<html lang="fr" class="h-full w-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Dashboard</title>
    <link href="./css/fonts.php" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primaire: #06c;
            --color-primaire-fonce: #004080;
            --color-danger: #c9190b;
            --font-display: 'Idem Display', system-ui, sans-serif;
            --font-sans: 'Idem Text', system-ui, sans-serif;
            --font-lato: 'Lato', sans-serif;
        }
    </style>
</head>

<body class="flex bg-[#F6F6F6] flex-1 h-full">
    <div class="flex flex-1 flex-col h-full">
        <!-- Header en composant réutilisable ! -->
        <?php include './components/header.php'; ?>

        <main class="flex flex-1">
            <!-- Left sidebar -->
            <?php include './components/sidebar.php'; ?>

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


    <?php if ($loginSuccess): ?>
        <div
            id="login-success-modal"
            class="absolute bg-white w-80 flex flex-col bottom-0 right-0 px-2 py-4  rounded ">

            <!-- Icône de succès -->
            <div>
                <svg
                    class="size-9 text-green-600"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m5 12 4 4L19 6" />

                </svg>

                <div class="flex flex-col ">
                    <h2 class="mb-2 text-xl font-semibold text-[#333]">
                        Connexion réussie !
                    </h2>

                    <p class="mb-6 text-sm text-gray-500">
                        Bienvenue,
                        <?= htmlspecialchars($_SESSION['UTILISATEUR_PRENOM']) ?>.
                    </p>

                </div>
            </div>

            <button
                type="button"
                onclick="document.getElementById('login-success-modal').style.display='none'"
                class="w-full cursor-pointer rounded-[3px] bg-primaire px-4 py-2 text-white hover:bg-primaire-fonce">
                Continuer
            </button>
        </div>

        <script>
            document.getElementById('login-success-modal').showModal();
        </script>

    <?php endif; ?>

</body>

</html>
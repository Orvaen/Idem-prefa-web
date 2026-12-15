<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}

require(__DIR__ . '/../bootstrap.php');

use App\Models\Affaire;
use App\Models\Utilisateur;
use App\Models\Role;

$user_charger_affaire = Utilisateur::whereHas('role', fn($q) => $q->where('code', Role::CHARGE_D_AFFAIRE))->orderBy('nom')->get();
$affaires = Affaire::with('chargeAffaire')->orderBy('nom')->get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $CHARGER_AFFAIRE = $_POST['CHARGER_AFFAIRE'];

    Affaire::create(['nom' => $nom, 'charge_affaire_id' => $CHARGER_AFFAIRE]);

    // rediriger
    header('Location: /affaires.php');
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

                            <label
                                for="modal-affaire"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce">
                                Ajouter
                            </label>

                        </div>
                    </div>

                    <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_50px]">
                        <ul class="grid h-12 grid-cols-(--colonnes) items-center border-b border-[#b5b5b5] pl-4 pr-3 font-bold">
                            <li>Nom de l'affaire</li>
                            <li>État</li>
                            <li>Chargé d'affaire</li>
                            <li>Nombre de demandes</li>
                            <li></li>
                        </ul>
                    </div>

                    <?php foreach ($affaires as $affaire): ?>
                        <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_50px]">
                            <ul class="grid h-12 grid-cols-(--colonnes) items-center border-b border-[#b5b5b5] pl-4 pr-3 ">
                                <li><?php echo $affaire->nom ?></li>
                                <li>A valider</li>
                                <li><?php echo $affaire->chargeAffaire->prenom . ' ' . $affaire->chargeAffaire->nom ?></li>
                                <li>0</li>
                                <li></li>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>

                <input type="checkbox" id="modal-affaire" class="peer hidden" />

                <!-- Modal Nouvelle affaire -->
                <div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 peer-checked:flex">
                    <!-- Fermeture en cliquant sur l'arrière-plan -->
                    <label for="modal-affaire" class="absolute inset-0 cursor-pointer"></label>

                    <!-- Contenu du modal -->
                    <div class="relative w-[90%] max-w-lg bg-white p-6 shadow-xl">

                        <!-- Header -->
                        <div class="mb-6 flex items-center justify-between  pb-4">

                            <h1 class="font-display text-xl text-[#333]">
                                Nouvelle affaire
                            </h1>

                            <label
                                for="modal-affaire"
                                class="cursor-pointer text-2xl text-gray-500 hover:text-black">
                                &times;
                            </label>

                        </div>

                        <!-- Formulaire -->
                        <form method="post" class="space-y-5">

                            <div>
                                <label for="nom" class="mb-2 block text-sm font-semibold">
                                    Nom de l'affaire
                                </label>

                                <input
                                    type="text"
                                    id="nom"
                                    name="nom"
                                    required
                                    placeholder="Nom de l'affaire"
                                    class="block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-2 outline-none focus:border-b-primaire" />
                            </div>

                            <div>
                                <label for="charge-affaire" class="mb-2 block text-sm font-semibold">
                                    Chargé d'affaire
                                </label>

                                <input
                                    type="number"
                                    id="charge-affaire"
                                    name="CHARGER_AFFAIRE"
                                    required
                                    min="1"
                                    placeholder="Identifiant du chargé d'affaire"
                                    class="block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-2 outline-none focus:border-b-primaire" />

                                <div class="flex flex-col">
                                    <ul>
                                        <?php foreach ($user_charger_affaire as $user): ?>
                                            <li data-id="<?= $user->id ?>"><?php echo $user->nom . ' ' . htmlspecialchars($users->prenom) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="flex justify-end gap-3 border-t border-gray-200 pt-4">

                                <label
                                    for="modal-affaire"
                                    class="cursor-pointer rounded-[3px] border border-gray-300 px-4 py-2 hover:bg-gray-100">
                                    Annuler
                                </label>

                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-[3px] bg-primaire px-4 py-2 text-white hover:bg-primaire-fonce">
                                    Créer l'affaire
                                </button>

                            </div>

                        </form>
                    </div>
                </div>

                <?php
                if ($affaires->isEmpty()) echo '<div class="font-lato bg-[#fffefe] text-center font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_50px]"> Aucune affaire trouvée. Veuilliez créé une affaire </div>' ?>
        </main>
    </div>
</body>

</html>
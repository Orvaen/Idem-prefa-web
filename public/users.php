<?php
session_start();

require(__DIR__ . '/../bootstrap.php');

if ($_SESSION['UTILISATEUR_ROLE'] != 'charge-production') {
    header('Location: /dashboard.php');
    exit();
}

use App\Models\Role;
use App\Models\Utilisateur;

$q = trim($_GET['q'] ?? '');

$requete = Utilisateur::with('role')->orderBy('id');

if ($q !== '') {
    $requete->where('nom', 'ilike', '%' . $q . '%');
}

$users = $requete->get();
$roles = Role::orderBy('id')->get();

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];

    Utilisateur::create([
        ''
    ]);

}


// var_dump($users);

?>
<!DOCTYPE html>
<html lang="fr" class="h-full w-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Utilisateur</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet" />

    <link href="./css/fonts.php" rel="stylesheet" />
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
        <?php include './components/header.php'; ?>
        <main class="flex flex-1">
            <?php include './components/sidebar.php'; ?>

            <div class="w-full">
                <!-- Card de bienvenue -->
                <div class="bg-[#07529e] text-white font-sans">
                    <p class="p-2 text-xs">
                        Tableau de bord > Utilisateur
                    </p>

                    <h1 class="p-2 text-2xl">
                        Utilisateur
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

                                <form method="get">
                                    <input
                                        type="search"
                                        name="q"
                                        value="<?= htmlspecialchars($q) ?>"
                                        aria-label="Rechercher une affaire"
                                        placeholder="Rechercher..."
                                        class="block h-full w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white py-1 pr-2 pl-8 text-[.875rem] text-[#151515] outline-none transition-[border-color] duration-150 ease-in-out placeholder:text-[#8a8d90] hover:border-b-primaire focus:border-b-2 focus:border-b-primaire focus:pb-[calc(.25rem-1px)]" />
                                </form>
                            </div>

                            <label
                                for="modal-create-users"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce">
                                Créé un utilisateur
                            </label>

                        </div>
                    </div>

                    <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_200px]">
                        <ul class="grid h-12 grid-cols-(--colonnes) items-center border-b border-[#b5b5b5] pl-4 pr-3 font-bold white-space-nowrap">
                            <li>Nom</li>
                            <li class="white-space-nowrap">Prénom</li>
                            <li>Role</li>
                            <li>Identifiant</li>
                            <li>Créé à</li>
                        </ul>
                    </div>

                    <?php foreach ($users as $user): ?>
                        <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_200px] hover:bg-[#e3e3e3]">
                            <ul class="grid h-12 grid-cols-(--colonnes) items-center border-[#ededed] border-b pl-4 pr-3 ">
                                <li><?= $user->nom ?></li>
                                <li><?= $user->prenom ?></li>
                                <li><?= htmlspecialchars($user->role->nom) ?></li>
                                <li><?= $user->identifiant ?></li>
                                <li><?= $user->created_at ?></li>
                            </ul>
                        </div>

                    <?php endforeach; ?>
                </div>
            </div>

            <input type="checkbox" id="modal-create-users" class="peer/add hidden" />

            <!-- Modal créé un utilisateur -->
            <div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 peer-checked/add:flex">
                <!-- Fermeture en cliquant sur l'arrière-plan -->
                <label for="modal-create-users" class="absolute inset-0 cursor-pointer"></label>

                <!-- Contenu du modal -->
                <div class="relative w-[90%] max-w-lg bg-white p-6 shadow-xl">
                    <!-- Header -->
                    <div class="mb-6 flex items-center justify-between  pb-4">

                        <h1 class="font-display text-xl text-[#333]">
                            Créé un nouvelle utilisateur
                        </h1>

                        <label
                            for="modal-create-users"
                            class="cursor-pointer text-2xl text-gray-500 hover:text-black">
                            &times;
                        </label>

                    </div>

                    <!-- Formulaire -->
                    <form method="post" class="space-y-5">
                        <div>
                            <label for="nom" class="mb-2 block text-sm font-semibold">
                                Nom de l'utilisateur
                            </label>

                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                required
                                placeholder="Nom de l'utilisateur"
                                class="block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-2 outline-none focus:border-b-primaire" />
                        </div>

                        <div>
                            <label for="charge-affaire" class="mb-2 block text-sm font-semibold">
                                Prénom
                            </label>

                            <input
                                type="number"
                                id="charge-affaire"
                                name="CHARGER_AFFAIRE"
                                required
                                min="1"
                                placeholder="Identifiant du chargé d'affaire"
                                class="block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-2 outline-none focus:border-b-primaire" />
                        </div>

                        <div>
                            <label for="charge-affaire" class="mb-2 block text-sm font-semibold">
                                Role
                            </label>

                            <select name="role_id" class="bg-primaire w-full p-1 text-white rounded ">
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role->id ?>"><?= htmlspecialchars($role->nom) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 border-t border-gray-200 pt-4">
                            <label
                                for="modal-create-users"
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
        </main>
    </div>
</body>

</html>
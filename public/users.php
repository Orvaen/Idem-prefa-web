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
    $name = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $role_id = $_POST['role_id'];

    // récupérer la premiére lettre
    $firstname =  mb_substr($prenom, 0, 1);
    // enlever les espaces du prenom
    $lastname_normalize_by_espace = str_replace(' ', '', $name);
    // tous mettre en minuscule
    $lastname = mb_strtolower($lastname_normalize_by_espace);
    $identifiant = mb_strtolower($firstname[0]) . '.' . $lastname;

    Utilisateur::create([
        'nom' => $name,
        'prenom' => $prenom,
        'identifiant' => $identifiant,
        'role_id' => $role_id
    ]);

    header('Location: /users.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Utilisateur</title>
    <?php include './components/head.php'; ?>
</head>

<body>
    <div class="contenaire">
        <?php include './components/header.php'; ?>
        <main>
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
                                <form method="get">
                                    <input
                                        type="search"
                                        name="q"
                                        value="<?= htmlspecialchars($q) ?>"
                                        aria-label="Rechercher une affaire"
                                        placeholder="Rechercher..."
                                        class="btn-primaire" />
                                </form>
                            </div>

                            <label
                                for="modal-create-users"
                                class="label-btn">
                                Créé un utilisateur
                            </label>

                        </div>
                    </div>

                    <div class="tableau">
                        <ul class="grid h-12 grid-cols-(--colonnes) items-center border-b border-[#b5b5b5] pl-4 pr-3 font-bold white-space-nowrap">
                            <li>Nom</li>
                            <li>Prénom</li>
                            <li>Role</li>
                            <li>Identifiant</li>
                            <li>Créé à</li>
                        </ul>
                    </div>

                    <?php foreach ($users as $user): ?>
                        <div class="tableau">
                            <ul class="ligne">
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

            <input type="checkbox" id="modal-create-users" class="modal-toggle hidden" />

            <!-- Modal créé un utilisateur -->
            <div class="modal">
                <!-- Fermeture en cliquant sur l'arrière-plan -->
                <label for="modal-create-users" class="absolute inset-0 cursor-pointer"></label>

                <!-- Contenu du modal -->
                <div class="modal-contenu">
                    <!-- Header -->
                    <header>
                        <h1 class="font-display text-xl text-[#333]">
                            Créé un nouvelle utilisateur
                        </h1>

                        <label
                            for="modal-create-users"
                            class="close">
                            &times;
                        </label>
                    </header>

                    <!-- Formulaire -->
                    <form method="post" class="space-y-5">
                        <div>
                            <label for="nom" class="mb-2 block text-sm font-semibold">
                                Nom
                            </label>

                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                required
                                placeholder="Nom de l'utilisateur"
                                class="btn-primaire" />
                        </div>

                        <div>
                            <label for="charge-affaire" class="mb-2 block text-sm font-semibold">
                                Prénom
                            </label>

                            <input
                                type="text"
                                id="prenom"
                                name="prenom"
                                required
                                min="1"
                                placeholder="Prénom de l'utilisateur"
                                class="btn-primaire" />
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
                                class="label-btn">
                                Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
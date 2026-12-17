<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}

if ($_SESSION['UTILISATEUR_ROLE'] != 'charge-production') {
    header('Location: /dashboard.php');
    exit();
}

require(__DIR__ . '/../bootstrap.php');

use App\Models\Affaire;
use App\Models\Utilisateur;
use App\Models\Role;

$n_page = 13;
$page = max(1, (int) ($_GET['page'] ?? 1));

$user_charger_affaire = Utilisateur::whereHas('role', fn($q) => $q->where('code', Role::CHARGE_D_AFFAIRE))->orderBy('nom')->get();

$total = Affaire::count();
$nb_pages = max(1, (int) ceil($total / $n_page));
$q = trim($_GET['q'] ?? '');

$requete = Affaire::query();

if ($q !== '') {
    $requete->where('nom', 'ilike', '%' . $q . '%');
}

$total = (clone $requete)->count();
$nb_pages = max(1, (int) ceil($total / $n_page));

$affaires = $requete->with(['chargeAffaire', 'valideePar'])
    ->orderBy('nom')
    ->skip(($page - 1) * $n_page)
    ->take($n_page)
    ->get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['supprimer_id'])) {
        $affaire = Affaire::find((int) $_POST['supprimer_id']);

        if ($affaire === null) {
            $_SESSION['erreure'] = "L'affaire n'a pas été trouvée.";
        } else {
            $affaire->delete();
        }
    } elseif (isset($_POST['valider_id'])) {
        $affaire = Affaire::find((int) $_POST['valider_id']);

        if ($affaire === null) {
            $_SESSION['erreure'] = "L'affaire n'a pas été trouvée.";
        } elseif (!$affaire->estValidee()) {
            // On retient qui a validé et quand.
            $affaire->validee_le = date('Y-m-d H:i:s');
            $affaire->validee_par_id = $_SESSION['UTILISATEUR_ID'];
            $affaire->save();
        }
    } else {
        $nom = $_POST['nom'];
        $CHARGER_AFFAIRE = $_POST['CHARGER_AFFAIRE'];

        Affaire::create(['nom' => $nom, 'charge_affaire_id' => $CHARGER_AFFAIRE]);
    }

    // rediriger
    header('Location: /affaires.php');
    exit();
}

$DELETE_AFFAIRE = 0;

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // rediriger
    header('Location: /affaires.php');
    exit();
}

$erreure = $_SESSION['erreure'] ?? '';
unset($_SESSION['erreure']);
?>

<!DOCTYPE html>
<html lang="fr" class="h-full w-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Affaires</title>
    <?php include './components/head.php'; ?>
</head>

<body class="flex bg-[#F6F6F6] flex-1 h-full w-full flex-col">
    <?php include './components/header.php'; ?>
    <div class="flex flex-1 flex-col h-full">

        <main class="flex flex-1 ">
            <?php include './components/sidebar.php'; ?>

            <div class="w-full text-[#000000de]">
                <!-- Card de bienvenue -->
                <div class="bg-[#07529e] text-white font-sans">
                    <p class="p-2 text-xs">
                        Tableau de bord > Affaires
                    </p>

                    <h1 class="p-2 text-2xl">
                        Affaires
                    </h1>

                    <div class="bg-[#fffefe] text-black p-2 flex ml-auto">
                        <div class="w-full"></div>

                        <div class="flex gap-2">
                            <div class="relative   focus-within:text-primaire  flex items-center">
                                <form method="get" class="flex items-center  w-80">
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
                                for="modal-affaire"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce">
                                Créé une nouvelle Affaire
                            </label>

                        </div>
                    </div>

                    <div class="bg-[#fffefe]">
                        <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_130px]">
                            <ul class="grid h-12 grid-cols-(--colonnes) items-center border-b border-[#b5b5b5] pl-4 pr-3 font-bold">
                                <li class="flex items-center">
                                    <svg class="size-6 shrink-0" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
                                        <path d="M74.7 125.6l0 276.8c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-277.4c0-8.3 3.3-16.3 9.2-22.2s13.9-9.2 22.2-9.2l102.7 0c6.7 0 13.3 2.2 18.7 6.2c0 0 0 0 0 0l53.4 40 133.3 0c8.3 0 16.3 3.3 22.2 9.2s9.2 13.9 9.2 22.2l0 46.2c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-45.6-132.9 0-.1 0c-6.7 0-13.3-2.2-18.7-6.2c0 0 0 0 0 0l-53.4-40-101.9 0zm57.2 107.9l-51 152.9 305.3 0 51-152.9-305.2 0zm-18.8-26c5.4-3.9 11.8-6 18.4-6l306.4 0c5 0 9.9 1.2 14.3 3.4c4.4 2.3 8.3 5.5 11.2 9.6c2.9 4 4.8 8.7 5.6 13.6s.3 9.9-1.2 14.6c0 0 0 0 0 .1L412.8 407.5c-2.2 6.5-8.3 10.9-15.2 10.9l-339 0c-5.1 0-10-2.5-13-6.6s-3.8-9.5-2.2-14.4l58.1-174.2c0 0 0 0 0 0c2.1-6.3 6.1-11.7 11.4-15.6z"></path>
                                    </svg>
                                    <span class="ml-2">Nom de l'affaire</span>
                                </li>
                                <li>État</li>
                                <li>Chargé d'affaire</li>
                                <li>Nombre de demandes</li>
                                <li>Actions</li>
                            </ul>
                        </div>

                        <?php foreach ($affaires as $affaire): ?>
                            <div class="bg-[#fffefe] font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_130px] hover:bg-[#e3e3e3]">
                                <ul class="grid h-12 grid-cols-(--colonnes) items-center border-[#ededed] border-b pl-4 pr-3 ">
                                    <li><?php echo $affaire->nom ?></li>
                                    <li>
                                        <?php if ($affaire->estValidee()): ?>
                                            <span
                                                class="rounded-full bg-green-100 px-3 py-0.5 text-xs text-green-800"
                                                title="Validée le <?= $affaire->validee_le->format('d/m/Y à H:i') ?><?= $affaire->valideePar ? ' par ' . htmlspecialchars($affaire->valideePar->prenom . ' ' . $affaire->valideePar->nom) : '' ?>">
                                                Validée
                                            </span>
                                        <?php else: ?>
                                            <span class="rounded-full bg-amber-100 px-3 py-0.5 text-xs text-amber-800">
                                                À valider
                                            </span>
                                        <?php endif; ?>
                                    </li>
                                    <li><?php echo $affaire->chargeAffaire->prenom . ' ' . $affaire->chargeAffaire->nom ?></li>
                                    <li>0</li>
                                    <li class="flex items-center gap-2">
                                        <!-- VALIDER L'AFFAIRE -->
                                        <?php if (!$affaire->estValidee()): ?>
                                            <form method="post">
                                                <input type="hidden" name="valider_id" value="<?= $affaire->id ?>">
                                                <button
                                                    type="submit"
                                                    title="Valider l'affaire"
                                                    aria-label="Valider l'affaire <?= htmlspecialchars($affaire->nom) ?>"
                                                    class="flex cursor-pointer items-center justify-center rounded-[3px] border border-transparent bg-green-700 px-4 py-1.5 text-white select-none hover:bg-green-800">
                                                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="m5 12 4 4L19 6" />
                                                    </svg>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <!-- PUBELLE DELETE AFFAIRE -->
                                        <span data-id="<?= $affaire->id ?>" data-nom="<?= $affaire->nom ?>"></span>
                                        <label
                                            data-id="<?= $affaire->id ?>"
                                            data-nom="<?= htmlspecialchars($affaire->nom) ?>"
                                            for="modal-delete-affaire"
                                            class="bouton-supprimer flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-danger px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-danger/20">
                                            <svg class="size-5 shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <!-- poignée -->
                                                <rect x="9.75" y="1.5" width="4.5" height="2.5" rx="1.1" />
                                                <!-- couvercle -->
                                                <rect x="3.75" y="3.75" width="16.5" height="2.25" rx="1.125" />
                                                <!-- cuve, avec les trois fentes découpées -->
                                                <path fill-rule="evenodd" d="M5.5 7.5h13a.5.5 0 0 1 .5.5v12a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 5 20V8a.5.5 0 0 1 .5-.5zM7 10.85a1.1 1.1 0 0 1 2.2 0v7.55a1.1 1.1 0 0 1-2.2 0zM10.9 10.85a1.1 1.1 0 0 1 2.2 0v7.55a1.1 1.1 0 0 1-2.2 0zM14.8 10.85a1.1 1.1 0 0 1 2.2 0v7.55a1.1 1.1 0 0 1-2.2 0z" />
                                            </svg>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($nb_pages > 1): ?>
                        <div class="flex w-full items-center ">
                            <!-- Précédent -->
                            <?php if ($page > 1): ?>
                                <a href="?<?= http_build_query(['q' => $q, 'page' => $page - 1]) ?>" class="p-2 hover:bg-primaire-fonce">

                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m15 4-8 8 8 8" />
                                    </svg>
                                </a>
                            <?php endif; ?>

                            <!-- Suivant -->
                            <?php if ($page < $nb_pages): ?>
                                <a href="?<?= http_build_query(['q' => $q, 'page' => $page + 1]) ?>" class="p-2 hover:bg-primaire-fonce">
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 4 8 8-8 8" />
                                    </svg>
                                </a>
                            <?php endif; ?>

                            <span class="ml-auto mr-2"><?= $total ?> Affaire total</span>
                            <span class="ml-auto mr-2">Page <?= $page ?> sur <?= $nb_pages ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <input type="checkbox" id="modal-delete-affaire" class="peer/suppression hidden" />

                <!-- La case .modal-toggle doit rester juste avant sa .modal -->
                <input type="checkbox" id="modal-affaire" class="modal-toggle hidden" />

                <!-- Modal Nouvelle affaire -->
                <div class="modal">
                    <!-- Fermeture en cliquant sur l'arrière-plan -->
                    <label for="modal-affaire" class="absolute inset-0 cursor-pointer"></label>

                    <!-- Contenu du modal -->
                    <div class="modal-contenu">
                        <!-- Header -->
                        <header>
                            <h1 class="font-display text-xl text-[#333]">
                                Nouvelle affaire
                            </h1>

                            <label
                                for="modal-affaire"
                                class="close">
                                &times;
                            </label>
                        </header>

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
                                    class="btn-primaire" />
                            </div>

                            <!-- Charger affaire -->
                            <div>
                                <label for="charge-affaire" class="mb-2 block text-sm font-semibold">
                                    Chargé d'affaire
                                </label>

                                <select name="role_id" class="bg-primaire w-full p-1 text-white rounded ">
                                    <?php foreach ($user_charger_affaire as $charge): ?>
                                        <option value="<?= $charge->nom ?>"><?= htmlspecialchars($charge->prenom) ?></option>
                                    <?php endforeach; ?>
                                </select>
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

                <!-- Modal confirmation Delete affaire -->
                <div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 peer-checked/suppression:flex">
                    <!-- Fermeture en cliquant sur l'arrière-plan -->
                    <label for="modal-delete-affaire" class="absolute inset-0 cursor-pointer"></label>

                    <!-- Contenu du modal -->
                    <div class="relative bg-white p-6 shadow-xl flex ">
                        <!-- Header -->
                        <div class="mb-6 flex items-center justify-between pb-4 flex flex-col">
                            <h1 class="font-display flex flex-col text-xl text-[#333]">
                                <div>
                                    <p>
                                        êtes vous sûre de suprimmer cette affaire ?
                                    </p>
                                </div>

                                <div class="flex gap-2">
                                    <p>Nom de l'affaire : </p>
                                    <span id="nb-affaire"></span>
                                </div>
                            </h1>

                            <div class="flex flex w-full mr-auto mt-5">
                                <div class="w-full"></div>

                                <div class="ml-auto flex gap-4">
                                    <form method="post">
                                        <input type="hidden" name="supprimer_id" id="supprimer-id">
                                        <button
                                            type="submit"
                                            class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce">
                                            Oui
                                        </button>
                                    </form>

                                    <label
                                        for="modal-delete-affaire"
                                        class="flex cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-danger px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce">
                                        Non
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                if ($total == 0) echo '<div class="font-lato bg-[#fffefe] p-4 text-gray text-center font-lato text-[.875rem] text-[#050505] [--colonnes:minmax(200px,1fr)_minmax(150px,1fr)_minmax(200px,1fr)_minmax(150px,1fr)_130px]"> Aucune affaire trouvée. Veuilliez créé une affaire ou vérifier vôtre rechercher </div>' ?>
        </main>
    </div>

    <script>
        const champ = document.getElementById('supprimer-id');
        const affiche_nb_affaire = document.getElementById('nb-affaire');

        document.querySelectorAll('.bouton-supprimer').forEach((bouton) => {
            bouton.addEventListener('click', () => {
                champ.value = bouton.dataset.id;
                affiche_nb_affaire.textContent = bouton.dataset.nom;
            });
        });
    </script>
</body>

</html>
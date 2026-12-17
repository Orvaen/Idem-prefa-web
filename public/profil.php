<?php
session_start();

if (!isset($_SESSION['UTILISATEUR_ID'])) {
    header('Location: /');
    exit();
}

require(__DIR__ . '/../bootstrap.php');

use App\Models\Utilisateur;

// On relit le compte en base : les infos sont à jour même si elles ont changé depuis la connexion.
$utilisateur = Utilisateur::with('role')->find($_SESSION['UTILISATEUR_ID']);

if ($utilisateur === null) {
    header('Location: /');
    exit();
}

$initiales = mb_strtoupper(mb_substr($utilisateur->prenom, 0, 1) . mb_substr($utilisateur->nom, 0, 1));

$informations = [
    'Nom' => $utilisateur->nom,
    'Prénom' => $utilisateur->prenom,
    'Identifiant' => $utilisateur->identifiant,
    'Rôle' => $utilisateur->role->nom,
    'Compte créé le' => $utilisateur->created_at?->format('d/m/Y') ?? '—',
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Profil</title>
    <?php include './components/head.php'; ?>
</head>

<body>
    <div class="contenaire">
        <?php include './components/header.php'; ?>

        <main>
            <?php include './components/sidebar.php'; ?>

            <div class="w-full">
                <!-- Bandeau -->
                <div class="bg-[#07529e] font-sans text-white">
                    <p class="p-2 text-xs">
                        Tableau de bord > Profil
                    </p>

                    <h1 class="p-2 text-2xl">
                        Mon profil
                    </h1>
                </div>

                <div class="p-4">
                    <div class="max-w-2xl border border-[#ededed] bg-[#fffefe] font-lato text-[#050505]">
                        <!-- Identité -->
                        <div class="flex items-center gap-4 border-b border-[#ededed] p-6">
                            <div class="flex size-16 shrink-0 items-center justify-center rounded-full bg-primaire font-sans text-2xl text-white">
                                <?= htmlspecialchars($initiales) ?>
                            </div>

                            <div class="min-w-0">
                                <h2 class="truncate font-display text-xl text-[#333]">
                                    <?= htmlspecialchars($utilisateur->prenom . ' ' . $utilisateur->nom) ?>
                                </h2>

                                <span class="badge-role mt-1">
                                    <?= htmlspecialchars($utilisateur->role->nom) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Informations -->
                        <dl class="text-[.875rem]">
                            <?php foreach ($informations as $libelle => $valeur): ?>
                                <div class="grid grid-cols-[160px_1fr] gap-4 border-b border-[#ededed] px-6 py-3 last:border-b-0">
                                    <dt class="font-bold"><?= $libelle ?></dt>
                                    <dd class="break-words"><?= htmlspecialchars($valeur) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>

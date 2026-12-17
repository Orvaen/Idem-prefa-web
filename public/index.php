<?php
require(__DIR__ . '/../bootstrap.php');
session_start();

use App\Models\Utilisateur;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = strtolower(trim($_POST['nom'] ?? ''));
    $password = $_POST['password'] ?? '';

    $utilisateur = Utilisateur::where('identifiant', $nom)->first();

    // si c la premiére conexion alors c'est a lui de faire son mdp.
    if ($utilisateur == null) {
        $_SESSION['erreure'] = "Vérifier le mot de passe et le nom d'utilisateur. constituer de n.prenom";
    } else {
        if ($utilisateur->password_hash === null) {
            $confirmation = $_POST['password_confirm'] ?? null;

            if ($confirmation === null) {
                // Premier envoi : on redemande avec le champ de confirmation
                $_SESSION['premiere_connexion'] = $nom;
                header('Location: /');
                exit();
            }

            if ($password !== $confirmation || strlen($password) < 8) {
                $_SESSION['premiere_connexion'] = $nom;
                $_SESSION['erreure'] = "Les deux mots de passe doivent être identiques et faire au moins 8 caractères.";
                header('Location: /');
                exit();
            }

            $utilisateur->password_hash = password_hash($password, PASSWORD_DEFAULT);
            $utilisateur->save();
        }

        if (password_verify($password, $utilisateur->password_hash)) {
            $_SESSION["UTILISATEUR_NAME"] = $utilisateur->nom;
            $_SESSION["UTILISATEUR_PRENOM"] = $utilisateur->prenom;
            $_SESSION["UTILISATEUR_IDENTIFIANT"] = $utilisateur->identifiant;
            $_SESSION["UTILISATEUR_ID"] = $utilisateur->id;
            $_SESSION["UTILISATEUR_ROLE"] = $utilisateur->role->code;
            $_SESSION["UTILISATEUR_ROLE_NOM"] = $utilisateur->role->nom;

            // dire que on ce loge
            $_SESSION['login_success'] = true;

            header('Location: /dashboard.php');
            exit();
        } else {
            $_SESSION['erreure'] = "Vérifier le mot de passe et le nom d'utilisateur. constituer de n.prenom";
        }
    }
    header('Location: /');
    exit();
}

$erreure = $_SESSION['erreure'] ?? '';
unset($_SESSION['erreure']);

$premiere_connexion = $_SESSION['premiere_connexion'] ?? '';
unset($_SESSION['premiere_connexion']);

?>

<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idem - Prefa</title>
    <link href="./css/fonts.php" rel="stylesheet" />
    <link href="./assets/cropped-picto-logo-idem-192x192.png" rel="icon" />

    <!-- cdn tailwindcss 4 -->
    <?php include './components/head.php'; ?>
</head>

<body class="grid h-full leading-[normal] bg-[#333] bg-[url(/assets/bg-plain.jpg)] bg-cover bg-top bg-no-repeat gap-x-16 grid-rows-[1fr_auto_auto_1fr] grid-cols-[minmax(0,1fr)_repeat(2,minmax(auto,34rem))_minmax(0,1fr)]">
    <div class="col-start-2 row-start-2 w-full bg-white p-8 text-[#333]">
        <?php if ($erreure !== ''): ?>
            <div class="mb-4 flex items-center gap-2 border-2 border-danger bg-[#faeae8] px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14px" class="mt-[.2rem] shrink-0">
                    <circle cx="256" cy="256" r="256" fill="#F04444" />
                    <path d="M223 128 C220 91 292 91 289 128 L279 324 C277 356 235 356 233 324 Z" fill="#FFFFFF" />
                    <circle cx="256" cy="389" r="23" fill="#FFFFFF" />
                </svg>

                <p class="my-4">
                    <?php
                    echo "<span id='server-error' class='text-danger'>" . htmlspecialchars($erreure) . "</span>";
                    ?>

                </p>
            </div>
        <?php endif; ?>

        <form id="login-form" class="not-first:mt-4" method="post">
            <h1 class="my-[.67em] font-display text-[18pt] font-normal">Idem Préfabrication - Login</h1>
            <!-- User name -->
            <div>
                <label class="flex min-h-16 items-center py-4 text-[.875rem] font-semibold whitespace-nowrap">User name</label>
                <input type="text" class="mt-[.35rem] block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-1 text-[#151515] outline-none transition-[border-color] duration-150 ease-in-out focus:border-b-2 focus:border-b-primaire focus:pb-[calc(.25rem-1px)]" placeholder="p.nom" name="nom"></input>
            </div>

            <!-- Password -->
            <div>
                <label class="flex min-h-16 items-center py-4 text-[.875rem] font-semibold whitespace-nowrap">Password</label>

                <input type="password" autocomplete="<?= $premiere_connexion !== '' ? 'new-password' : 'current-password' ?>" class="mt-[.35rem] block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-1 text-[#151515] outline-none transition-[border-color] duration-150 ease-in-out focus:border-b-2 focus:border-b-primaire focus:pb-[calc(.25rem-1px)]" placeholder="••••••••••••••••" name="password" />
            </div>

            <!-- Premiére conexion -->
            <?php if ($premiere_connexion !== ''): ?>
                <div class="mt-1 gap-2">
                    <p class="text-xs ">Première connexion : choisissez votre mot de passe, puis confirmez-le.</p>
                    <label class="flex min-h-16 items-center py-4 text-[.875rem] font-semibold whitespace-nowrap"">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirm" class="mt-[.35rem] block w-full rounded-[1px] border border-[#ededed] border-b-[#72767b] bg-white px-2 py-1 text-[#151515] outline-none transition-[border-color] duration-150 ease-in-out focus:border-b-2 focus:border-b-primaire focus:pb-[calc(.25rem-1px)]" placeholder="p.nom" name="nom"></input>
                </div>
            <?php endif; ?>

            <button
                type="submit"
                id="login-button"
                class="mt-8 flex w-full cursor-pointer items-center justify-center gap-2 rounded-[3px] border border-transparent bg-primaire px-4 py-1.5 font-normal whitespace-nowrap text-white select-none hover:bg-primaire-fonce disabled:cursor-not-allowed disabled:opacity-70">

                <!-- Spinner -->
                <span
                    id="login-spinner"
                    class="hidden size-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                    aria-hidden="true">
                </span>

                <!-- Texte du bouton -->
                <span id="login-text" aria-live="polite">
                    Connexion
                </span>

            </button>
        </form>
    </div>

    <div class="col-start-2 row-start-3 w-full bg-[#ededed] px-12 py-6 text-[#151515]" id="login-details">
        <label class="flex">
            <span translate="yes">Serveur</span>:
            <?php
            echo "<b id='server-name' class='ml-[.3rem] font-bold'>" . htmlspecialchars($_SERVER['SERVER_NAME']) . "</b>";
            ?>
        </label>

        <p id="login-note" class="mt-3 mb-4">Connectez-vous avec votre compte d'utilisateur du serveur.</p>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const button = document.getElementById('login-button');
        const spinner = document.getElementById('login-spinner');
        const text = document.getElementById('login-text');

        form.addEventListener('submit', () => {
            button.disabled = true;
            spinner.classList.remove('hidden');
            text.textContent = 'Connexion en cours...';
            form.setAttribute('aria-busy', 'true');
        });

        window.addEventListener('pageshow', () => {
            button.disabled = false;
            spinner.classList.add('hidden');
            text.textContent = 'Connexion';
            form.removeAttribute('aria-busy');
        });
    </script>
</body>

</html>
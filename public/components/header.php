<?php
$avatarname = $_SESSION['UTILISATEUR_IDENTIFIANT'];

$avatar_first = mb_substr($avatarname, 0, 1);

// identifiant = r.e ON PREND DONC LE 3 CARACTERE
$avatar_second = mb_substr($avatarname, 0, 3);
$COMPLETE_AVATAR_NAME = $avatar_first . '' . $avatar_second[2];
?>

<header class="bg-[#fffefe] w-full min-h-[45px] top-0 flex items-center border-[#ededed] border-b">
    <!-- Idem logo -->
    <a href="/">
        <img src="./assets/logo-idem.svg" alt="Idem" class="p-2" height="24px" width="135px">
    </a>

    <!-- Avatar et identifiant -->
    <button class="ml-auto text-center flex hover:bg-black/4 p-2 rounded-full mr-2 has-[+:popover-open]:bg-black/8" id="profil-users" popovertarget="menu-profil">
        <p class="bg-[var(--color-primaire)] w-[24px] h-[24px] text-white rounded-full font-sans mr-1 flex items-center text-center">
            <span class="text-xs w-full">
                <?php echo strtoupper($COMPLETE_AVATAR_NAME); ?>
            </span>
        </p>

        <?php echo $_SESSION['UTILISATEUR_PRENOM'] . ' ' . $_SESSION['UTILISATEUR_NAME'] ?>
    </button>


    <div id="menu-profil" popover class="inset-auto top-14 right-3 w-56 rounded border border-[#ededed] bg-white p-1 shadow-lg">
        <p class="text-gray text-xs p-2">
            <?php echo $_SESSION['UTILISATEUR_ROLE_NOM'] ?>
        </p>
        <a href="/profil.php" class="block rounded px-3 py-2 hover:bg-black/4">Mon profil</a>
        <form method="post" action="/logout.php">
            <button class="block w-full cursor-pointer rounded px-3 py-2 text-left hover:bg-black/4">
                Déconnexion
            </button>
        </form>
    </div>
</header>
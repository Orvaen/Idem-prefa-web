<?php
// identifiant = r.e ON PREND DONC LE 3 CARACTERE
$navigation = [
    [
        'titre' => 'Tableau de bord',
        'lien' => '/dashboard.php',
        'icone' => 'M76.5 74.2l130.6 0 0 205-130.6 0 0-205zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 226.3c0 11.8 9.6 21.3 21.3 21.3l151.9 0c11.8 0 21.3-9.6 21.3-21.3l0-226.3c0-11.8-9.6-21.3-21.3-21.3l-151.9 0zM306.1 237l131.3 0 0 200.5-131.3 0 0-200.5zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 221.8c0 11.8 9.6 21.3 21.3 21.3l152.7 0c11.8 0 21.3-9.6 21.3-21.3l0-221.8c0-11.8-9.6-21.3-21.3-21.3l-152.7 0zM306.1 74.2l131.3 0 0 64.5-131.3 0 0-64.5zm-10.7-32c-11.8 0-21.3 9.6-21.3 21.3l0 85.8c0 11.8 9.6 21.3 21.3 21.3l152.7 0c11.8 0 21.3-9.6 21.3-21.3l0-85.8c0-11.8-9.6-21.3-21.3-21.3l-152.7 0zM76.5 373l130.6 0 0 64.5-130.6 0 0-64.5zM65.8 341c-11.8 0-21.3 9.6-21.3 21.3l0 85.8c0 11.8 9.6 21.3 21.3 21.3l151.9 0c11.8 0 21.3-9.6 21.3-21.3l0-85.8c0-11.8-9.6-21.3-21.3-21.3L65.8 341z',
    ],
    [
        'titre' => 'Profil',
        'lien' => '/profil.php',
        'icone' => 'M108 74.7c-.1 0-.2 0-.3 .1s-.1 .2-.1 .3l0 361.8c0 .1 0 .2 .1 .3s.2 .1 .3 .1l296 0c.1 0 .2 0 .3-.1s.1-.2 .1-.3l0-256.5L298.7 74.7 108 74.7zM85 52.2c6.1-6.1 14.3-9.5 22.9-9.5l197.3 0c4.2 0 8.3 1.7 11.3 4.7L431.7 162.5c3 3 4.7 7.1 4.7 11.3l0 263.1c0 8.6-3.4 16.9-9.5 22.9s-14.3 9.5-22.9 9.5l-296 0c-8.6 0-16.9-3.4-22.9-9.5s-9.5-14.3-9.5-22.9l0-361.8c0-8.6 3.4-16.9 9.5-22.9zm220.3-9.5c8.8 0 16 7.2 16 16l0 99.1 99.1 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-115.1 0c-8.8 0-16-7.2-16-16l0-115.1c0-8.8 7.2-16 16-16zM256 220.1a25.9 25.9 0 1 0 0 51.9 25.9 25.9 0 1 0 0-51.9zm57.9 25.9a57.9 57.9 0 1 1 -115.9 0 57.9 57.9 0 1 1 115.9 0zm-57.4 98.5c-28.3 0-51.3 23-51.3 51.3c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-46 37.3-83.3 83.3-83.3s83.3 37.3 83.3 83.3c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-28.3-23-51.3-51.3-51.3z',
    ],
];

$page_courante = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Le style d'un lien du menu, et ce qui change selon qu'il est la page ouverte ou non.
$classes_lien = 'lien-sidebar grid min-h-10 grid-cols-[max-content_1fr_auto] items-center gap-x-2 rounded-r-lg py-1 pr-2 pl-4 font-lato text-base leading-[150%]';
// pointer-events-none : le lien de la page ouverte n'est plus cliquable, pour ne pas la recharger.
$classes_actif = 'bg-[#ebeeef] font-bold pointer-events-none';
$classes_inactif = 'hover:bg-[#e3e3e3]';
?>

<!-- left sidebar -->
<div class="flex w-67 shrink-0 bg-[#fffefe] border-[#ededed] border-r">
    <ul class="flex w-full flex-col gap-1 py-2 pr-2">
        <?php foreach ($navigation as $entree): ?>
            <?php $active = $entree['lien'] === $page_courante; ?>
            <li>
                <a href="<?= htmlspecialchars($entree['lien']) ?>"
                    class="<?= $classes_lien ?> <?= $active ? $classes_actif : $classes_inactif ?>">
                    <svg class="size-6 shrink-0" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
                        <path d="<?= $entree['icone'] ?>" />
                    </svg>
                    <span><?= htmlspecialchars($entree['titre']) ?></span>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($_SESSION['UTILISATEUR_ROLE'] === 'charge-production'): ?>
            <?php
            $active = $page_courante === '/users.php'; 
            ?>

            <li>
                <a href="/users.php" class="<?= $classes_lien ?> <?= $active ? $classes_actif : $classes_inactif ?>">
                    <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    <span>Utilisateur</span>
                </a>
            </li>
        <?php endif ?>

        <?php if ($_SESSION['UTILISATEUR_ROLE'] === 'charge-production'): ?>
            <?php
            $active = $page_courante === '/affaires.php'; 
            ?>

            <li>
                <a href="/affaires.php" class="<?= $classes_lien ?> <?= $active ? $classes_actif : $classes_inactif ?>">
                    <svg class="size-6 shrink-0" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
                        <path d="M74.7 125.6l0 276.8c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-277.4c0-8.3 3.3-16.3 9.2-22.2s13.9-9.2 22.2-9.2l102.7 0c6.7 0 13.3 2.2 18.7 6.2c0 0 0 0 0 0l53.4 40 133.3 0c8.3 0 16.3 3.3 22.2 9.2s9.2 13.9 9.2 22.2l0 46.2c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-45.6-132.9 0-.1 0c-6.7 0-13.3-2.2-18.7-6.2c0 0 0 0 0 0l-53.4-40-101.9 0zm57.2 107.9l-51 152.9 305.3 0 51-152.9-305.2 0zm-18.8-26c5.4-3.9 11.8-6 18.4-6l306.4 0c5 0 9.9 1.2 14.3 3.4c4.4 2.3 8.3 5.5 11.2 9.6c2.9 4 4.8 8.7 5.6 13.6s.3 9.9-1.2 14.6c0 0 0 0 0 .1L412.8 407.5c-2.2 6.5-8.3 10.9-15.2 10.9l-339 0c-5.1 0-10-2.5-13-6.6s-3.8-9.5-2.2-14.4l58.1-174.2c0 0 0 0 0 0c2.1-6.3 6.1-11.7 11.4-15.6z" />
                    </svg>
                    <span>Affaires</span>
                </a>
            </li>
        <?php endif ?>
    </ul>
</div>
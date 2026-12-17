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

    @layer components  {
        html {
            height: 100%;
            width: 100%;
        }

        body {
            display: flex;
            background-color: #F6F6F6;
            flex: 1 1 0%;
            height: 100%;
        }

        .btn-primaire {
            display: block;
            width: 100%;
            border-radius: 1px;

            border: 1px solid #ededed;
            border-bottom-color: #72767b;
            background-color: white;
            color: #151515;

            padding-inline: 0.5rem;
            padding-block: 0.5rem;
            outline: none;
        }

        .btn-primaire:focus {
            border-bottom-color: var(--color-primaire);
        }

        .label-btn {
            display: flex;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;                    /* gap-2 */
            border-radius: 3px;             /* rounded-[3px] */
            border: 1px solid transparent;  /* border border-transparent */
            background-color: var(--color-primaire);  /* bg-primaire */
            padding: 0.375rem 1rem;         /* py-1.5 px-4 */
            font-weight: 400;               /* font-normal */
            white-space: nowrap;
            color: #fff;
            user-select: none;
        }

        .label-btn:hover {
            background-color: var(--color-primaire-fonce);  /* hover:bg-primaire-fonce */
        }

        .tableau {
            background-color: #fffefe;        /* bg-[#fffefe] */
            font-family: "Lato", sans-serif;  /* font-lato */
            font-size: 0.875rem;              /* text-[.875rem] */
            color: #050505;                   /* text-[#050505] */
            --colonnes: minmax(200px, 1fr) minmax(150px, 1fr) minmax(200px, 1fr) minmax(150px, 1fr) 200px;
        }

        .ligne {
            display: grid;
            padding: 1rem;
            border-bottom: 1px solid #72767b50;
            font: "Lato", sans-serif;
            grid-template-columns: var(--colonnes);
        }

        .ligne:hover {
            background-color: #72767b28;
        }

        .modal {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgb(0 0 0 / 0.5);
            opacity: 0;
            visibility: hidden;   /* invisible ET non cliquable */
            transition: opacity 0.25s ease, visibility 0.25s;
        }

        /* La case à cocher .modal-toggle doit être placée juste avant sa .modal */
        .modal-toggle:checked + .modal {
            opacity: 1;
            visibility: visible;
        }

        .modal-contenu {
            position: relative;
            width: 90%;                /* w-[90%] */
            max-width: 32rem;          /* max-w-lg = 512px */
            background-color: #fff;    /* bg-white */
            padding: 1.5rem;           /* p-6 = 24px */
            box-shadow:
                0 20px 25px -5px rgb(0 0 0 / 0.1),
                0 8px 10px -6px rgb(0 0 0 / 0.1);   /* shadow-xl */

            /* état fermé : la boîte est plus bas, plus petite et transparente */
            transform: translateY(40px) scale(0.9);
            opacity: 0;
            transition: transform 0.2s ease-in, opacity 0.2s ease-in;   /* sortie : rapide */
        }

        .contenaire {
            display: flex;
            flex: 1 1 0%;
            height: 100%;
            flex-direction: column;
        }

        .modal header {
            display: flex;
            width: 100%;
            flex-direction: row;

            align-items: center;
            margin-bottom: 16px;
        }

        .modal header h1 {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
                
        .modal .close {
            cursor: pointer;
            color: #806e6b;
            margin-left: auto;
            font-size: 1.5rem;   /* un × plus gros, à la taille du titre */
            line-height: 1;      /* pas d'espace vide autour du caractère */
        }

        main {
            display: flex;
            flex: 1 1 0%;
        }
                
        .modal-toggle:checked + .modal .modal-contenu {
            transform: translateY(0) scale(1);
            opacity: 1;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease-out;   /* entrée : avec rebond */
        }

        /* Liens de la sidebar : animations au survol et au clic */
        .lien-sidebar {
            color: #626262;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.15s ease;
        }

        .lien-sidebar svg,
        .lien-sidebar span {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* survol : le texte passe en bleu, l'icône grossit et le libellé glisse */
        .lien-sidebar:hover {
            color: var(--color-primaire);
        }

        .lien-sidebar:hover svg {
            transform: scale(1.15);
        }

        .lien-sidebar:hover span {
            transform: translateX(4px);
        }

        /* clic : le lien s'enfonce légèrement */
        .lien-sidebar:active {
            transform: scale(0.96);
        }

        .badge-role {
            display: inline-block;
            border-radius: 9999px;
            background-color: color-mix(in srgb, var(--color-primaire) 10%, transparent);
            padding: 0.125rem 0.75rem;
            font-size: 0.75rem;
            line-height: 1rem;
            color: var(--color-primaire-fonce);
        }

        /* Card */
    }
</style>
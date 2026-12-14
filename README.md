# Idem Prefa

Une application pour idem - Elle permet de faciliter la gestion des affaires, savoir quoi ou qui a fais quoi, commenter certaines actions, et enfin de désigner différents métiers aux personelle atelier.

# Requirements

- [PHP](https://www.php.net/downloads.php)
- [Composer](https://getcomposer.org/download/)
- [Docker](https://www.docker.com/products/docker-desktop/)
- [Git](https://git-scm.com/downloads)

# Comment configurer

1. Cloner le repo :

```
git clone https://github.com/Orvaen/Idem-prefa-web
```

2. Récupérer les modules via composer :

```
cd Idem-prefa-web
composer install
```

> [!NOTE]
> Avant de faire le docker, remplacer le fichier **.env.examples** par **.env**. Et mettais une longue chaines de caractéres.

3. Une fois les modules installer lancer via docker :

```
docker compose up -d --build
```

> [!NOTE]
> Le site démare sur http://localhost Chaque modification des fichiers seront visible aprés un simple rechargement de page.

# Migrations

Afin de mieux gérer les différentes versions du site web, on n'utilisera Les migrations. Pour cela Phinx est parfais.

- Configurer phinx

```php
vendor/bin/phinx init
```

- Créé une migration

```php
vendor/bin/phinx create creertableutilisateurs
```

- Revenir en arriére
```php
vendor/bin/phinx create creertableutilisateurs
```

# La politique AI

Toute contribution avec de l'utilisation de l'ia et pas 100% interdite, mais doit respecter les régles inscrites dans [AI_POLICY.md](.github/AI_POLICY.md)


# Le sel

Dans les hash des mot de passe, trés souvent on rajoute un seul. depuis la version php 8.0.0 le sel est retirer, aujourd'hui dans la méthode password_hash et rajouter a chaque mot de passe générer.

Source : [DOC php](https://www.php.net/manual/fr/function.password-hash.php)
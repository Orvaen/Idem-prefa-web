<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class PremierUtilisateur extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */
    public function run(): void
    {
        $env = parse_ini_file(__DIR__ . '/../../.env');

        $hash = password_hash($env['ADMIN_PASSWORD'], PASSWORD_DEFAULT);


        // nom de famille
        $nom = $env['ADMIN_NOM'];
        $prenom = $env['ADMIN_PRENOM'];

        $identifiant = $this->normalize($nom, $prenom);

        $this->table('utilisateurs')
            ->insert([
                [
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'password_hash' => $hash,
                    'identifiant' => $identifiant,
                ]
            ])
            ->saveData();
    }

    /**
     * Normalize identifiant Method.
     *
     */
    public function normalize(string $name, string $prenom): string {
        // récupérer la premiére lettre
        $firstname = str_split($name);

        // enlever les espaces du prenom
        $lastname_normalize_by_espace = str_replace(' ', '', $$prenom);

        // tous mettre en minuscule
        $lastname = strtolower($lastname_normalize_by_espace);

        $identifiant = $firstname[0] . '.' . $lastname;

        return $identifiant;
    }
}
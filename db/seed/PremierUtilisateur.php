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

        $this->table('utilisateurs')
            ->insert([
                [
                    'nom' => $env['ADMIN_NAME'],
                    'password_hash' => $hash
                ]
            ])
            ->saveData();
    }
}
<?php

namespace App\Models;

use App\Database;

final class Menu
{

    public static function getAll(): array
    {
        return Database::connexion()
            ->query('SELECT code, libelle, prix FROM menus ORDER BY prix')
            ->fetchAll();
    }
}
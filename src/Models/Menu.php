<?php

namespace App\Models;

use App\Database;

final class Menu
{
    /**
     * Tous les menus (code, libelle, prix), du moins cher au plus cher.
     */
    public static function getAll(): array
    {
        return Database::connexion()
            ->query('SELECT code, libelle, prix FROM menus ORDER BY prix')
            ->fetchAll();
    }
}
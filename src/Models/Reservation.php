<?php

namespace App\Models;

use App\Database;

final class Reservation
{

    public static function inserer(string $client, string $menu, string $couverts, string $dateDebut, string $dateFin, string $dateReservation, int $montant = 0
    ): int {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare(
            "INSERT INTO reservations(client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES(:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
        );
        $stmt->execute([
            ':client'           => $client,
            ':menu'             => $menu,
            ':couverts'         => $couverts,
            ':date_debut'       => $dateDebut,
            ':date_fin'         => $dateFin,
            ':montant'          => $montant,
            ':date_reservation' => $dateReservation,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function getAll(): array
    {
        return Database::connexion()
            ->query('SELECT * FROM reservations ORDER BY date_debut, id')
            ->fetchAll();
    }

    public static function getById(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public static function annuler(int $id, string $dateJour, int $remboursement): void
    {
        $stmt = Database::connexion()->prepare(
            "UPDATE reservations
             SET statut = 'annulee',
                 date_annulation = :date_annulation,
                 remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement'   => $remboursement,
            ':id'              => $id,
        ]);
    }
}
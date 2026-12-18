# Journal de travail : ETU4754

- **Nom et prénom** : Ratsitohara Adael Eralio
- **Numéro d'étudiant** : ETU4754
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/joyo5/cantine-s3-asandratriniavo-ratsitohara
- **Binôme** : Asandratriniavo Mahatehotia Joyo Praise (ETU4725)

## Journal des tâches
| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : R3 et R4 dans `src/Disponibilite.php`, branchés dans `ReservationController` après R2 | 89a072b | N1-01, N1-11, N1-15, N1-16, N1-17, N1-19, N1-22 vérifiés via le formulaire (R1/R2 de A puis R3/R4) | N1-15 à N1-24 réussis, aucune correction nécessaire |

## Difficultés rencontrées
- R4 ne doit pas compter les réservations annulées : la requête filtre sur `statut = 'confirmee'`.

## Apprentissages
- Vérifier chaque jour de la période permet de refuser dès qu'un seul jour dépasse 120 couverts.
- La date du jour vient du formulaire, jamais de l'horloge du serveur.

# Journal de travail : ETU4754

- **Nom et prénom** : Ratsitohara Adael Eralio
- **Numéro d'étudiant** : ETU4754
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/joyo5/cantine-s3-asandratriniavo-ratsitohara
- **Binôme** : Asandratriniavo Mahatehotia Joyo Praise (ETU4725)

## Journal des tâches
| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : R3 et R4 dans `src/Disponibilite.php`, branchés dans `ReservationController` après R2 | 89a072b | N1-15 à N1-24 | A a relu : N1-15 à N1-24 réussis, aucune correction nécessaire |
| 2026-12-18 | T4 : fin des jeux d'essai du niveau 1 et relecture croisée | a58448c | N1-01 à N1-24 (tests terminés : A a vérifié N1-01 à N1-14, j'ai vérifié N1-15 à N1-24) | B a relu T1 et T2 de A (R1/R2) : conforme, aucune erreur trouvée. |
| 2026-12-18 | T5 : R5, R6 et R7 dans `src/Prix.php`, branchement dans `ReservationController` | 130857d | N2-01 à N2-09 (calcul vérifié ; N2-01, N2-04 et N2-09 aussi via le formulaire, montants enregistrés et affichés) | En attente de la relecture de A |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 sur le code de A (R8) et réponses aux questions | 6aa695c | N2-10 à N2-19 (remboursements 100 %, 50 % et 0 % ; refus : déjà commencée, déjà annulée, numéro inconnu) | B a relu T6 de A (R8) : conforme, aucune erreur trouvée. |

## Difficultés rencontrées
- R4 ne doit pas compter les réservations annulées : la requête filtre sur `statut = 'confirmee'`.

## Apprentissages
- Vérifier chaque jour de la période permet de refuser dès qu'un seul jour dépasse 120 couverts.
- La date du jour vient du formulaire, jamais de l'horloge du serveur.
- Les 24 jeux d'essai du niveau 1 sont terminés ; je restaure la base de démonstration après mes essais.

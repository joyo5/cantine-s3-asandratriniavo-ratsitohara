# NOTES du binôme

## Le binôme


|             | Nom et prénom                          | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ----------- | --------------------------------------- | ------------------- | ---------------------------- |
| Étudiant A | ASANDRATRINIAVO Mahatehotia Joyo Praise | ETU4725             | joyo5                        |
| Étudiant B | RATSITOHARA Adael Eralio                | ETU4754             | ratsitoharaeralio-maker      |

Adresse du dépôt public : https://github.com/joyo5/cantine-s3-asandratriniavo-ratsitohara

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- R1 et R2 sont dans `src/Validation.php` (A). Elles sont vérifiées en premier pour ne pas travailler sur des saisies incorrectes.
- R3 et R4 sont dans `src/Disponibilite.php` (B), appelées par le contrôleur après R1/R2 et avant l'enregistrement.
- R4 compte les couverts avec une requête préparée et filtre sur `statut = 'confirmee'` pour ignorer les annulations.
- Difficulté : `createFromFormat()` accepte `2026-02-30`. On reformate la date et on la compare à la saisie pour la refuser.
- La date du jour vient toujours du formulaire, jamais de l'horloge du serveur.

---

## Réponses aux questions de réflexion

### Niveau 1

**1.** Les controles du navigateur ne sont pas suffisants parce qu'ils peuvent etre contournes assez facilement. Par exemple, un utilisateur peut desactiver JavaScript, modifier les champs de la page ou envoyer directement une requete avec curl. Le serveur peut donc recevoir des valeurs incorrectes.

C'est pour cela qu'on doit aussi faire les verifications en PHP, cote serveur. Dans notre projet, les champs sont en texte libre pour pouvoir tester differents cas, comme « abc », « 12,5 » ou une date mal ecrite. Cela permet de verifier que notre programme refuse bien les mauvaises valeurs.
**2.** Cette regle est appliquee dans la requete SQL qui calcule le nombre de couverts deja reserves. On utilise la condition statut = 'confirmee' dans le WHERE, pour ne compter que les reservations confirmees.

Si on oubliait cette condition, les reservations annulees seraient aussi comptees dans le total. Par exemple, Mme Hanta pourrait croire qu'il n'y a plus assez de places alors qu'en realite, certaines reservations ont ete annulees. Elle pourrait donc refuser des clients inutilement.
**3.** On verifie les regles dans un ordre precis pour que le programme affiche toujours le meme message lorsqu'il y a plusieurs erreurs. Cela permet aussi d'eviter de faire certains calculs avec des donnees incorrectes.

Par exemple, si un utilisateur saisit « abc » comme nombre de couverts et met une date de fin anterieure a la date de debut, il y a deux erreurs en meme temps.

Dans ce cas, c'est la regle R1 qui sera affichee en premier, car elle est verifiee avant R2. Une fois le nombre de couverts corrige, le programme pourra ensuite afficher l'erreur concernant les dates.

### Niveau 2

**1.** On garde les sommes en entiers (Ariary) parce que les calculs doivent être exacts. En PHP, `0.1 + 0.2 == 0.3` est faux : le résultat est `0.30000000000000004`, car les nombres à virgule sont enregistrés avec une approximation binaire. Avec des virgules, le montant affiché pourrait ne pas correspondre au montant enregistré. En utilisant des entiers et `intdiv()`, les pourcentages et l'arrondi à la centaine sont toujours justes.

**2.** Marquer la réservation « annulée » permet de garder une trace au lieu de perdre la ligne. Si on supprimait la ligne, on perdrait le montant d'origine et le remboursement, ainsi que la date d'annulation. On garde aussi le numéro et le client : l'historique reste consultable, et R4 peut libérer les places grâce au filtre `statut = 'confirmee'`.

**3.** Passer la date du jour en paramètre rend les essais reproductibles : on peut rejouer N2-10 à N2-19 avec la date voulue, sans attendre la vraie date. Cela évite aussi les différences d'horloge ou de fuseau horaire entre les machines : deux exécutions avec la même entrée donnent toujours le même résultat.


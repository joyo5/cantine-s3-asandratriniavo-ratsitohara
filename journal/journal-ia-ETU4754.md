# Journal IA : ETU4754

- **Nom et prénom** : Ratsitohara Adael Eralio
- **Numéro d'étudiant** : ETU4754

## Usages de l'IA
| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Comment obtenir l'écart en jours entre deux dates, avec un signe ? | **Gardée.** J'ai utilisé `diff()->format('%r%a')` comme dans `NOTES.md` ; le `%r` donne le signe. | N1-15 et N1-16 refusés, N1-17 accepté. | 89a072b |
| 2 | 2026-12-18 | Claude | Comment vérifier qu'une date `AAAA-MM-JJ` existe vraiment avec `createFromFormat` ? | **Modifiée.** La fonction seule accepte `2026-02-30` et le transforme en 2 mars ; j'ai ajouté la comparaison `$d->format('Y-m-d') === $texte` prise dans `NOTES.md`. | Testé sur `2026-02-30` : mon aide renvoie « date invalide ». | 89a072b |
| 3 | 2026-12-18 | Claude | Pourquoi écrire `new \DateTime` dans une classe avec `namespace App` ? | **Gardée.** Le `\` indique la classe globale, sinon PHP chercherait `App\DateTime`. | Code relu ; N1-15 à N1-24 restent conformes. | 89a072b |

## Bilan personnel

- Une réponse à corriger : `createFromFormat()` tout seul n'a pas suffi ; le cas `2026-02-30` a montré qu'il fallait reformater et comparer.
- Une partie de mon code que je sais expliquer : le `%r` de `format()` pour le signe, et le `\` devant `DateTime`.

# Journal de travail : ETU4944

- **Nom et prénom** : Rafaliarimanana Tsiky Santatriniaina
- **Numéro d'étudiant** : ETU4944
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/fenosoaandriantsilavo-cell/cantine-s3-andriantsilavo-rafaliarimanana
- **Binôme** : Andriantsilavo Fenosoa Raissa (ETU4963)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | aa67cac | Page d'accueil affichée | Raissa a cloné le dépôt et lancé la page : je vois la même liste de 10 réservations |
| 2026-12-18 | T3 : R3 et R4 (`src/Disponibilite.php`) | d8fe56f | N1-15 à N1-24 | à compléter : relecture par A |

## Difficultés rencontrées

- **Réservations annulées (R4).** Au début, les places d'une réservation annulée restaient comptées. J'ai ajouté `statut = 'confirmee'` dans la requête. Le cas N1-22 le vérifie.
- **Plusieurs jours (R4).** Il faut contrôler chaque jour de la période, pas seulement le premier. Un seul jour trop plein suffit pour refuser (N1-21, N1-23).
- **Arrondi (R7).** Je n'utilise pas `round()`. La formule `intdiv($montant + 99, 100) * 100` donne 4 950 → 5 000, 5 000 → 5 000 et 5 001 → 5 100.

## Apprentissages

L'ordre du calcul compte : base, majoration, remise, arrondi. Les cas limites (99 repas contre 100 repas) montrent vite si une règle est juste.
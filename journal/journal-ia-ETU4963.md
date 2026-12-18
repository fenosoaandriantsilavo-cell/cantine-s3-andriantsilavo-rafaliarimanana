# Journal IA : ETU4963

- **Nom et prénom** : Andriantsilavo Fenosoa Raissa
- **Numéro d'étudiant** : ETU4963

## Usages de l'IA

Une ligne par demande. Le code du dépôt (`src/`, `public/index.php`) et les textes de `NOTES.md` ont été produits avec l'aide de l'IA à la demande du binôme ; le résultat a été vérifié : 47 jeux d'essai rejoués sur le serveur (base réinitialisée avant chaque cas), tous conformes.

| N° | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|
| 1 | claude | À partir de l'énoncé du TP : écrire R1 et R2 (validation des saisies et des dates) | Gardée telle quelle  | N1-01 à N1-14 + `php -l` | 581b863 |
| 2 | claude | (délai, disponibilité avec les réservations annulées exclues) | Gardée telle quelle | N1-15 à N1-24 | d8fe56f |
| 3 | claude | Écrire la route `POST /reserver` (ordre des contrôles, montant 0, message) | Gardée telle quelle | N1-09, N1-17, ordre R1 avant R2 (saisie violant les deux) | fbeef31 |
| 4 | claude | Rédiger les réponses aux questions du niveau 1 dans `NOTES.md` | Gardée | Exemple de la question 3 testé (client vide + dates « abc » : R1 s'affiche seule) ; calcul de la question 2 refait (80 + 50 + 40 = 170) | e76a2bf |
| 5 | claude | comment faire le calcul du prix R5, R6, R7 (entiers, `intdiv`, arrondi) | Gardée telle quelle | N2-01 à N2-09 ; arrondi vérifié sur 4 950, 5 000, 5 001 | 04d6ae9 |


## Bilan personnel

(À écrire par l'étudiant(e), avec ses propres mots, après avoir relu et testé le code à la main :)

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :

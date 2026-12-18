# Journal IA : ETU4944

- **Nom et prénom** : Rafaliarimanana Tsiky Santatriniaina
- **Numéro d'étudiant** : ETU4944

## Usages de l'IA

Une ligne par demande. Le code du dépôt (`src/`, `public/index.php`) et les textes de `NOTES.md` ont été produits avec l'aide de l'IA à la demande du binôme ; le résultat a été vérifié : 47 jeux d'essai rejoués sur le serveur (base réinitialisée avant chaque cas), tous conformes.

| N° | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|
| 1 | Claude | Comment contrôler le nom, les couverts, le menu et les dates du formulaire ? | Gardée telle quelle (code lu, conforme à l'énoncé) | N1-01 à N1-14 + `php -l` | 581b863 |
| 2 | Claude | Comment refuser une réservation trop proche ou quand la cuisine est complète ? | Gardée telle quelle | N1-15 à N1-24 | d8fe56f |
| 3 | Claude | Comment faire la route qui reçoit le formulaire, enregistre et affiche un message ? | Gardée telle quelle | N1-09, N1-17, ordre R1 avant R2 (saisie violant les deux) | fbeef31 |
| 4 | Claude | Aide pour répondre aux questions du niveau 1 dans `NOTES.md` | Gardée telle quelle (à relire et reformuler par l'étudiant(e)) | Exemple de la question 3 testé (client vide + dates « abc » : R1 s'affiche seule) ; calcul de la question 2 refait (80 + 50 + 40 = 170) | e76a2bf |
| 5 | Claude | Comment calculer le prix avec majoration, remise et arrondi, sans virgule ? | Gardée telle quelle | N2-01 à N2-09 ; arrondi vérifié sur 4 950, 5 000, 5 001 | 04d6ae9 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'IA a ajouté un contrôle que l'énoncé ne demande pas. Si la « Date du jour » n'est pas une vraie date, la demande est refusée. Je l'ai vu en écrivant « abc » dans ce champ.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : je sais expliquer R1 et R2. Je compare la date obtenue avec `createFromFormat` au texte saisi, pour refuser le 2026-02-30.
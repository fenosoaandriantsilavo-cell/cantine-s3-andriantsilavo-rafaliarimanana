# Journal IA : ETU4944

- **Nom et prénom** : Rafaliarimanana Tsiky Santatriniaina
- **Numéro d'étudiant** : ETU4944

## Usages de l'IA

Une ligne par demande. Le code du dépôt (`src/`, `public/index.php`) et les textes de `NOTES.md` ont été produits avec l'aide de l'IA à la demande du binôme ; le résultat a été vérifié : 47 jeux d'essai rejoués sur le serveur (base réinitialisée avant chaque cas), tous conformes.

| N° | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|
| 1 | Claude | À partir de l'énoncé du TP : écrire R1 et R2 (validation des saisies et des dates) | Gardée telle quelle (code lu, conforme à l'énoncé) | N1-01 à N1-14 + `php -l` | 581b863 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'IA a ajouté un contrôle que l'énoncé ne demande pas. Si la « Date du jour » n'est pas une vraie date, la demande est refusée. Je l'ai vu en écrivant « abc » dans ce champ.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : je sais expliquer R1 et R2. Je compare la date obtenue avec `createFromFormat` au texte saisi, pour refuser le 2026-02-30.
# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Andriantsilavo Fenosoa Raissa | ETU4963 | fenosoaandriantsilavo-cell |
| Étudiant B | Rafaliarimanana Tsiky Santatriniaina | ETU4944 | TsikySantatriniaina |

Adresse du dépôt public : https://github.com/fenosoaandriantsilavo-cell/cantine-s3-andriantsilavo-rafaliarimanana/tree/main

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

- Le code est dans des fichiers séparés dans `src/`. Le fichier `public/index.php` contient seulement les routes.
- Chaque règle donne un message d'erreur qui commence par son numéro. On s'arrête au premier refus.
- La date du jour vient du formulaire, pas de l'ordinateur.
- L'argent est en nombres entiers, sans virgule.
- Les requêtes SQL sont préparées.
- Une réservation annulée change de statut. On ne la supprime pas.
- Difficultés : les cas limites (50 couverts, 5 jours, 2 jours avant le début).
- On a testé tous les jeux d'essai. Les résultats sont ceux de l'énoncé.
---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur ne sont pas sûrs. Quelqu'un peut les enlever ou envoyer le formulaire sans la page. Le serveur doit donc tout vérifier lui-même en PHP.
2. La règle est dans la requête SQL de `dejaReserves()`, avec `statut = 'confirmee'`. Si on l'oubliait, une réservation annulée prendrait encore des places. Mme Hanta verrait des jours complets alors qu'il reste de la place, et elle refuserait des clients à tort.
3. Avec un ordre fixe, une même saisie donne toujours le même message. Exemple : un nom vide et des dates « abc » cassent R1 et R2. On voit seulement R1, car R1 est contrôlée en premier.

### Niveau 2

1. Les nombres à virgule ne sont pas exacts dans l'ordinateur. En PHP, `0.1 + 0.2 == 0.3` donne `false`, car `0.1 + 0.2` vaut 0.30000000000000004. Avec des entiers, le calcul est toujours exact.
2. Si on supprimait la ligne, on perdrait la date d'annulation et le montant remboursé. On perdrait aussi le montant d'origine. Avec le statut, tout reste dans la table.
3. Avec la date en paramètre, le test donne le même résultat tous les jours. On peut aussi tester les cas limites (2 jours avant, 7 jours avant) en changeant juste la date, sans changer l'heure de l'ordinateur.
# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU | |
| Étudiant B | | ETU | |

Adresse du dépôt public : 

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

- **Un fichier par sujet dans `src/`** (le code est dans des classes, `public/index.php` ne contient que les routes) : `Dates.php` (validité d'une date, écart en jours, liste des jours), `Validation.php` (R1, R2), `Disponibilite.php` (R3, R4 et le bonus B1), `Prix.php` (R5, R6, R7 : fonction `calculer()` à part), `Annulation.php` (R8). Chacun a pu travailler sur sa tâche sans conflit Git.
- **Chaque règle renvoie `null` si tout va bien, ou le message d'erreur** qui commence par le numéro de la règle. La route `POST /reserver` enchaîne les contrôles avec `??=` : le premier message non nul est affiché et plus rien n'est exécuté ensuite, ce qui respecte l'ordre R1, R2, R3, R4 (puis B1).
- **La date du jour vient toujours du formulaire** (aucun `date()`, `time()` ni `new DateTime()` sans argument). Si elle n'est pas une date valide, la demande est refusée (`R2` pour une réservation, `R8` pour une annulation), parce que tous les calculs en dépendent.
- **Argent en entiers uniquement.** Majoration et remise utilisent `intdiv($montant * 10, 100)` ; l'arrondi à la centaine supérieure est `intdiv($montant + 99, 100) * 100` (vérifié : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100). Ordre du calcul : base, majoration, remise, arrondi.
- **Requêtes préparées partout** (`prepare` + `execute`), aucune variable collée dans le SQL. Le numéro de réservation de l'adresse `/annuler/@id` est d'abord contrôlé (`ctype_digit`) : « 1 OR 1=1 » donne « réservation inconnue ».
- **Disponibilité (R4)** : on boucle sur chaque jour de la période et on additionne les couverts des réservations `confirmee` dont la période contient ce jour (`date_debut <= jour AND date_fin >= jour`). Le même test de chevauchement sert pour B1 (avec `LOWER(client)` pour ignorer les majuscules).
- **Annulation (R8)** : on ne supprime rien, on met `statut = 'annulee'`, `date_annulation` et `remboursement` ; le montant d'origine reste enregistré.
- **Difficultés** : savoir où s'arrête chaque règle (par exemple R3 contrôle l'écart minimum de 2 jours, alors que R5 utilise ensuite l'écart pour la majoration express de 2 à 4 jours) ; penser aux cas limites (50 couverts, 5 jours, écart exactement égal à 2, 3 ou 7).
- **Tests** : les 47 jeux d'essai (N1-01 à N1-24, N2-01 à N2-19, B1-01 à B1-04) ont été rejoués sur le serveur, base réinitialisée avant chaque cas, avec le résultat attendu de l'énoncé.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») sont facultatifs et contournables : on peut les désactiver, modifier la page, ou envoyer la requête sans passer par le formulaire (avec `curl` par exemple). Le serveur ne doit donc jamais faire confiance à ce qu'il reçoit : il doit refaire tous les contrôles lui-même en PHP. D'ailleurs, ici les champs sont volontairement en texte libre pour pouvoir tester « abc », « 12,5 » ou « 10/04/2026 ».
2. La règle est appliquée à un seul endroit : la requête `SELECT COALESCE(SUM(couverts), 0) ... WHERE statut = 'confirmee' ...` de `Disponibilite::dejaReserves()` (fichier `src/Disponibilite.php`). Si on l'oubliait, les places des réservations annulées resteraient occupées : Mme Hanta verrait des jours « complets » alors qu'il reste de la place et refuserait des clients à tort. Par exemple, avec les données de démonstration, la réservation n° 4 (annulée, 50 couverts le 10 et le 11 mars) ferait refuser la demande N1-22 (80 + 50 + 40 = 170 > 120) alors qu'elle doit être acceptée.
3. Un ordre fixe rend le résultat prévisible : une même saisie donne toujours le même message, et on peut écrire des jeux d'essai fiables. Il évite aussi de calculer des choses sur des données invalides (on ne calcule pas l'écart entre deux dates avant d'avoir vérifié qu'elles existent). Exemple : client vide et dates « abc » viole R1 et R2 ; seul « R1 : le nom du client... » s'affiche, car R1 est contrôlée en premier. Autre exemple : début le 2026-03-03 pour 60 couverts : R1 est violée (60 > 50) et R3 aussi ; c'est R1 qui s'affiche.

### Niveau 2

1. L'argent est en entiers (Ariary) parce que les nombres à virgule sont stockés en binaire et la plupart des décimaux ne s'écrivent pas exactement. En PHP, `0.1 + 0.2 == 0.3` donne `false` : `0.1 + 0.2` vaut en réalité `0.30000000000000004`. Avec des flottants, des centimes d'erreur s'accumulent et deux calculs « égaux » peuvent donner des totaux différents. Avec des entiers et `intdiv`, le calcul est exact et reproductible.
2. Une annulation change le statut au lieu de supprimer la ligne pour garder l'historique. Avec une suppression on perdrait par exemple : (1) la date d'annulation et le montant remboursé (donc de quoi justifier les comptes de la cantine) ; (2) le montant d'origine et le fait que le client avait réservé (impossible de savoir combien de réservations ont été annulées, ni de répondre à un litige). On perdrait aussi le numéro de la réservation, qui ne pourrait plus être retrouvé.
3. Avec la date du jour en paramètre, les tests sont reproductibles : la même entrée donne le même résultat aujourd'hui, demain ou dans un an (si on lisait l'horloge, les jeux d'essai calculés pour le 2026-03-02 donneraient des résultats faux dès le lendemain). Deuxième avantage : on peut tester les cas limites (début dans exactement 2 jours, 7 jours avant le début, réservation déjà commencée) en changeant simplement une valeur, sans attendre ni modifier l'heure de l'ordinateur.

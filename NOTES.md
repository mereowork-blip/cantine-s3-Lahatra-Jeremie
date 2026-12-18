# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU004915 | mereowork-blip  |
| Étudiant B | | ETU004750 | jeremie00-web |

Adresse du dépôt public : https://github.com/mereowork-blip/cantine-s3-Lahatra-Jeremie.git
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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les controles du navigateur se contournent facilement : on peut modifier la page avec l'inspecteur ou envoyer la requete sans passer par le formulaire. Le serveur ne doit donc jamais faire confiance a ce qu'il recoit et doit tout verifier lui-meme en PHP. En plus, certaines regles (menu qui existe, places restantes) ne peuvent etre verifiees que par le serveur, avec la base.
2. Dans R4, la requete qui additionne les couverts d'un jour ne prend que les lignes avec `statut = 'confirmee'`. Si on l'oubliait, les places d'une reservation annulee resteraient bloquees : Mme Hanta verrait des demandes refusees (R4) alors que la cuisine a encore de la place (cas N1-22 : 80 + 40 = 120 serait refuse a cause de la reservation annulee n° 4).
3. Avec un ordre fixe, la meme saisie donne toujours le meme message, ce qui rend le resultat previsible et les jeux d'essai reproductibles. Exemple : nom vide et date `2026-02-30` violent R1 et R2 ; c'est R1 qui s'affiche, car R1 est verifiee en premier.

### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` donne faux : les nombres a virgule sont stockes en binaire et 0.1 ou 0.2 ne tombent pas juste, il reste une toute petite erreur. Pour de l'argent, ces erreurs s'accumulent. Avec des entiers (Ariary) et `intdiv`, les calculs sont exacts.
2. Avec un `DELETE`, on perdrait par exemple la date d'annulation et le montant rembourse, et aussi le montant d'origine ou le nom du client : on ne saurait plus rien de cette reservation. Avec `statut = 'annulee'`, la ligne reste visible et la comptabilite garde tout.
3. Avec une date du jour en parametre, un test donne toujours le meme resultat, quel que soit le jour ou on le lance. On peut aussi tester n'importe quelle situation (par exemple 2026-03-02) sans attendre ni changer l'heure de l'ordinateur.

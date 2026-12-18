# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |RABARIJAONA Harena Arimalala | ETU | 4887|
| Étudiant B |NOASOHAVINA Anay Brown Joseph | ETU | 4784 |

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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Pourquoi ne pas compter sur les contrôles du navigateur ? Les contrôles du navigateur se contournent facilement : on peut modifier la page, désactiver le JavaScript ou envoyer la requête directement (avec curl par exemple). Certains navigateurs affichent aussi les dates ou les nombres dans un autre format. Le serveur reçoit donc n'importe quel texte et doit tout revérifier lui-même.
2. Où est appliquée la règle sur les annulées ? Elle est dans la requête SQL de R4 : WHERE statut = 'confirmee'. Sans cette condition, les réservations annulées compteraient dans les couverts déjà réservés. Mme Hanta verrait des refus « plus assez de places » alors que la cuisine est libre. Exemple : le cas N1-22 serait refusé au lieu d'être accepté, car la réservation annulée n° 4 de 50 couverts compterait encore.
3. Pourquoi un ordre fixe ? Avec un ordre fixe, une même saisie donne toujours le même message, et le premier refus s'affiche seul. Exemple : couverts « abc » et date « 2026-02-30 » violent R1 et R2. C'est R1 qui s'affiche, car R1 est contrôlée avant R2. Autre intérêt : R3 et R4 ont besoin de dates valides, donc R2 doit passer avant elles.

### Niveau 2


1. **Pourquoi utiliser les requêtes préparées avec PDO ?**

Les requêtes préparées permettent de séparer la commande SQL des valeurs envoyées par l'utilisateur. Cela évite de mettre directement les données dans la requête et permet de mieux protéger l'application contre les injections SQL. C'est aussi plus propre pour faire des recherches ou des modifications dans la base de données.

2. **Pourquoi vérifier les dates avec DateTime au lieu de vérifier seulement leur format ?**

Parce qu'une date peut avoir le bon format sans être une vraie date. Par exemple, `2026-02-30` ressemble à une date correcte, mais le 30 février n'existe pas. Avec `DateTime`, on peut vérifier si la date existe réellement avant de l'utiliser dans les calculs ou dans la base de données.

3. **Pourquoi utiliser des nombres entiers pour calculer les montants d'argent ?**

On utilise les nombres entiers pour éviter les erreurs de précision qui peuvent arriver avec les nombres décimaux en programmation. Par exemple, pour calculer un pourcentage ou arrondir un montant à la centaine supérieure, on peut utiliser `intdiv` et le reste de la division avec `%`. Cela permet d'obtenir des résultats plus fiables.



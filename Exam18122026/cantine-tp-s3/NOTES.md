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

1. 
2. 
3. 



<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// ---------- Fonctions utilitaires (règles communes) ----------

// Réaffiche la page avec un message (succès ou erreur).
function afficher(string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
}

// Retourne un DateTime si le texte est une vraie date AAAA-MM-JJ, sinon null.
function lireDate(string $texte): ?DateTime
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
}

// Écart en jours (négatif si $b est avant $a).
function ecartJours(DateTime $a, DateTime $b): int
{
    return (int) $a->diff($b)->format('%r%a');
}

// ---------- Route POST /reserver ----------

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();

    $client    = trim((string) ($d['client'] ?? ''));
    $menu      = (string) ($d['menu'] ?? '');
    $couverts  = (string) ($d['couverts'] ?? '');
    $debutTxt  = trim((string) ($d['date_debut'] ?? ''));
    $finTxt    = trim((string) ($d['date_fin'] ?? ''));
    $dateJour  = trim((string) ($d['date_jour'] ?? ''));

    $saisie = [
        'client' => (string) ($d['client'] ?? ''), 'menu' => $menu, 'couverts' => $couverts,
        'date_debut' => $debutTxt, 'date_fin' => $finTxt,
    ];
    $refus = fn (string $m) => afficher($m, 'erreur', $saisie, $dateJour);

    // ----- R1 : saisies correctes -----
    $lng = mb_strlen($client);
    if ($lng < 1 || $lng > 40) {
        return $refus('R1 : le nom du client doit compter de 1 à 40 caractères.');
    }
    if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        return $refus('R1 : le nombre de couverts doit être un entier de 1 à 50.');
    }
    $st = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :c');
    $st->execute([':c' => $menu]);
    if ((int) $st->fetchColumn() === 0) {
        return $refus('R1 : menu inconnu.');
    }
    $couverts = (int) $couverts;

    // ----- R2 : dates correctes -----
    $jour  = lireDate($dateJour);
    $debut = lireDate($debutTxt);
    $fin   = lireDate($finTxt);
    if ($jour === null || $debut === null || $fin === null) {
        return $refus('R2 : les dates doivent exister et être au format AAAA-MM-JJ.');
    }
    $nbJours = ecartJours($debut, $fin) + 1;
    if ($nbJours < 1) {
        return $refus('R2 : la date de fin ne peut pas être avant la date de début.');
    }
    if ($nbJours > 5) {
        return $refus('R2 : la durée est de 5 jours au maximum.');
    }

    // ----- R3 : délai de préparation (au moins 2 jours) -----
    if (ecartJours($jour, $debut) < 2) {
        return $refus('R3 : le premier jour doit tomber au moins 2 jours après la date du jour.');
    }

    // ----- R4 : disponibilité (120 couverts max par jour) -----
    $st = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0) FROM reservations
         WHERE statut = 'confirmee' AND date_debut <= :j AND date_fin >= :j"
    );
    $j = clone $debut;
    for ($i = 0; $i < $nbJours; $i++) {
        $st->execute([':j' => $j->format('Y-m-d')]);
        $deja = (int) $st->fetchColumn();
        if ($deja + $couverts > 120) {
            return $refus('R4 : plus assez de places le ' . $j->format('Y-m-d')
                . " ($deja déjà réservés + $couverts demandés > 120).");
        }
        $j->modify('+1 day');
    }

    // ----- Enregistrement (montant = 0 pour le niveau 1) -----
    $st = $pdo->prepare(
        "INSERT INTO reservations
         (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
         VALUES (:client, :menu, :couverts, :debut, :fin, 0, 'confirmee', :dr, NULL, 0)"
    );
    $st->execute([
        ':client' => $client, ':menu' => $menu, ':couverts' => $couverts,
        ':debut' => $debutTxt, ':fin' => $finTxt, ':dr' => $dateJour,
    ]);

    afficher('Réservation enregistrée (n° ' . $pdo->lastInsertId() . ').', 'succes', [], $dateJour);
});

///j ai change
Flight::start();


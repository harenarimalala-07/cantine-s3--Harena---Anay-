<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
//Début du fichier et route GET / (déjà fournis)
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

//Fonctions afficher, lireDate, ecartJours (utilisées par R2)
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
    //R3 et R4 : délai et disponibilité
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


# Journal de travail : ETU004784

- **Nom et prénom** : NOASOHAVINA Anay Brown Joseph
- **Numéro d'étudiant** : ETU004784
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/harenarimalala-07/cantine-s3--Harena---Anay-
- **Binôme** : RABARIJAONA Harena Arimalala (ETU004887)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Clonage du dépôt et lancement de la page d'accueil | <hash> | Page d'accueil affichée | <J'ai vu la liste des 10 réservations> |
| 2026-12-18 | T3 : R3 (délai de 2 jours) et R4 (disponibilité, 120 couverts par jour) | <hash> | N1-15 à N1-24 | <Relu par Harena : remarque> |
| 2026-12-18 | Correction de la ligne 142 de `public/index.php` (erreur de syntaxe) | <hash> | La page se recharge sans erreur 500 | <Harena a vérifié avec php -l> |
| 2026-12-18 | T4 : jeux d'essai du niveau 1 sur le code de Harena (T1, R1 et R2) | <hash> | N1-01 à N1-14 : <résultat> | <Relecture du code de Harena : remarque> |
| 2026-12-18 | T4 : réponses aux questions du niveau 1 dans `NOTES.md`, journal | <hash> | N1-01 à N1-24 | <Étiquette `niveau-1` posée par : ...> |
| 2026-12-18 | T6 : route `POST /annuler/@id` et règle R8 (remboursement 100 %, 50 % ou 0 % selon l'écart, refus des cas interdits) | <hash> | N2-10 à N2-19 | <Relu par Harena : remarque> |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 sur le code de Harena (calcul du prix, R5, R6, R7) | <hash> | N2-01 à N2-09 : <résultat> | <Relecture du code de Harena : remarque> |
| 2026-12-18 | T7 : réponses aux questions du niveau 2 dans `NOTES.md` | <hash> | N2-01 à N2-19 | <Relu par Harena : remarque> |
| 2026-12-18 | T8 : journaux, étiquette `niveau-2`, vérification du dépôt en ligne | <hash> | N2-01 à N2-19 : les 19 cas réussis | <Étiquette `niveau-2` posée par : ...> |

## Difficultés rencontrées

- **Erreur de syntaxe PHP à la ligne 142.** Tout le site tombait en erreur 500. Cause : du code mal collé dans `public/index.php` (un `;`, une accolade, ou un bloc en double). Solution : repérer la ligne avec `php -l public/index.php`, puis corriger le fichier.
- **Commits qui n'arrivaient pas chez le binôme.** Cause : commit ou push oublié, ou fichier dans un sous-dossier. Solution : « Commit to main » puis « Push origin », et chez l'autre « Fetch origin » puis « Pull origin ».
- **Conflit lors du « Merge branch 'main' ».** Nous avons modifié le même fichier en même temps. Solution : faire `git pull` avant de commencer et après chaque push.
- **Cas N1-08 (menu inconnu).** La liste déroulante ne propose pas `poulet`. Solution : tester avec `curl` ou en changeant la valeur de l'option avec « Inspecter ».
- **Rejouer un cas d'annulation.** Un numéro ne peut être annulé qu'une fois : le deuxième essai donne « déjà annulée » (R8). Solution : relancer `php bin/init-db.php` avant de rejouer un cas.
- **Ordre des refus de R8.** Le numéro inconnu, la réservation déjà annulée et la réservation déjà commencée sont trois refus différents. Cause : on ne peut pas lire le statut ou la date d'une ligne qui n'existe pas. Solution : vérifier dans l'ordre numéro inconnu, déjà annulée, déjà commencée, puis calculer le pourcentage.
- **Cas N2-14 (date du jour différente).** Il utilise 2026-03-06 et non 2026-03-02. Cause : l'écart est calculé avec la date du jour saisie dans le formulaire. Solution : changer le champ « Date du jour » dans la ligne de la réservation avant de cliquer sur « Annuler ».
- **Limites 7, 3 et 2 jours.** Cause : confusion entre « 7 jours ou plus » (100 %), « de 3 à 6 jours » (50 %) et « de 0 à 2 jours » (0 %). Solution : tester N2-11, N2-13, N2-15 et N2-16.

## Apprentissages

R4 se calcule jour par jour : un seul jour en dépassement suffit pour refuser toute la période. Les réservations annulées ne comptent pas, grâce à `statut = 'confirmee'` dans la requête SQL. J'ai aussi compris que le contrôle des saisies doit être fait côté serveur, car les contrôles du navigateur se contournent. À ne plus faire : coller du code sans vérifier la syntaxe avec `php -l`.

Annuler ne supprime pas la ligne : on met `statut = 'annulee'`, on garde le montant d'origine et on enregistre la date d'annulation et le remboursement. Les places sont alors libérées pour R4 grâce à `statut = 'confirmee'`. J'ai compris que la date du jour passée en paramètre rend les tests reproductibles. À ne plus faire : tester une annulation sans relancer la base, car le résultat change au deuxième essai.

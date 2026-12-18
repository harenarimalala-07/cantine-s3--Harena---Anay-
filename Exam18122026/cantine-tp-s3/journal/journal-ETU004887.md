# Journal de travail : ETU004887

- **Nom et prénom** : RABARIJAONA Harena Arimalala
- **Numéro d'étudiant** : ETU004887
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/harenarimalala-07/cantine-s3--Harena---Anay-
- **Binôme** : NOASOHAVINA Anay Brown Joseph (ETU004784)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | <hash> | Page d'accueil affichée | <Anay a cloné le dépôt et vu la liste des 10 réservations> |
| 2026-12-18 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de succès ou d'erreur | <hash> | N1-09, N1-17, N1-18 (la réservation acceptée apparaît dans la liste) | <Relu par Anay : remarque> |
| 2026-12-18 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) | <hash> | N1-01 à N1-08, N1-10 à N1-14 | <Relu par Anay : remarque> |
| 2026-12-18 | T3 : R3 (délai de 2 jours) et R4 (disponibilité 120 couverts) | <hash> | N1-15 à N1-24 | <Relu par Anay : remarque> |
| 2026-12-18 | T4 : jeux d'essai du niveau 1, réponses dans `NOTES.md`, étiquette `niveau-1` | <hash> | N1-01 à N1-24 : les 24 cas réussis | <Anay a testé mon code, moi le sien : résultat> |
| 2026-12-18 | T5 : R5, R6, R7 : fonction `calculerMontant` (base, majoration, remise, arrondi), montant enregistré et affiché dans le message de succès | <hash> | N2-01 à N2-09 | <Relu par Anay : remarque> |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 sur le code d'Anay (route `POST /annuler/@id`, R8) | <hash> | N2-10 à N2-19 : <résultat> | <Relecture du code d'Anay : remarque> |
| 2026-12-18 | T7 : réponses aux questions du niveau 2 dans `NOTES.md` | <hash> | N2-01 à N2-19 | <Relu par Anay : remarque> |
| 2026-12-18 | T8 : journaux, étiquette `niveau-2`, vérification du dépôt en ligne | <hash> | N2-01 à N2-19 : les 19 cas réussis | <Étiquette `niveau-2` posée par : ...> |

## Difficultés rencontrées

- **Dossier avec un `.git` interne.** GitHub Desktop affichait « untracked files » et ne voyait qu'un seul élément. Cause : le dossier du kit `cantine-tp-s3` contenait son propre dépôt Git. Solution : supprimer ce `.git` interne et copier les fichiers du projet à la racine du dépôt.
- **Erreur de syntaxe PHP à la ligne 142.** Tout le site tombait en erreur 500. Cause : du code mal collé dans `public/index.php` (un morceau perdu ou en double). Solution : vérifier avec `php -l public/index.php`, puis remplacer le fichier par la version complète.
- **Les changements n'arrivaient pas chez mon binôme.** Cause : le commit ou le push n'était pas fait. Solution : dans GitHub Desktop, faire « Commit to main » puis « Push origin », et chez Anay « Fetch origin » puis « Pull origin ».
- **Cas N1-08 (menu inconnu).** La liste déroulante ne propose que `classique` et `zebu`. Solution : tester avec `curl` ou en modifiant la valeur de l'option avec « Inspecter ».
- **Ordre du calcul du prix.** Si on arrondit avant la remise ou si on applique la remise avant la majoration, le montant est faux (cas N2-09 : 467 800 Ar attendu). Cause : l'ordre compte. Solution : suivre toujours base, majoration, remise, arrondi, dans une seule fonction `calculerMontant`.
- **Arrondi à la centaine supérieure.** Cause : un montant déjà rond ne doit pas changer (4 950 donne 5 000, 5 000 reste 5 000, 5 001 donne 5 100). Solution : `intdiv($montant + 99, 100) * 100`, vérifié sur ces trois valeurs.
- **Écarts limites (4 et 5 jours, 99 et 100 repas).** Cause : confusion entre « 2 à 4 jours » (majoration) et « 5 jours ou plus » (aucune), et entre « > 100 » et « ≥ 100 ». Solution : tester N2-03, N2-04, N2-06 et N2-07.

## Apprentissages

Les contrôles du navigateur ne suffisent pas : le serveur doit tout revérifier, c'est pourquoi R1 à R4 sont dans le code PHP. J'ai compris l'importance de l'ordre des contrôles (R1, R2, R3, R4), et que la date du jour vient du formulaire et non de l'horloge. Je dois aussi penser à vérifier la syntaxe (`php -l`) avant de pousser, et à faire le commit puis le push avant de dire que le travail est sur GitHub.

Pour l'argent, j'ai compris qu'il faut des entiers et une division entière (`intdiv`) : les nombres à virgule ne sont pas exacts (`0.1 + 0.2 == 0.3` est faux en PHP). J'ai aussi compris qu'une règle de calcul mise dans une fonction à part se teste plus facilement. À ne plus faire : changer l'ordre des étapes d'un calcul sans refaire tous les jeux d'essai.

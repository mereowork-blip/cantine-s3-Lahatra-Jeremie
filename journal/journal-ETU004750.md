# Journal de travail : ETU004750

- **Nom et prénom** : LAIHAMBANA Andrianambinintsa Jeremie
- **Numéro d'étudiant** : ETU004750
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/mereowork-blip/cantine-s3-Lahatra-Jeremie.git
- **Binôme** : Lahatra (ETU004915)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Lecture de l'énoncé et compréhension de la structure du projet (routes dans `public/index.php`, vue `views/accueil.php`, base dans `src/Database.php`) | - | - | - |
| 2026-12-18 | Projet lancé sur le PC : `composer install`, `php bin/init-db.php`, `composer start` | - | Page d'accueil affichée avec les 10 réservations (port 8000 déjà pris : autre port) | - |
| 2026-12-18 | T3 : constantes des règles (`DELAI_MIN`, `CAPACITE_JOUR`) et messages d'erreur (`ERREUR_R3`, `ERREUR_R4`) | `f7a0d19` | - | Lahatra : constantes claires, rien a corriger |
| 2026-12-18 | T3 : requête SQL des couverts déjà réservés un jour donné (`couverts_reserves`, seulement les réservations `confirmee`) | `f7a0d19` | 110 couverts le 2026-03-11, 80 le 2026-03-10 | Lahatra : filtre confirmee present, correct |
| 2026-12-18 | T3 : écriture de R3 (délai de 2 jours) et R4 (disponibilité jour par jour) | `f7a0d19` | - | Lahatra : R3 et R4 relues, conformes |
| 2026-12-18 | T3 : tests de R3 et R4 seules, sur une base temporaire | `f7a0d19` | N1-15 à N1-24 | Lahatra : tests refaits, memes resultats |
| 2026-12-18 | T3 : intégration après R1 et R2 de Lahatra, dans `src/regles.php` et la route `POST /reserver` (ordre R1 → R2 → R3 → R4) | `f7a0d19` | N1-15 à N1-24 sur le site | Lahatra : ordre R1 a R4 respecte |
| 2026-12-18 | T4 : jeux d'essai du niveau 1 sur tout le code (R1 et R2 de Lahatra, R3 et R4) | `585b828` | N1-01 à N1-24 : les 24 cas réussis, aucun refus n'ajoute de ligne | Lahatra : 24 cas verifies ensemble |
| 2026-12-18 | Rédaction du journal par Claude à partir des tâches faites pendant la séance | `585b828` | - | Lahatra : journal relu, coherent |
| 2026-12-18 | T5 : constantes du prix (`EXPRESS_MIN`, `EXPRESS_MAX`, `MAJORATION`, `SEUIL_GRAND_GROUPE`, `REMISE`, `ARRONDI`) dans un fichier à part `src/prix.php` | (à compléter) | - | - |
| 2026-12-18 | T5 : fonction `calcul_montant` (R5 base et majoration express, R6 remise grand groupe, R7 arrondi à la centaine supérieure), dans l'ordre base → majoration → remise → arrondi, en division entière | (à compléter) | Arrondi : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100 ; N2-01 à N2-09 sur une base temporaire | - |
| 2026-12-18 | T5 : montant calculé enregistré à la place de 0 dans `POST /reserver`, message de succès avec le montant | (à compléter) | N2-01 à N2-09 sur le site ; N1-01 à N1-24 toujours conformes | (à relire par Lahatra) |
| 2026-12-18 | T7 : tester l'annulation R8 de Lahatra | (à compléter) | N2-10 à N2-19 : les 10 cas réussis. Une annulation libère bien des places. N1-01 à N1-24 et N2-01 à N2-09 toujours bons | - |

## Difficultés rencontrées

- **Même nom de fichier.** Mon `src/regles.php` (R3 et R4) a été remplacé par celui de Lahatra (R1 et R2). Solution : ajouter R3 et R4 à la suite de son fichier, dans son style (`regle_r3`, `regle_r4`, `''` si tout va bien).
- **`git pull` refusé.** Les deux histoires Git n'avaient pas de lien. Solution : pull avec `--allow-unrelated-histories`.
- **Port 8000 occupé.** Solution : lancer le serveur sur un autre port.
- **Arrondi à la centaine supérieure.** Un `intdiv($montant, 100) * 100` arrondit vers le bas (4 950 donnerait 4 900). Solution : `intdiv($montant + 99, 100) * 100`, vérifié sur 4 950, 5 000 et 5 001.

## Apprentissages

Une règle qui compte des places doit filtrer sur `statut = 'confirmee'`, sinon les annulations bloquent des places (cas N1-22). Il faut aussi se mettre d'accord sur les noms de fichiers avant de coder chacun de son côté.

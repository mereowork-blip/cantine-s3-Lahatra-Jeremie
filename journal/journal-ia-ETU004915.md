# Journal IA : ETU004915

- **Nom et prenom** : RAKOTONDRANIVO Lahatra
- **Numero d'etudiant** : ETU004915

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (resume) | Reponse : gardee, modifiee ou rejetee (pourquoi) | Verification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude Code | Savoir par quoi commencer apres l'installation du projet (composer, base, serveur) | Gardee : l'ordre propose (route `POST /reserver`, regles R1 a R4, puis niveau 2 et livraison) correspond a l'enonce | Relu et compare avec les sections 4, 5 et 7 de ENONCE.md | - |
| 2 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `date_valide($texte)` qui retourne vrai si la date est au format AAAA-MM-JJ et existe vraiment | Gardee : `DateTime::createFromFormat('!Y-m-d', ...)` puis comparaison avec `format('Y-m-d')`, comme dans NOTES.md | N1-11 (2026-02-30) et N1-12 (10/04/2026) refuses | `d4439e9` |
| 3 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `regle_r1($pdo, $client, $menu, $couverts)` qui retourne `''` si les saisies sont correctes, sinon le message R1 | Modifiee : premiere version avec des syntaxes non vues en cours, refaite avec `strlen`, `is_numeric` et une requete preparee | N1-01 a N1-08 refuses, N1-09 accepte | `d4439e9` |
| 4 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `regle_r2($debut, $fin)` qui retourne `''` si les dates sont correctes, sinon le message R2 | Gardee : `date_valide`, comparaison fin/debut, duree avec `diff()` + 1 jour | N1-10 a N1-13 refuses, N1-14 accepte | `d4439e9` |
| 5 | 2026-12-18 | Claude Code | Comprendre a quoi sert `trim` sur les champs du formulaire, et s'il faut le garder | Modifiee : j'avais retire `trim` partout ; l'IA a signale que le cas N1-02 (nom fait seulement d'espaces) serait alors accepte. J'ai remis `trim` uniquement sur le nom, car R1 parle du nom « une fois les espaces enleves » | Cas N1-02 repasse : refuse avec R1 | `d4439e9` |
| 6 | 2026-12-18 | Claude Code | Comprendre ce que veut dire `:code` dans `SELECT prix FROM menus WHERE code = :code` | Gardee : `:code` est un parametre nomme, remplace par la valeur du menu au moment de `execute`. Cela evite de coller une variable dans le SQL | Retrouve le meme exemple dans NOTES.md (lignes 39-40) | - |
| 7 | 2026-12-18 | Claude Code | Faire passer les 14 jeux d'essai de R1 et R2 (N1-01 a N1-14) et me signaler les erreurs par numero de ligne, sans me donner la correction | Gardee : 14 cas sur 14 conformes, aucune erreur signalee | Resultats compares avec la colonne « Resultat attendu » ; N1-09 et N1-14 visibles dans le tableau avec montant 0 et statut confirmee | `d4439e9` |
| 8 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `trouver_reservation($pdo, $id)` qui retourne la ligne de la reservation, ou `false` si le numero n'existe pas | Gardee : `prepare` avec `:id`, puis `fetch()` | N2-19 (n° 99) donne `false` | (a completer) |
| 9 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `pourcentage_remboursement($ecart)` qui retourne 100, 50 ou 0 selon le nombre de jours avant le debut | Gardee : 100 si 7 jours ou plus, 50 de 3 a 6, 0 sinon | Limites N2-11 (7 j : 100 %), N2-13 (3 j : 50 %), N2-15 (2 j : 0 %) | (a completer) |
| 10 | 2026-12-18 | Claude Code | M'aider a ecrire une fonction `regle_r8($reserv, $dat_j)` qui retourne `''` si l'annulation est possible, sinon le message R8 | Gardee : numero inconnu, deja annulee, ou ecart negatif = refus | N2-17, N2-18, N2-19 refuses | (a completer) |
| 11 | 2026-12-18 | Claude Code | M'aider a ecrire la route `POST /annuler/@id` qui utilise ces fonctions, met `statut = 'annulee'` et calcule le remboursement avec `intdiv` | Gardee : `UPDATE` sans supprimer la ligne | N2-10 a N2-16 : bons remboursements ; places liberees pour R4 | (a completer) |
| 12 | 2026-12-18 | Claude Code | Tester le calcul du montant de Jeremie (R5, R6, R7) | Gardee : 9 cas sur 9 conformes | N2-01 a N2-09 compares avec la colonne « Resultat attendu » | - |

## Bilan personnel

- Une reponse de l'IA que j'ai trouvee fausse ou incomplete, et comment je l'ai vu : le code utilisait des syntaxes non vues en cours ; je l'ai fait refaire avec celles des anciens cours et de NOTES.md. Ses tests d'annulation ont aussi modifie ma vraie base : je l'ai vu dans le tableau et j'ai relance `php bin/init-db.php`.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la verification du menu dans R1 avec `prepare`, `:code` et `fetchColumn()`, et le remboursement de R8 avec `pourcentage_remboursement` et `intdiv`.

# Journal de travail : ETU004915

- **Nom et prenom** : RAKOTONDRANIVO Lahatra 
- **Numero d'etudiant** : ETU004915
- **Role dans le binome** : A
- **Depot** : https://github.com/mereowork-blip/cantine-s3-Lahatra-Jeremie.git
- **Binome** : Jeremie (ETU004750)

## Journal des taches

| Date | Tache | Hash du commit | Jeux d'essai verifies (numeros) | Relecture croisee (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Projet de depart | `ecd9b7b` | - | - |
| 2026-12-18 | T1 : route `POST /reserver` | `d4439e9` | N1-09, N1-14 | Relu par Jeremie : la date du jour vient bien du champ `date_jour` (pas de `date()`), la reservation acceptee est enregistree `confirmee` avec montant 0, un refus n ajoute aucune ligne. RAS |
| 2026-12-18 | T2 : regles R1 et R2 | `d4439e9` | N1-01 a N1-08, N1-10 a N1-13 | Relu par Jeremie : N1-01 a N1-14 tous conformes. Remarques sans effet sur les jeux d essai : `strlen` compte une lettre accentuee pour 2 (un nom de 21 « e » accentues est refuse), et `is_numeric` accepte « 20.0 » et « 20 » avec un espace |
| | T4 : tester R3 et R4 de Jeremie | | N1-15 a N1-24 | |
| 2026-12-18 | T6 : route `POST /annuler/@id` et regle R8 | `301f105` | N2-10 a N2-19 | Jeremie : annulation, trois paliers de remboursement et refus R8 corrects |
| 2026-12-18 | T7 : tester R5, R6, R7 de Jeremie | `3aa5514` | N2-01 a N2-09 | Lahatra : montants relus, 9 cas conformes |

## Difficultes rencontrees

- Un nom fait seulement d'espaces etait accepte. Cause : sans `trim`, `strlen('   ')` vaut 3. Solution : `trim` sur le nom.
- Les tests d'annulation modifiaient la vraie base. Cause : chaque annulation change la ligne. Solution : relancer `php bin/init-db.php` avant chaque cas.

## Apprentissages

- `:code` dans une requete preparee est remplace par la valeur donnee a `execute`.
- Il faut tester les limites : 50 et 51 couverts, 5 et 6 jours.
- Une annulation change le statut avec `UPDATE`, elle ne supprime pas la ligne.

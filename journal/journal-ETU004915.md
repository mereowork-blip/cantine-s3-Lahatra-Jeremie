# Journal de travail : ETU004915

- **Nom et prenom** : RAKOTONDRANIVO Lahatra 
- **Numero d'etudiant** : ETU004915
- **Role dans le binome** : A
- **Depot** : https://github.com/mereowork-blip/cantine-s3-Lahatra-Jeremie.git
- **Binome** : Jeremie (ETU004750)

## Journal des taches

| Date | Tache | Hash du commit | Jeux d'essai verifies (numeros) | Relecture croisee (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Projet de depart | (a completer) | - | - |
| 2026-12-18 | T1 : route `POST /reserver` | (a completer) | N1-09, N1-14 | Relu par Jeremie : la date du jour vient bien du champ `date_jour` (pas de `date()`), la reservation acceptee est enregistree `confirmee` avec montant 0, un refus n ajoute aucune ligne. RAS |
| 2026-12-18 | T2 : regles R1 et R2 | (a completer) | N1-01 a N1-08, N1-10 a N1-13 | Relu par Jeremie : N1-01 a N1-14 tous conformes. Remarques sans effet sur les jeux d essai : `strlen` compte une lettre accentuee pour 2 (un nom de 21 « e » accentues est refuse), et `is_numeric` accepte « 20.0 » et « 20 » avec un espace |
| | T4 : tester R3 et R4 de Jeremie | | N1-15 a N1-24 | |

## Difficultes rencontrees

- Un nom fait seulement d'espaces etait accepte. Cause : sans `trim`, `strlen('   ')` vaut 3. Solution : `trim` sur le nom.

## Apprentissages

- `:code` dans une requete preparee est remplace par la valeur donnee a `execute`.
- Il faut tester les limites : 50 et 51 couverts, 5 et 6 jours.

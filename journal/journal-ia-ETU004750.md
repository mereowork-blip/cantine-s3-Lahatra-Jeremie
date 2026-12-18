# Journal IA : ETU004750

- **Nom et prenom** : LAIHAMBANA Andrianambinintsa Jeremie
- **Numero d'etudiant** : ETU004750

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (resume) | Reponse : gardee, modifiee ou rejetee (pourquoi) | Verification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude Code | Installer et lancer le projet (composer, base, serveur) et expliquer la structure du projet | Gardee : routes dans `public/index.php`, vue dans `views/accueil.php`, connexion dans `src/Database.php` | Site affiche avec les 10 reservations de demonstration | - |
| 2 | 2026-12-18 | Claude Code | Savoir ou se trouve le code du formulaire et ou ecrire R3 et R4 | Gardee : le formulaire envoie un `POST /reserver` qui n'existait pas encore ; R3 et R4 sont a ecrire apres R2 | Relu et compare avec la section 4 de ENONCE.md | - |
| 3 | 2026-12-18 | Claude Code | Integrer R3 et R4 apres R1 et R2 de Lahatra, sans toucher a son code | Gardee : R3 et R4 ajoutees a la fin de `src/regles.php`, au meme format (`regle_r3`, `regle_r4`, `''` si tout va bien) | Verifie que les lignes de R1 et R2 sont inchangees | (a completer) |
| 4 | 2026-12-18 | Claude Code | Faire passer les 24 jeux d'essai du niveau 1 (N1-01 a N1-24) et me signaler s'il y a des erreurs pendant le test | Gardee : 24 cas sur 24 conformes | Resultats compares avec la colonne « Resultat attendu » ; un refus n'ajoute aucune ligne | (a completer) |
| 5 | 2026-12-18 | Claude Code | Rediger mon journal de travail a partir des etapes de la seance | Gardee : relu et complete par moi | Relu et compare avec le travail fait | (a completer) |
| 6 | 2026-12-18 | Claude Code | Faire la tache T5 (R5, R6, R7) avec la meme methode : PHP procedural, constantes en haut, fonction a part | Gardee : `calcul_montant` dans `src/prix.php`, montant enregistre et affiche dans le message de succes | Arrondi verifie sur 4 950, 5 000 et 5 001 ; N2-01 a N2-09 conformes sur le site ; N1-01 a N1-24 toujours conformes | (a completer) |

## Bilan personnel

- Une reponse de l'IA que j'ai trouvee fausse ou incomplete, et comment je l'ai vu : la premiere version de R3 et R4 etait ecrite avec une classe, alors que le projet est en procedural ; je l'ai fait refaire en fonctions simples.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la requete des couverts deja reserves dans R4, avec `statut = 'confirmee'` et `COALESCE(SUM(couverts), 0)`.

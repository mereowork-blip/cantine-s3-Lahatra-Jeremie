# Journal IA : ETU004915

- **Nom et prenom** : Lahatra (a completer)
- **Numero d'etudiant** : ETU004915

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (resume) | Reponse : gardee, modifiee ou rejetee (pourquoi) | Verification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude Code | Savoir par quoi commencer apres l'installation du projet (composer, base, serveur) | Gardee : l'ordre propose (route `POST /reserver`, regles R1 a R4, puis niveau 2 et livraison) correspond a l'enonce | Relu et compare avec les sections 4, 5 et 7 de ENONCE.md | - |
| 2 | 2026-12-18 | Claude Code | Comprendre a quoi sert `trim` sur les champs du formulaire, et s'il faut le garder | Modifiee : j'avais retire `trim` partout ; l'IA a signale que le cas N1-02 (nom fait seulement d'espaces) serait alors accepte. J'ai remis `trim` uniquement sur le nom, car R1 parle du nom « une fois les espaces enleves » | Cas N1-02 repasse : refuse avec R1 | (a completer) |
| 3 | 2026-12-18 | Claude Code | Comprendre ce que veut dire `:code` dans `SELECT prix FROM menus WHERE code = :code` | Gardee : `:code` est un parametre nomme, remplace par la valeur du menu au moment de `execute`. Cela evite de coller une variable dans le SQL | Retrouve le meme exemple dans NOTES.md (lignes 39-40) | - |
| 4 | 2026-12-18 | Claude Code | Faire passer les 14 jeux d'essai de R1 et R2 (N1-01 a N1-14) et me signaler les erreurs par numero de ligne, sans me donner la correction | Gardee : 14 cas sur 14 conformes, aucune erreur signalee | Resultats compares avec la colonne « Resultat attendu » ; N1-09 et N1-14 visibles dans le tableau avec montant 0 et statut confirmee | (a completer) |

## Bilan personnel

- Une reponse de l'IA que j'ai trouvee fausse ou incomplete, et comment je l'ai vu : le code utilisait des syntaxes non vues en cours ; je l'ai fait refait avec celles des anciens cours et de NOTES.md.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la verification du menu dans R1 avec `prepare`, `:code` et `fetchColumn()`.

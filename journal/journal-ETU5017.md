# Journal de travail : ETU1057

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : VICTOR Edith
- **Numéro d'étudiant** : ETU1057
- **Rôle dans le binôme** : A
- **Dépôt** : git@github.com:00edith-5017/cantine-5067-5017.git
- **Binôme** : HARISON Mitia Fifaliana (ETU5067)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:40 | Clone du dépôt `disponibilite R1`, gestion de la regle 2 | 287c5cc | Page d'accueil affichée | Lecture du commit « disponibilite R1 » en ligne avec Fifaliana |
| 2026-12-18 15:40 | gestion de la tache 4(disponibilite) | c7c8fb3 | refusee | J'ai du relire le fichier accueil.php pour avoir le name des champs sinon ca afficher une erreur |

## Difficultés rencontrées

- **Push refusé.** pas de push refusee.
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai appris a mieux factorisee les codes et la logique des fonctions, en plus de la comprehension de Flight php
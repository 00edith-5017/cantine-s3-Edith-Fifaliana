# Journal IA : ETU1057

> **Exemple fictif.**

- **Nom et prénom** : VICTOR Edith
- **Numéro d'étudiant** : ETU5017

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14: | Google | Demande d'une methode en php qui calcul la difference entre 2 date | **Modifiee.** J'ai adapte la date a calculer selon la valeur du champ date_debut et date_fin. | Essai de la fonction dans reservationController.php | 287c5cc |
| 2 | 2026-12-18 16:39 | Google | Explication de la fonction du PDO dans Flight | **gardee.** C'etait pour voir ce qui ne marchait pas avec mon controller. | Avec la table reservations | 287c5cc |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'arrondi (n° 3). L'IA a donné un arrondi vers le bas. Le cas N2-05, avec sa valeur de 5 000 Ar, l'a montré tout de suite.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la boucle de R4. Pour chaque jour de la période, j'additionne les couverts des réservations confirmées qui contiennent ce jour, puis je compare à 120.

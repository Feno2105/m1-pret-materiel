# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003180  |
| **Nom et prénom** | RANDRIAMAROLAZA Mamy Fenohasina |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1h50 |
| **Dépôt public** | https://github.com/Feno2105/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux et php 8.4.28 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 11:10 | 1 | Remplissage des trous de chaque code dans les fichiers demandés, lançement des commandes et vérification selon les demandes | Manipulation du PDO  | Documentation |
| 11:35 | 2 | On a complété les trous puis ajouter une gestion des pastilles pour chaque état |  |  |
| 11:54 | 3 | Suivi des indications du cahier de charge et modifocation du `formulaire.php` en consequent | Gestion des variables et verification de la date et la transaction | Documentation et aide du support IA |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |
|  | 7 |  |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Il n y a aucune différence lorsque l'on lance php init.php puisqu'à chaque fois que l on execute l initiation on supprime et on recrée toute les tables et on réinsert également tout les données d'où l indifférence.
> PDO::ERRMODE_EXCEPTION permet de mettre en avant les erreurs sql en declenchant une exeption au lieu d'être silencieux
> le fichier .sqlite n est pas versionné car on l a déclaré dans '.gitignore' 

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` et `<?php echo ... ?>` ont la même fonctionnement et la même objectif afficher des valeurs, seulement `<?php ... ?>` permet de manipuler également d autre élément telle que le conditionnement ou la boucle. `(int)` devant `$eq['id']` pour assuré que le type de la valeur passer serait un nombre.  

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après actualisation le materiel est bien sous état 'Prété'. Oui le résultat serait le même 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | 5 erreur obsevé champ emprunteur, email et les deux dates ainsi que l'equipement ne sont pas conforme aux attentes  | Oui |
| E-mail invalide | Cela ne passe pas verifier par le serveur  | oui |
| Retour antérieur à la sortie | Message d'erreur : Le retour prévu ne peut pas être avant la date de sortie. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prết enregistré et equipement modifier en une seule transaction | Oui |
| Actualisation (F5) après enregistrement | L'equipement reste bien sous état prété | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Impossible verification du serveur auprès de la base | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  
- **Recherche normale** (valeur saisie et résultat) :  
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
- **Correction appliquée** (copiez la ligne de code) :  
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
- **Valeur enregistrée** :  
- **Comportement observé dans la page** :  
- **Explication** :  
- **Correction appliquée et résultat** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt** (durée, résultat) :  15 minutes, la quasi totalité des trous ont été remplis sauf ceux qui concerne le PDO dans db.php
- **Prompt envoyé** : Comment creer une connection PDO et quelles sont les fonctions que l'on utilise fréquemment et leur rôles
- **Réponse retenue** (résumé) : $pdo = new PDO('___:' . DB_FILE) -> ouvre la connexion, $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::___) : gestion des erreurs
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation PHP et relecture du code 
- **Apprentissage** (une phrase, avec vos mots) : que PDO est un outil intégré à php lui permettant de se connecter à la base avec plusieurs configuration à la main.

### Échange n° 2

- **Partie / niveau** : 2
- **Essai seul avant le prompt** :  15 minutes -> code terminer et relu
- **Prompt envoyé** : Vérifie la structure si tout les conditions et boucles sont bien fermé et positionné au bonne endroit.
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** : Bien respecter la hierarchie des conditions.

### Échange n° 2

- **Partie / niveau** : 3
- **Essai seul avant le prompt** :  40 minutes -> code presque termier mais quelque erreur et non optimale
- **Prompt envoyé** : Comment cree une transaction ainsi qu une requete preparer et comment faire pour verifier si une date est valide. Comment recuperer les valeurs d un POST. 
Peux tu verifier si ce code est bien organiser.
- **Réponse retenue** :  une transation est ouvert et doit etre commiter.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Documentation et teste sur le navigateur
- **Apprentissage** : Il faut savoir gerer les état d une variable
*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
    GET Permet de Lire, rechercher avec ses valeurs visible en url : Utiliser pour la recuperation d'equipement
    POST pour la creation avec ses valeurs contenu dans le corps de la requete : Utiliser pour l enregistrement d un pret
**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
    Pour éviter les injections sql ou les parametre non desiré.
**3\. Rôle de `htmlspecialchars`, et faille évitée**
    htmlspecialchars premet de convertir les caractère speciaux du html pour le rendre comprehensible par le navigateur
**4\. Pourquoi rediriger après un POST réussi ?**
    Pour éviter d'enregistrer le prêt deux fois
**5\. Différence entre `include` et `require`**
    Les deux insèrent un autre fichier PHP. Si le fichier est introuvable include affiche un avertissement mais la page continue, alors que require provoque une erreur fatale et arrête le script en invoquant l'erreur.
**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
    Duplication d'élément
    Affichage et traitement encore dans un meme fichier.
---

## 9\. Bilan

- **Une notion maintenant claire** :  Transaction et requete preparer
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  15% (surtout pour la verification)
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\.barre de navigation 2\.footer 3\.lien bootstrap  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé
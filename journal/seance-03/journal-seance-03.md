# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003180 |
| **Nom et prénom** | RANDRIAMAROLAZA Mamy Fenohasina |
| **Date** | 28/12/2026 |
| **Durée réelle** | 1h45 |
| **Dépôt public** | https://github.com/Feno2105/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Linux et php 8.4.28 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
    Avant :
    Duplication d'élément
    Affichage et traitement encore dans un meme fichier.
    Fichier sans organisation
    Actuellement : 
    Element non dupliquer grace au layout
    Affichage separer du traitement
    Fichier bien organiser dans chaque section qui lui correspond
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|07:45 | 1 | Ajout du code dans index.php puis visite des chemins(pour chaque chemin methode GET, l'URI est le chemin complet comme /equipements/3?q=cam mais le chemin s arrete avant le '?' qui designe une requete) | | |
| 08:10 | 2 | Suivis des indications : complète les trous dans chaque code donné puis création des actions et teste des chemins | | |
| 08:50 | 3 | Suivis de exigance du cahier de charge, test et documentation | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant rtrim on comparait deux route differente `/equipements` et `/equipements/` qui causait un erreur 404 mais avec elle les deux routes avaient maintenant le meme format qui donnait donc une sorte de normalisation. Le navigateur ne peut demander que les fichiers situés sous la racine donc il pourrait avoir accès à init ou encore d autre fichier par exemple mais avec public comme racine on a accès qu a index.php qui est le seul point d entrée.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` dans `$action(...)` transforment le tableau en arguments. Distinguer 404 et 405 permet d identifier l erreur réel c est à dire si c est le chemin qui n existe pas ou c est la methode qui ne correspond pas. Afin que les fonctions d action reçoivent directement le type qu il attend car ici elle correspond à un identifiant.
**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul : index.php . Chaque ancien page contenait : l en-tête html, lien bootstrap, barre de navigation et le footer, la connexion PDO qui est desormais écrit en une seule fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2
- **Essai seul avant le prompt (durée, résultat)** : 15 minutes quasi totalité des trous sont remplis
- **Prompt envoyé** : aide moi à comprendre le fonctionnement de la fonction et verifie si les trous déjà remplis sont correct
- **Réponse retenue (résumé)** : \d+ permet d avoir des parametres uniquement en int
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test et relecture du code
- **Apprentissage (une phrase, avec vos mots)** : bien verifier les imports et ne rien oublier.

### Échange n° 2

- **Partie / niveau** : 3, migration des pages vers la nouvelle architecture
- **Essai seul avant le prompt (durée, résultat)** : 15 minutes
- **Prompt envoyé** : ajoute les fonctions absent et corrige, ameliore les fonctions du helpers déjà présent et explique ligne par ligne
- **Réponse retenue (résumé)** : l'IA a écrit helpers.php avec des explicaiton claire sur le fonctionnement de chaque ligne et des suggestion d amelioration
- **Réponse rejetée ou modifiée, avec la raison** : le cas default du match dans classe_etat() a été retiré, puisque la base n'accepte que trois états.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code.
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 3

- **Partie / niveau** : 3, migration des pages vers la nouvelle architecture
- **Essai seul avant le prompt (durée, résultat)** : 30 minutes, deux page du templates réussit 
- **Prompt envoyé** : en suivant la directive et le fait de rassemble les page dans un garbit commun modifie les autres page du templates non modifier en suivant l exemple des deux autres.
- **Réponse retenue (résumé)** : l'IA a écrit detail,liste,acceuil,erreur 
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code et test
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : 3, migration des pages vers la nouvelle architecture
- **Essai seul avant le prompt (durée, résultat)** : 15 minutes, fonction de traitement déja present de la seance 2 copier et adapter dans action.
- **Prompt envoyé** : Crée les autres fonction demander par la cahier de charge en respectant les exigences.
- **Réponse retenue (résumé)** : l'IA a écrit action_accueil, action_retour et à améliorer : action_detail et action_enregistrer
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code et test
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 5

- **Partie / niveau** : 3, vérification
- **Essai seul avant le prompt (durée, résultat)** : 5minutes
- **Prompt envoyé** : « est ce que toute les demandes du cahier de charge sont respecter à la lettre »
- **Réponse retenue (résumé)** : les 14 exigences sont respectées, mais deux de mes modifications avaient cassé des choses. La ligne require_once que j'avais ajoutée dans init.php pointait vers un config.php qui n'existe pas à la racine, donc php init.php plantait. Et public/css/style.css avait été supprimé, donc /css/style.css répondait 404. L'IA a aussi listé ses choix qui ne sont pas dans le sujet : redirection en 303, code 409, deux fonctions en plus dans actions.php, contenu de l'accueil.
- **Réponse rejetée ou modifiée, avec la raison** : aucune. 
- **Vérification effectuée (documentation, test, relecture du code)**:  teste et relecture du code
- **Apprentissage (une phrase, avec vos mots)** : 


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> un point d entrée unique c est le fait avoir un seul fichier qui gère toute les requetes et redirection donc un seul fichier visible par le navigateur. Il permet de n exposer qu un seul fichier.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Afin de n exposer que index.php

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> il contient tout ce qui concerne le chemin on l isole dans chemin_courant.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 si l'adresse n'existe pas et  405 si l'adresse existe, mais  la méthode HTTP utilisée ne correspond pas 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() commence la capture et ob_get_clean() renvoie le contenu capturé sous forme de texte, vide la mémoire et arrête la capture.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Toutes les fonctions (connecter, vue, erreur) sont dans le même espace de noms global. Si deux fonctions portent le même nom, ou si un nom existe déjà en PHP, ça plante. Melange entre fontion et SQL

---

## 9. Bilan

- **Une notion maintenant claire** : séparation des fichiers 
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé

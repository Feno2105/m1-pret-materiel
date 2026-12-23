# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003180 |
| **Nom et prénom** | RANDRIAMAROLAZA Mamy Fenohasina |
| **Date** | 21/12/2026 |
| **Durée réelle** | 1h15 |
| **Dépôt public** | https://github.com/Feno2105/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Remplissage des informations  du journal séance 1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 23:49 | 1 | Dans le squelette liste.html remplissage des 10 trous, ajout des trois équipements, ouverture dans le navigateur et validation en attente(https://validator.w3.org/ 503 Service Unavailable) | | |
| 00:11 | 2 | Mise en place du squellete et le formulaire completer dans le main et teste | Oublie de quelque type  | extension de vs code |
| 00:32 | 3 | Lecture des indications puis ouverture de getbootstrap.com triage et recherche dans le doc à partir de la demande du cahier de charge | Footer sans modèle et la recherche des éléments adaptés | confection à partir d'un petit bordure top et d'un texte petit centré et de couleur discrèt |
| 01:17 | 4 | Ouverture du navigateur, changement de la taille et capture d'écran |  |  |
| 01:54 | 5 | Création du fiche de détail | choix des éléments | Demande à l'IA où dans les docs trouver les éléments approprié |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert notament dans le cas de responsivité et elle indique au navigateur mobile quelle largeur utiliser pour afficher la page. thead sert pour les entêtes et tbody pour le contenu ou bien les données les séparées permet alors de faciliter d'abord la lecture mais aussi faciliter le style de chaque partie avec css.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id c'est l'identifiant unique d'un élément de la page tandis que name c'est le nom que l'on donne à un élément pour l'identifier lors de la manipulation de donnée(envoi). C'est name qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la largeur de la navigation se replie à partir de 992 px après teste et vérification manuelle commandé par navbar-expand-lg

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt** (durée, résultat) : 7 minute tout les points sont remplis
- **Prompt envoyé** : Je voudrais un cheat sheet pour html pour connaître le nom, le rôle et le fonctionnement de chaque balise.
- **Réponse retenue** (résumé) : meta viewport c est adapte la largeur de la page au mobile et que charest c est l'encodage
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation  
- **Apprentissage** (une phrase, avec vos mots) : il faut toujours verifier qu'une balise est à la bonne place et qu'elle soit bien fermé.

### Échange n° 2

- **Partie / niveau** : 3 
- **Essai seul avant le prompt** : 20 minute, résultat navigation, mise en page, tableau, formulaire et bouton principale finis
- **Prompt envoyé** : Y a t il un moyen de ne pas changer directement un lien <a> en bouton mais plutôt le faire ressemblé à un bouton
- **Réponse retenue** : oui c'est possible en changant la classe du lien en bouton  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Visualisation de la page et intéraction avec.
- **Apprentissage** : Parfois il faut pensé à toute les possibilités et non pas rester figé sur un détail.

### Échange n° 3

- **Partie / niveau** : 5
- **Essai seul avant le prompt** : 10 minute, résultat forme en désordre
- **Prompt envoyé** : où ce trouve dans le doc de bootstrap les éléments pour arrangé cette fiche selon ce modèle si les contenus sont déja tous là.
- **Réponse retenue** : dans Components puis Card  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** : 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
    header : contient les entêtes
    nav : pour les balises de navigation
    main : le contenu propre de la page
    footer : info de pied de page

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
    Le for du label reprend l'id du champ, ce qui relie les deux

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

**4\. Différence entre `container` et `container-fluid`**
    container a une largeur maximale qui change selon l'écran et reste centré
    container-fluid prend toute la largeur, quelle que soit la taille de l'écran.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

**6\. Intérêt et coût d'un framework CSS**
    Gain de temps et des composents déjà prêt à l emploi
---

## 7\. Bilan

- **Une notion maintenant claire** : ce que fait réelement meta viewport
- **Une notion encore floue** :  la gestion de marge sur bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 10%
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
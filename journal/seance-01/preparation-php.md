# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU003180 |
| **Système** (Windows, macOS, Linux et version) | Linux |
| **Méthode d'installation** | Ligne de commande |
| **Durée de l'installation** | 10 minutes |


## Résultats des tests


**Test 1, `php -v` :**

PHP 8.4.28 (cli) (built: Nov 19 2026 20:03:14) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.4.28, Copyright (c) Zend Technologies
with Zend OPcache v8.4.28, Copyright (c), by Zend Technologies



**Test 2, extensions :**

☁  m1-pret-materiel [seance-02] ⚡  php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**

☁  m1-pret-materiel [seance-02] ⚡  cd test-php                
☁  test-php [seance-02] ⚡  php test.php                                     
PHP 8.4.28 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) :

Oui ça fonctionne

## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :
```

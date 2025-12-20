# 📝 Étapes pour Afficher les Commandes dans XAMPP

## 🎯 Objectif
Configurer le site Tech Store pour que les commandes des clients soient sauvegardées dans MySQL et affichées dans le panneau d'administration.

---

## ✅ ÉTAPE 1 : Installer et Démarrer XAMPP

1. **Télécharger XAMPP** :
   - Allez sur : https://www.apachefriends.org/
   - Téléchargez la version pour Windows
   - Installez XAMPP (par défaut : `C:\xampp`)

2. **Démarrer XAMPP** :
   - Ouvrez **XAMPP Control Panel**
   - Cliquez sur **Start** pour :
     - ✅ **Apache** (serveur web)
     - ✅ **MySQL** (base de données)
   - Les deux doivent être **verts** ✅

---

## ✅ ÉTAPE 2 : Copier les Fichiers

1. **Copiez TOUT le dossier du projet** dans :
   ```
   C:\xampp\htdocs\tech-store\
   ```

2. **Vérifiez la structure** :
   ```
   C:\xampp\htdocs\tech-store\
   ├── index.html
   ├── product-detail.html
   ├── config/
   ├── api/
   ├── admin/
   └── ...
   ```

---

## ✅ ÉTAPE 3 : Créer la Base de Données

### Méthode 1 : Via phpMyAdmin (Recommandé)

1. **Ouvrez phpMyAdmin** :
   - Allez à : `http://localhost/phpmyadmin`

2. **Ouvrez l'onglet SQL** :
   - Cliquez sur l'onglet **SQL** en haut de la page

3. **Importez le fichier SQL** :
   - Ouvrez le fichier `database.sql` dans un éditeur de texte
   - **Copiez TOUT le contenu**
   - **Collez** dans la zone SQL de phpMyAdmin
   - Cliquez sur **Exécuter** (ou appuyez sur **F5**)

4. **Vérifiez** :
   - Dans le menu de gauche, vous devriez voir la base `tech_store`
   - Cliquez dessus
   - Vous devriez voir 2 tables :
     - ✅ `produits` (8 produits)
     - ✅ `commandes` (vide pour l'instant)

### Méthode 2 : Via la Ligne de Commande

1. Ouvrez **Invite de commandes** (cmd)
2. Allez dans le dossier MySQL de XAMPP :
   ```
   cd C:\xampp\mysql\bin
   ```
3. Exécutez :
   ```
   mysql -u root -p < "C:\xampp\htdocs\tech-store\database.sql"
   ```
   (Appuyez sur Entrée si pas de mot de passe)

---

## ✅ ÉTAPE 4 : Vérifier la Configuration

1. **Ouvrez** le fichier : `config/database.php`

2. **Vérifiez** que les paramètres sont corrects :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Vide par défaut
   define('DB_NAME', 'tech_store');
   ```

3. **Si vous avez changé le mot de passe MySQL** :
   - Modifiez `DB_PASS` avec votre mot de passe

---

## ✅ ÉTAPE 5 : Tester la Connexion

1. **Ouvrez votre navigateur**

2. **Allez à** :
   ```
   http://localhost/tech-store/test_connection.php
   ```

3. **Vous devriez voir** :
   - ✅ Connexion à la base de données réussie !
   - ✅ Nombre de produits dans la base : 8
   - ✅ Nombre de commandes dans la base : 0

4. **Si vous voyez des erreurs** :
   - Vérifiez que MySQL est démarré dans XAMPP
   - Vérifiez que la base `tech_store` existe
   - Vérifiez les paramètres dans `config/database.php`

---

## ✅ ÉTAPE 6 : Tester le Site

1. **Accédez au site** :
   ```
   http://localhost/tech-store/
   ```

2. **Testez une commande** :
   - Cliquez sur un produit
   - Cliquez sur "Commander maintenant"
   - Remplissez le formulaire
   - Cliquez sur "Confirmer la commande"
   - Vous devriez voir un message de confirmation avec un numéro de commande

---

## ✅ ÉTAPE 7 : Voir les Commandes dans l'Admin

1. **Accédez au panneau admin** :
   ```
   http://localhost/tech-store/admin/orders.php
   ```

2. **Vous devriez voir** :
   - 📊 Statistiques (total commandes, chiffre d'affaires)
   - 📋 Liste de toutes les commandes
   - 🔄 Possibilité de changer le statut

3. **Fonctionnalités** :
   - Filtrez par statut avec le menu déroulant
   - Changez le statut d'une commande
   - Voyez toutes les informations du client

---

## ✅ ÉTAPE 8 : Vérifier dans phpMyAdmin

1. **Allez à** : `http://localhost/phpmyadmin`

2. **Sélectionnez** la base `tech_store`

3. **Cliquez** sur la table `commandes`

4. **Vous devriez voir** :
   - Toutes les commandes que vous avez passées
   - Les informations complètes de chaque commande
   - Le statut de chaque commande

---

## 🔍 Vérification Complète

Avant de considérer que tout fonctionne, vérifiez :

- [ ] XAMPP est installé
- [ ] Apache et MySQL sont démarrés (verts dans XAMPP)
- [ ] Les fichiers sont dans `C:\xampp\htdocs\tech-store\`
- [ ] La base de données `tech_store` existe
- [ ] Les tables `produits` et `commandes` existent
- [ ] `test_connection.php` affiche des messages de succès
- [ ] Le site s'affiche à `http://localhost/tech-store/`
- [ ] Vous pouvez passer une commande
- [ ] La commande apparaît dans `admin/orders.php`
- [ ] La commande est visible dans phpMyAdmin

---

## 🐛 Problèmes Courants

### ❌ "Erreur de connexion à la base de données"

**Solutions :**
1. Vérifiez que **MySQL est démarré** dans XAMPP Control Panel
2. Vérifiez que la base `tech_store` existe dans phpMyAdmin
3. Vérifiez les paramètres dans `config/database.php`
4. Si vous avez un mot de passe MySQL, modifiez `DB_PASS`

### ❌ "404 Not Found"

**Solutions :**
1. Vérifiez que **Apache est démarré** dans XAMPP
2. Vérifiez que les fichiers sont dans `C:\xampp\htdocs\tech-store\`
3. Vérifiez l'URL : `http://localhost/tech-store/` (avec le bon nom de dossier)

### ❌ "Les commandes ne s'enregistrent pas"

**Solutions :**
1. Ouvrez la **console du navigateur** (F12)
2. Regardez les **erreurs JavaScript**
3. Vérifiez que le fichier `api/save_order.php` existe
4. Vérifiez les **logs d'erreur Apache** : `C:\xampp\apache\logs\error.log`

### ❌ "Erreur 500"

**Solutions :**
1. Vérifiez les **logs d'erreur** : `C:\xampp\apache\logs\error.log`
2. Vérifiez la **syntaxe PHP** dans les fichiers
3. Vérifiez que **toutes les extensions PHP** sont activées

---

## 📊 Résultat Attendu

Une fois tout configuré, vous devriez avoir :

1. ✅ **Site fonctionnel** : `http://localhost/tech-store/`
2. ✅ **Commandes sauvegardées** dans MySQL
3. ✅ **Panneau admin** : `http://localhost/tech-store/admin/orders.php`
4. ✅ **Vue dans phpMyAdmin** : Toutes les commandes visibles

---

## 🎉 Félicitations !

Votre site Tech Store est maintenant connecté à MySQL et toutes les commandes sont sauvegardées !

**Prochaines étapes :**
- Testez en passant plusieurs commandes
- Vérifiez qu'elles apparaissent dans l'admin
- Changez les statuts des commandes
- Consultez les statistiques

---

**Bon développement ! 🚀**

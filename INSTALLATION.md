# 📦 Guide d'Installation - Tech Store avec PHP et MySQL

Ce guide vous explique comment installer et configurer le site Tech Store avec PHP et MySQL dans XAMPP.

## 📋 Prérequis

- **XAMPP** installé sur votre ordinateur
- **Navigateur web** (Chrome, Firefox, Edge, etc.)

## 🚀 Étapes d'Installation

### Étape 1 : Installer XAMPP

1. Téléchargez XAMPP depuis [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Installez XAMPP (par défaut dans `C:\xampp`)
3. Lancez le **XAMPP Control Panel**

### Étape 2 : Démarrer les Services

1. Ouvrez **XAMPP Control Panel**
2. Cliquez sur **Start** pour :
   - ✅ **Apache** (serveur web)
   - ✅ **MySQL** (base de données)

### Étape 3 : Copier les Fichiers du Projet

1. Copiez tout le dossier du projet dans :
   ```
   C:\xampp\htdocs\tech-store\
   ```

   Ou si vous préférez un autre nom :
   ```
   C:\xampp\htdocs\votre-nom-projet\
   ```

### Étape 4 : Créer la Base de Données

1. Ouvrez votre navigateur et allez à :
   ```
   http://localhost/phpmyadmin
   ```

2. Cliquez sur l'onglet **SQL** en haut

3. Ouvrez le fichier `database.sql` dans un éditeur de texte

4. Copiez **TOUT le contenu** du fichier `database.sql`

5. Collez-le dans la zone SQL de phpMyAdmin

6. Cliquez sur **Exécuter** (ou appuyez sur F5)

7. Vérifiez que la base de données `tech_store` a été créée avec les tables :
   - ✅ `produits`
   - ✅ `commandes`

### Étape 5 : Vérifier la Configuration

1. Ouvrez le fichier `config/database.php`

2. Vérifiez que les paramètres sont corrects :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Mot de passe vide par défaut
   define('DB_NAME', 'tech_store');
   ```

3. Si vous avez changé le mot de passe MySQL, modifiez `DB_PASS`

### Étape 6 : Accéder au Site

1. Ouvrez votre navigateur

2. Accédez au site :
   ```
   http://localhost/tech-store/
   ```
   
   Ou si vous avez mis le projet directement dans htdocs :
   ```
   http://localhost/
   ```

3. Vous devriez voir la page d'accueil du Tech Store ! 🎉

### Étape 7 : Accéder au Panneau d'Administration

Pour voir les commandes des clients :

1. Allez à :
   ```
   http://localhost/tech-store/admin/orders.php
   ```

2. Vous verrez toutes les commandes avec :
   - Statistiques (total commandes, chiffre d'affaires)
   - Liste des commandes
   - Possibilité de changer le statut des commandes

## 🧪 Tester le Système

### Test 1 : Passer une Commande

1. Allez sur le site : `http://localhost/tech-store/`
2. Cliquez sur un produit
3. Cliquez sur "Commander maintenant"
4. Remplissez le formulaire
5. Cliquez sur "Confirmer la commande"
6. Vous devriez voir un message de confirmation

### Test 2 : Voir la Commande dans l'Admin

1. Allez à : `http://localhost/tech-store/admin/orders.php`
2. Vous devriez voir votre commande dans la liste
3. Vous pouvez changer le statut avec le menu déroulant

### Test 3 : Vérifier dans phpMyAdmin

1. Allez à : `http://localhost/phpmyadmin`
2. Cliquez sur la base `tech_store`
3. Cliquez sur la table `commandes`
4. Vous devriez voir votre commande dans la table

## 📁 Structure des Fichiers

```
tech-store/
├── index.html              → Page d'accueil
├── product-detail.html      → Page produit
├── pc_tablette.html         → Catégorie PC
├── telephones.html          → Catégorie Téléphones
├── contact.html             → Page contact
├── style.css                → Styles CSS
├── script.js                → JavaScript
├── products-data.js         → Données produits
├── database.sql             → Script SQL (à exécuter)
├── config/
│   └── database.php         → Configuration BDD
├── api/
│   ├── save_order.php       → Sauvegarder commande
│   ├── get_orders.php       → Récupérer commandes
│   └── update_order_status.php → Mettre à jour statut
└── admin/
    └── orders.php           → Panneau admin
```

## 🔧 Dépannage

### Problème : "Erreur de connexion à la base de données"

**Solution :**
1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez les paramètres dans `config/database.php`
3. Vérifiez que la base `tech_store` existe dans phpMyAdmin

### Problème : "404 Not Found"

**Solution :**
1. Vérifiez que Apache est démarré dans XAMPP
2. Vérifiez que les fichiers sont dans `C:\xampp\htdocs\tech-store\`
3. Vérifiez l'URL dans le navigateur

### Problème : "Les commandes ne s'enregistrent pas"

**Solution :**
1. Ouvrez la console du navigateur (F12)
2. Vérifiez les erreurs JavaScript
3. Vérifiez que le fichier `api/save_order.php` existe
4. Vérifiez les permissions des fichiers

### Problème : "Erreur 500"

**Solution :**
1. Vérifiez les logs d'erreur Apache dans `C:\xampp\apache\logs\error.log`
2. Vérifiez la syntaxe PHP dans les fichiers
3. Vérifiez que toutes les extensions PHP sont activées

## 📊 Structure de la Base de Données

### Table `produits`
- `id` : ID unique
- `product_id` : Identifiant produit (ex: iphone-15-pro)
- `nom` : Nom du produit
- `prix` : Prix en MAD
- `categorie` : Catégorie
- `description` : Description
- `image` : Chemin de l'image
- `stock` : Disponibilité

### Table `commandes`
- `id` : ID unique
- `numero_commande` : Numéro unique (ex: CMD000001)
- `produit_id` : ID du produit
- `nom_produit` : Nom du produit
- `prix_unitaire` : Prix unitaire
- `quantite` : Quantité commandée
- `prix_total` : Prix total
- `nom_client` : Nom du client
- `telephone` : Téléphone
- `email` : Email
- `ville` : Ville
- `adresse` : Adresse complète
- `notes` : Notes optionnelles
- `statut` : Statut de la commande
- `created_at` : Date de création

## ✅ Vérification Finale

Avant de considérer l'installation comme terminée, vérifiez :

- [ ] XAMPP est installé et fonctionne
- [ ] Apache et MySQL sont démarrés
- [ ] Les fichiers sont dans `C:\xampp\htdocs\tech-store\`
- [ ] La base de données `tech_store` existe
- [ ] Les tables `produits` et `commandes` existent
- [ ] Le site s'affiche correctement
- [ ] Vous pouvez passer une commande
- [ ] La commande apparaît dans l'admin
- [ ] La commande est visible dans phpMyAdmin

## 🎉 Félicitations !

Votre site Tech Store est maintenant opérationnel avec PHP et MySQL !

Pour toute question ou problème, consultez les logs d'erreur ou vérifiez la configuration.

---

**Bon développement ! 🚀**

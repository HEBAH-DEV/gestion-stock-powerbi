# Projet de Gestion de Stock & Power BI

Ce projet est une application web de gestion de stock développée avec **Laravel 10** (backend et interface administrative) et couplée à des rapports **Power BI** pour l'analyse visuelle et décisionnelle des données de stock.

---

## 🚀 Fonctionnalités principales

### 📦 Gestion des Stocks (Laravel)
*   **Authentification sécurisée** : Système de connexion et gestion des accès (Laravel Breeze).
*   **Gestion des Rôles** : Différenciation entre Administrateur et Utilisateur standard.
*   **Gestion des Articles** : Ajout, modification, suppression et suivi des articles en stock.
*   **Catégorisation & Structuration** : Gestion des Catégories, Fournisseurs et Divisions (réservé aux administrateurs).
*   **Mouvements de Stock** : Enregistrement rigoureux des **Entrées** et des **Sorties** de stock.
*   **Génération de Rapports** : Exportation des entrées et des sorties au format PDF et Excel.
*   **Administration des utilisateurs** : Activation/désactivation des comptes utilisateurs par l'administrateur.

### 📊 Analyses Décisionnelles (Power BI)
*   Visualisations interactives pour suivre l'évolution des stocks, les fournisseurs les plus actifs, les divisions consommatrices, et les tendances de consommation.
*   *Note : Vous pouvez placer vos fichiers de conception Power BI (`.pbix`) dans un dossier de ce dépôt pour les versionner.*

---

## 🛠️ Prérequis

Pour exécuter ce projet localement, vous aurez besoin de :
*   **PHP** >= 8.1
*   **Composer**
*   **Node.js & NPM**
*   **MySQL** ou un autre SGBD compatible avec Laravel.

---

## ⚙️ Installation et Configuration

Suivez ces étapes pour installer le projet localement :

1. **Cloner le projet** (une fois hébergé sur GitHub) :
   ```bash
   git clone https://github.com/votre-utilisateur/nom-du-projet.git
   cd nom-du-projet
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

3. **Installer les dépendances JavaScript** :
   ```bash
   npm install
   ```

4. **Configurer l'environnement** :
   Copiez le fichier `.env.example` et renommez-le en `.env` :
   ```bash
   cp .env.example .env
   ```
   Ouvrez le fichier `.env` et configurez vos accès à la base de données :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nom_de_votre_base_de_donnees
   DB_USERNAME=votre_utilisateur
   DB_PASSWORD=votre_mot_de_passe
   ```

5. **Générer la clé de l'application** :
   ```bash
   php artisan key:generate
   ```

6. **Lancer les migrations de la base de données** :
   ```bash
   php artisan migrate
   ```
   *(Optionnel : Ajoutez `--seed` si vous avez des seeders pour pré-remplir la base de données).*

7. **Compiler les assets front-end** :
   * En développement :
     ```bash
     npm run dev
     ```
   * Pour la production :
     ```bash
     npm run build
     ```

8. **Lancer le serveur de développement local** :
   ```bash
   php artisan serve
   ```
   L'application sera accessible à l'adresse [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 📂 Structure du projet (Aspects Git)

Le fichier `.gitignore` est pré-configuré pour exclure les fichiers sensibles et temporaires. Les fichiers suivants **ne doivent jamais être partagés** publiquement :
*   Le fichier `.env` (qui contient vos clés secrètes et mots de passe).
*   Le dossier `vendor/` (dépendances PHP gérées par Composer).
*   Le dossier `node_modules/` (dépendances JS gérées par NPM).
*   Les fichiers de cache de tests et logs.

---

## 📝 Licence

Ce projet est sous licence [MIT](LICENSE).

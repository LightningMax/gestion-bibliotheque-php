# Bibliothèque PHP MVC

Application de gestion d’une bibliothèque permettant aux utilisateurs de :

- S’inscrire et se connecter
- Ajouter, consulter et gérer des livres
- Ajouter des livres à leurs favoris

L’application utilise **PHP 8**, **MySQL**, et un pattern **MVC simple**.

---

## 1️⃣ Prérequis

- PHP >= 8.0
- MySQL / MariaDB
- Composer
- Navigateur web
- Serveur PHP intégré (ou Apache/Nginx)

---

## 2️⃣ Installation

1. **Cloner le projet**

```bash
git clone [<repo-url>](https://github.com/LightningMax/gestion-bibliotheque-php.git)
cd TP
```

2. **Installer les dépendances via Composer**

```bash
composer install
```

3. **Configurer la base de données**

Créer la base :

```sql
CREATE DATABASE bibliotheque;
```

Créer les tables :

```sql
-- Table utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Table livres
CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    utilisateur_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table favoris
CREATE TABLE favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    livre_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
);
```

4. **Configurer l’accès à la base dans db.php**

```php
<?php
namespace App\Db;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $host = 'localhost';
            $dbname = 'bibliotheque';
            $user = 'test';
            $pass = 'test';

            try {
                self::$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (\PDOException $e) {
                die('Erreur PDO : ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
```

5. **Lancer l’application**

```bash
php -S 127.0.0.1:8000
```

Puis accéder à l’application via :

```bash
http://127.0.0.1:8000/index.php
```

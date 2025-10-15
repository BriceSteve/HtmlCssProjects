Créer un livre d'or en HTML, CSS, JavaScript et PHP est un projet intéressant qui permet aux utilisateurs de laisser des commentaires sur un site web. Voici un guide étape par étape pour réaliser ce projet :

### 1. Structure de base en HTML

Commencez par créer la structure de base de votre page HTML.

```html
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livre d'or</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Livre d'or</h1>
        <form id="guestbook-form">
            <label for="name">Nom :</label>
            <input type="text" id="name" name="name" required>
            
            <label for="message">Message :</label>
            <textarea id="message" name="message" required></textarea>
            
            <button type="submit">Envoyer</button>
        </form>
        
        <div id="guestbook-entries">
            <!-- Les entrées du livre d'or seront affichées ici -->
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
```

### 2. Style en CSS

Ajoutez un peu de style pour rendre votre livre d'or plus attrayant.

```css
/* styles.css */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 50%;
    margin: 50px auto;
    background: #fff;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
}

form {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

input[type="text"], textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #28a745;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}

#guestbook-entries {
    margin-top: 20px;
}

.entry {
    background: #f9f9f9;
    padding: 10px;
    margin-bottom: 10px;
    border-left: 4px solid #28a745;
}

.entry h3 {
    margin: 0;
    color: #333;
}

.entry p {
    margin: 5px 0 0;
    color: #666;
}
```

### 3. Gestion des entrées avec JavaScript

Ajoutez un peu de JavaScript pour gérer la soumission du formulaire et afficher les entrées.

```javascript
// script.js
document.getElementById('guestbook-form').addEventListener('submit', function(event) {
    event.preventDefault();
    
    const name = document.getElementById('name').value;
    const message = document.getElementById('message').value;
    
    if (name && message) {
        addEntry(name, message);
        document.getElementById('guestbook-form').reset();
    }
});

function addEntry(name, message) {
    const entry = document.createElement('div');
    entry.classList.add('entry');
    
    const entryHeader = document.createElement('h3');
    entryHeader.textContent = name;
    
    const entryMessage = document.createElement('p');
    entryMessage.textContent = message;
    
    entry.appendChild(entryHeader);
    entry.appendChild(entryMessage);
    
    document.getElementById('guestbook-entries').appendChild(entry);
}
```

### 4. Sauvegarde des données avec PHP

Pour sauvegarder les entrées de manière persistante, vous pouvez utiliser PHP et une base de données MySQL.

#### 4.1. Créez une base de données

Créez une base de données MySQL avec une table pour stocker les entrées du livre d'or.

```sql
CREATE DATABASE guestbook;
USE guestbook;

CREATE TABLE entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 4.2. Connexion à la base de données en PHP

Créez un fichier `config.php` pour gérer la connexion à la base de données.

```php
<?php
// config.php
$host = 'localhost';
$dbname = 'guestbook';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
```

#### 4.3. Traitement du formulaire en PHP

Modifiez votre fichier HTML pour envoyer les données du formulaire à un script PHP.

```html
<form id="guestbook-form" action="save_entry.php" method="POST">
    <label for="name">Nom :</label>
    <input type="text" id="name" name="name" required>
    
    <label for="message">Message :</label>
    <textarea id="message" name="message" required></textarea>
    
    <button type="submit">Envoyer</button>
</form>
```

Créez un fichier `save_entry.php` pour traiter la soumission du formulaire.

```php
<?php
// save_entry.php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO entries (name, message) VALUES (:name, :message)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':message', $message);

    if ($stmt->execute()) {
        header('Location: index.html');
    } else {
        echo "Erreur lors de l'ajout de l'entrée.";
    }
}
?>
```

#### 4.4. Affichage des entrées en PHP

Modifiez votre fichier HTML pour afficher les entrées depuis la base de données.

```php
<?php
// index.php
require 'config.php';

$stmt = $conn->query("SELECT * FROM entries ORDER BY created_at DESC");
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livre d'or</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Livre d'or</h1>
        <form id="guestbook-form" action="save_entry.php" method="POST">
            <label for="name">Nom :</label>
            <input type="text" id="name" name="name" required>
            
            <label for="message">Message :</label>
            <textarea id="message" name="message" required></textarea>
            
            <button type="submit">Envoyer</button>
        </form>
        
        <div id="guestbook-entries">
            <?php foreach ($entries as $entry): ?>
                <div class="entry">
                    <h3><?php echo htmlspecialchars($entry['name']); ?></h3>
                    <p><?php echo htmlspecialchars($entry['message']); ?></p>
                    <small><?php echo $entry['created_at']; ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
```

### 5. Conclusion

Vous avez maintenant un livre d'or fonctionnel qui permet aux utilisateurs de laisser des commentaires, de les sauvegarder dans une base de données et de les afficher sur la page. Vous pouvez améliorer ce projet en ajoutant des fonctionnalités supplémentaires comme la pagination, la modération des commentaires, ou encore l'ajout de CAPTCHA pour éviter les spams.

N'oubliez pas de sécuriser votre application en validant et en échappant les entrées utilisateur pour éviter les injections SQL et les attaques XSS.

// cour sur les requetes avec PDO

PDO (PHP Data Objects) est une extension PHP qui fournit une interface pour accéder aux bases de données de manière cohérente. Voici quelques méthodes couramment utilisées pour gérer les données avec PDO en PHP 8 :

### 1. **Connexion à la base de données**
Pour se connecter à une base de données, on utilise le constructeur de la classe PDO.

```php
$dsn = 'mysql:host=localhost;dbname=ma_base_de_donnees';
$username = 'utilisateur';
$password = 'mot_de_passe';

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Erreur de connexion : ' . $e->getMessage();
}
```

### 2. **Exécution de requêtes simples**
Pour exécuter des requêtes SQL qui ne retournent pas de résultats (comme `INSERT`, `UPDATE`, `DELETE`), on utilise `exec()`.

```php
$sql = "INSERT INTO utilisateurs (nom, email) VALUES ('John Doe', 'john@example.com')";
$affectedRows = $pdo->exec($sql);
echo "Nombre de lignes affectées : $affectedRows";
```

### 3. **Préparation et exécution de requêtes avec des paramètres**
Pour éviter les injections SQL, il est recommandé d'utiliser des requêtes préparées.

```php
$sql = "INSERT INTO utilisateurs (nom, email) VALUES (:nom, :email)";
$stmt = $pdo->prepare($sql);

$nom = 'Jane Doe';
$email = 'jane@example.com';

$stmt->bindParam(':nom', $nom);
$stmt->bindParam(':email', $email);

$stmt->execute();
```

### 4. **Récupération de résultats**
Pour récupérer des résultats d'une requête `SELECT`, on utilise `fetch()` ou `fetchAll()`.

```php
$sql = "SELECT * FROM utilisateurs";
$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Nom: " . $row['nom'] . " - Email: " . $row['email'] . "<br>";
}
```

### 5. **Récupération de tous les résultats en une seule fois**
Si vous voulez récupérer tous les résultats en une seule fois, utilisez `fetchAll()`.

```php
$sql = "SELECT * FROM utilisateurs";
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($results as $row) {
    echo "Nom: " . $row['nom'] . " - Email: " . $row['email'] . "<br>";
}
```

### 6. **Gestion des transactions**
PDO permet de gérer les transactions pour s'assurer que plusieurs opérations sont exécutées de manière atomique.

```php
try {
    $pdo->beginTransaction();

    $pdo->exec("UPDATE comptes SET solde = solde - 100 WHERE id = 1");
    $pdo->exec("UPDATE comptes SET solde = solde + 100 WHERE id = 2");

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Erreur : " . $e->getMessage();
}
```

### 7. **Gestion des erreurs**
PDO peut être configuré pour lancer des exceptions en cas d'erreur.

```php
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

### 8. **Récupération du dernier ID inséré**
Pour récupérer l'ID de la dernière ligne insérée, utilisez `lastInsertId()`.

```php
$sql = "INSERT INTO utilisateurs (nom, email) VALUES ('John Doe', 'john@example.com')";
$pdo->exec($sql);
$lastInsertId = $pdo->lastInsertId();
echo "Dernier ID inséré : $lastInsertId";
```

### 9. **Fermeture de la connexion**
Bien que PHP ferme automatiquement la connexion à la fin du script, vous pouvez le faire manuellement.

```php
$pdo = null;
```

### 10. **Utilisation de `fetchObject()`**
Pour récupérer les résultats sous forme d'objets.

```php
$sql = "SELECT * FROM utilisateurs WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => 1]);
$user = $stmt->fetchObject();
echo "Nom: " . $user->nom;
```

Ces méthodes sont essentielles pour interagir avec une base de données en utilisant PDO en PHP 8. Elles permettent de gérer les données de manière sécurisée et efficace.



### **Qu'est-ce que l'injection SQL ?**

L'injection SQL est une vulnérabilité de sécurité qui permet à un attaquant d'interférer avec les requêtes SQL qu'une application envoie à sa base de données. Cela se produit lorsque l'application inclut des entrées utilisateur non validées ou non sécurisées directement dans une requête SQL. Un attaquant peut alors injecter du code SQL malveillant pour manipuler la requête, accéder à des données sensibles, modifier ou supprimer des données, voire prendre le contrôle du système.

---

### **Exemple d'injection SQL**

Supposons que vous avez un formulaire de connexion en PHP qui vérifie les identifiants de l'utilisateur en exécutant une requête SQL :

```php
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM utilisateurs WHERE username = '$username' AND password = '$password'";
$result = $pdo->query($sql);

if ($result->rowCount() > 0) {
    echo "Connexion réussie !";
} else {
    echo "Identifiants incorrects.";
}
```

#### **Attaque par injection SQL**
Un attaquant peut saisir dans le champ `username` la valeur suivante :
```
' OR '1'='1
```
Et dans le champ `password` :
```
' OR '1'='1
```

La requête SQL devient alors :
```sql
SELECT * FROM utilisateurs WHERE username = '' OR '1'='1' AND password = '' OR '1'='1';
```

Cette requête retourne toujours vrai (`'1'='1'` est toujours vrai), ce qui permet à l'attaquant de se connecter sans connaître les identifiants valides.

---

### **Comment se protéger contre l'injection SQL ?**

La meilleure façon de se protéger contre l'injection SQL est d'utiliser des **requêtes préparées** avec des **paramètres liés**. Cela sépare les données de la requête SQL, empêchant ainsi l'exécution de code SQL malveillant.

---

### **Solution : Utiliser PDO avec des requêtes préparées**

Voici comment vous pouvez réécrire le code précédent de manière sécurisée :

```php
$username = $_POST['username'];
$password = $_POST['password'];

// Requête préparée avec des paramètres liés
$sql = "SELECT * FROM utilisateurs WHERE username = :username AND password = :password";
$stmt = $pdo->prepare($sql);

// Liaison des paramètres
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);

// Exécution de la requête
$stmt->execute();

if ($stmt->rowCount() > 0) {
    echo "Connexion réussie !";
} else {
    echo "Identifiants incorrects.";
}
```

#### **Pourquoi cela fonctionne-t-il ?**
- Les entrées utilisateur (`$_POST['username']` et `$_POST['password']`) ne sont jamais directement intégrées dans la requête SQL.
- PDO utilise des paramètres liés, ce qui signifie que les données sont traitées comme des valeurs et non comme du code SQL exécutable.

---

### **Autres bonnes pratiques pour éviter l'injection SQL**

1. **Valider et filtrer les entrées utilisateur** :
   - Utilisez des fonctions comme `filter_input()` ou des expressions régulières pour valider les entrées.
   - Par exemple, vérifiez que l'email est bien au bon format avant de l'utiliser dans une requête.

2. **Utiliser des requêtes préparées pour toutes les interactions avec la base de données** :
   - Que ce soit pour `SELECT`, `INSERT`, `UPDATE` ou `DELETE`, utilisez toujours des requêtes préparées.

3. **Éviter les requêtes dynamiques** :
   - Ne construisez jamais des requêtes SQL en concaténant des chaînes de caractères avec des entrées utilisateur.

4. **Limiter les privilèges de l'utilisateur de la base de données** :
   - Utilisez un utilisateur de base de données avec des privilèges limités (par exemple, uniquement `SELECT` sur certaines tables).

5. **Utiliser des ORM (Object-Relational Mapping)** :
   - Les ORM comme Doctrine ou Eloquent génèrent automatiquement des requêtes sécurisées et réduisent le risque d'injection SQL.

---

### **Exemple complet avec INSERT**

Supposons que vous avez un formulaire pour ajouter un nouvel utilisateur :

```php
$nom = $_POST['nom'];
$email = $_POST['email'];

// Requête préparée
$sql = "INSERT INTO utilisateurs (nom, email) VALUES (:nom, :email)";
$stmt = $pdo->prepare($sql);

// Liaison des paramètres
$stmt->bindParam(':nom', $nom);
$stmt->bindParam(':email', $email);

// Exécution
if ($stmt->execute()) {
    echo "Utilisateur ajouté avec succès !";
} else {
    echo "Erreur lors de l'ajout de l'utilisateur.";
}
```

---

### **Résumé**

- **L'injection SQL** est une vulnérabilité critique qui permet à un attaquant d'exécuter du code SQL malveillant.
- Pour s'en protéger, **utilisez toujours des requêtes préparées avec des paramètres liés**.
- Validez et filtrez les entrées utilisateur, et limitez les privilèges de l'utilisateur de la base de données.

En suivant ces bonnes pratiques, vous pouvez sécuriser vos applications PHP contre les injections SQL.






//CREATION UN CRUD EN PHP (

    Créer un CRUD (Create, Read, Update, Delete) en utilisant HTML, Bootstrap 5 et PHP 8 est un excellent projet pour pratiquer vos compétences en développement web. Voici un guide étape par étape pour réaliser ce projet :

---

### **Étape 1 : Préparation de l'environnement**
1. **Installer un serveur local** : Utilisez XAMPP, WAMP, ou MAMP pour exécuter PHP et MySQL.
2. **Créer une base de données** : Ouvrez phpMyAdmin et créez une base de données nommée `crud_db`.
3. **Créer une table** : Dans la base de données, créez une table `users` avec les champs suivants :
   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       phone VARCHAR(15) NOT NULL
   );
   ```

---

### **Étape 2 : Structure du projet**
Organisez votre projet comme suit :
```
crud_project/
│
├── index.php          // Affiche la liste des utilisateurs
├── create.php         // Formulaire pour ajouter un utilisateur
├── edit.php           // Formulaire pour modifier un utilisateur
├── delete.php         // Script pour supprimer un utilisateur
├── database.php       // Connexion à la base de données
└── assets/
    ├── css/           // Fichiers CSS (Bootstrap)
    └── js/            // Fichiers JS (Bootstrap)
```

---

### **Étape 3 : Connexion à la base de données**
Créez un fichier `database.php` pour gérer la connexion à la base de données :
```php
<?php
$host = 'localhost';
$dbname = 'crud_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
```

---

### **Étape 4 : Afficher les utilisateurs (Read)**
Créez un fichier `index.php` pour afficher la liste des utilisateurs :
```php
<?php
include 'database.php';
$sql = "SELECT * FROM users";
$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD en PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Liste des Utilisateurs</h1>
        <a href="create.php" class="btn btn-primary mb-3">Ajouter un utilisateur</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['name'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td><?= $user['phone'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning">Modifier</a>
                        <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
```

---

### **Étape 5 : Ajouter un utilisateur (Create)**
Créez un fichier `create.php` pour le formulaire d'ajout :
```php
<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users (name, email, phone) VALUES (:name, :email, :phone)";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone]);

    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Ajouter un utilisateur</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>
</body>
</html>
```

---

### **Étape 6 : Modifier un utilisateur (Update)**
Créez un fichier `edit.php` pour le formulaire de modification :
```php
<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id, 'name' => $name, 'email' => $email, 'phone' => $phone]);

    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Modifier un utilisateur</h1>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= $user['name'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $user['email'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?= $user['phone'] ?>" required>
            </div>
            <button type="submit" class="btn btn-warning">Modifier</button>
        </form>
    </div>
</body>
</html>
```

---

### **Étape 7 : Supprimer un utilisateur (Delete)**
Créez un fichier `delete.php` pour la suppression :
```php
<?php
include 'database.php';

$id = $_GET['id'];
$sql = "DELETE FROM users WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);

header('Location: index.php');
exit();
?>
```

---

### **Étape 8 : Tester le projet**
1. Lancez votre serveur local (XAMPP, WAMP, etc.).
2. Accédez à votre projet via `http://localhost/crud_project/index.php`.
3. Testez les fonctionnalités CRUD : ajouter, modifier, supprimer et afficher des utilisateurs.

---

Ce projet vous permettra de maîtriser les bases de PHP, MySQL, et Bootstrap tout en créant une application web fonctionnelle. Bonne chance ! 🚀

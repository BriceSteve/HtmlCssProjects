# Guide complet pour utiliser Thunder Client dans VS Code

## 📦 **Installation**

1. Ouvrez VS Code
2. Allez dans **Extensions** (Ctrl+Shift+X)
3. Cherchez "Thunder Client"
4. Installez l'extension

## 🚀 **Interface de base**

- **Icône** : Éclair dans la barre latérale
- **Onglets** : Collections, Environnements, History

---

## 🔧 **Créer votre première requête**

### 1. **Nouvelle requête**
```http
Click sur "New Request"
Méthode : GET
URL : https://jsonplaceholder.typicode.com/users
```

### 2. **En-têtes courants**
```json
{
  "Content-Type": "application/json",
  "Authorization": "Bearer votre-token"
}
```

### 3. **Exemple POST avec body**
```json
{
  "method": "POST",
  "url": "https://api.example.com/users",
  "headers": {
    "Content-Type": "application/json"
  },
  "body": {
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

---

## 📁 **Gestion des collections**

### Créer une collection
1. Click "Collections" → "New Collection"
2. Nommez-la (ex: "API Project")
3. Glissez-déposez les requêtes dans la collection

### Exemple d'organisation
```
📁 API Users
├── 👤 GET All Users
├── 👤 GET User by ID
├── ➕ CREATE User
└── ✏️ UPDATE User
```

---

## 🌍 **Variables d'environnement**

### 1. **Créer un environnement**
```json
{
  "baseUrl": "https://api.monsite.com",
  "token": "abc123",
  "version": "v1"
}
```

### 2. **Utiliser dans les requêtes**
```http
GET {{baseUrl}}/{{version}}/users
Authorization: Bearer {{token}}
```

---

## 🧪 **Tests automatisés**

### Tests basiques dans l'onglet "Tests"
```javascript
// Vérifier le statut HTTP
tests["Status is 200"] = response.status === 200;

// Vérifier le content-type
tests["Content-Type is JSON"] = response.headers['content-type'].includes('application/json');

// Vérifier le body
tests["Response has data"] = response.body.hasOwnProperty('data');

// Vérifier un champ spécifique
const jsonData = response.json();
tests["User has email"] = jsonData.email !== undefined;
```

### Tests avancés
```javascript
// Vérifier le temps de réponse
tests["Response time acceptable"] = response.time < 1000;

// Vérifier la structure JSON
tests["Valid JSON structure"] = () => {
  const schema = {
    type: "object",
    properties: {
      id: { type: "number" },
      name: { type: "string" }
    },
    required: ["id", "name"]
  };
  return tv4.validate(response.json(), schema);
};
```

---

## 🔄 **Workflow typique**

### 1. **Configuration initiale**
```bash
# 1. Créer une collection
# 2. Configurer l'environnement
# 3. Définir les variables globales
```

### 2. **Requête avec paramètres**
```
GET https://api.example.com/users
Params:
  - page: 1
  - limit: 10
Headers:
  - Authorization: Bearer {{token}}
```

### 3. **Requête avec body JSON**
```json
{
  "method": "POST",
  "url": "{{baseUrl}}/users",
  "body": {
    "name": "Jane Doe",
    "role": "admin",
    "active": true
  }
}
```

---

## 💡 **Astuces pratiques**

### 1. **Variables dynamiques**
```javascript
// Dans les tests, créer des variables
tests["Set user ID"] = () => {
  const jsonData = response.json();
  pm.environment.set("userId", jsonData.id);
  return true;
};
```

### 2. **Chaines de requêtes**
```
GET User → Récupère l'ID → UPDATE User (utilise l'ID)
```

### 3. **Import/Export**
- **Export** : Collections et environnements
- **Import** : Fichiers JSON ou collections Postman

---

## 🐛 **Dépannage courant**

### Problèmes fréquents :
- **SSL errors** : Vérifiez l'URL (http vs https)
- **CORS** : Testez avec des APIs publiques d'abord
- **Variables** : Vérifiez l'environnement actif

### Debug des tests :
```javascript
// Afficher des infos dans la console
console.log("Response time:", response.time);
console.log("Headers:", response.headers);
```

---

## 📚 **Exemple complet**

### Collection "API JSONPlaceholder"
```http
### GET All Posts
GET https://jsonplaceholder.typicode.com/posts

### GET Single Post
GET https://jsonplaceholder.typicode.com/posts/1

### CREATE Post
POST https://jsonplaceholder.typicode.com/posts
Content-Type: application/json

{
  "title": "Mon article",
  "body": "Contenu de l'article",
  "userId": 1
}

### Tests pour CREATE
tests["Status 201"] = response.status === 201;
tests["Has ID"] = response.json().hasOwnProperty('id');
```

Thunder Client est parfait pour tester rapidement vos APIs sans quitter VS Code ! 🚀
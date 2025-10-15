# Cours : Appels API avec Fetch et Authentification

## 📚 Table des matières
1. [Les bases de Fetch](#1-les-bases-de-fetch)
2. [Authentification Basic](#2-authentification-basic)
3. [Authentification Bearer Token](#3-authentification-bearer-token)
4. [Envoi de données](#4-envoi-de-données)
5. [Gestion des erreurs](#5-gestion-des-erreurs)
6. [Exemples complets](#6-exemples-complets)

---

## 1. Les bases de Fetch

### Syntaxe de base
```javascript
fetch(url, options)
  .then(response => response.json())
  .then(data => console.log(data))
  .catch(error => console.error('Erreur:', error));
```

### Structure des options
```javascript
const options = {
  method: 'GET', // ou POST, PUT, DELETE, etc.
  headers: {
    'Content-Type': 'application/json',
    // Headers d'authentification ici
  },
  body: JSON.stringify(data) // Pour POST/PUT
};
```

---

## 2. Authentification Basic

### Méthode 1 : Encodage manuel
```javascript
const username = 'admin';
const password = 'password';

// Encoder en base64
const credentials = btoa(`${username}:${password}`);

fetch('https://api.example.com/data', {
  method: 'GET',
  headers: {
    'Authorization': `Basic ${credentials}`,
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => console.log(data));
```

### Méthode 2 : Avec gestion d'erreur
```javascript
async function fetchWithBasicAuth(url, username, password) {
  try {
    const credentials = btoa(`${username}:${password}`);
    
    const response = await fetch(url, {
      method: 'GET',
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/json'
      }
    });

    if (!response.ok) {
      throw new Error(`Erreur ${response.status}: ${response.statusText}`);
    }

    return await response.json();
  } catch (error) {
    console.error('Erreur fetch:', error);
    throw error;
  }
}

// Utilisation
fetchWithBasicAuth('https://api.example.com/data', 'admin', 'password')
  .then(data => console.log(data))
  .catch(error => console.error(error));
```

---

## 3. Authentification Bearer Token

### Récupération du token
```javascript
// Fonction de login pour obtenir un token
async function login(username, password) {
  try {
    const response = await fetch('https://api.example.com/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        username: username,
        password: password
      })
    });

    if (!response.ok) {
      throw new Error('Échec de la connexion');
    }

    const data = await response.json();
    return data.token; // Le token JWT ou similaire
  } catch (error) {
    console.error('Erreur login:', error);
    throw error;
  }
}
```

### Utilisation du token
```javascript
// Stocker le token (dans le localStorage ou state React)
let authToken = null;

// Fonction pour faire des appels authentifiés
async function fetchWithToken(url, options = {}) {
  if (!authToken) {
    throw new Error('Token non disponible');
  }

  const defaultOptions = {
    headers: {
      'Authorization': `Bearer ${authToken}`,
      'Content-Type': 'application/json'
    }
  };

  const mergedOptions = {
    ...defaultOptions,
    ...options,
    headers: {
      ...defaultOptions.headers,
      ...options.headers
    }
  };

  const response = await fetch(url, mergedOptions);
  
  if (response.status === 401) {
    // Token expiré, déconnecter l'utilisateur
    authToken = null;
    throw new Error('Session expirée');
  }

  if (!response.ok) {
    throw new Error(`Erreur ${response.status}`);
  }

  return response.json();
}

// Exemple d'utilisation
async function getProtectedData() {
  try {
    const data = await fetchWithToken('https://api.example.com/protected');
    console.log(data);
  } catch (error) {
    console.error('Erreur:', error);
  }
}
```

---

## 4. Envoi de données

### POST avec authentification
```javascript
async function createUser(userData, username, password) {
  try {
    const credentials = btoa(`${username}:${password}`);
    
    const response = await fetch('https://api.example.com/users', {
      method: 'POST',
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(userData)
    });

    if (!response.ok) {
      throw new Error(`Erreur création: ${response.status}`);
    }

    return await response.json();
  } catch (error) {
    console.error('Erreur:', error);
    throw error;
  }
}

// Utilisation
const newUser = {
  name: 'John Doe',
  email: 'john@example.com',
  age: 30
};

createUser(newUser, 'admin', 'password')
  .then(user => console.log('Utilisateur créé:', user))
  .catch(error => console.error('Erreur:', error));
```

### PUT/Mise à jour
```javascript
async function updateUser(userId, userData, token) {
  const response = await fetch(`https://api.example.com/users/${userId}`, {
    method: 'PUT',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(userData)
  });

  if (!response.ok) {
    throw new Error(`Erreur mise à jour: ${response.status}`);
  }

  return await response.json();
}
```

---

## 5. Gestion des erreurs

### Fonction complète avec gestion d'erreurs
```javascript
class ApiService {
  constructor(baseURL) {
    this.baseURL = baseURL;
    this.token = localStorage.getItem('authToken');
  }

  setToken(token) {
    this.token = token;
    localStorage.setItem('authToken', token);
  }

  async request(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    
    const defaultOptions = {
      headers: {
        'Content-Type': 'application/json',
      }
    };

    // Ajouter l'authentification si disponible
    if (this.token) {
      defaultOptions.headers['Authorization'] = `Bearer ${this.token}`;
    }

    const mergedOptions = {
      ...defaultOptions,
      ...options,
      headers: {
        ...defaultOptions.headers,
        ...options.headers
      }
    };

    try {
      const response = await fetch(url, mergedOptions);
      
      // Gestion des erreurs HTTP
      if (response.status === 401) {
        this.token = null;
        localStorage.removeItem('authToken');
        throw new Error('Non authentifié');
      }

      if (response.status === 403) {
        throw new Error('Accès refusé');
      }

      if (response.status === 404) {
        throw new Error('Ressource non trouvée');
      }

      if (!response.ok) {
        throw new Error(`Erreur HTTP: ${response.status}`);
      }

      // Pour les réponses sans contenu (204 No Content)
      if (response.status === 204) {
        return null;
      }

      return await response.json();

    } catch (error) {
      console.error('Erreur API:', error);
      throw error;
    }
  }

  // Méthodes pratiques
  get(endpoint) {
    return this.request(endpoint);
  }

  post(endpoint, data) {
    return this.request(endpoint, {
      method: 'POST',
      body: JSON.stringify(data)
    });
  }

  put(endpoint, data) {
    return this.request(endpoint, {
      method: 'PUT',
      body: JSON.stringify(data)
    });
  }

  delete(endpoint) {
    return this.request(endpoint, {
      method: 'DELETE'
    });
  }
}
```

---

## 6. Exemples complets

### Exemple 1 : Application React complète
```jsx
import { useState, useEffect } from 'react';

function App() {
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  // Configuration
  const API_URL = 'http://localhost:8080/api';
  const USERNAME = 'admin';
  const PASSWORD = 'password';

  // Fonction générique pour les appels API
  const apiCall = async (endpoint, method = 'GET', body = null) => {
    const credentials = btoa(`${USERNAME}:${PASSWORD}`);
    
    const options = {
      method,
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/json',
      },
    };

    if (body) {
      options.body = JSON.stringify(body);
    }

    try {
      const response = await fetch(`${API_URL}${endpoint}`, options);
      
      if (!response.ok) {
        throw new Error(`Erreur ${response.status}: ${response.statusText}`);
      }

      return await response.json();
    } catch (err) {
      console.error('Erreur API:', err);
      throw err;
    }
  };

  // Charger les données
  const loadData = async () => {
    setLoading(true);
    setError(null);
    
    try {
      const products = await apiCall('/products');
      setData(products);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  // Ajouter un produit
  const addProduct = async (product) => {
    try {
      const newProduct = await apiCall('/products', 'POST', product);
      setData(prev => [...prev, newProduct]);
      return newProduct;
    } catch (err) {
      setError(err.message);
      throw err;
    }
  };

  useEffect(() => {
    loadData();
  }, []);

  if (loading) return <div>Chargement...</div>;
  if (error) return <div>Erreur: {error}</div>;

  return (
    <div>
      <h1>Produits</h1>
      <button onClick={loadData}>Rafraîchir</button>
      
      <ul>
        {data.map(item => (
          <li key={item.id}>{item.name}</li>
        ))}
      </ul>
    </div>
  );
}

export default App;
```

### Exemple 2 : Hook React personnalisé
```jsx
// hooks/useApi.js
import { useState, useCallback } from 'react';

export function useApi(baseURL, auth) {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const request = useCallback(async (endpoint, options = {}) => {
    setLoading(true);
    setError(null);

    const credentials = btoa(`${auth.username}:${auth.password}`);
    
    const defaultOptions = {
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/json',
      },
    };

    try {
      const response = await fetch(`${baseURL}${endpoint}`, {
        ...defaultOptions,
        ...options,
        headers: {
          ...defaultOptions.headers,
          ...options.headers,
        },
      });

      if (!response.ok) {
        throw new Error(`Erreur ${response.status}`);
      }

      const data = await response.json();
      return data;
    } catch (err) {
      setError(err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  }, [baseURL, auth.username, auth.password]);

  return { request, loading, error };
}

// Utilisation dans un composant
function ProductList() {
  const api = useApi('http://localhost:8080/api', {
    username: 'admin',
    password: 'password'
  });

  const [products, setProducts] = useState([]);

  const loadProducts = useCallback(async () => {
    try {
      const data = await api.request('/products');
      setProducts(data);
    } catch (err) {
      console.error('Erreur:', err);
    }
  }, [api]);

  useEffect(() => {
    loadProducts();
  }, [loadProducts]);

  return (
    <div>
      {api.loading && <div>Chargement...</div>}
      {api.error && <div>Erreur: {api.error}</div>}
      <ul>
        {products.map(product => (
          <li key={product.id}>{product.name}</li>
        ))}
      </ul>
    </div>
  );
}
```

## 🎯 Bonnes pratiques

1. **Ne jamais stocker les credentials en dur en production**
2. **Utiliser les variables d'environnement**
3. **Toujours gérer les erreurs**
4. **Nettoyer les requêtes annulées**
5. **Utiliser des intercepteurs pour rafraîchir les tokens**

Ce cours couvre les bases essentielles pour réaliser des appels API sécurisés avec Fetch ! 🚀
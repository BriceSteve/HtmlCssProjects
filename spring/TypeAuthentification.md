# Cours Complet : Types d'Authentification avec Fetch

## 📚 Table des matières
1. [Introduction](#1-introduction)
2. [Authentification Basic](#2-authentification-basic)
3. [Authentification Bearer Token](#3-authentification-bearer-token)
4. [Authentification API Key](#4-authentification-api-key)
5. [Authentification OAuth 2.0](#5-authentification-oauth-20)
6. [Authentification JWT](#6-authentification-jwt)
7. [Authentification Cookie/Session](#7-authentification-cookiesession)
8. [Authentification Digest](#8-authentification-digest)
9. [Comparaison et bonnes pratiques](#9-comparaison-et-bonnes-pratiques)

---

## 1. Introduction

### Les en-têtes d'authentification HTTP
```javascript
// Structure générale
headers: {
  'Authorization': 'Type Credentials',
  'Content-Type': 'application/json'
}
```

### Classe générique pour l'authentification
```javascript
class AuthFetcher {
  constructor(baseURL) {
    this.baseURL = baseURL;
  }

  async request(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    
    try {
      const response = await fetch(url, options);
      
      if (response.status === 401) {
        throw new Error('Authentification requise');
      }
      
      if (response.status === 403) {
        throw new Error('Accès refusé');
      }
      
      if (!response.ok) {
        throw new Error(`HTTP Error: ${response.status}`);
      }
      
      return await response.json();
    } catch (error) {
      console.error('Request failed:', error);
      throw error;
    }
  }
}
```

---

## 2. Authentification Basic

### 📝 **Définition**
- Encodage Base64 de `username:password`
- Simple mais peu sécurisé
- À utiliser uniquement avec HTTPS

### 🛠️ **Implémentation**

```javascript
class BasicAuthFetcher extends AuthFetcher {
  constructor(baseURL, username, password) {
    super(baseURL);
    this.credentials = btoa(`${username}:${password}`);
  }

  async get(endpoint) {
    return this.request(endpoint, {
      method: 'GET',
      headers: {
        'Authorization': `Basic ${this.credentials}`,
        'Content-Type': 'application/json'
      }
    });
  }

  async post(endpoint, data) {
    return this.request(endpoint, {
      method: 'POST',
      headers: {
        'Authorization': `Basic ${this.credentials}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
  }
}
```

### 💡 **Utilisation**

```javascript
// Initialisation
const api = new BasicAuthFetcher(
  'https://api.example.com',
  'admin',
  'password'
);

// Utilisation
async function example() {
  try {
    // GET authentifié
    const users = await api.get('/users');
    console.log(users);

    // POST authentifié
    const newUser = await api.post('/users', {
      name: 'John Doe',
      email: 'john@example.com'
    });
    console.log(newUser);
  } catch (error) {
    console.error('Error:', error);
  }
}

// Alternative directe avec Fetch
async function basicAuthDirect() {
  const username = 'admin';
  const password = 'password';
  const credentials = btoa(`${username}:${password}`);

  const response = await fetch('https://api.example.com/data', {
    method: 'GET',
    headers: {
      'Authorization': `Basic ${credentials}`,
      'Content-Type': 'application/json'
    }
  });

  return response.json();
}
```

### ⚠️ **Sécurité**
```javascript
// NE JAMAIS FAIRE ça en production
const credentials = btoa('admin:password123'); // ❌

// À la place, utiliser des variables d'environnement
const credentials = btoa(`${process.env.API_USER}:${process.env.API_PASS}`); // ✅
```

---

## 3. Authentification Bearer Token

### 📝 **Définition**
- Token unique généré par le serveur
- Inclus dans l'en-tête Authorization
- Plus sécurisé que Basic Auth

### 🛠️ **Implémentation**

```javascript
class BearerAuthFetcher extends AuthFetcher {
  constructor(baseURL) {
    super(baseURL);
    this.token = localStorage.getItem('authToken');
  }

  setToken(token) {
    this.token = token;
    localStorage.setItem('authToken', token);
  }

  removeToken() {
    this.token = null;
    localStorage.removeItem('authToken');
  }

  getHeaders() {
    const headers = {
      'Content-Type': 'application/json'
    };

    if (this.token) {
      headers['Authorization'] = `Bearer ${this.token}`;
    }

    return headers;
  }

  async get(endpoint) {
    return this.request(endpoint, {
      method: 'GET',
      headers: this.getHeaders()
    });
  }

  async post(endpoint, data) {
    return this.request(endpoint, {
      method: 'POST',
      headers: this.getHeaders(),
      body: JSON.stringify(data)
    });
  }

  // Gestion du refresh token
  async refreshToken() {
    try {
      const refreshToken = localStorage.getItem('refreshToken');
      const response = await fetch(`${this.baseURL}/auth/refresh`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${refreshToken}`
        }
      });

      if (response.ok) {
        const { accessToken } = await response.json();
        this.setToken(accessToken);
        return true;
      }
    } catch (error) {
      this.removeToken();
      throw new Error('Session expirée');
    }
    return false;
  }
}
```

### 💡 **Utilisation**

```javascript
// Exemple complet avec gestion de token
async function bearerAuthExample() {
  const api = new BearerAuthFetcher('https://api.example.com');

  // Étape 1: Login pour obtenir le token
  async function login(username, password) {
    const response = await fetch('https://api.example.com/auth/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ username, password })
    });

    if (response.ok) {
      const { accessToken, refreshToken } = await response.json();
      api.setToken(accessToken);
      localStorage.setItem('refreshToken', refreshToken);
      return true;
    }
    return false;
  }

  // Étape 2: Utiliser le token pour les appels API
  async function getProtectedData() {
    try {
      const data = await api.get('/protected-data');
      console.log(data);
    } catch (error) {
      if (error.message.includes('401')) {
        // Tentative de refresh du token
        const refreshed = await api.refreshToken();
        if (refreshed) {
          // Retry la requête
          return getProtectedData();
        }
      }
      throw error;
    }
  }

  // Logout
  function logout() {
    api.removeToken();
    localStorage.removeItem('refreshToken');
  }
}
```

### 🔄 **Avec intercepteur pour rafraîchissement automatique**

```javascript
class BearerAuthWithAutoRefresh extends BearerAuthFetcher {
  constructor(baseURL) {
    super(baseURL);
    this.isRefreshing = false;
    this.failedRequests = [];
  }

  async request(endpoint, options = {}) {
    try {
      return await super.request(endpoint, options);
    } catch (error) {
      if (error.message.includes('401') && !this.isRefreshing) {
        return this.handleAuthError(endpoint, options);
      }
      throw error;
    }
  }

  async handleAuthError(endpoint, options) {
    this.isRefreshing = true;

    try {
      await this.refreshToken();
      this.isRefreshing = false;
      
      // Retry la requête originale
      return this.request(endpoint, options);
    } catch (refreshError) {
      this.isRefreshing = false;
      this.removeToken();
      throw refreshError;
    }
  }
}
```

---

## 4. Authentification API Key

### 📝 **Définition**
- Clé unique fournie par l'API
- Peut être envoyée dans l'en-tête, les paramètres ou le body

### 🛠️ **Implémentation**

```javascript
class ApiKeyFetcher extends AuthFetcher {
  constructor(baseURL, apiKey) {
    super(baseURL);
    this.apiKey = apiKey;
  }

  // Méthode 1: Dans l'en-tête (recommandée)
  getHeadersWithKey() {
    return {
      'Content-Type': 'application/json',
      'X-API-Key': this.apiKey,
      // Ou alternativement:
      // 'Authorization': `ApiKey ${this.apiKey}`
    };
  }

  // Méthode 2: Dans les paramètres URL
  addKeyToURL(url) {
    const separator = url.includes('?') ? '&' : '?';
    return `${url}${separator}api_key=${this.apiKey}`;
  }

  async get(endpoint, useURLParams = false) {
    const url = useURLParams ? this.addKeyToURL(endpoint) : endpoint;
    
    const options = {
      method: 'GET',
      headers: useURLParams ? 
        { 'Content-Type': 'application/json' } : 
        this.getHeadersWithKey()
    };

    return this.request(url, options);
  }

  async post(endpoint, data) {
    return this.request(endpoint, {
      method: 'POST',
      headers: this.getHeadersWithKey(),
      body: JSON.stringify(data)
    });
  }
}
```

### 💡 **Utilisation**

```javascript
// Exemples d'utilisation API Key
async function apiKeyExamples() {
  const apiKey = 'your-api-key-12345';
  const fetcher = new ApiKeyFetcher('https://api.example.com', apiKey);

  // Méthode 1: En-tête (sécurisée)
  const data1 = await fetcher.get('/data');
  
  // Méthode 2: Paramètres URL (moins sécurisée)
  const data2 = await fetcher.get('/data', true);

  // POST avec API Key
  const result = await fetcher.post('/data', { name: 'test' });
}

// Exemple avec différents formats d'API Key
const apiKeyConfigs = {
  // Format standard
  standard: {
    header: 'X-API-Key',
    value: 'your-key'
  },
  // Format AWS
  aws: {
    header: 'X-Amz-Security-Token',
    value: 'aws-token'
  },
  // Format personnalisé
  custom: {
    header: 'Authorization',
    value: 'CustomKey your-key'
  }
};

function createApiKeyFetcher(baseURL, config) {
  return {
    async get(endpoint) {
      const response = await fetch(`${baseURL}${endpoint}`, {
        headers: {
          [config.header]: config.value,
          'Content-Type': 'application/json'
        }
      });
      return response.json();
    }
  };
}
```

---

## 5. Authentification OAuth 2.0

### 📝 **Définition**
- Protocole d'autorisation standard
- Flux: Authorization Code, Implicit, Client Credentials, etc.

### 🛠️ **Implémentation**

```javascript
class OAuth2Fetcher extends AuthFetcher {
  constructor(baseURL, clientId, clientSecret) {
    super(baseURL);
    this.clientId = clientId;
    this.clientSecret = clientSecret;
    this.accessToken = localStorage.getItem('oauth_token');
    this.refreshToken = localStorage.getItem('oauth_refresh_token');
  }

  // Flux Client Credentials (server to server)
  async getClientCredentialsToken() {
    const credentials = btoa(`${this.clientId}:${this.clientSecret}`);
    
    const response = await fetch(`${this.baseURL}/oauth/token`, {
      method: 'POST',
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: 'grant_type=client_credentials'
    });

    const tokenData = await response.json();
    this.setTokens(tokenData);
    return tokenData;
  }

  // Flux Authorization Code (frontend)
  async getAuthorizationCodeToken(code, redirectUri) {
    const response = await fetch(`${this.baseURL}/oauth/token`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({
        grant_type: 'authorization_code',
        code: code,
        redirect_uri: redirectUri,
        client_id: this.clientId,
        client_secret: this.clientSecret
      })
    });

    const tokenData = await response.json();
    this.setTokens(tokenData);
    return tokenData;
  }

  setTokens(tokenData) {
    this.accessToken = tokenData.access_token;
    this.refreshToken = tokenData.refresh_token;
    this.tokenExpiry = Date.now() + (tokenData.expires_in * 1000);

    localStorage.setItem('oauth_token', this.accessToken);
    localStorage.setItem('oauth_refresh_token', this.refreshToken);
  }

  isTokenExpired() {
    return Date.now() >= this.tokenExpiry;
  }

  async refreshAccessToken() {
    const response = await fetch(`${this.baseURL}/oauth/token`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({
        grant_type: 'refresh_token',
        refresh_token: this.refreshToken,
        client_id: this.clientId,
        client_secret: this.clientSecret
      })
    });

    const tokenData = await response.json();
    this.setTokens(tokenData);
    return tokenData;
  }

  async requestWithOAuth(endpoint, options = {}) {
    // Vérifier et rafraîchir le token si nécessaire
    if (this.isTokenExpired()) {
      await this.refreshAccessToken();
    }

    const oauthOptions = {
      ...options,
      headers: {
        'Authorization': `Bearer ${this.accessToken}`,
        'Content-Type': 'application/json',
        ...options.headers
      }
    };

    return this.request(endpoint, oauthOptions);
  }

  async get(endpoint) {
    return this.requestWithOAuth(endpoint, { method: 'GET' });
  }

  async post(endpoint, data) {
    return this.requestWithOAuth(endpoint, {
      method: 'POST',
      body: JSON.stringify(data)
    });
  }
}
```

### 💡 **Utilisation complète OAuth 2.0**

```javascript
// Exemple d'intégration OAuth 2.0 complète
class OAuth2Manager {
  constructor(config) {
    this.config = config;
    this.token = null;
  }

  // Étape 1: Redirection vers le serveur d'autorisation
  redirectToAuthServer() {
    const authParams = new URLSearchParams({
      response_type: 'code',
      client_id: this.config.clientId,
      redirect_uri: this.config.redirectUri,
      scope: this.config.scope,
      state: this.generateState()
    });

    window.location.href = `${this.config.authEndpoint}?${authParams}`;
  }

  // Étape 2: Échanger le code contre un token
  async handleCallback(code) {
    const oauthFetcher = new OAuth2Fetcher(
      this.config.apiBaseURL,
      this.config.clientId,
      this.config.clientSecret
    );

    await oauthFetcher.getAuthorizationCodeToken(code, this.config.redirectUri);
    return oauthFetcher;
  }

  generateState() {
    return Math.random().toString(36).substring(2, 15);
  }
}

// Configuration OAuth
const oauthConfig = {
  clientId: 'your-client-id',
  clientSecret: 'your-client-secret',
  redirectUri: 'http://localhost:3000/callback',
  authEndpoint: 'https://auth.example.com/oauth/authorize',
  apiBaseURL: 'https://api.example.com',
  scope: 'read write'
};

// Utilisation
const oauthManager = new OAuth2Manager(oauthConfig);

// Démarrer le flux OAuth
function startOAuthFlow() {
  oauthManager.redirectToAuthServer();
}

// Gérer le retour (sur la page de callback)
async function handleOAuthReturn() {
  const urlParams = new URLSearchParams(window.location.search);
  const code = urlParams.get('code');
  
  if (code) {
    const api = await oauthManager.handleCallback(code);
    
    // Maintenant vous pouvez utiliser l'API authentifiée
    const userData = await api.get('/user');
    console.log(userData);
  }
}
```

---

## 6. Authentification JWT (JSON Web Token)

### 📝 **Définition**
- Token auto-contenu avec signature
- Peut contenir des claims (données utilisateur)
- Vérification côté client possible

### 🛠️ **Implémentation**

```javascript
class JWTAuthFetcher extends BearerAuthFetcher {
  constructor(baseURL) {
    super(baseURL);
    this.decodeToken();
  }

  decodeToken() {
    if (this.token) {
      try {
        const payload = JSON.parse(atob(this.token.split('.')[1]));
        this.tokenData = payload;
        this.tokenExpiry = payload.exp * 1000;
      } catch (error) {
        console.error('Token decoding failed:', error);
        this.removeToken();
      }
    }
  }

  setToken(token) {
    super.setToken(token);
    this.decodeToken();
  }

  getTokenClaims() {
    return this.tokenData;
  }

  isTokenExpired() {
    return Date.now() >= this.tokenExpiry;
  }

  hasRole(role) {
    return this.tokenData?.roles?.includes(role);
  }

  hasPermission(permission) {
    return this.tokenData?.permissions?.includes(permission);
  }

  async login(username, password) {
    const response = await fetch(`${this.baseURL}/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ username, password })
    });

    if (response.ok) {
      const { token } = await response.json();
      this.setToken(token);
      return true;
    }
    return false;
  }
}
```

### 💡 **Utilisation JWT avancée**

```javascript
// Hook React pour JWT
function useJWTAuth(apiBaseURL) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  const jwtFetcher = useRef(new JWTAuthFetcher(apiBaseURL));

  useEffect(() => {
    checkAuth();
  }, []);

  const checkAuth = async () => {
    const token = localStorage.getItem('authToken');
    if (token) {
      jwtFetcher.current.setToken(token);
      const claims = jwtFetcher.current.getTokenClaims();
      setUser(claims);
    }
    setLoading(false);
  };

  const login = async (username, password) => {
    setLoading(true);
    try {
      const success = await jwtFetcher.current.login(username, password);
      if (success) {
        const claims = jwtFetcher.current.getTokenClaims();
        setUser(claims);
      }
      return success;
    } catch (error) {
      console.error('Login failed:', error);
      return false;
    } finally {
      setLoading(false);
    }
  };

  const logout = () => {
    jwtFetcher.current.removeToken();
    setUser(null);
  };

  return {
    user,
    loading,
    login,
    logout,
    hasRole: (role) => jwtFetcher.current.hasRole(role),
    hasPermission: (permission) => jwtFetcher.current.hasPermission(permission),
    api: jwtFetcher.current
  };
}

// Composant React utilisant JWT
function ProtectedComponent() {
  const { user, loading, api, hasRole } = useJWTAuth('https://api.example.com');

  if (loading) return <div>Loading...</div>;
  if (!user) return <div>Please login</div>;

  return (
    <div>
      <h1>Welcome, {user.username}</h1>
      {hasRole('admin') && <AdminPanel api={api} />}
      <UserData api={api} />
    </div>
  );
}
```

---

## 7. Authentification Cookie/Session

### 📝 **Définition**
- Session maintenue côté serveur
- Cookie envoyé automatiquement par le navigateur
- Nécessite `credentials: 'include'`

### 🛠️ **Implémentation**

```javascript
class SessionAuthFetcher extends AuthFetcher {
  constructor(baseURL) {
    super(baseURL);
  }

  async request(endpoint, options = {}) {
    const sessionOptions = {
      credentials: 'include', // 🔑 Important pour les cookies
      ...options,
      headers: {
        'Content-Type': 'application/json',
        ...options.headers
      }
    };

    return super.request(endpoint, sessionOptions);
  }

  async login(username, password) {
    const response = await fetch(`${this.baseURL}/auth/login`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ username, password })
    });

    return response.ok;
  }

  async logout() {
    await fetch(`${this.baseURL}/auth/logout`, {
      method: 'POST',
      credentials: 'include'
    });
  }

  async get(endpoint) {
    return this.request(endpoint, { method: 'GET' });
  }

  async post(endpoint, data) {
    return this.request(endpoint, {
      method: 'POST',
      body: JSON.stringify(data)
    });
  }
}
```

### 💡 **Utilisation Session/Cookie**

```javascript
// Exemple avec gestion de session
async function sessionAuthExample() {
  const api = new SessionAuthFetcher('https://api.example.com');

  // Login (établit la session)
  const loggedIn = await api.login('username', 'password');
  
  if (loggedIn) {
    // Les appels suivants envoient automatiquement le cookie de session
    const userProfile = await api.get('/profile');
    const updates = await api.post('/settings', { theme: 'dark' });
    
    // Logout (détruit la session)
    await api.logout();
  }
}

// Hook React pour l'authentification par session
function useSessionAuth(apiBaseURL) {
  const [authenticated, setAuthenticated] = useState(false);
  const [loading, setLoading] = useState(true);

  const sessionApi = useRef(new SessionAuthFetcher(apiBaseURL));

  useEffect(() => {
    checkAuthentication();
  }, []);

  const checkAuthentication = async () => {
    try {
      // Endpoint qui vérifie si l'utilisateur est authentifié
      await sessionApi.current.get('/auth/check');
      setAuthenticated(true);
    } catch (error) {
      setAuthenticated(false);
    } finally {
      setLoading(false);
    }
  };

  const login = async (username, password) => {
    setLoading(true);
    try {
      const success = await sessionApi.current.login(username, password);
      setAuthenticated(success);
      return success;
    } catch (error) {
      setAuthenticated(false);
      return false;
    } finally {
      setLoading(false);
    }
  };

  const logout = async () => {
    await sessionApi.current.logout();
    setAuthenticated(false);
  };

  return {
    authenticated,
    loading,
    login,
    logout,
    api: sessionApi.current
  };
}
```

---

## 8. Authentification Digest

### 📝 **Définition**
- Challenge-response authentication
- Plus sécurisé que Basic Auth
- Nécessite plusieurs allers-retours

### 🛠️ **Implémentation**

```javascript
class DigestAuthFetcher extends AuthFetcher {
  constructor(baseURL, username, password) {
    super(baseURL);
    this.username = username;
    this.password = password;
    this.nonce = null;
    this.realm = null;
  }

  async parseDigestChallenge(response) {
    const authHeader = response.headers.get('WWW-Authenticate');
    const params = {};
    
    authHeader.replace(/Digest\s+/, '').split(/,\s*/).forEach(pair => {
      const [key, value] = pair.split('=');
      params[key] = value.replace(/"/g, '');
    });

    this.nonce = params.nonce;
    this.realm = params.realm;
    this.algorithm = params.algorithm || 'MD5';
  }

  generateDigestResponse(method, uri) {
    const ha1 = CryptoJS.MD5(`${this.username}:${this.realm}:${this.password}`).toString();
    const ha2 = CryptoJS.MD5(`${method}:${uri}`).toString();
    const response = CryptoJS.MD5(`${ha1}:${this.nonce}:${ha2}`).toString();

    return `Digest username="${this.username}", realm="${this.realm}", nonce="${this.nonce}", uri="${uri}", response="${response}"`;
  }

  async requestWithDigest(endpoint, options = {}) {
    // Premier essai sans authentification
    let response = await fetch(`${this.baseURL}${endpoint}`, options);

    if (response.status === 401) {
      // Parser le challenge
      await this.parseDigestChallenge(response);

      // Relancer la requête avec authentification Digest
      const digestHeader = this.generateDigestResponse(
        options.method || 'GET', 
        endpoint
      );

      response = await fetch(`${this.baseURL}${endpoint}`, {
        ...options,
        headers: {
          ...options.headers,
          'Authorization': digestHeader
        }
      });
    }

    return response;
  }

  async get(endpoint) {
    const response = await this.requestWithDigest(endpoint, {
      method: 'GET'
    });
    
    if (!response.ok) {
      throw new Error(`HTTP Error: ${response.status}`);
    }
    
    return response.json();
  }
}
```

---

## 9. Comparaison et bonnes pratiques

### 📊 **Tableau comparatif**

| Type | Sécurité | Facilité | Use Case |
|------|----------|----------|----------|
| **Basic** | Faible | Très facile | Prototypes, APIs internes |
| **Bearer** | Élevée | Facile | APIs modernes, SPA |
| **API Key** | Moyenne | Facile | APIs publiques, microservices |
| **OAuth 2.0** | Très élevée | Complexe | Applications tierces |
| **JWT** | Élevée | Facile | Applications stateless |
| **Session** | Élevée | Facile | Applications traditionnelles |
| **Digest** | Moyenne | Complexe | Legacy systems |

### 🛡️ **Bonnes pratiques de sécurité**

```javascript
// Classe sécurisée avec toutes les best practices
class SecureFetcher {
  constructor(baseURL, authConfig) {
    this.baseURL = baseURL;
    this.authConfig = authConfig;
    this.requestTimeout = 10000;
  }

  async secureRequest(endpoint, options = {}) {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), this.requestTimeout);

    try {
      const response = await fetch(`${this.baseURL}${endpoint}`, {
        ...options,
        signal: controller.signal,
        headers: {
          ...this.getAuthHeaders(),
          'Content-Type': 'application/json',
          ...options.headers
        }
      });

      clearTimeout(timeoutId);

      // Vérifier les en-têtes de sécurité
      this.checkSecurityHeaders(response);

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }

      return await response.json();

    } catch (error) {
      clearTimeout(timeoutId);
      
      if (error.name === 'AbortError') {
        throw new Error('Request timeout');
      }
      
      this.logError(error);
      throw error;
    }
  }

  getAuthHeaders() {
    const headers = {};
    
    switch (this.authConfig.type) {
      case 'basic':
        const credentials = btoa(`${this.authConfig.username}:${this.authConfig.password}`);
        headers['Authorization'] = `Basic ${credentials}`;
        break;
      
      case 'bearer':
        headers['Authorization'] = `Bearer ${this.authConfig.token}`;
        break;
      
      case 'apikey':
        headers['X-API-Key'] = this.authConfig.apiKey;
        break;
      
      case 'session':
        // Le navigateur gère automatiquement les cookies
        break;
    }

    return headers;
  }

  checkSecurityHeaders(response) {
    const csp = response.headers.get('Content-Security-Policy');
    const hsts = response.headers.get('Strict-Transport-Security');
    
    if (!hsts && this.baseURL.startsWith('https')) {
      console.warn('HSTS header missing');
    }
  }

  logError(error) {
    // Ne pas logger les informations sensibles
    console.error('API Error:', {
      message: error.message,
      timestamp: new Date().toISOString(),
      // Ne pas logger les tokens ou credentials
    });
  }
}
```

### 🚀 **Factory pour tous les types d'authentification**

```javascript
class AuthFetcherFactory {
  static create(config) {
    const { type, baseURL, ...authParams } = config;

    switch (type) {
      case 'basic':
        return new BasicAuthFetcher(baseURL, authParams.username, authParams.password);
      
      case 'bearer':
        const bearerFetcher = new BearerAuthFetcher(baseURL);
        if (authParams.token) {
          bearerFetcher.setToken(authParams.token);
        }
        return bearerFetcher;
      
      case 'apikey':
        return new ApiKeyFetcher(baseURL, authParams.apiKey);
      
      case 'oauth2':
        return new OAuth2Fetcher(baseURL, authParams.clientId, authParams.clientSecret);
      
      case 'jwt':
        const jwtFetcher = new JWTAuthFetcher(baseURL);
        if (authParams.token) {
          jwtFetcher.setToken(authParams.token);
        }
        return jwtFetcher;
      
      case 'session':
        return new SessionAuthFetcher(baseURL);
      
      default:
        throw new Error(`Unsupported auth type: ${type}`);
    }
  }
}

// Utilisation de la factory
const configs = {
  development: {
    type: 'basic',
    baseURL: 'http://localhost:8080/api',
    username: 'admin',
    password: 'password'
  },
  production: {
    type: 'bearer',
    baseURL: 'https://api.example.com',
    token: 'production-token'
  }
};

const api = AuthFetcherFactory.create(configs.development);
```

Ce cours complet couvre tous les types d'authentification que vous pouvez utiliser avec Fetch, avec des exemples pratiques et des bonnes pratiques de sécurité ! 🚀
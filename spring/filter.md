Ce code Java implémente un **filtre de validation de requêtes** dans une application Spring Boot. Voici ce qu'il fait en détail :

## Fonctionnalités principales :

1. **Interception des requêtes HTTP** : Le filtre s'exécute pour chaque requête entrante avant qu'elle n'atteigne le contrôleur.

2. **Validation d'un header obligatoire** : Il vérifie la présence du header `Request-Id` dans la requête.

3. **Rejet des requêtes non conformes** : Si le header `Request-Id` est manquant ou vide, le filtre :
   - Retourne un statut HTTP **400 Bad Request**
   - Interrompt le traitement de la requête (ne passe pas au filtre suivant)

4. **Continuité du traitement** : Si le header est présent et valide, la requête continue dans la chaîne de filtres.

## Points à améliorer :

```java
// Au lieu de System.out.println(), utiliser un logger
private static final Logger logger = LoggerFactory.getLogger(RequestValidationFilter.class);

// Validation plus robuste
if (requestId == null || requestId.trim().isEmpty()) {
    httpResponse.setStatus(HttpServletResponse.SC_BAD_REQUEST);
    httpResponse.getWriter().write("Request-Id header is required");
    return;
}
```

## Configuration nécessaire :

Pour que ce filtre soit actif, vous devez le configurer dans Spring Boot, par exemple avec `@Component` ou via une classe de configuration.

Ce filtre est typiquement utilisé pour :
- Assurer la traçabilité des requêtes
- Valider les métadonnées obligatoires
- Rejeter précocement les requêtes mal formées



# Cours sur les Filtres dans Spring Boot

## 1. Introduction aux Filtres

### Qu'est-ce qu'un filtre ?
Un filtre en Spring Boot intercepte les requêtes HTTP avant qu'elles n'atteignent les contrôleurs et les réponses avant qu'elles ne soient envoyées au client.

```java
public interface Filter {
    void doFilter(ServletRequest request, ServletResponse response, 
                 FilterChain chain) throws IOException, ServletException;
}
```

## 2. Types de Filtres

### 2.1 Filtres Servlet Standards
Implémentent l'interface `javax.servlet.Filter`

### 2.2 Filtres Spring
Utilisent le mécanisme de Spring (annotations, configuration)

## 3. Implémentation d'un Filtre

### Méthode de base
```java
@Component
public class MonFiltre implements Filter {
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response, 
                        FilterChain chain) throws IOException, ServletException {
        
        // Pré-traitement (avant le contrôleur)
        System.out.println("Avant le contrôleur");
        
        // Passe au filtre suivant ou au contrôleur
        chain.doFilter(request, response);
        
        // Post-traitement (après le contrôleur)
        System.out.println("Après le contrôleur");
    }
}
```

## 4. Exemples Concrets

### 4.1 Filtre de Logging
```java
@Component
public class LoggingFilter implements Filter {
    
    private static final Logger logger = LoggerFactory.getLogger(LoggingFilter.class);
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response, 
                        FilterChain chain) throws IOException, ServletException {
        
        HttpServletRequest httpRequest = (HttpServletRequest) request;
        
        long startTime = System.currentTimeMillis();
        
        // Log avant traitement
        logger.info("Requête reçue: {} {}", 
                   httpRequest.getMethod(), 
                   httpRequest.getRequestURI());
        
        chain.doFilter(request, response);
        
        // Log après traitement
        long duration = System.currentTimeMillis() - startTime;
        logger.info("Requête traitée en {} ms", duration);
    }
}
```

### 4.2 Filtre d'Authentification
```java
@Component
public class AuthFilter implements Filter {
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response,
                        FilterChain chain) throws IOException, ServletException {
        
        HttpServletRequest httpRequest = (HttpServletRequest) request;
        HttpServletResponse httpResponse = (HttpServletResponse) response;
        
        String authHeader = httpRequest.getHeader("Authorization");
        
        if (!isValidToken(authHeader)) {
            httpResponse.setStatus(HttpServletResponse.SC_UNAUTHORIZED);
            httpResponse.getWriter().write("Token invalide");
            return;
        }
        
        chain.doFilter(request, response);
    }
    
    private boolean isValidToken(String token) {
        // Logique de validation du token
        return token != null && token.startsWith("Bearer ");
    }
}
```

### 4.3 Filtre de Validation (comme dans votre exemple)
```java
@Component
public class RequestValidationFilter implements Filter {
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response,
                        FilterChain chain) throws IOException, ServletException {
        
        HttpServletRequest httpRequest = (HttpServletRequest) request;
        HttpServletResponse httpResponse = (HttpServletResponse) response;
        
        // Validation du header Request-Id
        String requestId = httpRequest.getHeader("Request-Id");
        
        if (requestId == null || requestId.trim().isEmpty()) {
            httpResponse.setStatus(HttpServletResponse.SC_BAD_REQUEST);
            httpResponse.getWriter().write("Request-Id header est obligatoire");
            return;
        }
        
        // Ajout dans la requête pour usage ultérieur
        request.setAttribute("requestId", requestId);
        
        chain.doFilter(request, response);
    }
}
```

## 5. Configuration Avancée des Filtres

### 5.1 Ordonnancement des Filtres
```java
@Configuration
public class FilterConfig {
    
    @Bean
    public FilterRegistrationBean<LoggingFilter> loggingFilter() {
        FilterRegistrationBean<LoggingFilter> registrationBean = 
            new FilterRegistrationBean<>();
        
        registrationBean.setFilter(new LoggingFilter());
        registrationBean.addUrlPatterns("/api/*");
        registrationBean.setOrder(1); // Premier filtre exécuté
        
        return registrationBean;
    }
    
    @Bean
    public FilterRegistrationBean<AuthFilter> authFilter() {
        FilterRegistrationBean<AuthFilter> registrationBean = 
            new FilterRegistrationBean<>();
        
        registrationBean.setFilter(new AuthFilter());
        registrationBean.addUrlPatterns("/api/*");
        registrationBean.setOrder(2); // Deuxième filtre exécuté
        
        return registrationBean;
    }
}
```

### 5.2 Filtre avec Exclusion d'URLs
```java
@Component
public class CustomFilter implements Filter {
    
    private final List<String> excludedUrls = Arrays.asList("/public", "/login");
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response,
                        FilterChain chain) throws IOException, ServletException {
        
        HttpServletRequest httpRequest = (HttpServletRequest) request;
        String path = httpRequest.getRequestURI();
        
        // Vérifier si l'URL est exclue
        if (isExcluded(path)) {
            chain.doFilter(request, response);
            return;
        }
        
        // Logique du filtre pour les URLs non exclues
        System.out.println("Filtre appliqué pour: " + path);
        chain.doFilter(request, response);
    }
    
    private boolean isExcluded(String path) {
        return excludedUrls.stream().anyMatch(path::startsWith);
    }
}
```

## 6. Filtres Spring Spécialisés

### 6.1 OncePerRequestFilter
Garantit une seule exécution par requête
```java
@Component
public class MyOncePerRequestFilter extends OncePerRequestFilter {
    
    @Override
    protected void doFilterInternal(HttpServletRequest request,
                                  HttpServletResponse response,
                                  FilterChain filterChain) throws ServletException, IOException {
        
        // Logique du filtre
        System.out.println("Exécuté une fois par requête");
        
        filterChain.doFilter(request, response);
    }
}
```

### 6.2 Filtre avec Spring Security
```java
@Component
public class JwtFilter extends OncePerRequestFilter {
    
    @Autowired
    private JwtUtil jwtUtil;
    
    @Override
    protected void doFilterInternal(HttpServletRequest request,
                                  HttpServletResponse response,
                                  FilterChain chain) throws ServletException, IOException {
        
        String token = extractToken(request);
        
        if (token != null && jwtUtil.validateToken(token)) {
            String username = jwtUtil.getUsernameFromToken(token);
            // Configurer l'authentication Spring Security
        }
        
        chain.doFilter(request, response);
    }
    
    private String extractToken(HttpServletRequest request) {
        String bearerToken = request.getHeader("Authorization");
        if (bearerToken != null && bearerToken.startsWith("Bearer ")) {
            return bearerToken.substring(7);
        }
        return null;
    }
}
```

## 7. Bonnes Pratiques

### 7.1 Gestion des Exceptions
```java
@Component
public class ExceptionHandlingFilter implements Filter {
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response,
                        FilterChain chain) throws IOException, ServletException {
        
        try {
            chain.doFilter(request, response);
        } catch (Exception e) {
            // Gestion centralisée des exceptions
            handleException((HttpServletResponse) response, e);
        }
    }
    
    private void handleException(HttpServletResponse response, Exception e) 
        throws IOException {
        
        response.setStatus(HttpServletResponse.SC_INTERNAL_SERVER_ERROR);
        response.getWriter().write("Erreur interne du serveur");
        // Logger l'exception
    }
}
```

### 7.2 Performance et Monitoring
```java
@Component
public class MetricsFilter implements Filter {
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response,
                        FilterChain chain) throws IOException, ServletException {
        
        long startTime = System.currentTimeMillis();
        
        try {
            chain.doFilter(request, response);
        } finally {
            long duration = System.currentTimeMillis() - startTime;
            // Envoyer les métriques à un système de monitoring
            recordMetrics((HttpServletRequest) request, duration);
        }
    }
    
    private void recordMetrics(HttpServletRequest request, long duration) {
        // Logique d'enregistrement des métriques
    }
}
```

## 8. Tests des Filtres

### Test avec MockMvc
```java
@SpringBootTest
@AutoConfigureMockMvc
class RequestValidationFilterTest {
    
    @Autowired
    private MockMvc mockMvc;
    
    @Test
    void whenNoRequestIdHeader_thenBadRequest() throws Exception {
        mockMvc.perform(get("/api/test"))
               .andExpect(status().isBadRequest());
    }
    
    @Test
    void whenValidRequestIdHeader_thenOk() throws Exception {
        mockMvc.perform(get("/api/test")
               .header("Request-Id", "12345"))
               .andExpect(status().isOk());
    }
}
```

## 9. Cas d'Usage Courants

- **Logging** : Traçage des requêtes
- **Authentification** : Validation des tokens
- **Autorisation** : Vérification des permissions
- **Validation** : Vérification des headers/paramètres
- **Compression** : Compression des réponses
- **Caching** : Mise en cache des réponses
- **Rate Limiting** : Limitation du taux de requêtes
- **Correlation ID** : Gestion des IDs de corrélation

Ce cours couvre l'essentiel des filtres dans Spring Boot. Les filtres sont puissants pour implémenter des préoccupations transversales (cross-cutting concerns) dans vos applications web.
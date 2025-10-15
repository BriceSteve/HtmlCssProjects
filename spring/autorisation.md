# Cours sur l'Autorisation avec Spring Boot

## Table des Matières
1. [Introduction à l'Autorisation](#introduction)
2. [Concepts Fondamentaux](#concepts)
3. [Configuration de Spring Security](#configuration)
4. [Méthodes d'Autorisation](#methodes)
5. [Implémentation Pratique](#implementation)
6. [Bonnes Pratiques](#bonnes-pratiques)

## 1. Introduction à l'Autorisation <a name="introduction"></a>

### Définition
L'**autorisation** détermine ce qu'un utilisateur authentifié a le droit de faire dans l'application.

### Différence Authentification vs Autorisation
- **Authentification**: "Qui êtes-vous?" → Vérification de l'identité
- **Autorisation**: "Que pouvez-vous faire?" → Vérification des permissions

## 2. Concepts Fondamentaux <a name="concepts"></a>

### Rôles (Roles)
Groupes logiques de permissions
```java
public static final String ADMIN = "ADMIN";
public static final String USER = "USER";
public static final String MODERATOR = "MODERATOR";
```

### Autorités (Authorities)
Permissions spécifiques
```java
public static final String READ = "READ";
public static final String WRITE = "WRITE";
public static final String DELETE = "DELETE";
```

### Hiérarchie des Rôles
```
ADMIN > MODERATOR > USER
```

## 3. Configuration de Spring Security <a name="configuration"></a>

### Configuration de Base
```java
@Configuration
@EnableWebSecurity
@EnableGlobalMethodSecurity(prePostEnabled = true)
public class SecurityConfig {

    @Bean
    public SecurityFilterChain filterChain(HttpSecurity http) throws Exception {
        http
            .csrf().disable()
            .authorizeHttpRequests(authz -> authz
                .requestMatchers("/api/public/**").permitAll()
                .requestMatchers("/api/admin/**").hasRole("ADMIN")
                .requestMatchers("/api/user/**").hasAnyRole("USER", "ADMIN")
                .anyRequest().authenticated()
            )
            .formLogin().disable()
            .httpBasic();
        
        return http.build();
    }
}
```

### Configuration avec JWT
```java
@Configuration
@EnableWebSecurity
public class JwtSecurityConfig {

    @Bean
    public SecurityFilterChain filterChain(HttpSecurity http, JwtAuthenticationFilter jwtFilter) throws Exception {
        http
            .csrf().disable()
            .sessionManagement().sessionCreationPolicy(SessionCreationPolicy.STATELESS)
            .and()
            .authorizeHttpRequests(authz -> authz
                .requestMatchers("/api/auth/**").permitAll()
                .requestMatchers("/api/admin/**").hasAuthority("ROLE_ADMIN")
                .anyRequest().authenticated()
            )
            .addFilterBefore(jwtFilter, UsernamePasswordAuthenticationFilter.class);
        
        return http.build();
    }
}
```

## 4. Méthodes d'Autorisation <a name="methodes"></a>

### 1. Autorisation Déclarative avec Annotations

#### @PreAuthorize et @PostAuthorize
```java
@RestController
@RequestMapping("/api/products")
public class ProductController {

    // Vérification avant l'exécution
    @PreAuthorize("hasRole('ADMIN') or hasRole('MODERATOR')")
    @PostMapping
    public Product createProduct(@RequestBody Product product) {
        return productService.save(product);
    }

    // Vérification après l'exécution (accès au résultat)
    @PostAuthorize("returnObject.owner == authentication.name or hasRole('ADMIN')")
    @GetMapping("/{id}")
    public Product getProduct(@PathVariable Long id) {
        return productService.findById(id);
    }

    // Autorisation basée sur les permissions
    @PreAuthorize("hasAuthority('PRODUCT_READ') or hasAuthority('PRODUCT_WRITE')")
    @GetMapping
    public List<Product> getAllProducts() {
        return productService.findAll();
    }
}
```

#### @Secured
```java
@RestController
public class UserController {
    
    @Secured({"ROLE_ADMIN"})
    @DeleteMapping("/users/{id}")
    public void deleteUser(@PathVariable Long id) {
        userService.delete(id);
    }
}
```

### 2. Autorisation Programmative
```java
@Service
public class ProductService {
    
    @Autowired
    private AuthenticationFacade authenticationFacade;
    
    public Product updateProduct(Long id, Product product) {
        Product existingProduct = findById(id);
        
        // Vérification manuelle
        Authentication authentication = SecurityContextHolder.getContext().getAuthentication();
        if (!existingProduct.getOwner().equals(authentication.getName()) && 
            !authentication.getAuthorities().contains(new SimpleGrantedAuthority("ROLE_ADMIN"))) {
            throw new AccessDeniedException("Accès refusé");
        }
        
        return productRepository.save(product);
    }
}

@Component
public class AuthenticationFacade {
    public Authentication getAuthentication() {
        return SecurityContextHolder.getContext().getAuthentication();
    }
}
```

### 3. Autorisation avec SpEL (Spring Expression Language)
```java
@RestController
public class OrderController {
    
    @PreAuthorize("#userId == authentication.principal.id or hasRole('ADMIN')")
    @GetMapping("/users/{userId}/orders")
    public List<Order> getUserOrders(@PathVariable Long userId) {
        return orderService.findByUserId(userId);
    }
    
    @PreAuthorize("@securityService.canAccessOrder(#orderId, authentication)")
    @GetMapping("/orders/{orderId}")
    public Order getOrder(@PathVariable Long orderId) {
        return orderService.findById(orderId);
    }
}

@Service
public class SecurityService {
    public boolean canAccessOrder(Long orderId, Authentication authentication) {
        Order order = orderService.findById(orderId);
        User user = (User) authentication.getPrincipal();
        return order.getUser().getId().equals(user.getId()) || 
               authentication.getAuthorities().contains(new SimpleGrantedAuthority("ROLE_ADMIN"));
    }
}
```

## 5. Implémentation Pratique <a name="implementation"></a>

### Entité Utilisateur Personnalisée
```java
@Entity
@Table(name = "users")
public class User implements UserDetails {
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    private String username;
    private String password;
    private String email;
    
    @ElementCollection(fetch = FetchType.EAGER)
    @Enumerated(EnumType.STRING)
    private Set<Role> roles;
    
    // Implémentation UserDetails
    @Override
    public Collection<? extends GrantedAuthority> getAuthorities() {
        return roles.stream()
                .map(role -> new SimpleGrantedAuthority("ROLE_" + role.name()))
                .collect(Collectors.toList());
    }
    
    @Override
    public boolean isAccountNonExpired() { return true; }
    
    @Override
    public boolean isAccountNonLocked() { return true; }
    
    @Override
    public boolean isCredentialsNonExpired() { return true; }
    
    @Override
    public boolean isEnabled() { return true; }
}

public enum Role {
    USER, ADMIN, MODERATOR
}
```

### Service de Détails Utilisateur
```java
@Service
public class CustomUserDetailsService implements UserDetailsService {
    
    @Autowired
    private UserRepository userRepository;
    
    @Override
    public UserDetails loadUserByUsername(String username) throws UsernameNotFoundException {
        User user = userRepository.findByUsername(username)
                .orElseThrow(() -> new UsernameNotFoundException("Utilisateur non trouvé: " + username));
        
        return org.springframework.security.core.userdetails.User.builder()
                .username(user.getUsername())
                .password(user.getPassword())
                .authorities(user.getAuthorities())
                .build();
    }
}
```

### Configuration des Permissions Métier
```java
@Component
public class PermissionConfig {
    
    public static final String PRODUCT_READ = "PRODUCT_READ";
    public static final String PRODUCT_WRITE = "PRODUCT_WRITE";
    public static final String PRODUCT_DELETE = "PRODUCT_DELETE";
    public static final String USER_READ = "USER_READ";
    public static final String USER_WRITE = "USER_WRITE";
}

@Service
public class PermissionService {
    
    public boolean hasPermission(Authentication authentication, String permission) {
        return authentication.getAuthorities().stream()
                .anyMatch(auth -> auth.getAuthority().equals(permission));
    }
}
```

### Contrôleur avec Autorisations Complexes
```java
@RestController
@RequestMapping("/api/admin")
public class AdminController {
    
    @PreAuthorize("hasRole('ADMIN') and @permissionService.hasPermission(authentication, T(com.example.config.PermissionConfig).USER_WRITE)")
    @PostMapping("/users/{userId}/roles")
    public User addRoleToUser(@PathVariable Long userId, @RequestBody String role) {
        return userService.addRole(userId, role);
    }
    
    @PreAuthorize("hasPermission(#productId, 'PRODUCT', 'DELETE')")
    @DeleteMapping("/products/{productId}")
    public void deleteProduct(@PathVariable Long productId) {
        productService.delete(productId);
    }
}
```

### Gestion des Erreurs d'Autorisation
```java
@ControllerAdvice
public class SecurityExceptionHandler {
    
    @ExceptionHandler(AccessDeniedException.class)
    public ResponseEntity<ErrorResponse> handleAccessDenied(AccessDeniedException ex) {
        ErrorResponse error = new ErrorResponse(
            "ACCES_REFUSE",
            "Vous n'avez pas les permissions nécessaires pour cette action",
            HttpStatus.FORBIDDEN.value()
        );
        return new ResponseEntity<>(error, HttpStatus.FORBIDDEN);
    }
    
    @ExceptionHandler(AuthenticationException.class)
    public ResponseEntity<ErrorResponse> handleAuthentication(AuthenticationException ex) {
        ErrorResponse error = new ErrorResponse(
            "NON_AUTHENTIFIE",
            "Authentification requise",
            HttpStatus.UNAUTHORIZED.value()
        );
        return new ResponseEntity<>(error, HttpStatus.UNAUTHORIZED);
    }
}

public class ErrorResponse {
    private String code;
    private String message;
    private int status;
    private LocalDateTime timestamp;
    
    // Constructeurs, getters, setters
}
```

## 6. Bonnes Pratiques <a name="bonnes-pratiques"></a>

### 1. Principe du Moindre Privilège
```java
// ❌ À éviter
@PreAuthorize("hasRole('ADMIN')")
public void updateUserProfile(User user) {
    // Logique métier
}

// ✅ Recommandé
@PreAuthorize("hasRole('USER') and #userId == authentication.principal.id")
public void updateUserProfile(Long userId, User user) {
    // Logique métier
}
```

### 2. Sécurisation des Méthodes de Service
```java
@Service
public class ProductService {
    
    @PreAuthorize("hasPermission(#product, 'WRITE')")
    public Product updateProduct(Product product) {
        // Logique métier
    }
    
    @PostAuthorize("returnObject.owner == authentication.name or hasRole('ADMIN')")
    public Product findById(Long id) {
        return productRepository.findById(id).orElseThrow();
    }
}
```

### 3. Validation des Données d'Entrée
```java
@RestController
public class ProductController {
    
    @PreAuthorize("hasRole('USER')")
    @PostMapping("/products")
    public Product createProduct(@Valid @RequestBody ProductCreateRequest request) {
        // Vérification supplémentaire
        if (!productService.canUserCreateProduct(authentication, request)) {
            throw new AccessDeniedException("Limite de création atteinte");
        }
        return productService.create(request);
    }
}
```

### 4. Journalisation des Accès
```java
@Aspect
@Component
public class SecurityLoggingAspect {
    
    private static final Logger logger = LoggerFactory.getLogger(SecurityLoggingAspect.class);
    
    @AfterReturning(pointcut = "@annotation(securedMethod)", returning = "result")
    public void logAccess(JoinPoint joinPoint, Object result) {
        Authentication auth = SecurityContextHolder.getContext().getAuthentication();
        logger.info("User {} accessed {} with roles {}", 
            auth.getName(), 
            joinPoint.getSignature().getName(),
            auth.getAuthorities());
    }
    
    @AfterThrowing(pointcut = "@annotation(securedMethod)", throwing = "ex")
    public void logAccessDenied(JoinPoint joinPoint, AccessDeniedException ex) {
        Authentication auth = SecurityContextHolder.getContext().getAuthentication();
        logger.warn("Access denied for user {} to {} with roles {}", 
            auth.getName(), 
            joinPoint.getSignature().getName(),
            auth.getAuthorities());
    }
}
```

### 5. Tests d'Autorisation
```java
@SpringBootTest
@AutoConfigureTestDatabase
class ProductControllerSecurityTest {
    
    @Autowired
    private TestRestTemplate restTemplate;
    
    @Test
    @WithMockUser(roles = "USER")
    void whenUserAccessAdminEndpoint_thenForbidden() {
        ResponseEntity<String> response = restTemplate.getForEntity("/api/admin/users", String.class);
        assertThat(response.getStatusCode()).isEqualTo(HttpStatus.FORBIDDEN);
    }
    
    @Test
    @WithMockUser(roles = "ADMIN")
    void whenAdminAccessAdminEndpoint_thenOk() {
        ResponseEntity<String> response = restTemplate.getForEntity("/api/admin/users", String.class);
        assertThat(response.getStatusCode()).isEqualTo(HttpStatus.OK);
    }
    
    @Test
    @WithUserDetails("testuser")
    void whenUserAccessOwnResource_thenOk() {
        ResponseEntity<String> response = restTemplate.getForEntity("/api/users/1/profile", String.class);
        assertThat(response.getStatusCode()).isEqualTo(HttpStatus.OK);
    }
}
```

## Conclusion

L'autorisation avec Spring Boot offre une flexibilité puissante pour sécuriser votre application. En combinant les différentes méthodes présentées, vous pouvez créer un système d'autorisation robuste et adapté à vos besoins métier.

### Points Clés à Retenir:
- Utilisez les annotations de sécurité pour une approche déclarative
- Implémentez une hiérarchie de rôles cohérente
- Validez toujours les permissions côté serveur
- Testez rigoureusement vos règles de sécurité
- Suivez le principe du moindre privilège

Cette approche vous permettra de construire des applications Spring Boot sécurisées et maintenables.
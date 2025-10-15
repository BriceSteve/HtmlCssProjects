# Cours sur la Gestion des Requêtes avec Spring Boot

## Table des Matières

1. [Introduction aux Requêtes HTTP](#introduction)
2. [Les Contrôleurs Spring MVC](#controleurs)
3. [Mapping des Requêtes](#mapping)
4. [Gestion des Paramètres](#parametres)
5. [Gestion du Corps des Requêtes](#corps)
6. [Gestion des En-têtes](#entetes)
7. [Validation des Données](#validation)
8. [Gestion des Réponses](#reponses)
9. [Gestion des Exceptions](#exceptions)
10. [Filtres et Intercepteurs](#filtres)
11. [Best Practices](#best-practices)

---

## 1. Introduction aux Requêtes HTTP <a name="introduction"></a>

Spring Boot utilise Spring MVC pour gérer les requêtes HTTP. Les principaux composants :

- **DispatcherServlet** : Point d'entrée de toutes les requêtes
- **Controllers** : Gèrent les requêtes spécifiques
- **Handlers** : Traitent les requêtes et retournent les réponses

Types de requêtes HTTP :
- **GET** : Récupération de données
- **POST** : Création de données
- **PUT** : Mise à jour complète
- **PATCH** : Mise à jour partielle
- **DELETE** : Suppression de données

## 2. Les Contrôleurs Spring MVC <a name="controleurs"></a>

### Annotation `@RestController`
```java
@RestController
@RequestMapping("/api/users")
public class UserController {
    
    @GetMapping
    public List<User> getAllUsers() {
        // Logique métier
    }
}
```

### Annotation `@Controller` (pour les vues)
```java
@Controller
@RequestMapping("/web/users")
public class UserWebController {
    
    @GetMapping
    public String showUsersPage(Model model) {
        model.addAttribute("users", userService.getAllUsers());
        return "users-page";
    }
}
```

## 3. Mapping des Requêtes <a name="mapping"></a>

### Mapping de base
```java
@RestController
@RequestMapping("/api/products")
public class ProductController {
    
    // GET /api/products
    @GetMapping
    public List<Product> getAllProducts() {
        return productService.findAll();
    }
    
    // GET /api/products/123
    @GetMapping("/{id}")
    public Product getProductById(@PathVariable Long id) {
        return productService.findById(id);
    }
    
    // POST /api/products
    @PostMapping
    public Product createProduct(@RequestBody Product product) {
        return productService.save(product);
    }
    
    // PUT /api/products/123
    @PutMapping("/{id}")
    public Product updateProduct(@PathVariable Long id, @RequestBody Product product) {
        return productService.update(id, product);
    }
    
    // DELETE /api/products/123
    @DeleteMapping("/{id}")
    public void deleteProduct(@PathVariable Long id) {
        productService.delete(id);
    }
}
```

### Mapping avec plusieurs URLs
```java
@RestController
@RequestMapping({"/api/books", "/api/livres"})
public class BookController {
    
    @GetMapping({"/list", "/liste"})
    public List<Book> getBooks() {
        return bookService.findAll();
    }
}
```

## 4. Gestion des Paramètres <a name="parametres"></a>

### Paramètres de chemin (`@PathVariable`)
```java
@GetMapping("/users/{userId}/orders/{orderId}")
public Order getOrder(
    @PathVariable Long userId,
    @PathVariable Long orderId) {
    return orderService.findOrder(userId, orderId);
}
```

### Paramètres de requête (`@RequestParam`)
```java
@GetMapping("/products")
public List<Product> searchProducts(
    @RequestParam String name,
    @RequestParam(required = false) String category,
    @RequestParam(defaultValue = "0") int page,
    @RequestParam(defaultValue = "10") int size) {
    
    return productService.search(name, category, page, size);
}
```

### Paramètres optionnels avec `Optional`
```java
@GetMapping("/search")
public List<Product> search(
    @RequestParam Optional<String> query,
    @RequestParam Optional<Double> minPrice) {
    
    return productService.search(
        query.orElse(""),
        minPrice.orElse(0.0)
    );
}
```

### Tous les paramètres de requête (`@RequestParam Map`)
```java
@GetMapping("/filter")
public List<Product> filterProducts(
    @RequestParam Map<String, String> allParams) {
    
    return productService.filter(allParams);
}
```

## 5. Gestion du Corps des Requêtes <a name="corps"></a>

### `@RequestBody` pour les données JSON
```java
@PostMapping("/users")
public User createUser(@RequestBody User user) {
    return userService.save(user);
}

@PutMapping("/users/{id}")
public User updateUser(@PathVariable Long id, @RequestBody User user) {
    return userService.update(id, user);
}
```

### DTO (Data Transfer Object)
```java
public class CreateUserRequest {
    @NotBlank
    private String username;
    
    @Email
    private String email;
    
    @Size(min = 6)
    private String password;
    
    // Getters et setters
}

@PostMapping("/users")
public User createUser(@RequestBody CreateUserRequest request) {
    User user = new User();
    user.setUsername(request.getUsername());
    user.setEmail(request.getEmail());
    user.setPassword(passwordEncoder.encode(request.getPassword()));
    
    return userService.save(user);
}
```

## 6. Gestion des En-têtes <a name="entetes"></a>

### Récupération des en-têtes
```java
@GetMapping("/info")
public ResponseEntity<String> getInfo(
    @RequestHeader("User-Agent") String userAgent,
    @RequestHeader(value = "Authorization", required = false) String auth) {
    
    String info = "User-Agent: " + userAgent;
    if (auth != null) {
        info += ", Authorization: " + auth;
    }
    
    return ResponseEntity.ok(info);
}
```

### Tous les en-têtes
```java
@GetMapping("/headers")
public Map<String, String> getAllHeaders(
    @RequestHeader Map<String, String> headers) {
    
    return headers;
}
```

### Définition des en-têtes de réponse
```java
@GetMapping("/custom")
public ResponseEntity<String> customResponse() {
    return ResponseEntity.ok()
        .header("Custom-Header", "value")
        .header("Another-Header", "another-value")
        .body("Response with custom headers");
}
```

## 7. Validation des Données <a name="validation"></a>

### Ajout de la dépendance
```xml
<dependency>
    <groupId>org.springframework.boot</groupId>
    <artifactId>spring-boot-starter-validation</artifactId>
</dependency>
```

### Validation dans le DTO
```java
public class CreateProductRequest {
    
    @NotBlank(message = "Le nom est obligatoire")
    @Size(min = 3, max = 100, message = "Le nom doit contenir entre 3 et 100 caractères")
    private String name;
    
    @NotNull(message = "Le prix est obligatoire")
    @DecimalMin(value = "0.0", inclusive = false, message = "Le prix doit être supérieur à 0")
    private BigDecimal price;
    
    @Min(value = 0, message = "Le stock ne peut pas être négatif")
    private Integer stock;
    
    // Getters et setters
}
```

### Validation dans le contrôleur
```java
@PostMapping("/products")
public ResponseEntity<Product> createProduct(
    @Valid @RequestBody CreateProductRequest request,
    BindingResult bindingResult) {
    
    if (bindingResult.hasErrors()) {
        // Gérer les erreurs de validation
        List<String> errors = bindingResult.getAllErrors()
            .stream()
            .map(DefaultMessageSourceResolvable::getDefaultMessage)
            .collect(Collectors.toList());
        
        return ResponseEntity.badRequest().body(null);
    }
    
    Product product = productService.createProduct(request);
    return ResponseEntity.status(HttpStatus.CREATED).body(product);
}
```

### Gestionnaire global de validation
```java
@ControllerAdvice
public class GlobalExceptionHandler {
    
    @ExceptionHandler(MethodArgumentNotValidException.class)
    public ResponseEntity<Map<String, String>> handleValidationExceptions(
        MethodArgumentNotValidException ex) {
        
        Map<String, String> errors = new HashMap<>();
        ex.getBindingResult().getAllErrors().forEach(error -> {
            String fieldName = ((FieldError) error).getField();
            String errorMessage = error.getDefaultMessage();
            errors.put(fieldName, errorMessage);
        });
        
        return ResponseEntity.badRequest().body(errors);
    }
}
```

## 8. Gestion des Réponses <a name="reponses"></a>

### `ResponseEntity` pour un contrôle complet
```java
@GetMapping("/users/{id}")
public ResponseEntity<User> getUser(@PathVariable Long id) {
    Optional<User> user = userService.findById(id);
    
    if (user.isPresent()) {
        return ResponseEntity.ok(user.get());
    } else {
        return ResponseEntity.notFound().build();
    }
}

@PostMapping("/users")
public ResponseEntity<User> createUser(@RequestBody User user) {
    try {
        User savedUser = userService.save(user);
        return ResponseEntity.status(HttpStatus.CREATED)
            .header("Location", "/api/users/" + savedUser.getId())
            .body(savedUser);
    } catch (Exception e) {
        return ResponseEntity.status(HttpStatus.INTERNAL_SERVER_ERROR).build();
    }
}
```

### Réponses asynchrones
```java
@GetMapping("/async/users")
public CompletableFuture<ResponseEntity<List<User>>> getUsersAsync() {
    return CompletableFuture.supplyAsync(() -> {
        try {
            Thread.sleep(1000); // Simulation traitement long
            return ResponseEntity.ok(userService.findAll());
        } catch (InterruptedException e) {
            return ResponseEntity.status(HttpStatus.INTERNAL_SERVER_ERROR).build();
        }
    });
}
```

## 9. Gestion des Exceptions <a name="exceptions"></a>

### Exceptions personnalisées
```java
public class ResourceNotFoundException extends RuntimeException {
    public ResourceNotFoundException(String message) {
        super(message);
    }
}

public class BusinessException extends RuntimeException {
    public BusinessException(String message) {
        super(message);
    }
}
```

### Gestionnaire global d'exceptions
```java
@ControllerAdvice
public class GlobalExceptionHandler {
    
    @ExceptionHandler(ResourceNotFoundException.class)
    public ResponseEntity<ErrorResponse> handleResourceNotFound(
        ResourceNotFoundException ex) {
        
        ErrorResponse error = new ErrorResponse(
            HttpStatus.NOT_FOUND.value(),
            ex.getMessage(),
            System.currentTimeMillis()
        );
        return new ResponseEntity<>(error, HttpStatus.NOT_FOUND);
    }
    
    @ExceptionHandler(BusinessException.class)
    public ResponseEntity<ErrorResponse> handleBusinessException(
        BusinessException ex) {
        
        ErrorResponse error = new ErrorResponse(
            HttpStatus.BAD_REQUEST.value(),
            ex.getMessage(),
            System.currentTimeMillis()
        );
        return new ResponseEntity<>(error, HttpStatus.BAD_REQUEST);
    }
    
    @ExceptionHandler(Exception.class)
    public ResponseEntity<ErrorResponse> handleGlobalException(Exception ex) {
        ErrorResponse error = new ErrorResponse(
            HttpStatus.INTERNAL_SERVER_ERROR.value(),
            "Une erreur interne est survenue",
            System.currentTimeMillis()
        );
        return new ResponseEntity<>(error, HttpStatus.INTERNAL_SERVER_ERROR);
    }
}
```

## 10. Filtres et Intercepteurs <a name="filtres"></a>

### Filtre personnalisé
```java
@Component
public class LoggingFilter implements Filter {
    
    private static final Logger logger = LoggerFactory.getLogger(LoggingFilter.class);
    
    @Override
    public void doFilter(ServletRequest request, ServletResponse response, FilterChain chain)
        throws IOException, ServletException {
        
        HttpServletRequest httpRequest = (HttpServletRequest) request;
        HttpServletResponse httpResponse = (HttpServletResponse) response;
        
        long startTime = System.currentTimeMillis();
        
        chain.doFilter(request, response);
        
        long duration = System.currentTimeMillis() - startTime;
        
        logger.info("{} {} - {}ms - Status: {}",
            httpRequest.getMethod(),
            httpRequest.getRequestURI(),
            duration,
            httpResponse.getStatus());
    }
}
```

### Intercepteur personnalisé
```java
@Component
public class AuthInterceptor implements HandlerInterceptor {
    
    @Override
    public boolean preHandle(HttpServletRequest request, 
                           HttpServletResponse response, 
                           Object handler) throws Exception {
        
        String authHeader = request.getHeader("Authorization");
        
        if (authHeader == null || !authHeader.startsWith("Bearer ")) {
            response.setStatus(HttpStatus.UNAUTHORIZED.value());
            response.getWriter().write("Token d'authentification requis");
            return false;
        }
        
        // Validation du token
        String token = authHeader.substring(7);
        if (!isValidToken(token)) {
            response.setStatus(HttpStatus.UNAUTHORIZED.value());
            response.getWriter().write("Token invalide");
            return false;
        }
        
        return true;
    }
    
    private boolean isValidToken(String token) {
        // Logique de validation du token
        return true;
    }
}
```

### Configuration de l'intercepteur
```java
@Configuration
public class WebConfig implements WebMvcConfigurer {
    
    @Autowired
    private AuthInterceptor authInterceptor;
    
    @Override
    public void addInterceptors(InterceptorRegistry registry) {
        registry.addInterceptor(authInterceptor)
            .addPathPatterns("/api/**")
            .excludePathPatterns("/api/auth/login", "/api/public/**");
    }
}
```

## 11. Best Practices <a name="best-practices"></a>

### 1. Utilisation des DTOs
```java
// Éviter d'exposer les entités directement
@PostMapping("/users")
public UserDTO createUser(@RequestBody CreateUserDTO createUserDTO) {
    User user = userService.createUser(createUserDTO);
    return userMapper.toDTO(user);
}
```

### 2. Versioning de l'API
```java
@RestController
@RequestMapping("/api/v1/users")
public class UserControllerV1 {
    // Version 1
}

@RestController
@RequestMapping("/api/v2/users")
public class UserControllerV2 {
    // Version 2
}
```

### 3. Pagination et tri
```java
@GetMapping("/products")
public Page<ProductDTO> getProducts(
    @RequestParam(defaultValue = "0") int page,
    @RequestParam(defaultValue = "10") int size,
    @RequestParam(defaultValue = "name") String sortBy,
    @RequestParam(defaultValue = "asc") String direction) {
    
    Sort sort = direction.equalsIgnoreCase("desc") 
        ? Sort.by(sortBy).descending() 
        : Sort.by(sortBy).ascending();
    
    Pageable pageable = PageRequest.of(page, size, sort);
    return productService.findAll(pageable);
}
```

### 4. Documentation avec Swagger
```xml
<dependency>
    <groupId>io.springfox</groupId>
    <artifactId>springfox-boot-starter</artifactId>
    <version>3.0.0</version>
</dependency>
```

```java
@Configuration
public class SwaggerConfig {
    
    @Bean
    public Docket api() {
        return new Docket(DocumentationType.SWAGGER_2)
            .select()
            .apis(RequestHandlerSelectors.basePackage("com.example.controller"))
            .paths(PathSelectors.any())
            .build()
            .apiInfo(apiInfo());
    }
    
    private ApiInfo apiInfo() {
        return new ApiInfoBuilder()
            .title("API Documentation")
            .description("Documentation de l'API REST")
            .version("1.0.0")
            .build();
    }
}
```

### 5. Cache des réponses
```java
@GetMapping("/products/{id}")
@Cacheable(value = "products", key = "#id")
public Product getProduct(@PathVariable Long id) {
    return productService.findById(id); // Coûteux en ressources
}

@PutMapping("/products/{id}")
@CacheEvict(value = "products", key = "#id")
public Product updateProduct(@PathVariable Long id, @RequestBody Product product) {
    return productService.update(id, product);
}
```

## Exemple Complet

```java
@RestController
@RequestMapping("/api/v1/products")
@Validated
public class ProductController {
    
    @Autowired
    private ProductService productService;
    
    @GetMapping
    public ResponseEntity<Page<ProductDTO>> getProducts(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "name") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        
        Page<ProductDTO> products = productService.getProducts(page, size, sortBy, direction);
        return ResponseEntity.ok(products);
    }
    
    @GetMapping("/{id}")
    public ResponseEntity<ProductDTO> getProduct(@PathVariable Long id) {
        ProductDTO product = productService.getProductById(id);
        return ResponseEntity.ok(product);
    }
    
    @PostMapping
    public ResponseEntity<ProductDTO> createProduct(
            @Valid @RequestBody CreateProductDTO createProductDTO) {
        
        ProductDTO createdProduct = productService.createProduct(createProductDTO);
        return ResponseEntity.status(HttpStatus.CREATED)
            .header("Location", "/api/products/" + createdProduct.getId())
            .body(createdProduct);
    }
    
    @PutMapping("/{id}")
    public ResponseEntity<ProductDTO> updateProduct(
            @PathVariable Long id,
            @Valid @RequestBody UpdateProductDTO updateProductDTO) {
        
        ProductDTO updatedProduct = productService.updateProduct(id, updateProductDTO);
        return ResponseEntity.ok(updatedProduct);
    }
    
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> deleteProduct(@PathVariable Long id) {
        productService.deleteProduct(id);
        return ResponseEntity.noContent().build();
    }
}
```

## Conclusion

Ce cours a couvert les aspects essentiels de la gestion des requêtes avec Spring Boot :

1. **Mapping des routes** avec les annotations Spring MVC
2. **Gestion des paramètres** de chemin et de requête
3. **Validation des données** avec Bean Validation
4. **Gestion des réponses** avec ResponseEntity
5. **Gestion des exceptions** globale
6. **Filtres et intercepteurs** pour le traitement cross-cutting
7. **Best practices** pour des APIs robustes et maintenables

Avec ces connaissances, vous pouvez créer des APIs RESTful robustes, sécurisées et bien structurées avec Spring Boot.
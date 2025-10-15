# Cours sur Lombok

## Table des matières
1. [Introduction à Lombok](#introduction)
2. [Installation et configuration](#installation)
3. [Annotations principales](#annotations-principales)
4. [Annotations avancées](#annotations-avancees)
5. [Bonnes pratiques](#bonnes-pratiques)
6. [Intégration avec Spring Boot](#integration-spring-boot)

## 1. Introduction à Lombok <a name="introduction"></a>

### Qu'est-ce que Lombok?
Lombok est une bibliothèque Java qui permet de réduire le code boilerplate en générant automatiquement du code lors de la compilation via des annotations.

### Avantages
- **Réduction du code** : Moins de getters/setters/constructeurs
- **Code plus lisible** : Suppression du code répétitif
- **Maintenance facilitée** : Moins de code à maintenir
- **Moins de bugs** : Code généré automatiquement

### Inconvénients
- **Dépendance à une bibliothèque externe**
- **Courbe d'apprentissage**
- **Problèmes potentiels avec certains IDE**

## 2. Installation et configuration <a name="installation"></a>

### Dépendance Maven
```xml
<dependency>
    <groupId>org.projectlombok</groupId>
    <artifactId>lombok</artifactId>
    <scope>provided</scope>
</dependency>
```

### Dépendance Gradle
```gradle
dependencies {
    compileOnly 'org.projectlombok:lombok'
    annotationProcessor 'org.projectlombok:lombok'
}
```

### Configuration IDE
**IntelliJ IDEA** :
1. Installer le plugin Lombok
2. Activer l'annotation processing : 
   `Settings > Build > Compiler > Annotation Processors`

**Eclipse** :
1. Télécharger lombok.jar
2. Exécuter : `java -jar lombok.jar`

## 3. Annotations principales <a name="annotations-principales"></a>

### @Data
```java
// Sans Lombok
public class User {
    private Long id;
    private String name;
    private String email;
    
    // Getters et setters pour tous les champs
    // equals(), hashCode(), toString()
    // Constructeur sans arguments
}

// Avec Lombok
@Data
public class User {
    private Long id;
    private String name;
    private String email;
}
```

### @Getter et @Setter
```java
// Application au niveau de la classe
@Getter
@Setter
public class Product {
    private Long id;
    private String name;
    private Double price;
}

// Application au niveau du champ
public class Product {
    @Getter
    @Setter
    private Long id;
    
    @Getter
    @Setter
    private String name;
    
    private Double price; // Pas de getter/setter automatique
}

// Avec spécification d'accès
public class User {
    @Getter(AccessLevel.PROTECTED)
    private String password;
    
    @Setter(AccessLevel.PRIVATE)
    private String internalCode;
}
```

### @ToString
```java
@ToString
public class Employee {
    private Long id;
    private String firstName;
    private String lastName;
    private String email;
    
    // Génère : Employee(id=1, firstName=John, lastName=Doe, email=john@example.com)
}

// Exclure des champs
@ToString(exclude = {"password", "salary"})
public class User {
    private Long id;
    private String username;
    private String password;
    private Double salary;
}

// Inclure seulement certains champs
@ToString(of = {"id", "username"})
public class User {
    private Long id;
    private String username;
    private String password;
}
```

### @EqualsAndHashCode
```java
@EqualsAndHashCode
public class Product {
    private Long id;
    private String name;
    private Double price;
}

// Exclure des champs
@EqualsAndHashCode(exclude = {"createdDate"})
public class Order {
    private Long id;
    private String orderNumber;
    private LocalDateTime createdDate;
}

// Utiliser seulement certains champs
@EqualsAndHashCode(of = {"id"})
public class User {
    private Long id;
    private String username;
    private String email;
}
```

### @NoArgsConstructor, @AllArgsConstructor, @RequiredArgsConstructor
```java
@NoArgsConstructor
@AllArgsConstructor
@RequiredArgsConstructor
public class User {
    private Long id;
    
    @NonNull
    private String username;
    
    private final String role = "USER";
    private String email;
}

// Équivalent à :
public class User {
    private Long id;
    private String username;
    private final String role = "USER";
    private String email;
    
    // @NoArgsConstructor
    public User() {}
    
    // @AllArgsConstructor
    public User(Long id, String username, String email) {
        this.id = id;
        this.username = username;
        this.email = email;
    }
    
    // @RequiredArgsConstructor
    public User(String username) {
        this.username = username;
    }
}
```

## 4. Annotations avancées <a name="annotations-avancees"></a>

### @Builder
```java
@Builder
@Data
public class Product {
    private Long id;
    private String name;
    private String description;
    private Double price;
    private Integer stock;
}

// Utilisation
public class ProductService {
    public void createProduct() {
        Product product = Product.builder()
            .name("Laptop")
            .description("Gaming laptop")
            .price(999.99)
            .stock(10)
            .build();
    }
}

// Builder personnalisé
@Builder
@Data
public class Order {
    private Long id;
    private String orderNumber;
    private LocalDateTime orderDate;
    private Double totalAmount;
    
    @Builder.Default
    private String status = "PENDING";
    
    public static class OrderBuilder {
        public OrderBuilder generateOrderNumber() {
            this.orderNumber = "ORD-" + System.currentTimeMillis();
            return this;
        }
    }
}
```

### @Slf4j
```java
// Sans Lombok
public class UserService {
    private static final Logger log = LoggerFactory.getLogger(UserService.class);
    
    public void createUser(User user) {
        log.info("Création de l'utilisateur: {}", user.getUsername());
        // Logique métier
    }
}

// Avec Lombok
@Slf4j
public class UserService {
    public void createUser(User user) {
        log.info("Création de l'utilisateur: {}", user.getUsername());
        // Logique métier
    }
}
```

### @Value - Pour les objets immuables
```java
@Value
public class ImmutableUser {
    Long id;
    String username;
    String email;
    LocalDateTime createdAt;
}

// Équivalent à :
public final class ImmutableUser {
    private final Long id;
    private final String username;
    private final String email;
    private final LocalDateTime createdAt;
    
    // Constructeur avec tous les arguments
    // Getters seulement
    // equals(), hashCode(), toString()
}
```

### @SneakyThrows
```java
public class FileService {
    
    @SneakyThrows
    public String readFile(String path) {
        return new String(Files.readAllBytes(Paths.get(path)));
    }
    
    // Équivalent sans Lombok :
    public String readFileWithoutSneaky(String path) {
        try {
            return new String(Files.readAllBytes(Paths.get(path)));
        } catch (IOException e) {
            throw new RuntimeException(e);
        }
    }
}
```

## 5. Bonnes pratiques <a name="bonnes-pratiques"></a>

### Utilisation judicieuse de @Data
```java
// ❌ À éviter - Tous les champs inclus dans equals/hashCode
@Data
public class Order {
    private Long id;
    private List<OrderItem> items; // Collection mutable!
    private LocalDateTime createdAt;
}

// ✅ Recommandé
@Data
@EqualsAndHashCode(of = "id")
@ToString(exclude = "items")
public class Order {
    private Long id;
    private List<OrderItem> items;
    private LocalDateTime createdAt;
}
```

### Entités JPA avec Lombok
```java
@Entity
@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class User {
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(unique = true, nullable = false)
    private String username;
    
    @Column(nullable = false)
    private String email;
    
    @CreationTimestamp
    private LocalDateTime createdAt;
    
    // Éviter les dépendances circulaires
    @ToString.Exclude
    @EqualsAndHashCode.Exclude
    @OneToMany(mappedBy = "user")
    private List<Order> orders;
}
```

### Records Java vs Lombok
```java
// Avec Java Record (immuable par défaut)
public record UserRecord(Long id, String username, String email) {}

// Avec Lombok
@Value
public class UserValue {
    Long id;
    String username;
    String email;
}

// Pour les entités mutables
@Data
@Builder
@NoArgsConstructor
@AllArgsConstructor
public class MutableUser {
    private Long id;
    private String username;
    private String email;
}
```

## 6. Intégration avec Spring Boot <a name="integration-spring-boot"></a>

### Configuration avec Spring
```java
@Data
@Builder
@NoArgsConstructor
@AllArgsConstructor
@Component
public class AppConfig {
    @Value("${app.name}")
    private String appName;
    
    @Value("${app.version}")
    private String appVersion;
    
    @Builder.Default
    private boolean debugMode = false;
}
```

### DTO avec Lombok
```java
@Data
@Builder
@NoArgsConstructor
@AllArgsConstructor
public class UserDTO {
    private Long id;
    private String username;
    private String email;
    private LocalDateTime createdAt;
    
    // Méthode de conversion
    public static UserDTO fromEntity(User user) {
        return UserDTO.builder()
            .id(user.getId())
            .username(user.getUsername())
            .email(user.getEmail())
            .createdAt(user.getCreatedAt())
            .build();
    }
}
```

### Services Spring avec Lombok
```java
@Service
@Slf4j
@RequiredArgsConstructor
public class UserService {
    
    private final UserRepository userRepository;
    private final EmailService emailService;
    
    public UserDTO createUser(CreateUserRequest request) {
        log.info("Création d'un nouvel utilisateur: {}", request.getUsername());
        
        if (userRepository.existsByUsername(request.getUsername())) {
            throw new UserAlreadyExistsException("Username already exists");
        }
        
        User user = User.builder()
            .username(request.getUsername())
            .email(request.getEmail())
            .build();
        
        User savedUser = userRepository.save(user);
        emailService.sendWelcomeEmail(savedUser.getEmail());
        
        log.info("Utilisateur créé avec ID: {}", savedUser.getId());
        return UserDTO.fromEntity(savedUser);
    }
}
```

### Contrôleurs REST
```java
@RestController
@RequestMapping("/api/users")
@RequiredArgsConstructor
@Slf4j
public class UserController {
    
    private final UserService userService;
    
    @PostMapping
    public ResponseEntity<UserDTO> createUser(@Valid @RequestBody CreateUserRequest request) {
        log.debug("Requête de création d'utilisateur reçue");
        UserDTO userDTO = userService.createUser(request);
        return ResponseEntity.status(HttpStatus.CREATED).body(userDTO);
    }
    
    @Getter
    @Setter
    @NoArgsConstructor
    @AllArgsConstructor
    public static class CreateUserRequest {
        @NotBlank
        private String username;
        
        @Email
        @NotBlank
        private String email;
        
        @Size(min = 6)
        private String password;
    }
}
```

### Configuration avancée
```java
@Configuration
@Slf4j
@RequiredArgsConstructor
public class SecurityConfig {
    
    private final JwtConfig jwtConfig;
    
    @Bean
    @SneakyThrows
    public KeyStore keyStore() {
        // Code qui peut lancer une exception
        return KeyStore.getInstance("PKCS12");
    }
    
    @Bean
    @ConfigurationProperties(prefix = "app.jwt")
    public JwtConfig jwtConfig() {
        return new JwtConfig();
    }
    
    @Getter
    @Setter
    @Component
    public static class JwtConfig {
        private String secret;
        private Long expiration;
        private String issuer;
    }
}
```

## Conclusion

Lombok est un outil puissant qui peut considérablement améliorer la productivité et la lisibilité du code. Cependant, il doit être utilisé avec discernement :

### Quand utiliser Lombok :
- Pour les DTOs et classes de données
- Dans les projets avec beaucoup de classes modèle
- Pour réduire le code boilerplate répétitif

### Quand éviter Lombok :
- Dans les bibliothèques publiques
- Quand l'équipe n'est pas familiarisée avec Lombok
- Pour les classes avec une logique complexe

### Bonnes pratiques à retenir :
1. Utilisez `@Data` avec prudence
2. Excluez les collections des méthodes `equals`/`hashCode`
3. Préférez `@Value` pour les objets immuables
4. Utilisez `@Builder` pour les objets complexes
5. Configurez correctement votre IDE

Avec une utilisation appropriée, Lombok peut rendre votre code Java plus concis, plus lisible et plus maintenable.
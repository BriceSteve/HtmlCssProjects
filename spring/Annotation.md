# Cours Complet sur les Annotations en Java

## Table des Matières

1. [Introduction aux Annotations](#introduction)
2. [Annotations Built-in de Java](#annotations-built-in)
3. [Annotations de Java EE/Jakarta EE](#annotations-java-ee)
4. [Création d'Annotations Personnalisées](#annotations-personnalisees)
5. [Traitement des Annotations avec Reflection](#reflection)
6. [Annotations dans Spring Framework](#annotations-spring)
7. [Annotations dans Hibernate/JPA](#annotations-jpa)
8. [Annotations Lombok](#annotations-lombok)
9. [Best Practices](#best-practices)
10. [Exercices Pratiques](#exercices)

---

## 1. Introduction aux Annotations <a name="introduction"></a>

### Qu'est-ce qu'une Annotation ?
Une annotation est une forme de métadonnée qui fournit des informations sur le code sans en affecter le fonctionnement.

### Syntaxe de Base
```java
@AnnotationName
public class MaClasse { }

@AnnotationName(paramètre = "valeur")
public void maMéthode() { }
```

### But des Annotations
- **Information au compilateur** : Vérifications supplémentaires
- **Traitement à la compilation** : Génération de code
- **Traitement à l'exécution** : Via reflection

---

## 2. Annotations Built-in de Java <a name="annotations-built-in"></a>

### Annotations pour le Compilateur

#### @Override
```java
class Parent {
    void faireQuelqueChose() { }
}

class Enfant extends Parent {
    @Override
    void faireQuelqueChose() { } // Vérifie que la méthode existe dans le parent
}
```

#### @Deprecated
```java
class AncienneClasse {
    @Deprecated
    void ancienneMéthode() { } // Indique que la méthode est obsolète
    
    @Deprecated(since = "1.5", forRemoval = true)
    void méthodeÀSupprimer() { }
}
```

#### @SuppressWarnings
```java
@SuppressWarnings("unchecked") // Supprime les warnings de casting non vérifié
List<String> list = (List<String>) new ArrayList();

@SuppressWarnings({"unchecked", "deprecation"})
void méthodeAvecWarnings() {
    // Code avec plusieurs types de warnings
}
```

#### @FunctionalInterface
```java
@FunctionalInterface // Vérifie que l'interface a une seule méthode abstraite
interface MonInterfaceFonctionnelle {
    void executer();
    
    default void méthodeParDéfaut() { } // OK
    static void méthodeStatique() { }   // OK
}
```

### Annotations pour les Génériques

#### @SafeVarargs
```java
@SafeVarargs // Supprime les warnings pour les varargs avec génériques
final <T> void printElements(T... elements) {
    for (T element : elements) {
        System.out.println(element);
    }
}
```

---

## 3. Annotations de Java EE/Jakarta EE <a name="annotations-java-ee"></a>

### Annotations de Déploiement

#### @WebServlet
```java
@WebServlet("/mon-servlet") // Déclare un servlet avec mapping URL
public class MonServlet extends HttpServlet {
    protected void doGet(HttpServletRequest request, HttpServletResponse response) {
        // Logique du servlet
    }
}
```

#### @WebFilter
```java
@WebFilter("/*") // Filtre pour toutes les URLs
public class MonFiltre implements Filter {
    public void doFilter(ServletRequest request, ServletResponse response, FilterChain chain) {
        // Logique avant
        chain.doFilter(request, response);
        // Logique après
    }
}
```

#### @WebListener
```java
@WebListener // Écouteur d'événements d'application
public class MonListener implements ServletContextListener {
    public void contextInitialized(ServletContextEvent sce) {
        // Initialisation
    }
    
    public void contextDestroyed(ServletContextEvent sce) {
        // Nettoyage
    }
}
```

---

## 4. Création d'Annotations Personnalisées <a name="annotations-personnalisees"></a>

### Structure de Base d'une Annotation
```java
// Déclaration d'une annotation
public @interface MonAnnotation {
    // Éléments (attributs) de l'annotation
    String valeur() default "valeur par défaut";
    int nombre() default 0;
    String[] tags() default {};
}
```

### Meta-annotations pour Contrôler les Annotations

#### @Retention - Durée de Vie
```java
import java.lang.annotation.Retention;
import java.lang.annotation.RetentionPolicy;

@Retention(RetentionPolicy.SOURCE)   // Disponible seulement dans le code source
@Retention(RetentionPolicy.CLASS)    // Incluse dans le bytecode mais pas à l'exécution
@Retention(RetentionPolicy.RUNTIME)  // Disponible à l'exécution via reflection
```

#### @Target - Cibles Permises
```java
import java.lang.annotation.ElementType;
import java.lang.annotation.Target;

@Target(ElementType.TYPE)           // Classe, interface, enum
@Target(ElementType.FIELD)          // Champ
@Target(ElementType.METHOD)         // Méthode
@Target(ElementType.PARAMETER)      // Paramètre
@Target(ElementType.CONSTRUCTOR)    // Constructeur
@Target(ElementType.LOCAL_VARIABLE) // Variable locale
@Target(ElementType.ANNOTATION_TYPE)// Autre annotation
@Target({ElementType.TYPE, ElementType.METHOD}) // Combinaison
```

#### @Documented - Inclure dans Javadoc
```java
import java.lang.annotation.Documented;

@Documented // L'annotation apparaîtra dans la Javadoc
public @interface AnnotationDocumentée { }
```

#### @Inherited - Héritage
```java
import java.lang.annotation.Inherited;

@Inherited // L'annotation est héritée par les sous-classes
public @interface AnnotationHéritée { }
```

#### @Repeatable - Répétition
```java
import java.lang.annotation.Repeatable;

// Annotation conteneur
public @interface Tags {
    Tag[] value();
}

// Annotation répétable
@Repeatable(Tags.class)
public @interface Tag {
    String value();
}

// Utilisation
@Tag("important")
@Tag("urgent")
class MaClasse { }
```

### Exemple Complet d'Annotation Personnalisée
```java
import java.lang.annotation.*;

@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.METHOD)
@Documented
public @interface Loggable {
    String niveau() default "INFO";
    boolean timestamp() default true;
    String message() default "Exécution de la méthode";
}
```

### Utilisation des Annotations Personnalisées
```java
public class ServiceMetier {
    
    @Loggable(niveau = "DEBUG", message = "Début du traitement")
    public void traiterDonnées() {
        // Logique métier
    }
    
    @Tag("validation")
    @Tag("important")
    public void validerDonnées() {
        // Validation
    }
}
```

---

## 5. Traitement des Annotations avec Reflection <a name="reflection"></a>

### Accès aux Annotations à l'Exécution
```java
import java.lang.reflect.Method;
import java.lang.annotation.Annotation;

public class AnnotationProcessor {
    
    public void processAnnotations(Class<?> clazz) {
        // Vérifier si la classe a une annotation
        if (clazz.isAnnotationPresent(MonAnnotation.class)) {
            MonAnnotation annotation = clazz.getAnnotation(MonAnnotation.class);
            System.out.println("Valeur: " + annotation.valeur());
        }
        
        // Parcourir les méthodes
        for (Method method : clazz.getDeclaredMethods()) {
            if (method.isAnnotationPresent(Loggable.class)) {
                Loggable loggable = method.getAnnotation(Loggable.class);
                System.out.println("Méthode: " + method.getName());
                System.out.println("Niveau: " + loggable.niveau());
            }
        }
    }
}
```

### Exemple Pratique : Processeur d'Annotations
```java
public class LoggingProcessor {
    
    public static void process(Object instance) {
        Class<?> clazz = instance.getClass();
        
        for (Method method : clazz.getDeclaredMethods()) {
            if (method.isAnnotationPresent(Loggable.class)) {
                Loggable loggable = method.getAnnotation(Loggable.class);
                
                try {
                    System.out.println(loggable.message());
                    long startTime = System.currentTimeMillis();
                    
                    // Exécuter la méthode
                    method.invoke(instance);
                    
                    long duration = System.currentTimeMillis() - startTime;
                    System.out.println("Durée: " + duration + "ms");
                    
                } catch (Exception e) {
                    System.err.println("Erreur: " + e.getMessage());
                }
            }
        }
    }
}
```

### Utilisation du Processeur
```java
public class Test {
    public static void main(String[] args) {
        ServiceMetier service = new ServiceMetier();
        LoggingProcessor.process(service);
    }
}
```

---

## 6. Annotations dans Spring Framework <a name="annotations-spring"></a>

### Annotations de Configuration

#### @Component et Stéréotypes
```java
@Component // Composant générique
public class MonComposant { }

@Service // Logique métier
public class MonService { }

@Repository // Accès aux données
public class MonRepository { }

@Controller // Contrôleur web
public class MonController { }

@Configuration // Classe de configuration
public class AppConfig { }
```

#### @Autowired - Injection de Dépendances
```java
@Component
public class ServiceA {
    private final ServiceB serviceB;
    
    @Autowired // Injection par constructeur (recommandé)
    public ServiceA(ServiceB serviceB) {
        this.serviceB = serviceB;
    }
    
    @Autowired // Injection par setter
    public void setServiceC(ServiceC serviceC) { }
    
    @Autowired // Injection par champ
    private ServiceD serviceD;
}
```

#### @Value - Injection de Valeurs
```java
@Component
public class MonService {
    @Value("${app.name}") // Depuis application.properties
    private String appName;
    
    @Value("1000") // Valeur littérale
    private int timeout;
    
    @Value("#{systemProperties['java.version']}") // Expression SpEL
    private String javaVersion;
}
```

### Annotations Web

#### @RequestMapping
```java
@RestController
@RequestMapping("/api/users")
public class UserController {
    
    @GetMapping("/{id}") // GET /api/users/123
    public User getUser(@PathVariable Long id) { }
    
    @PostMapping // POST /api/users
    public User createUser(@RequestBody User user) { }
    
    @PutMapping("/{id}") // PUT /api/users/123
    public User updateUser(@PathVariable Long id, @RequestBody User user) { }
    
    @DeleteMapping("/{id}") // DELETE /api/users/123
    public void deleteUser(@PathVariable Long id) { }
}
```

#### @RequestParam et @PathVariable
```java
@GetMapping("/search")
public List<User> searchUsers(
    @RequestParam String name,        // /search?name=john
    @RequestParam(defaultValue = "0") int page, // page=0 par défaut
    @PathVariable Long userId) {      // /users/123
}
```

### Annotations de Validation
```java
public class User {
    @NotBlank(message = "Le nom est obligatoire")
    private String name;
    
    @Email(message = "Email invalide")
    private String email;
    
    @Min(value = 18, message = "L'âge minimum est 18")
    private int age;
    
    @Size(max = 10, message = "Maximum 10 tags")
    private List<String> tags;
}
```

---

## 7. Annotations dans Hibernate/JPA <a name="annotations-jpa"></a>

### Mapping des Entités
```java
@Entity
@Table(name = "users") // Nom de la table
public class User {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(name = "user_name", nullable = false, length = 50)
    private String username;
    
    @Column(unique = true, nullable = false)
    private String email;
    
    @Temporal(TemporalType.DATE) // Date seulement (sans heure)
    private Date birthDate;
    
    @Enumerated(EnumType.STRING) // Stocker le nom de l'enum
    private Role role;
    
    @Lob // Large Object pour texte long
    private String description;
}
```

### Relations
```java
@Entity
public class Order {
    @Id
    @GeneratedValue
    private Long id;
    
    @ManyToOne // Many orders to one user
    @JoinColumn(name = "user_id")
    private User user;
    
    @OneToMany(mappedBy = "order", cascade = CascadeType.ALL)
    private List<OrderItem> items;
}

@Entity
public class OrderItem {
    @Id
    @GeneratedValue
    private Long id;
    
    @ManyToOne
    @JoinColumn(name = "order_id")
    private Order order;
    
    @ManyToOne
    @JoinColumn(name = "product_id")
    private Product product;
}
```

### Héritage
```java
@Entity
@Inheritance(strategy = InheritanceType.SINGLE_TABLE)
@DiscriminatorColumn(name = "employee_type")
public abstract class Employee {
    @Id
    @GeneratedValue
    private Long id;
    private String name;
}

@Entity
@DiscriminatorValue("FULL_TIME")
public class FullTimeEmployee extends Employee {
    private BigDecimal salary;
}

@Entity
@DiscriminatorValue("PART_TIME")
public class PartTimeEmployee extends Employee {
    private BigDecimal hourlyRate;
}
```

---

## 8. Annotations Lombok <a name="annotations-lombok"></a>

### Réduction du Code Boilerplate

#### @Getter et @Setter
```java
@Getter @Setter
public class User {
    private Long id;
    private String name;
    private String email;
}

// Équivalent à :
public Long getId() { return id; }
public void setId(Long id) { this.id = id; }
// ... etc
```

#### @ToString
```java
@ToString(exclude = "password", callSuper = true)
public class User extends BaseEntity {
    private String name;
    private String password;
}
// Génère: User(super=BaseEntity(...), name=John)
```

#### @EqualsAndHashCode
```java
@EqualsAndHashCode(exclude = "id", callSuper = true)
public class User extends BaseEntity {
    private Long id;
    private String name;
}
```

#### @NoArgsConstructor, @AllArgsConstructor, @RequiredArgsConstructor
```java
@NoArgsConstructor // Constructeur sans args
@AllArgsConstructor // Constructeur avec tous les args
@RequiredArgsConstructor // Constructeur avec args finals/@NonNull
public class User {
    private Long id;
    @NonNull private String name;
    private final String email;
}
```

#### @Data - Tout-en-un
```java
@Data // @Getter @Setter @ToString @EqualsAndHashCode @RequiredArgsConstructor
public class User {
    private Long id;
    @NonNull private String name;
    private String email;
}
```

#### @Builder - Pattern Builder
```java
@Builder
public class User {
    private Long id;
    private String name;
    private String email;
}

// Utilisation:
User user = User.builder()
    .name("John")
    .email("john@email.com")
    .build();
```

---

## 9. Best Practices <a name="best-practices"></a>

### 1. Utilisation Appropriée
```java
// ✅ Bon
@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.METHOD)
public @interface Measurable { }

// ❌ Éviter les annotations trop génériques
public @interface ToutFaire { } // Trop vague
```

### 2. Documentation
```java
/**
 * Annotation pour mesurer le temps d'exécution des méthodes
 * @author DevTeam
 * @since 1.2
 */
@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.METHOD)
public @interface Measurable {
    /** Unité de temps (ms, ns) */
    String unit() default "ms";
    
    /** Niveau de log */
    LogLevel level() default LogLevel.INFO;
}
```

### 3. Validation des Paramètres
```java
public @interface Config {
    String value();
    
    // Validation dans le processeur
    class Validator {
        public static void validate(Config config) {
            if (config.value().isEmpty()) {
                throw new IllegalArgumentException("Value cannot be empty");
            }
        }
    }
}
```

### 4. Performance avec Reflection
```java
// Cache les annotations pour éviter les appels reflection répétés
private final Map<Method, Loggable> annotationCache = new ConcurrentHashMap<>();

public Loggable getLoggableAnnotation(Method method) {
    return annotationCache.computeIfAbsent(method, 
        m -> m.getAnnotation(Loggable.class));
}
```

---

## 10. Exercices Pratiques <a name="exercices"></a>

### Exercice 1 : Création d'Annotation de Validation
```java
// Créez une annotation @ValidEmail qui valide le format email
@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.FIELD)
public @interface ValidEmail {
    String message() default "Email invalide";
}

// Processeur de validation
public class EmailValidator {
    private static final String EMAIL_REGEX = "^[A-Za-z0-9+_.-]+@(.+)$";
    
    public static void validate(Object object) throws ValidationException {
        for (Field field : object.getClass().getDeclaredFields()) {
            if (field.isAnnotationPresent(ValidEmail.class)) {
                field.setAccessible(true);
                try {
                    String email = (String) field.get(object);
                    if (email != null && !email.matches(EMAIL_REGEX)) {
                        ValidEmail annotation = field.getAnnotation(ValidEmail.class);
                        throw new ValidationException(annotation.message());
                    }
                } catch (IllegalAccessException e) {
                    throw new ValidationException("Erreur d'accès au champ");
                }
            }
        }
    }
}
```

### Exercice 2 : Annotation de Logging Personnalisée
```java
// Créez une annotation @Timed qui mesure le temps d'exécution
@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.METHOD)
public @interface Timed {
    TimeUnit unit() default TimeUnit.MILLISECONDS;
    boolean logResult() default false;
}

// Processeur AOP (Aspect Oriented Programming)
@Aspect
@Component
public class TimingAspect {
    
    @Around("@annotation(timed)")
    public Object measureTime(ProceedingJoinPoint joinPoint, Timed timed) throws Throwable {
        long startTime = System.nanoTime();
        Object result = joinPoint.proceed();
        long duration = System.nanoTime() - startTime;
        
        long convertedDuration = timed.unit().convert(duration, TimeUnit.NANOSECONDS);
        System.out.println("Méthode " + joinPoint.getSignature().getName() + 
                          " exécutée en " + convertedDuration + " " + timed.unit());
        
        if (timed.logResult()) {
            System.out.println("Résultat: " + result);
        }
        
        return result;
    }
}
```

### Exercice 3 : Annotation de Sécurité
```java
// Annotation pour vérifier les rôles
@Retention(RetentionPolicy.RUNTIME)
@Target(ElementType.METHOD)
public @interface Secured {
    String[] roles() default {};
    String[] permissions() default {};
}

// Processeur de sécurité
@Component
public class SecurityProcessor {
    
    @Around("@annotation(secured)")
    public Object checkSecurity(ProceedingJoinPoint joinPoint, Secured secured) throws Throwable {
        // Récupérer l'utilisateur courant (ex: depuis le contexte de sécurité)
        User currentUser = getCurrentUser();
        
        // Vérifier les rôles
        if (secured.roles().length > 0) {
            boolean hasRole = Arrays.stream(secured.roles())
                .anyMatch(role -> currentUser.getRoles().contains(role));
            if (!hasRole) {
                throw new SecurityException("Accès refusé: rôle requis");
            }
        }
        
        return joinPoint.proceed();
    }
    
    private User getCurrentUser() {
        // Implémentation réelle
        return new User(); // Simplifié pour l'exemple
    }
}
```

## Conclusion

Les annotations en Java sont un outil puissant qui permet :
- ✅ **D'ajouter des métadonnées** au code
- ✅ **De configurer** des frameworks comme Spring et Hibernate
- ✅ **De réduire le code boilerplate** avec Lombok
- ✅ **D'implémenter des comportements cross-cutting** avec AOP
- ✅ **De valider des données** à l'exécution

**Points clés à retenir** :
- Utilisez les annotations built-in quand c'est possible
- Créez des annotations personnalisées pour des besoins spécifiques
- Documentez toujours vos annotations
- Attention aux performances avec la reflection
- Testez rigoureusement les processeurs d'annotations

Avec cette connaissance des annotations, vous pouvez maintenant créer des APIs plus expressives et des frameworks plus puissants !
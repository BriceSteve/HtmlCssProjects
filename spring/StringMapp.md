# Cours sur ModelMapper dans Spring Boot

## Table des matières
1. [Introduction à ModelMapper](#introduction)
2. [Configuration de ModelMapper](#configuration)
3. [Utilisation de base](#utilisation-de-base)
4. [Mappings personnalisés](#mappings-personnalisés)
5. [Bonnes pratiques](#bonnes-pratiques)
6. [Exemples complets](#exemples-complets)

## 1. Introduction à ModelMapper {#introduction}

### Qu'est-ce que ModelMapper?
ModelMapper est une bibliothèque Java qui facilite le mapping d'objets entre différentes couches de l'application. Il permet de convertir automatiquement les entités JPA en DTO (Data Transfer Object) et vice versa.

### Pourquoi utiliser ModelMapper?
- **Réduction du code boilerplate**
- **Mapping automatique** entre objets similaires
- **Configuration flexible** pour les cas complexes
- **Intégration facile** avec Spring Boot

### Dépendances Maven
```xml
<dependency>
    <groupId>org.modelmapper</groupId>
    <artifactId>modelmapper</artifactId>
    <version>3.1.1</version>
</dependency>
```

### Dépendances Gradle
```gradle
implementation 'org.modelmapper:modelmapper:3.1.1'
```

## 2. Configuration de ModelMapper {#configuration}

### Configuration de base
```java
@Configuration
public class ModelMapperConfig {
    
    @Bean
    public ModelMapper modelMapper() {
        return new ModelMapper();
    }
}
```

### Configuration avancée
```java
@Configuration
public class ModelMapperConfig {
    
    @Bean
    public ModelMapper modelMapper() {
        ModelMapper modelMapper = new ModelMapper();
        
        // Configuration pour ignorer les champs null
        modelMapper.getConfiguration()
            .setSkipNullEnabled(true)
            .setMatchingStrategy(MatchingStrategies.STRICT)
            .setFieldMatchingEnabled(true)
            .setFieldAccessLevel(Configuration.AccessLevel.PRIVATE);
        
        return modelMapper;
    }
}
```

## 3. Utilisation de base {#utilisation-de-base}

### Classes d'exemple
```java
// Entité JPA
@Entity
public class User {
    private Long id;
    private String firstName;
    private String lastName;
    private String email;
    private LocalDate birthDate;
    
    // Constructeurs, getters, setters
}

// DTO
public class UserDTO {
    private Long id;
    private String fullName;
    private String email;
    private Integer age;
    
    // Constructeurs, getters, setters
}
```

### Service avec ModelMapper
```java
@Service
public class UserService {
    
    private final UserRepository userRepository;
    private final ModelMapper modelMapper;
    
    public UserService(UserRepository userRepository, ModelMapper modelMapper) {
        this.userRepository = userRepository;
        this.modelMapper = modelMapper;
    }
    
    // Conversion Entity → DTO
    public UserDTO convertToDTO(User user) {
        return modelMapper.map(user, UserDTO.class);
    }
    
    // Conversion DTO → Entity
    public User convertToEntity(UserDTO userDTO) {
        return modelMapper.map(userDTO, User.class);
    }
    
    // Liste d'entités → Liste de DTOs
    public List<UserDTO> convertToDTOList(List<User> users) {
        return users.stream()
            .map(this::convertToDTO)
            .collect(Collectors.toList());
    }
}
```

## 4. Mappings personnalisés {#mappings-personnalisés}

### PropertyMap pour mappings complexes
```java
@Component
public class UserMapping {
    
    private final ModelMapper modelMapper;
    
    public UserMapping(ModelMapper modelMapper) {
        this.modelMapper = modelMapper;
        configureMappings();
    }
    
    private void configureMappings() {
        // Mapping User → UserDTO
        modelMapper.addMappings(new PropertyMap<User, UserDTO>() {
            @Override
            protected void configure() {
                // Combiner firstName et lastName en fullName
                map().setFullName(source.getFirstName() + " " + source.getLastName());
                
                // Calculer l'âge à partir de la date de naissance
                map().setAge(calculateAge(source.getBirthDate()));
            }
        });
        
        // Mapping UserDTO → User
        modelMapper.addMappings(new PropertyMap<UserDTO, User>() {
            @Override
            protected void configure() {
                // Ignorer l'id lors de la conversion DTO → Entity
                skip(destination.getId());
            }
        });
    }
    
    private Integer calculateAge(LocalDate birthDate) {
        return Period.between(birthDate, LocalDate.now()).getYears();
    }
}
```

### Converter pour transformations spécifiques
```java
@Component
public class CustomConverters {
    
    public void configureConverters(ModelMapper modelMapper) {
        // Converter pour LocalDate → String
        Converter<LocalDate, String> dateToStringConverter = new AbstractConverter<LocalDate, String>() {
            @Override
            protected String convert(LocalDate source) {
                return source != null ? source.format(DateTimeFormatter.ISO_DATE) : null;
            }
        };
        
        // Converter pour String → LocalDate
        Converter<String, LocalDate> stringToDateConverter = new AbstractConverter<String, LocalDate>() {
            @Override
            protected LocalDate convert(String source) {
                return source != null ? LocalDate.parse(source) : null;
            }
        };
        
        modelMapper.addConverter(dateToStringConverter);
        modelMapper.addConverter(stringToDateConverter);
    }
}
```

### Mapping avec conditions
```java
public class ConditionalMappings {
    
    public void configureConditionalMappings(ModelMapper modelMapper) {
        modelMapper.getConfiguration().setPropertyCondition(
            context -> {
                // Ne mapper que les propriétés non null
                return context.getSource() != null;
            }
        );
    }
}
```

## 5. Bonnes pratiques {#bonnes-pratiques}

### 1. Configuration centralisée
```java
@Component
public class ModelMapperConfiguration {
    
    private final ModelMapper modelMapper;
    
    public ModelMapperConfiguration(ModelMapper modelMapper) {
        this.modelMapper = modelMapper;
        configureAllMappings();
    }
    
    private void configureAllMappings() {
        configureUserMappings();
        configureProductMappings();
        // Autres configurations...
    }
    
    private void configureUserMappings() {
        // Configuration spécifique aux utilisateurs
    }
    
    private void configureProductMappings() {
        // Configuration spécifique aux produits
    }
}
```

### 2. Service de mapping dédié
```java
@Service
public class MappingService {
    
    private final ModelMapper modelMapper;
    
    public MappingService(ModelMapper modelMapper) {
        this.modelMapper = modelMapper;
    }
    
    public <D> D map(Object source, Class<D> destinationType) {
        if (source == null) {
            return null;
        }
        return modelMapper.map(source, destinationType);
    }
    
    public <D> List<D> mapList(List<?> sourceList, Class<D> destinationType) {
        return sourceList.stream()
            .map(source -> map(source, destinationType))
            .collect(Collectors.toList());
    }
    
    public void map(Object source, Object destination) {
        if (source != null && destination != null) {
            modelMapper.map(source, destination);
        }
    }
}
```

### 3. Gestion des collections
```java
@Service
public class UserService {
    
    private final MappingService mappingService;
    
    public Page<UserDTO> getUsers(Pageable pageable) {
        Page<User> users = userRepository.findAll(pageable);
        
        // Conversion de Page<User> en Page<UserDTO>
        return users.map(user -> mappingService.map(user, UserDTO.class));
    }
}

// Utilisation dans le contrôleur
@GetMapping("/users")
public ResponseEntity<Page<UserDTO>> getUsers(
    @RequestParam(defaultValue = "0") int page,
    @RequestParam(defaultValue = "10") int size) {
    
    Page<UserDTO> users = userService.getUsers(PageRequest.of(page, size));
    return ResponseEntity.ok(users);
}
```

## 6. Exemples complets {#exemples-complets}

### Exemple complet avec relations
```java
// Entités
@Entity
public class Order {
    private Long id;
    private String orderNumber;
    private LocalDateTime orderDate;
    private BigDecimal totalAmount;
    private List<OrderItem> items;
    private Customer customer;
}

@Entity
public class OrderItem {
    private Long id;
    private Product product;
    private Integer quantity;
    private BigDecimal unitPrice;
}

// DTOs
public class OrderDTO {
    private Long id;
    private String orderNumber;
    private String orderDate;
    private BigDecimal totalAmount;
    private List<OrderItemDTO> items;
    private String customerName;
}

public class OrderItemDTO {
    private String productName;
    private Integer quantity;
    private BigDecimal unitPrice;
    private BigDecimal totalPrice;
}

// Configuration de mapping
@Component
public class OrderMapping {
    
    public OrderMapping(ModelMapper modelMapper) {
        configureOrderMappings(modelMapper);
        configureOrderItemMappings(modelMapper);
    }
    
    private void configureOrderMappings(ModelMapper modelMapper) {
        modelMapper.createTypeMap(Order.class, OrderDTO.class)
            .addMappings(mapper -> {
                mapper.map(src -> src.getCustomer().getFullName(), 
                          OrderDTO::setCustomerName);
                mapper.map(Order::getTotalAmount, OrderDTO::setTotalAmount);
                mapper.using(new LocalDateTimeToStringConverter())
                      .map(Order::getOrderDate, OrderDTO::setOrderDate);
            });
    }
    
    private void configureOrderItemMappings(ModelMapper modelMapper) {
        modelMapper.createTypeMap(OrderItem.class, OrderItemDTO.class)
            .addMappings(mapper -> {
                mapper.map(src -> src.getProduct().getName(), 
                          OrderItemDTO::setProductName);
                mapper.map(OrderItem::getUnitPrice, OrderItemDTO::setUnitPrice);
                mapper.map(OrderItem::getQuantity, OrderItemDTO::setQuantity);
                mapper.using(ctx -> {
                    OrderItem source = (OrderItem) ctx.getSource();
                    return source.getUnitPrice().multiply(
                        BigDecimal.valueOf(source.getQuantity()));
                }).map(OrderItem::getUnitPrice, OrderItemDTO::setTotalPrice);
            });
    }
}

// Converter personnalisé
class LocalDateTimeToStringConverter implements Converter<LocalDateTime, String> {
    @Override
    public String convert(MappingContext<LocalDateTime, String> context) {
        return context.getSource() != null ? 
            context.getSource().format(DateTimeFormatter.ISO_LOCAL_DATE_TIME) : null;
    }
}
```

### Test unitaire
```java
@SpringBootTest
class ModelMapperTest {
    
    @Autowired
    private ModelMapper modelMapper;
    
    @Test
    void testUserToUserDTOMapping() {
        // Given
        User user = new User();
        user.setId(1L);
        user.setFirstName("John");
        user.setLastName("Doe");
        user.setEmail("john.doe@example.com");
        user.setBirthDate(LocalDate.of(1990, 1, 1));
        
        // When
        UserDTO userDTO = modelMapper.map(user, UserDTO.class);
        
        // Then
        assertThat(userDTO.getId()).isEqualTo(1L);
        assertThat(userDTO.getFullName()).isEqualTo("John Doe");
        assertThat(userDTO.getEmail()).isEqualTo("john.doe@example.com");
    }
    
    @Test
    void testUserDTOToUserMapping() {
        // Given
        UserDTO userDTO = new UserDTO();
        userDTO.setId(1L);
        userDTO.setFullName("John Doe");
        userDTO.setEmail("john.doe@example.com");
        
        // When
        User user = modelMapper.map(userDTO, User.class);
        
        // Then
        assertThat(user.getId()).isEqualTo(1L);
        assertThat(user.getFirstName()).isNull(); // Non mappé automatiquement
        assertThat(user.getLastName()).isNull();  // Non mappé automatiquement
        assertThat(user.getEmail()).isEqualTo("john.doe@example.com");
    }
}
```

### Résolution des problèmes courants

#### 1. Ambiguïté de mapping
```java
// Solution : utiliser des mappings explicites
modelMapper.createTypeMap(Source.class, Destination.class)
    .addMappings(mapper -> {
        mapper.map(Source::getSpecificField, Destination::setTargetField);
    });
```

#### 2. Mapping de collections
```java
// Pour les collections complexes
Type listType = new TypeToken<List<Destination>>() {}.getType();
List<Destination> result = modelMapper.map(sourceList, listType);
```

#### 3. Validation du mapping
```java
@PostConstruct
public void validateMappings() {
    modelMapper.validate();
}
```

Ce cours couvre les aspects essentiels de ModelMapper dans Spring Boot. La bibliothèque est particulièrement utile pour réduire le code boilerplate dans les applications où le mapping entre entités et DTOs est fréquent.
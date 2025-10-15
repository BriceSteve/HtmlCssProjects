Je vais vous expliquer comment créer une API REST simple avec Spring Boot sans système d'authentification, en utilisant une base de données SQL.

## 1. Configuration du projet

### Structure du projet
```
mon-api/
├── src/
│   └── main/
│       ├── java/com/example/api/
│       └── resources/
│           ├── application.properties
│           └── data.sql
└── pom.xml
```

### Fichier pom.xml
```xml
<?xml version="1.0" encoding="UTF-8"?>
<project xmlns="http://maven.apache.org/POM/4.0.0">
    <modelVersion>4.0.0</modelVersion>
    
    <groupId>com.example</groupId>
    <artifactId>mon-api</artifactId>
    <version>1.0.0</version>
    <packaging>jar</packaging>
    
    <parent>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-parent</artifactId>
        <version>3.1.0</version>
    </parent>
    
    <dependencies>
        <dependency>
            <groupId>org.springframework.boot</groupId>
            <artifactId>spring-boot-starter-web</artifactId>
        </dependency>
        <dependency>
            <groupId>org.springframework.boot</groupId>
            <artifactId>spring-boot-starter-data-jpa</artifactId>
        </dependency>
        <dependency>
            <groupId>com.h2database</groupId>
            <artifactId>h2</artifactId>
            <scope>runtime</scope>
        </dependency>
        <!-- Ou pour MySQL -->
        <!--
        <dependency>
            <groupId>mysql</groupId>
            <artifactId>mysql-connector-java</artifactId>
            <version>8.0.33</version>
        </dependency>
        -->
    </dependencies>
</project>
```

## 2. Configuration de l'application

### application.properties
```properties
# Configuration du serveur
server.port=8080

# Configuration de la base de données H2 (base en mémoire)
spring.datasource.url=jdbc:h2:mem:testdb
spring.datasource.driverClassName=org.h2.Driver
spring.datasource.username=sa
spring.datasource.password=

# Configuration JPA
spring.jpa.database-platform=org.hibernate.dialect.H2Dialect
spring.jpa.hibernate.ddl-auto=create-drop
spring.jpa.show-sql=true

# Console H2 (accessible via http://localhost:8080/h2-console)
spring.h2.console.enabled=true

# Pour MySQL, utiliser cette configuration :
# spring.datasource.url=jdbc:mysql://localhost:3306/mon_api
# spring.datasource.username=votre_username
# spring.datasource.password=votre_password
# spring.jpa.database-platform=org.hibernate.dialect.MySQL8Dialect
```

## 3. Modèle de données (Entity)

### User.java
```java
package com.example.api.model;

import jakarta.persistence.*;

@Entity
@Table(name = "users")
public class User {
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false)
    private String name;
    
    @Column(nullable = false, unique = true)
    private String email;
    
    private Integer age;
    
    // Constructeurs
    public User() {}
    
    public User(String name, String email, Integer age) {
        this.name = name;
        this.email = email;
        this.age = age;
    }
    
    // Getters et Setters
    public Long getId() { return id; }
    public void setId(Long id) { this.id = id; }
    
    public String getName() { return name; }
    public void setName(String name) { this.name = name; }
    
    public String getEmail() { return email; }
    public void setEmail(String email) { this.email = email; }
    
    public Integer getAge() { return age; }
    public void setAge(Integer age) { this.age = age; }
}
```

## 4. Repository (Couche d'accès aux données)

### UserRepository.java
```java
package com.example.api.repository;

import com.example.api.model.User;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.List;

@Repository
public interface UserRepository extends JpaRepository<User, Long> {
    
    // Méthodes personnalisées
    List<User> findByName(String name);
    List<User> findByAgeGreaterThan(Integer age);
    User findByEmail(String email);
}
```

## 5. Service (Logique métier)

### UserService.java
```java
package com.example.api.service;

import com.example.api.model.User;
import com.example.api.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
public class UserService {
    
    @Autowired
    private UserRepository userRepository;
    
    // Récupérer tous les utilisateurs
    public List<User> getAllUsers() {
        return userRepository.findAll();
    }
    
    // Récupérer un utilisateur par ID
    public Optional<User> getUserById(Long id) {
        return userRepository.findById(id);
    }
    
    // Créer un nouvel utilisateur
    public User createUser(User user) {
        return userRepository.save(user);
    }
    
    // Mettre à jour un utilisateur
    public User updateUser(Long id, User userDetails) {
        Optional<User> optionalUser = userRepository.findById(id);
        if (optionalUser.isPresent()) {
            User user = optionalUser.get();
            user.setName(userDetails.getName());
            user.setEmail(userDetails.getEmail());
            user.setAge(userDetails.getAge());
            return userRepository.save(user);
        }
        return null;
    }
    
    // Supprimer un utilisateur
    public boolean deleteUser(Long id) {
        if (userRepository.existsById(id)) {
            userRepository.deleteById(id);
            return true;
        }
        return false;
    }
    
    // Méthodes personnalisées
    public List<User> getUsersByName(String name) {
        return userRepository.findByName(name);
    }
    
    public List<User> getUsersByAgeGreaterThan(Integer age) {
        return userRepository.findByAgeGreaterThan(age);
    }
}
```

## 6. Controller (Points d'entrée de l'API)

### UserController.java
```java
package com.example.api.controller;

import com.example.api.model.User;
import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;
import java.util.Optional;

@RestController
@RequestMapping("/api/users")
@CrossOrigin(origins = "*") // Autoriser les requêtes CORS
public class UserController {
    
    @Autowired
    private UserService userService;
    
    // GET /api/users - Récupérer tous les utilisateurs
    @GetMapping
    public List<User> getAllUsers() {
        return userService.getAllUsers();
    }
    
    // GET /api/users/{id} - Récupérer un utilisateur par ID
    @GetMapping("/{id}")
    public ResponseEntity<User> getUserById(@PathVariable Long id) {
        Optional<User> user = userService.getUserById(id);
        return user.map(ResponseEntity::ok)
                  .orElse(ResponseEntity.notFound().build());
    }
    
    // POST /api/users - Créer un nouvel utilisateur
    @PostMapping
    public ResponseEntity<User> createUser(@RequestBody User user) {
        try {
            User newUser = userService.createUser(user);
            return ResponseEntity.status(HttpStatus.CREATED).body(newUser);
        } catch (Exception e) {
            return ResponseEntity.badRequest().build();
        }
    }
    
    // PUT /api/users/{id} - Mettre à jour un utilisateur
    @PutMapping("/{id}")
    public ResponseEntity<User> updateUser(@PathVariable Long id, @RequestBody User userDetails) {
        User updatedUser = userService.updateUser(id, userDetails);
        if (updatedUser != null) {
            return ResponseEntity.ok(updatedUser);
        }
        return ResponseEntity.notFound().build();
    }
    
    // DELETE /api/users/{id} - Supprimer un utilisateur
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> deleteUser(@PathVariable Long id) {
        if (userService.deleteUser(id)) {
            return ResponseEntity.noContent().build();
        }
        return ResponseEntity.notFound().build();
    }
    
    // GET /api/users/search/name?name=John - Rechercher par nom
    @GetMapping("/search/name")
    public List<User> getUsersByName(@RequestParam String name) {
        return userService.getUsersByName(name);
    }
    
    // GET /api/users/search/age?age=25 - Rechercher par âge minimum
    @GetMapping("/search/age")
    public List<User> getUsersByAgeGreaterThan(@RequestParam Integer age) {
        return userService.getUsersByAgeGreaterThan(age);
    }
}
```

## 7. Classe principale de l'application

### ApiApplication.java
```java
package com.example.api;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;

@SpringBootApplication
public class ApiApplication {
    public static void main(String[] args) {
        SpringApplication.run(ApiApplication.class, args);
    }
}
```

## 8. Données de test (optionnel)

### data.sql (dans src/main/resources)
```sql
INSERT INTO users (name, email, age) VALUES 
('John Doe', 'john.doe@email.com', 30),
('Jane Smith', 'jane.smith@email.com', 25),
('Bob Johnson', 'bob.johnson@email.com', 35),
('Alice Brown', 'alice.brown@email.com', 28);
```

## 9. Test de l'API

Une fois l'application démarrée, vous pouvez tester les endpoints :

### Endpoints disponibles :
- **GET** `http://localhost:8080/api/users` - Liste tous les utilisateurs
- **GET** `http://localhost:8080/api/users/1` - Récupère l'utilisateur avec ID 1
- **POST** `http://localhost:8080/api/users` - Crée un nouvel utilisateur
- **PUT** `http://localhost:8080/api/users/1` - Met à jour l'utilisateur avec ID 1
- **DELETE** `http://localhost:8080/api/users/1` - Supprime l'utilisateur avec ID 1

### Exemple avec curl :
```bash
# Récupérer tous les utilisateurs
curl -X GET http://localhost:8080/api/users

# Créer un nouvel utilisateur
curl -X POST http://localhost:8080/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Pierre Dupont","email":"pierre.dupont@email.com","age":32}'

# Mettre à jour un utilisateur
curl -X PUT http://localhost:8080/api/users/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"John Updated","email":"john.updated@email.com","age":31}'
```

## Points clés à retenir :

1. **Spring Boot** simplifie la configuration
2. **Spring Data JPA** gère l'accès aux données
3. **Annotations** comme `@Entity`, `@Repository`, `@Service`, `@RestController`
4. **RESTful** design avec les méthodes HTTP appropriées
5. **Pas d'authentification** comme demandé

Cette API est maintenant fonctionnelle et peut être étendue avec d'autres entités et fonctionnalités selon vos besoins.
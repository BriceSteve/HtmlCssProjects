Je vais vous montrer comment créer une API Spring Boot avec authentification en utilisant **uniquement Spring Security** (sans JWT).

## 1. Configuration du projet

### Fichier pom.xml
```xml
<?xml version="1.0" encoding="UTF-8"?>
<project xmlns="http://maven.apache.org/POM/4.0.0">
    <modelVersion>4.0.0</modelVersion>
    
    <groupId>com.example</groupId>
    <artifactId>api-auth-springsecurity</artifactId>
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
            <groupId>org.springframework.boot</groupId>
            <artifactId>spring-boot-starter-security</artifactId>
        </dependency>
        <dependency>
            <groupId>com.h2database</groupId>
            <artifactId>h2</artifactId>
            <scope>runtime</scope>
        </dependency>
    </dependencies>
</project>
```

## 2. Configuration de l'application

### application.properties
```properties
# Configuration du serveur
server.port=8080

# Base de données H2
spring.datasource.url=jdbc:h2:mem:testdb
spring.datasource.driverClassName=org.h2.Driver
spring.datasource.username=sa
spring.datasource.password=

# JPA
spring.jpa.database-platform=org.hibernate.dialect.H2Dialect
spring.jpa.hibernate.ddl-auto=create-drop
spring.jpa.show-sql=true

# Console H2
spring.h2.console.enabled=true

# Spring Security - Basic Auth
spring.security.user.name=admin
spring.security.user.password=admin123
```

## 3. Modèles de données

### User.java
```java
package com.example.api.model;

import jakarta.persistence.*;
import org.springframework.security.core.GrantedAuthority;
import org.springframework.security.core.authority.SimpleGrantedAuthority;
import org.springframework.security.core.userdetails.UserDetails;
import java.util.Collection;
import java.util.Collections;

@Entity
@Table(name = "users")
public class User implements UserDetails {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false, unique = true)
    private String username;
    
    @Column(nullable = false)
    private String password;
    
    @Column(nullable = false)
    private String role; // ROLE_USER, ROLE_ADMIN
    
    private boolean enabled = true;
    
    // Constructeurs
    public User() {}
    
    public User(String username, String password, String role) {
        this.username = username;
        this.password = password;
        this.role = role;
    }
    
    // Getters et Setters
    public Long getId() { return id; }
    public void setId(Long id) { this.id = id; }
    
    public String getUsername() { return username; }
    public void setUsername(String username) { this.username = username; }
    
    public String getPassword() { return password; }
    public void setPassword(String password) { this.password = password; }
    
    public String getRole() { return role; }
    public void setRole(String role) { this.role = role; }
    
    public boolean isEnabled() { return enabled; }
    public void setEnabled(boolean enabled) { this.enabled = enabled; }
    
    // Méthodes UserDetails
    @Override
    public Collection<? extends GrantedAuthority> getAuthorities() {
        return Collections.singletonList(new SimpleGrantedAuthority(role));
    }
    
    @Override
    public boolean isAccountNonExpired() { return true; }
    
    @Override
    public boolean isAccountNonLocked() { return true; }
    
    @Override
    public boolean isCredentialsNonExpired() { return true; }
    
    @Override
    public boolean isEnabled() { return this.enabled; }
}
```

## 4. Repository

### UserRepository.java
```java
package com.example.api.repository;

import com.example.api.model.User;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.Optional;

@Repository
public interface UserRepository extends JpaRepository<User, Long> {
    Optional<User> findByUsername(String username);
    boolean existsByUsername(String username);
}
```

## 5. Service utilisateur

### UserService.java
```java
package com.example.api.service;

import com.example.api.model.User;
import com.example.api.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.core.userdetails.UserDetails;
import org.springframework.security.core.userdetails.UserDetailsService;
import org.springframework.security.core.userdetails.UsernameNotFoundException;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Service;
import java.util.List;

@Service
public class UserService implements UserDetailsService {
    
    @Autowired
    private UserRepository userRepository;
    
    @Autowired
    private PasswordEncoder passwordEncoder;
    
    @Override
    public UserDetails loadUserByUsername(String username) throws UsernameNotFoundException {
        return userRepository.findByUsername(username)
                .orElseThrow(() -> new UsernameNotFoundException("Utilisateur non trouvé: " + username));
    }
    
    public User createUser(String username, String password, String role) {
        if (userRepository.existsByUsername(username)) {
            throw new RuntimeException("Nom d'utilisateur déjà utilisé");
        }
        
        User user = new User(username, passwordEncoder.encode(password), role);
        return userRepository.save(user);
    }
    
    public List<User> getAllUsers() {
        return userRepository.findAll();
    }
    
    public User getUserById(Long id) {
        return userRepository.findById(id)
                .orElseThrow(() -> new RuntimeException("Utilisateur non trouvé"));
    }
}
```

## 6. Configuration de sécurité

### SecurityConfig.java
```java
package com.example.api.config;

import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.security.config.annotation.authentication.builders.AuthenticationManagerBuilder;
import org.springframework.security.config.annotation.web.builders.HttpSecurity;
import org.springframework.security.config.annotation.web.configuration.EnableWebSecurity;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.security.web.SecurityFilterChain;

@Configuration
@EnableWebSecurity
public class SecurityConfig {
    
    @Autowired
    private UserService userService;
    
    @Bean
    public PasswordEncoder passwordEncoder() {
        return new BCryptPasswordEncoder();
    }
    
    @Bean
    public SecurityFilterChain securityFilterChain(HttpSecurity http) throws Exception {
        http
            .authorizeHttpRequests(authz -> authz
                // Routes publiques
                .requestMatchers("/api/public/**", "/h2-console/**").permitAll()
                // Routes admin
                .requestMatchers("/api/admin/**").hasRole("ADMIN")
                // Routes utilisateur
                .requestMatchers("/api/user/**").hasAnyRole("USER", "ADMIN")
                // Toutes les autres routes nécessitent une authentification
                .anyRequest().authenticated()
            )
            .httpBasic(httpBasic -> {}) // Activation de l'authentification Basic
            .csrf(csrf -> csrf
                .disable() // Désactivation CSRF pour API REST et H2 console
            )
            .headers(headers -> headers
                .frameOptions().disable() // Pour H2 console
            );
        
        return http.build();
    }
    
    @Autowired
    public void configureGlobal(AuthenticationManagerBuilder auth) throws Exception {
        auth.userDetailsService(userService).passwordEncoder(passwordEncoder());
    }
}
```

## 7. Contrôleurs

### AuthController.java
```java
package com.example.api.controller;

import com.example.api.model.User;
import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.Map;

@RestController
@RequestMapping("/api/public")
public class AuthController {
    
    @Autowired
    private UserService userService;
    
    @Autowired
    private PasswordEncoder passwordEncoder;
    
    // Endpoint d'inscription public
    @PostMapping("/register")
    public ResponseEntity<?> registerUser(@RequestBody Map<String, String> request) {
        try {
            String username = request.get("username");
            String password = request.get("password");
            String role = request.getOrDefault("role", "ROLE_USER");
            
            User user = userService.createUser(username, password, role);
            
            Map<String, Object> response = new HashMap<>();
            response.put("message", "Utilisateur créé avec succès");
            response.put("userId", user.getId());
            response.put("username", user.getUsername());
            response.put("role", user.getRole());
            
            return ResponseEntity.ok(response);
            
        } catch (Exception e) {
            return ResponseEntity.badRequest().body("Erreur: " + e.getMessage());
        }
    }
    
    // Endpoint public pour tous
    @GetMapping("/hello")
    public ResponseEntity<String> helloPublic() {
        return ResponseEntity.ok("Hello Public! Cette route est accessible sans authentification");
    }
}
```

### UserController.java
```java
package com.example.api.controller;

import com.example.api.model.User;
import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.security.core.Authentication;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/user")
public class UserController {
    
    @Autowired
    private UserService userService;
    
    // Route accessible aux utilisateurs connectés (USER ou ADMIN)
    @GetMapping("/profile")
    public ResponseEntity<?> getUserProfile() {
        Authentication authentication = SecurityContextHolder.getContext().getAuthentication();
        String username = authentication.getName();
        
        User user = (User) userService.loadUserByUsername(username);
        
        Map<String, Object> profile = new HashMap<>();
        profile.put("id", user.getId());
        profile.put("username", user.getUsername());
        profile.put("role", user.getRole());
        profile.put("enabled", user.isEnabled());
        
        return ResponseEntity.ok(profile);
    }
    
    @GetMapping("/hello")
    public ResponseEntity<String> helloUser() {
        Authentication authentication = SecurityContextHolder.getContext().getAuthentication();
        return ResponseEntity.ok("Hello " + authentication.getName() + "! Vous êtes connecté en tant que USER");
    }
}
```

### AdminController.java
```java
package com.example.api.controller;

import com.example.api.model.User;
import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.security.core.Authentication;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.stream.Collectors;

@RestController
@RequestMapping("/api/admin")
public class AdminController {
    
    @Autowired
    private UserService userService;
    
    // Route accessible uniquement aux ADMIN
    @GetMapping("/users")
    public ResponseEntity<?> getAllUsers() {
        List<User> users = userService.getAllUsers();
        
        List<Map<String, Object>> userList = users.stream()
            .map(user -> {
                Map<String, Object> userMap = new HashMap<>();
                userMap.put("id", user.getId());
                userMap.put("username", user.getUsername());
                userMap.put("role", user.getRole());
                userMap.put("enabled", user.isEnabled());
                return userMap;
            })
            .collect(Collectors.toList());
        
        return ResponseEntity.ok(userList);
    }
    
    @GetMapping("/hello")
    public ResponseEntity<String> helloAdmin(Authentication authentication) {
        return ResponseEntity.ok("Hello " + authentication.getName() + "! Vous êtes connecté en tant que ADMIN");
    }
    
    @PostMapping("/create-user")
    public ResponseEntity<?> createUser(@RequestBody Map<String, String> request) {
        try {
            String username = request.get("username");
            String password = request.get("password");
            String role = request.getOrDefault("role", "ROLE_USER");
            
            User user = userService.createUser(username, password, role);
            
            Map<String, Object> response = new HashMap<>();
            response.put("message", "Utilisateur créé avec succès par l'admin");
            response.put("userId", user.getId());
            response.put("username", user.getUsername());
            response.put("role", user.getRole());
            
            return ResponseEntity.ok(response);
            
        } catch (Exception e) {
            return ResponseEntity.badRequest().body("Erreur: " + e.getMessage());
        }
    }
}
```

## 8. Classe principale

### ApiApplication.java
```java
package com.example.api;

import com.example.api.model.User;
import com.example.api.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.CommandLineRunner;
import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;

@SpringBootApplication
public class ApiApplication implements CommandLineRunner {
    
    @Autowired
    private UserService userService;
    
    public static void main(String[] args) {
        SpringApplication.run(ApiApplication.class, args);
    }
    
    @Override
    public void run(String... args) throws Exception {
        // Création de quelques utilisateurs de test au démarrage
        try {
            userService.createUser("user", "password", "ROLE_USER");
            userService.createUser("admin", "admin123", "ROLE_ADMIN");
            userService.createUser("john", "john123", "ROLE_USER");
            
            System.out.println("Utilisateurs de test créés:");
            System.out.println("user/password (ROLE_USER)");
            System.out.println("admin/admin123 (ROLE_ADMIN)");
            System.out.println("john/john123 (ROLE_USER)");
        } catch (Exception e) {
            System.out.println("Utilisateurs déjà existants");
        }
    }
}
```

## 9. Données de test

### data.sql (optionnel - dans src/main/resources)
```sql
INSERT INTO users (username, password, role, enabled) VALUES 
('user', '$2a$10$N.zmdr9k7uOCQb376NoUnuTJ8iAt6Z5EHsM8lE9lBOsl7iKTV6UiC', 'ROLE_USER', true),
('admin', '$2a$10$N.zmdr9k7uOCQb376NoUnuTJ8iAt6Z5EHsM8lE9lBOsl7iKTV6UiC', 'ROLE_ADMIN', true),
('john', '$2a$10$N.zmdr9k7uOCQb376NoUnuTJ8iAt6Z5EHsM8lE9lBOsl7iKTV6UiC', 'ROLE_USER', true);
```

## 10. Test de l'API

### Routes disponibles :

**Sans authentification :**
- `GET /api/public/hello`
- `POST /api/public/register`

**Avec authentification USER :**
- `GET /api/user/profile`
- `GET /api/user/hello`

**Avec authentification ADMIN :**
- `GET /api/admin/users`
- `GET /api/admin/hello`
- `POST /api/admin/create-user`

### Exemples de tests avec curl :

```bash
# Route publique (sans auth)
curl http://localhost:8080/api/public/hello

# Inscription nouveau utilisateur
curl -X POST http://localhost:8080/api/public/register \
  -H "Content-Type: application/json" \
  -d '{"username":"newuser","password":"password123"}'

# Connexion avec Basic Auth (USER)
curl -u user:password http://localhost:8080/api/user/profile

# Connexion avec Basic Auth (ADMIN)
curl -u admin:admin123 http://localhost:8080/api/admin/users

# Créer un utilisateur en tant qu'admin
curl -u admin:admin123 -X POST http://localhost:8080/api/admin/create-user \
  -H "Content-Type: application/json" \
  -d '{"username":"newuser2","password":"pass123","role":"ROLE_USER"}'
```

## Points clés :

1. **Spring Security Basic Auth** - Authentification simple avec username/password
2. **Rôles et autorisations** - Configuration fine des accès par rôle
3. **PasswordEncoder** - Mots de passe cryptés avec BCrypt
4. **UserDetailsService** - Intégration avec la base de données
5. **Pas de JWT** - Utilisation de l'authentification Basic HTTP

Cette approche est idéale pour les APIs internes ou les applications qui n'ont pas besoin de tokens JWT.
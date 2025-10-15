# Cours Complet sur le Développement Web avec Spring Boot et MySQL

## Table des Matières

1. [Introduction à Spring Boot](#introduction)
2. [Configuration de l'Environnement](#configuration)
3. [Architecture d'une Application Spring Boot](#architecture)
4. [Création d'un Projet Spring Boot](#creation-projet)
5. [Connexion à MySQL](#connexion-mysql)
6. [Les Entités JPA](#entites-jpa)
7. [Les Repository Spring Data](#repository)
8. [Les Services](#services)
9. [Les Contrôleurs REST](#controleurs)
10. [Sécurité avec Spring Security](#securite)
11. [Gestion des Erreurs](#gestion-erreurs)
12. [Tests](#tests)
13. [Déploiement](#deploiement)

---

## 1. Introduction à Spring Boot <a name="introduction"></a>

Spring Boot est un framework qui simplifie le développement d'applications Spring en fournissant:
- Configuration automatique
- Serveur embarqué (Tomcat, Jetty)
- Démarrage rapide
- Production-ready features

## 2. Configuration de l'Environnement <a name="configuration"></a>

### Prérequis
- Java JDK 11+
- Maven ou Gradle
- IDE (IntelliJ, Eclipse, VS Code)
- MySQL Server

### Installation
```bash
# Vérifier Java
java -version

# Vérifier Maven
mvn -version
```

## 3. Architecture d'une Application Spring Boot <a name="architecture"></a>

```
src/main/java/
├── Application.java
├── controller/
├── service/
├── repository/
├── entity/
└── config/
```

## 4. Création d'un Projet Spring Boot <a name="creation-projet"></a>

### Via Spring Initializr
Allez sur [start.spring.io](https://start.spring.io/) et sélectionnez:
- Project: Maven
- Language: Java
- Spring Boot: dernière version
- Dependencies: Spring Web, Spring Data JPA, MySQL Driver

### Structure du pom.xml
```xml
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
        <groupId>mysql</groupId>
        <artifactId>mysql-connector-java</artifactId>
        <scope>runtime</scope>
    </dependency>
</dependencies>
```

## 5. Connexion à MySQL <a name="connexion-mysql"></a>

### Configuration dans application.properties
```properties
# application.properties
spring.datasource.url=jdbc:mysql://localhost:3306/ma_base_de_donnees
spring.datasource.username=root
spring.datasource.password=mon_mot_de_passe

spring.jpa.hibernate.ddl-auto=update
spring.jpa.show-sql=true
spring.jpa.properties.hibernate.dialect=org.hibernate.dialect.MySQLDialect
```

### Création de la base de données MySQL
```sql
CREATE DATABASE ma_base_de_donnees;
CREATE USER 'springuser'@'localhost' IDENTIFIED BY 'password';
GRANT ALL ON ma_base_de_donnees.* TO 'springuser'@'localhost';
```

## 6. Les Entités JPA <a name="entites-jpa"></a>

### Exemple d'entité Utilisateur
```java
package com.example.demo.entity;

import javax.persistence.*;
import java.time.LocalDateTime;

@Entity
@Table(name = "utilisateurs")
public class Utilisateur {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false, unique = true, length = 50)
    private String email;
    
    @Column(nullable = false, length = 100)
    private String password;
    
    @Column(name = "prenom", nullable = false, length = 50)
    private String prenom;
    
    @Column(name = "nom", nullable = false, length = 50)
    private String nom;
    
    @Column(name = "date_creation")
    private LocalDateTime dateCreation;
    
    // Constructeurs
    public Utilisateur() {
        this.dateCreation = LocalDateTime.now();
    }
    
    public Utilisateur(String email, String password, String prenom, String nom) {
        this();
        this.email = email;
        this.password = password;
        this.prenom = prenom;
        this.nom = nom;
    }
    
    // Getters et Setters
    public Long getId() { return id; }
    public void setId(Long id) { this.id = id; }
    
    public String getEmail() { return email; }
    public void setEmail(String email) { this.email = email; }
    
    public String getPassword() { return password; }
    public void setPassword(String password) { this.password = password; }
    
    public String getPrenom() { return prenom; }
    public void setPrenom(String prenom) { this.prenom = prenom; }
    
    public String getNom() { return nom; }
    public void setNom(String nom) { this.nom = nom; }
    
    public LocalDateTime getDateCreation() { return dateCreation; }
    public void setDateCreation(LocalDateTime dateCreation) { 
        this.dateCreation = dateCreation; 
    }
}
```

## 7. Les Repository Spring Data <a name="repository"></a>

### Interface Repository
```java
package com.example.demo.repository;

import com.example.demo.entity.Utilisateur;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface UtilisateurRepository extends JpaRepository<Utilisateur, Long> {
    
    // Recherche par email
    Optional<Utilisateur> findByEmail(String email);
    
    // Recherche par nom
    List<Utilisateur> findByNom(String nom);
    
    // Recherche personnalisée
    @Query("SELECT u FROM Utilisateur u WHERE u.prenom LIKE %:prenom%")
    List<Utilisateur> findByPrenomContaining(@Param("prenom") String prenom);
    
    // Vérification d'existence
    boolean existsByEmail(String email);
}
```

## 8. Les Services <a name="services"></a>

### Interface de Service
```java
package com.example.demo.service;

import com.example.demo.entity.Utilisateur;
import java.util.List;
import java.util.Optional;

public interface UtilisateurService {
    
    Utilisateur creerUtilisateur(Utilisateur utilisateur);
    
    List<Utilisateur> getAllUtilisateurs();
    
    Optional<Utilisateur> getUtilisateurById(Long id);
    
    Optional<Utilisateur> getUtilisateurByEmail(String email);
    
    Utilisateur updateUtilisateur(Long id, Utilisateur utilisateur);
    
    void deleteUtilisateur(Long id);
    
    boolean existsByEmail(String email);
}
```

### Implémentation du Service
```java
package com.example.demo.service.impl;

import com.example.demo.entity.Utilisateur;
import com.example.demo.repository.UtilisateurRepository;
import com.example.demo.service.UtilisateurService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;
import java.util.Optional;

@Service
public class UtilisateurServiceImpl implements UtilisateurService {
    
    @Autowired
    private UtilisateurRepository utilisateurRepository;
    
    @Override
    public Utilisateur creerUtilisateur(Utilisateur utilisateur) {
        if (existsByEmail(utilisateur.getEmail())) {
            throw new RuntimeException("Email déjà utilisé");
        }
        return utilisateurRepository.save(utilisateur);
    }
    
    @Override
    public List<Utilisateur> getAllUtilisateurs() {
        return utilisateurRepository.findAll();
    }
    
    @Override
    public Optional<Utilisateur> getUtilisateurById(Long id) {
        return utilisateurRepository.findById(id);
    }
    
    @Override
    public Optional<Utilisateur> getUtilisateurByEmail(String email) {
        return utilisateurRepository.findByEmail(email);
    }
    
    @Override
    public Utilisateur updateUtilisateur(Long id, Utilisateur utilisateurDetails) {
        return utilisateurRepository.findById(id).map(utilisateur -> {
            utilisateur.setPrenom(utilisateurDetails.getPrenom());
            utilisateur.setNom(utilisateurDetails.getNom());
            utilisateur.setEmail(utilisateurDetails.getEmail());
            return utilisateurRepository.save(utilisateur);
        }).orElseThrow(() -> new RuntimeException("Utilisateur non trouvé"));
    }
    
    @Override
    public void deleteUtilisateur(Long id) {
        utilisateurRepository.deleteById(id);
    }
    
    @Override
    public boolean existsByEmail(String email) {
        return utilisateurRepository.existsByEmail(email);
    }
}
```

## 9. Les Contrôleurs REST <a name="controleurs"></a>

### Contrôleur Utilisateur
```java
package com.example.demo.controller;

import com.example.demo.entity.Utilisateur;
import com.example.demo.service.UtilisateurService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Optional;

@RestController
@RequestMapping("/api/utilisateurs")
@CrossOrigin(origins = "http://localhost:3000")
public class UtilisateurController {
    
    @Autowired
    private UtilisateurService utilisateurService;
    
    @PostMapping
    public ResponseEntity<Utilisateur> creerUtilisateur(@RequestBody Utilisateur utilisateur) {
        try {
            Utilisateur nouvelUtilisateur = utilisateurService.creerUtilisateur(utilisateur);
            return new ResponseEntity<>(nouvelUtilisateur, HttpStatus.CREATED);
        } catch (RuntimeException e) {
            return new ResponseEntity<>(null, HttpStatus.BAD_REQUEST);
        }
    }
    
    @GetMapping
    public ResponseEntity<List<Utilisateur>> getAllUtilisateurs() {
        List<Utilisateur> utilisateurs = utilisateurService.getAllUtilisateurs();
        return new ResponseEntity<>(utilisateurs, HttpStatus.OK);
    }
    
    @GetMapping("/{id}")
    public ResponseEntity<Utilisateur> getUtilisateurById(@PathVariable Long id) {
        Optional<Utilisateur> utilisateur = utilisateurService.getUtilisateurById(id);
        return utilisateur.map(value -> new ResponseEntity<>(value, HttpStatus.OK))
                .orElseGet(() -> new ResponseEntity<>(HttpStatus.NOT_FOUND));
    }
    
    @PutMapping("/{id}")
    public ResponseEntity<Utilisateur> updateUtilisateur(@PathVariable Long id, 
                                                        @RequestBody Utilisateur utilisateur) {
        try {
            Utilisateur utilisateurMaj = utilisateurService.updateUtilisateur(id, utilisateur);
            return new ResponseEntity<>(utilisateurMaj, HttpStatus.OK);
        } catch (RuntimeException e) {
            return new ResponseEntity<>(HttpStatus.NOT_FOUND);
        }
    }
    
    @DeleteMapping("/{id}")
    public ResponseEntity<HttpStatus> deleteUtilisateur(@PathVariable Long id) {
        try {
            utilisateurService.deleteUtilisateur(id);
            return new ResponseEntity<>(HttpStatus.NO_CONTENT);
        } catch (Exception e) {
            return new ResponseEntity<>(HttpStatus.INTERNAL_SERVER_ERROR);
        }
    }
}
```

### Classe principale de l'application
```java
package com.example.demo;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;

@SpringBootApplication
public class DemoApplication {
    
    public static void main(String[] args) {
        SpringApplication.run(DemoApplication.class, args);
    }
}
```

## 10. Sécurité avec Spring Security <a name="securite"></a>

### Ajout des dépendances
```xml
<dependency>
    <groupId>org.springframework.boot</groupId>
    <artifactId>spring-boot-starter-security</artifactId>
</dependency>
```

### Configuration de sécurité
```java
package com.example.demo.config;

import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.security.config.annotation.web.builders.HttpSecurity;
import org.springframework.security.config.annotation.web.configuration.EnableWebSecurity;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.security.web.SecurityFilterChain;

@Configuration
@EnableWebSecurity
public class SecurityConfig {
    
    @Bean
    public SecurityFilterChain securityFilterChain(HttpSecurity http) throws Exception {
        http
            .csrf().disable()
            .authorizeRequests()
                .antMatchers("/api/utilisateurs/**").permitAll() // Autoriser sans authentification
                .anyRequest().authenticated()
            .and()
            .httpBasic();
        
        return http.build();
    }
    
    @Bean
    public PasswordEncoder passwordEncoder() {
        return new BCryptPasswordEncoder();
    }
}
```

### Modification du service pour le chiffrement des mots de passe
```java
@Service
public class UtilisateurServiceImpl implements UtilisateurService {
    
    @Autowired
    private PasswordEncoder passwordEncoder;
    
    @Override
    public Utilisateur creerUtilisateur(Utilisateur utilisateur) {
        if (existsByEmail(utilisateur.getEmail())) {
            throw new RuntimeException("Email déjà utilisé");
        }
        // Chiffrer le mot de passe
        utilisateur.setPassword(passwordEncoder.encode(utilisateur.getPassword()));
        return utilisateurRepository.save(utilisateur);
    }
}
```

## 11. Gestion des Erreurs <a name="gestion-erreurs"></a>

### Classe d'erreur personnalisée
```java
package com.example.demo.exception;

import org.springframework.http.HttpStatus;

public class ApiException extends RuntimeException {
    
    private HttpStatus status;
    
    public ApiException(String message, HttpStatus status) {
        super(message);
        this.status = status;
    }
    
    public HttpStatus getStatus() {
        return status;
    }
}
```

### Gestionnaire global des exceptions
```java
package com.example.demo.exception;

import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.ControllerAdvice;
import org.springframework.web.bind.annotation.ExceptionHandler;

@ControllerAdvice
public class GlobalExceptionHandler {
    
    @ExceptionHandler(ApiException.class)
    public ResponseEntity<ErrorResponse> handleApiException(ApiException ex) {
        ErrorResponse error = new ErrorResponse(
            ex.getStatus().value(),
            ex.getMessage(),
            System.currentTimeMillis()
        );
        return new ResponseEntity<>(error, ex.getStatus());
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

class ErrorResponse {
    private int status;
    private String message;
    private long timestamp;
    
    // Constructeurs, getters et setters
}
```

## 12. Tests <a name="tests"></a>

### Test du Repository
```java
package com.example.demo.repository;

import com.example.demo.entity.Utilisateur;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.orm.jpa.DataJpaTest;

import java.util.Optional;

import static org.assertj.core.api.Assertions.assertThat;

@DataJpaTest
public class UtilisateurRepositoryTest {
    
    @Autowired
    private UtilisateurRepository utilisateurRepository;
    
    @Test
    public void testSaveAndFindUtilisateur() {
        Utilisateur utilisateur = new Utilisateur(
            "test@email.com", 
            "password", 
            "Jean", 
            "Dupont"
        );
        
        utilisateurRepository.save(utilisateur);
        
        Optional<Utilisateur> found = utilisateurRepository.findByEmail("test@email.com");
        
        assertThat(found).isPresent();
        assertThat(found.get().getPrenom()).isEqualTo("Jean");
    }
}
```

### Test du Contrôleur
```java
package com.example.demo.controller;

import com.example.demo.entity.Utilisateur;
import com.example.demo.service.UtilisateurService;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.http.MediaType;
import org.springframework.test.web.servlet.MockMvc;

import static org.mockito.ArgumentMatchers.any;
import static org.mockito.Mockito.when;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;

@WebMvcTest(UtilisateurController.class)
public class UtilisateurControllerTest {
    
    @Autowired
    private MockMvc mockMvc;
    
    @MockBean
    private UtilisateurService utilisateurService;
    
    @Test
    public void testCreerUtilisateur() throws Exception {
        Utilisateur utilisateur = new Utilisateur(
            "test@email.com", 
            "password", 
            "Jean", 
            "Dupont"
        );
        
        when(utilisateurService.creerUtilisateur(any(Utilisateur.class)))
            .thenReturn(utilisateur);
        
        mockMvc.perform(post("/api/utilisateurs")
                .contentType(MediaType.APPLICATION_JSON)
                .content("{\"email\":\"test@email.com\",\"password\":\"password\",\"prenom\":\"Jean\",\"nom\":\"Dupont\"}"))
                .andExpect(status().isCreated());
    }
}
```

## 13. Déploiement <a name="deploiement"></a>

### Configuration pour la production
```properties
# application-prod.properties
spring.datasource.url=jdbc:mysql://serveur-mysql:3306/ma_base_prod
spring.datasource.username=user_prod
spring.datasource.password=password_prod

spring.jpa.hibernate.ddl-auto=validate
spring.jpa.show-sql=false

server.port=8080
```

### Fichier Dockerfile
```dockerfile
FROM openjdk:11-jre-slim
VOLUME /tmp
COPY target/demo-0.0.1-SNAPSHOT.jar app.jar
ENTRYPOINT ["java","-Djava.security.egd=file:/dev/./urandom","-jar","/app.jar"]
```

### Docker-compose pour MySQL et l'application
```yaml
version: '3.8'
services:
  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: rootpassword
      MYSQL_DATABASE: ma_base_de_donnees
      MYSQL_USER: springuser
      MYSQL_PASSWORD: password
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql
  
  app:
    build: .
    ports:
      - "8080:8080"
    environment:
      SPRING_DATASOURCE_URL: jdbc:mysql://mysql:3306/ma_base_de_donnees
      SPRING_DATASOURCE_USERNAME: springuser
      SPRING_DATASOURCE_PASSWORD: password
    depends_on:
      - mysql

volumes:
  mysql_data:
```

## Conclusion

Ce cours complet vous a présenté les concepts fondamentaux du développement web avec Spring Boot et MySQL. Vous avez appris à:

1. Configurer un projet Spring Boot
2. Connecter l'application à une base de données MySQL
3. Créer des entités JPA et des repositories
4. Implémenter la couche service et les contrôleurs REST
5. Ajouter la sécurité avec Spring Security
6. Gérer les erreurs et écrire des tests
7. Préparer l'application pour le déploiement

### Prochaines étapes recommandées:
- Apprendre Spring Security avancé (JWT, OAuth2)
- Découvrir Spring Boot Actuator pour le monitoring
- Explorer les microservices avec Spring Cloud
- Apprendre à utiliser WebSocket pour les applications temps réel

N'hésitez pas à pratiquer en créant vos propres applications et à explorer la documentation officielle de Spring Boot pour approfondir vos connaissances.s
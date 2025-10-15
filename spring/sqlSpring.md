# Utilisation de MySQL avec Spring Boot

## Table des Matières

1. [Configuration de MySQL](#configuration)
2. [Entités JPA et Mapping](#entites)
3. [Repository Spring Data](#repository)
4. [Opérations CRUD](#crud)
5. [Relations entre Entités](#relations)
6. [Requêtes Personnalisées](#requetes-personnalisees)
7. [Transactions](#transactions)
8. [Validation des Données](#validation)
9. [Best Practices](#best-practices)
10. [Dépannage](#depannage)

---

## 1. Configuration de MySQL <a name="configuration"></a>

### Ajout des dépendances Maven
```xml
<dependencies>
    <!-- Spring Data JPA -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-data-jpa</artifactId>
    </dependency>
    
    <!-- Driver MySQL -->
    <dependency>
        <groupId>mysql</groupId>
        <artifactId>mysql-connector-java</artifactId>
        <scope>runtime</scope>
    </dependency>
    
    <!-- Validation -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-validation</artifactId>
    </dependency>
</dependencies>
```

### Configuration dans `application.properties`
```properties
# Datasource Configuration
spring.datasource.url=jdbc:mysql://localhost:3306/ma_base_donnees?useSSL=false&serverTimezone=UTC
spring.datasource.username=root
spring.datasource.password=mon_mot_de_passe

# JPA Configuration
spring.jpa.hibernate.ddl-auto=update
spring.jpa.show-sql=true
spring.jpa.properties.hibernate.dialect=org.hibernate.dialect.MySQL8Dialect
spring.jpa.properties.hibernate.format_sql=true

# Autres configurations
spring.jpa.open-in-view=false
spring.datasource.driver-class-name=com.mysql.cj.jdbc.Driver
```

### Configuration dans `application.yml` (alternative)
```yaml
spring:
  datasource:
    url: jdbc:mysql://localhost:3306/ma_base_donnees?useSSL=false&serverTimezone=UTC
    username: root
    password: mon_mot_de_passe
    driver-class-name: com.mysql.cj.jdbc.Driver
  
  jpa:
    hibernate:
      ddl-auto: update
    show-sql: true
    properties:
      hibernate:
        dialect: org.hibernate.dialect.MySQL8Dialect
        format_sql: true
    open-in-view: false
```

### Valeurs pour `ddl-auto`:
- **create** : Crée la base à chaque démarrage
- **update** : Met à jour le schéma
- **create-drop** : Crée et supprime à la fin de la session
- **validate** : Valide le schéma sans modification
- **none** : Désactive la génération automatique

## 2. Entités JPA et Mapping <a name="entites"></a>

### Entité de base
```java
package com.example.entity;

import javax.persistence.*;
import javax.validation.constraints.*;
import java.time.LocalDateTime;

@Entity
@Table(name = "utilisateurs")
public class Utilisateur {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @NotBlank(message = "L'email est obligatoire")
    @Email(message = "Email invalide")
    @Column(nullable = false, unique = true, length = 100)
    private String email;
    
    @NotBlank(message = "Le mot de passe est obligatoire")
    @Size(min = 6, message = "Le mot de passe doit contenir au moins 6 caractères")
    @Column(nullable = false, length = 255)
    private String password;
    
    @NotBlank(message = "Le prénom est obligatoire")
    @Column(name = "prenom", nullable = false, length = 50)
    private String prenom;
    
    @NotBlank(message = "Le nom est obligatoire")
    @Column(name = "nom", nullable = false, length = 50)
    private String nom;
    
    @Column(name = "date_creation")
    private LocalDateTime dateCreation;
    
    @Column(name = "date_modification")
    private LocalDateTime dateModification;
    
    @Enumerated(EnumType.STRING)
    @Column(length = 20)
    private Status status = Status.ACTIF;
    
    // Enum pour le statut
    public enum Status {
        ACTIF, INACTIF, SUSPENDU
    }
    
    // Constructeurs
    public Utilisateur() {
        this.dateCreation = LocalDateTime.now();
    }
    
    @PrePersist
    protected void onCreate() {
        dateCreation = LocalDateTime.now();
        dateModification = LocalDateTime.now();
    }
    
    @PreUpdate
    protected void onUpdate() {
        dateModification = LocalDateTime.now();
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
    
    public LocalDateTime getDateModification() { return dateModification; }
    public void setDateModification(LocalDateTime dateModification) { 
        this.dateModification = dateModification; 
    }
    
    public Status getStatus() { return status; }
    public void setStatus(Status status) { this.status = status; }
}
```

## 3. Repository Spring Data <a name="repository"></a>

### Interface Repository de base
```java
package com.example.repository;

import com.example.entity.Utilisateur;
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
    
    // Recherche par prénom et nom
    List<Utilisateur> findByPrenomAndNom(String prenom, String nom);
    
    // Recherche avec LIKE
    List<Utilisateur> findByNomContainingIgnoreCase(String nom);
    
    // Recherche par statut
    List<Utilisateur> findByStatus(Utilisateur.Status status);
    
    // Requête personnalisée avec JPQL
    @Query("SELECT u FROM Utilisateur u WHERE u.email LIKE %:domain")
    List<Utilisateur> findByEmailDomain(@Param("domain") String domain);
    
    // Requête native SQL
    @Query(value = "SELECT * FROM utilisateurs WHERE date_creation >= :date", 
           nativeQuery = true)
    List<Utilisateur> findSinceDate(@Param("date") LocalDateTime date);
    
    // Vérification d'existence
    boolean existsByEmail(String email);
    
    // Comptage
    long countByStatus(Utilisateur.Status status);
}
```

### Repository avec pagination
```java
public interface UtilisateurRepository extends JpaRepository<Utilisateur, Long> {
    
    Page<Utilisateur> findByStatus(Utilisateur.Status status, Pageable pageable);
    
    List<Utilisateur> findByNomContaining(String nom, Sort sort);
}
```

## 4. Opérations CRUD <a name="crud"></a>

### Service avec opérations CRUD
```java
package com.example.service;

import com.example.entity.Utilisateur;
import com.example.repository.UtilisateurRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.List;
import java.util.Optional;

@Service
@Transactional
public class UtilisateurService {
    
    @Autowired
    private UtilisateurRepository utilisateurRepository;
    
    // Create
    public Utilisateur createUtilisateur(Utilisateur utilisateur) {
        if (utilisateurRepository.existsByEmail(utilisateur.getEmail())) {
            throw new RuntimeException("Email déjà utilisé");
        }
        return utilisateurRepository.save(utilisateur);
    }
    
    // Read
    public List<Utilisateur> getAllUtilisateurs() {
        return utilisateurRepository.findAll();
    }
    
    public Optional<Utilisateur> getUtilisateurById(Long id) {
        return utilisateurRepository.findById(id);
    }
    
    public Optional<Utilisateur> getUtilisateurByEmail(String email) {
        return utilisateurRepository.findByEmail(email);
    }
    
    public Page<Utilisateur> getUtilisateurs(Pageable pageable) {
        return utilisateurRepository.findAll(pageable);
    }
    
    // Update
    public Utilisateur updateUtilisateur(Long id, Utilisateur utilisateurDetails) {
        return utilisateurRepository.findById(id)
            .map(utilisateur -> {
                utilisateur.setPrenom(utilisateurDetails.getPrenom());
                utilisateur.setNom(utilisateurDetails.getNom());
                utilisateur.setEmail(utilisateurDetails.getEmail());
                utilisateur.setStatus(utilisateurDetails.getStatus());
                return utilisateurRepository.save(utilisateur);
            })
            .orElseThrow(() -> new RuntimeException("Utilisateur non trouvé"));
    }
    
    // Delete
    public void deleteUtilisateur(Long id) {
        utilisateurRepository.deleteById(id);
    }
    
    public void deleteUtilisateurByEmail(String email) {
        utilisateurRepository.findByEmail(email)
            .ifPresent(utilisateurRepository::delete);
    }
    
    // Méthodes métier
    public long countActiveUsers() {
        return utilisateurRepository.countByStatus(Utilisateur.Status.ACTIF);
    }
    
    public List<Utilisateur> searchUsers(String keyword) {
        return utilisateurRepository.findByNomContainingIgnoreCase(keyword);
    }
}
```

### Contrôleur REST
```java
package com.example.controller;

import com.example.entity.Utilisateur;
import com.example.service.UtilisateurService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Pageable;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;
import java.util.Optional;

@RestController
@RequestMapping("/api/utilisateurs")
public class UtilisateurController {
    
    @Autowired
    private UtilisateurService utilisateurService;
    
    @PostMapping
    public ResponseEntity<Utilisateur> createUtilisateur(
            @Valid @RequestBody Utilisateur utilisateur) {
        Utilisateur created = utilisateurService.createUtilisateur(utilisateur);
        return ResponseEntity.ok(created);
    }
    
    @GetMapping
    public ResponseEntity<List<Utilisateur>> getAllUtilisateurs() {
        List<Utilisateur> utilisateurs = utilisateurService.getAllUtilisateurs();
        return ResponseEntity.ok(utilisateurs);
    }
    
    @GetMapping("/{id}")
    public ResponseEntity<Utilisateur> getUtilisateurById(@PathVariable Long id) {
        Optional<Utilisateur> utilisateur = utilisateurService.getUtilisateurById(id);
        return utilisateur.map(ResponseEntity::ok)
                .orElse(ResponseEntity.notFound().build());
    }
    
    @GetMapping("/search")
    public ResponseEntity<List<Utilisateur>> searchUtilisateurs(
            @RequestParam String keyword) {
        List<Utilisateur> utilisateurs = utilisateurService.searchUsers(keyword);
        return ResponseEntity.ok(utilisateurs);
    }
    
    @GetMapping("/paged")
    public ResponseEntity<Page<Utilisateur>> getUtilisateursPaged(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "nom") String sortBy) {
        
        Pageable pageable = PageRequest.of(page, size, Sort.by(sortBy));
        Page<Utilisateur> utilisateurs = utilisateurService.getUtilisateurs(pageable);
        return ResponseEntity.ok(utilisateurs);
    }
    
    @PutMapping("/{id}")
    public ResponseEntity<Utilisateur> updateUtilisateur(
            @PathVariable Long id, 
            @Valid @RequestBody Utilisateur utilisateur) {
        
        try {
            Utilisateur updated = utilisateurService.updateUtilisateur(id, utilisateur);
            return ResponseEntity.ok(updated);
        } catch (RuntimeException e) {
            return ResponseEntity.notFound().build();
        }
    }
    
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> deleteUtilisateur(@PathVariable Long id) {
        utilisateurService.deleteUtilisateur(id);
        return ResponseEntity.noContent().build();
    }
}
```

## 5. Relations entre Entités <a name="relations"></a>

### Relation OneToMany
```java
@Entity
@Table(name = "commandes")
public class Commande {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @ManyToOne
    @JoinColumn(name = "utilisateur_id", nullable = false)
    private Utilisateur utilisateur;
    
    @OneToMany(mappedBy = "commande", cascade = CascadeType.ALL, orphanRemoval = true)
    private List<LigneCommande> lignesCommande;
    
    // autres champs...
}

@Entity
@Table(name = "lignes_commande")
public class LigneCommande {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @ManyToOne
    @JoinColumn(name = "commande_id", nullable = false)
    private Commande commande;
    
    @ManyToOne
    @JoinColumn(name = "produit_id", nullable = false)
    private Produit produit;
    
    // autres champs...
}
```

### Relation ManyToMany
```java
@Entity
@Table(name = "produits")
public class Produit {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @ManyToMany
    @JoinTable(
        name = "produit_categorie",
        joinColumns = @JoinColumn(name = "produit_id"),
        inverseJoinColumns = @JoinColumn(name = "categorie_id")
    )
    private Set<Categorie> categories;
    
    // autres champs...
}
```

## 6. Requêtes Personnalisées <a name="requetes-personnalisees"></a>

### Repository avec requêtes complexes
```java
public interface CommandeRepository extends JpaRepository<Commande, Long> {
    
    // Jointure implicite
    @Query("SELECT c FROM Commande c WHERE c.utilisateur.email = :email")
    List<Commande> findByUserEmail(@Param("email") String email);
    
    // Jointure explicite
    @Query("SELECT c FROM Commande c JOIN c.utilisateur u WHERE u.status = :status")
    List<Commande> findByUserStatus(@Param("status") Utilisateur.Status status);
    
    // Projection DTO
    @Query("SELECT new com.example.dto.CommandeInfo(c.id, c.dateCreation, u.nom, u.prenom) " +
           "FROM Commande c JOIN c.utilisateur u")
    List<CommandeInfo> findCommandeInfos();
    
    // Requête native avec projection
    @Query(value = """
        SELECT c.id, c.date_creation, u.nom, u.prenom 
        FROM commandes c 
        JOIN utilisateurs u ON c.utilisateur_id = u.id 
        WHERE u.status = :status
        """, nativeQuery = true)
    List<Object[]> findNativeCommandeInfos(@Param("status") String status);
}
```

## 7. Transactions <a name="transactions"></a>

### Service avec gestion transactionnelle
```java
@Service
@Transactional
public class CommandeService {
    
    @Autowired
    private CommandeRepository commandeRepository;
    
    @Autowired
    private ProduitRepository produitRepository;
    
    @Transactional(rollbackFor = Exception.class)
    public Commande creerCommande(Commande commande) {
        // Vérifier le stock pour chaque produit
        for (LigneCommande ligne : commande.getLignesCommande()) {
            Produit produit = ligne.getProduit();
            if (produit.getStock() < ligne.getQuantite()) {
                throw new RuntimeException("Stock insuffisant pour: " + produit.getNom());
            }
            produit.setStock(produit.getStock() - ligne.getQuantite());
            produitRepository.save(produit);
        }
        
        return commandeRepository.save(commande);
    }
}
```

## 8. Validation des Données <a name="validation"></a>

### DTO avec validation
```java
public class CreateUtilisateurRequest {
    
    @NotBlank(message = "L'email est obligatoire")
    @Email(message = "Email invalide")
    private String email;
    
    @NotBlank(message = "Le mot de passe est obligatoire")
    @Size(min = 6, message = "Le mot de passe doit contenir au moins 6 caractères")
    private String password;
    
    @NotBlank(message = "Le prénom est obligatoire")
    @Size(max = 50, message = "Le prénom ne peut pas dépasser 50 caractères")
    private String prenom;
    
    @NotBlank(message = "Le nom est obligatoire")
    @Size(max = 50, message = "Le nom ne peut pas dépasser 50 caractères")
    private String nom;
    
    // Getters et Setters
}
```

## 9. Best Practices <a name="best-practices"></a>

### Configuration de la connexion
```properties
# Pool de connexions HikariCP (recommandé)
spring.datasource.hikari.connection-timeout=20000
spring.datasource.hikari.maximum-pool-size=10
spring.datasource.hikari.minimum-idle=5
spring.datasource.hikari.idle-timeout=300000
spring.datasource.hikari.max-lifetime=1800000
```

### Logging SQL détaillé
```properties
# Logging SQL
logging.level.org.hibernate.SQL=DEBUG
logging.level.org.hibernate.type.descriptor.sql.BasicBinder=TRACE
logging.level.org.springframework.transaction=DEBUG
```

### Configuration pour différents environnements
```properties
# application-dev.properties
spring.jpa.hibernate.ddl-auto=create
spring.jpa.show-sql=true

# application-prod.properties
spring.jpa.hibernate.ddl-auto=validate
spring.jpa.show-sql=false
```

## 10. Dépannage <a name="depannage"></a>

### Problèmes courants et solutions

**Problème :** `Communications link failure`
**Solution :** Vérifier que MySQL est démarré et accessible

**Problème :** `Access denied for user`
**Solution :** Vérifier les identifiants dans application.properties

**Problème :** `Unknown database`
**Solution :** Créer la base de données manuellement

**Problème :** `Table doesn't exist`
**Solution :** Vérifier la valeur de `ddl-auto`

### Script SQL de création de base
```sql
CREATE DATABASE ma_base_donnees CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'springuser'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON ma_base_donnees.* TO 'springuser'@'localhost';
FLUSH PRIVILEGES;
```

## Exemple Complet d'Application

### Structure du projet
```
src/
├── main/
│   ├── java/
│   │   └── com/example/
│   │       ├── Application.java
│   │       ├── entity/
│   │       ├── repository/
│   │       ├── service/
│   │       └── controller/
│   └── resources/
│       └── application.properties
```

### Classe principale
```java
package com.example;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;

@SpringBootApplication
public class Application {
    public static void main(String[] args) {
        SpringApplication.run(Application.class, args);
    }
}
```

## Conclusion

Ce guide complet vous a montré comment :

1. **Configurer MySQL** avec Spring Boot
2. **Créer des entités JPA** avec le mapping approprié
3. **Utiliser Spring Data JPA** pour les opérations CRUD
4. **Gérer les relations** entre entités
5. **Écrire des requêtes personnalisées**
6. **Gérer les transactions**
7. **Valider les données**
8. **Appliquer les best practices**

Avec ces connaissances, vous pouvez maintenant développer des applications Spring Boot robustes avec MySQL comme base de données.
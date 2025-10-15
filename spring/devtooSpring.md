Voici comment installer Spring Boot DevTools comme dépendance dans votre projet Spring Boot existant :

## 1. Pour Maven : Ajouter dans `pom.xml`

```xml
<dependencies>
    <!-- Vos autres dépendances existantes -->
    
    <!-- Spring Boot DevTools -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-devtools</artifactId>
        <scope>runtime</scope>
        <optional>true</optional>
    </dependency>
</dependencies>
```

## 2. Pour Gradle : Ajouter dans `build.gradle`

```gradle
dependencies {
    // Vos autres dépendances existantes
    
    // Spring Boot DevTools
    developmentOnly 'org.springframework.boot:spring-boot-devtools'
}
```

## 3. Recharger les dépendances

### Pour Maven :
```bash
mvn clean install
```

### Ou depuis l'IDE :
- **Eclipse/STS** : Clic droit sur le projet → Maven → Update Project
- **IntelliJ** : 
  - Ouvrir le panneau Maven
  - Cliquer sur l'icône "Reimport All Maven Projects"
  - Ou : File → Invalid Caches and Restart

## 4. Configuration recommandée (optionnelle)

Dans `src/main/resources/application.properties` :
```properties
# Désactiver le reload sur le changement de vue (optionnel)
spring.devtools.restart.exclude=static/**,public/**

# Activer le live reload (activé par défaut)
spring.devtools.livereload.enabled=true

# Exclure certains fichiers du restart
spring.devtools.restart.exclude=logs/**,temp/**
```

Ou dans `application.yml` :
```yaml
spring:
  devtools:
    restart:
      enabled: true
      exclude: static/**,public/**
    livereload:
      enabled: true
```

## 5. Configuration pour IntelliJ IDEA

Pour que DevTools fonctionne correctement dans IntelliJ :

1. **Activer la compilation automatique** :
   - File → Settings → Build, Execution, Deployment → Compiler
   - Cochez "Build project automatically"

2. **Permettre les compilations automatiques en cours d'exécution** :
   - Ctrl+Shift+A (Find Action)
   - Tapez "Registry"
   - Cherchez et cochez `compiler.automake.allow.when.app.running`

## 6. Fonctionnalités de DevTools

Une fois installé, DevTools offre :

- **Redémarrage automatique** quand vous modifiez du code
- **LiveReload** pour rafraîchir automatiquement le navigateur
- **Configuration par défaut property** pour le développement
- **Cache désactivé** des templates (Thymeleaf, FreeMarker, etc.)

## 7. Vérification de l'installation

Lancez votre application et vous devriez voir dans les logs :
```
... DevTools property defaults active ...
... Located DevTools remote restart server on port ...
```

## 8. Pour le mode production

DevTools est automatiquement désactivé quand vous packagez votre application avec :
```bash
mvn clean package
```

La dépendance a le scope `runtime` et `optional=true` pour qu'elle ne soit pas incluse dans le JAR final.

## 9. Test

1. Modifiez un fichier Java
2. Sauvegardez
3. L'application devrait redémarrer automatiquement

Spring Boot DevTools va considérablement améliorer votre expérience de développement avec des rechargements automatiques rapides !
Remove-Item Alias:curl -Force   cette commende permettait de faire quelque chose sur curl
# Cours sur cURL

## Table des matières
1. [Introduction à cURL](#introduction)
2. [Installation et vérification](#installation)
3. [Syntaxe de base](#syntaxe)
4. [Les méthodes HTTP](#methodes-http)
5. [Les en-têtes HTTP](#entetes)
6. [Envoi de données](#envoi-donnees)
7. [Gestion de l'authentification](#authentification)
8. [Gestion des cookies](#cookies)
9. [Options utiles](#options-utiles)
10. [Scripts pratiques](#scripts-pratiques)

## 1. Introduction à cURL {#introduction}

cURL (Client URL) est un outil en ligne de commande et une bibliothèque logicielle pour transférer des données avec des URLs. Il supporte de nombreux protocoles :
- HTTP/HTTPS
- FTP/FTPS
- SCP/SFTP
- LDAP/LDAPS
- Et bien d'autres...

**Utilisations courantes :**
- Tester des APIs REST
- Télécharger des fichiers
- Automatiser des requêtes web
- Déboguer des services web

## 2. Installation et vérification {#installation}

### Vérifier si cURL est installé
```bash
curl --version
```

### Installation sur différentes plateformes

**Ubuntu/Debian :**
```bash
sudo apt update
sudo apt install curl
```

**CentOS/RHEL :**
```bash
sudo yum install curl
# ou pour les versions récentes
sudo dnf install curl
```

**macOS :**
```bash
# Généralement préinstallé
# Sinon avec Homebrew :
brew install curl
```

**Windows :**
- Télécharger depuis https://curl.se/windows/
- Ou utiliser WSL (Windows Subsystem for Linux)

## 3. Syntaxe de base {#syntaxe}

La syntaxe générale de cURL :
```bash
curl [options] [URL]
```

### Exemple simple
```bash
# Récupérer le contenu d'une page web
curl https://www.example.com

# Sauvegarder le résultat dans un fichier
curl -o page.html https://www.example.com

# Suivre les redirections
curl -L https://www.example.com
```

## 4. Les méthodes HTTP {#methodes-http}

### GET (méthode par défaut)
```bash
curl https://api.example.com/users
```

### POST
```bash
curl -X POST https://api.example.com/users
```

### PUT
```bash
curl -X PUT https://api.example.com/users/1
```

### DELETE
```bash
curl -X DELETE https://api.example.com/users/1
```

### PATCH
```bash
curl -X PATCH https://api.example.com/users/1
```

## 5. Les en-têtes HTTP {#entetes}

### Ajouter des en-têtes personnalisés
```bash
curl -H "Content-Type: application/json" \
     -H "Authorization: Bearer token123" \
     https://api.example.com/data
```

### Afficher les en-têtes de réponse
```bash
# Afficher seulement les en-têtes
curl -I https://www.example.com

# Afficher les en-têtes et le corps
curl -i https://www.example.com

# Afficher tous les détails de la communication
curl -v https://www.example.com
```

## 6. Envoi de données {#envoi-donnees}

### Données de formulaire (application/x-www-form-urlencoded)
```bash
curl -X POST \
     -d "username=john" \
     -d "password=doe" \
     https://api.example.com/login
```

### Données JSON
```bash
curl -X POST \
     -H "Content-Type: application/json" \
     -d '{"username":"john","password":"doe"}' \
     https://api.example.com/login
```

### Envoyer un fichier JSON
```bash
curl -X POST \
     -H "Content-Type: application/json" \
     -d @data.json \
     https://api.example.com/users
```

### Upload de fichier
```bash
# Formulaire avec fichier
curl -X POST \
     -F "file=@document.pdf" \
     -F "description=Mon document" \
     https://api.example.com/upload
```

## 7. Gestion de l'authentification {#authentification}

### Authentification Basique
```bash
curl -u username:password https://api.example.com/protected
```

### Authentification par token Bearer
```bash
curl -H "Authorization: Bearer votre_token_ici" \
     https://api.example.com/protected
```

### Authentification par clé API
```bash
curl -H "X-API-Key: votre_cle_api" \
     https://api.example.com/data
```

## 8. Gestion des cookies {#cookies}

### Sauvegarder les cookies dans un fichier
```bash
curl -c cookies.txt https://www.example.com/login
```

### Charger les cookies depuis un fichier
```bash
curl -b cookies.txt https://www.example.com/dashboard
```

### Envoyer des cookies spécifiques
```bash
curl -b "session=abc123; user=john" https://www.example.com
```

## 9. Options utiles {#options-utiles}

### Contrôler le timeout
```bash
# Timeout de connexion (secondes)
curl --connect-timeout 30 https://example.com

# Timeout maximum de la requête
curl --max-time 60 https://example.com
```

### Gérer les redirections
```bash
# Suivre les redirections (maximum 10 par défaut)
curl -L https://example.com

# Limiter le nombre de redirections
curl -L --max-redirs 5 https://example.com
```

### Ignorer la vérification SSL (déconseillé en production)
```bash
curl -k https://example.com
```

### Afficher seulement les erreurs
```bash
curl -s -S https://example.com
# -s : silent mode
# -S : show errors
```

### Télécharger un fichier
```bash
# Télécharger avec le nom original
curl -O https://example.com/file.zip

# Télécharger avec un nom spécifique
curl -o mon_fichier.zip https://example.com/file.zip

# Reprendre un téléchargement interrompu
curl -C - -O https://example.com/large-file.zip
```

## 10. Scripts pratiques {#scripts-pratiques}

### Test d'API REST complète
```bash
#!/bin/bash

BASE_URL="https://jsonplaceholder.typicode.com"

echo "=== TEST COMPLET API ==="

echo "1. GET tous les posts"
curl -s -H "Accept: application/json" "${BASE_URL}/posts" | jq '.[0:2]'

echo -e "\n2. GET un post spécifique"
curl -s -H "Accept: application/json" "${BASE_URL}/posts/1" | jq '.'

echo -e "\n3. POST créer un nouveau post"
curl -s -X POST \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mon titre",
    "body": "Mon contenu",
    "userId": 1
  }' \
  "${BASE_URL}/posts" | jq '.'

echo -e "\n4. PUT modifier un post"
curl -s -X PUT \
  -H "Content-Type: application/json" \
  -d '{
    "id": 1,
    "title": "Titre modifié",
    "body": "Contenu modifié",
    "userId": 1
  }' \
  "${BASE_URL}/posts/1" | jq '.'

echo -e "\n5. DELETE supprimer un post"
curl -s -X DELETE "${BASE_URL}/posts/1"
echo -e "\nStatut: $?"
```

### Surveillance de site web
```bash
#!/bin/bash

URL="https://www.example.com"
LOG_FILE="site_monitor.log"

while true; do
    TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')
    
    # Vérifier la disponibilité
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$URL")
    
    if [ "$HTTP_CODE" -eq 200 ]; then
        STATUS="OK"
    else
        STATUS="ERREUR"
    fi
    
    echo "[$TIMESTAMP] $URL - HTTP $HTTP_CODE - $STATUS" >> "$LOG_FILE"
    
    # Attendre 1 minute
    sleep 60
done
```

### Téléchargement multiple
```bash
#!/bin/bash

# Liste des fichiers à télécharger
FILES=(
    "https://example.com/file1.pdf"
    "https://example.com/file2.pdf"
    "https://example.com/file3.pdf"
)

for FILE_URL in "${FILES[@]}"; do
    FILENAME=$(basename "$FILE_URL")
    echo "Téléchargement de $FILENAME..."
    
    curl -O "$FILE_URL"
    
    if [ $? -eq 0 ]; then
        echo "✓ $FILENAME téléchargé avec succès"
    else
        echo "✗ Erreur lors du téléchargement de $FILENAME"
    fi
done
```

### Test de performance
```bash
#!/bin/bash

URL="https://www.example.com"
ITERATIONS=10
TOTAL_TIME=0

echo "Test de performance pour: $URL"
echo "Nombre d'itérations: $ITERATIONS"
echo "----------------------------------------"

for i in $(seq 1 $ITERATIONS); do
    TIME_TAKEN=$(curl -s -o /dev/null -w "%{time_total}" "$URL")
    TOTAL_TIME=$(echo "$TOTAL_TIME + $TIME_TAKEN" | bc)
    echo "Requête $i: ${TIME_TAKEN}s"
done

AVERAGE_TIME=$(echo "scale=3; $TOTAL_TIME / $ITERATIONS" | bc)
echo "----------------------------------------"
echo "Temps moyen: ${AVERAGE_TIME}s"
```

## Bonnes pratiques

1. **Toujours utiliser HTTPS** quand c'est possible
2. **Valider les certificats SSL** en production
3. **Utiliser des timeouts** appropriés
4. **Gérer les erreurs** dans les scripts
5. **Ne pas exposer les credentials** dans les scripts
6. **Utiliser des variables d'environnement** pour les données sensibles
7. **Tester avec -v** pour le débogage

## Ressources supplémentaires

- [Documentation officielle cURL](https://curl.se/docs/)
- [Manuel cURL](https://curl.se/docs/manpage.html)
- [Everything cURL](https://everything.curl.dev/)

Ce cours couvre les aspects essentiels de cURL pour commencer à l'utiliser efficacement. La pratique régulière est recommandée pour maîtriser cet outil puissant.
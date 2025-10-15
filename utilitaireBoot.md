// Les bordures
Bootstrap 5 propose plusieurs classes utilitaires pour gérer les **bordures** des éléments. Ces classes permettent de définir l'apparence des bordures rapidement sans avoir à écrire de CSS personnalisé.

Voici les principales classes utilitaires pour la gestion des bordures dans **Bootstrap 5** :

### 1. **Classes pour les bordures générales**
- **`.border`** : Applique une bordure par défaut (1px solide de couleur noire).
- **`.border-0`** : Supprime toutes les bordures (ajoute `border-width: 0`).
- **`.border-1`** : Applique une bordure de 1px.
- **`.border-2`** : Applique une bordure de 2px.
- **`.border-3`** : Applique une bordure de 3px.
  
### 2. **Classes pour les bordures de couleurs**
Bootstrap 5 propose également des classes utilitaires pour définir la couleur des bordures. Ces classes utilisent le système de couleurs de Bootstrap (par exemple, `.border-primary`, `.border-secondary`, etc.).

- **`.border-*`** : Remplace `*` par une couleur spécifique :
  - `.border-primary`
  - `.border-secondary`
  - `.border-success`
  - `.border-danger`
  - `.border-warning`
  - `.border-info`
  - `.border-light`
  - `.border-dark`
  - `.border-white`
  - `.border-transparent` : Pour une bordure transparente.

### 3. **Classes pour les bordures spécifiques (haut, bas, gauche, droite)**
- **`.border-top`** : Applique une bordure uniquement sur le haut de l'élément.
- **`.border-end`** : Applique une bordure uniquement sur la droite (note : dans Bootstrap 5, `end` remplace `right` pour mieux supporter les langues RTL).
- **`.border-bottom`** : Applique une bordure uniquement sur le bas de l'élément.
- **`.border-start`** : Applique une bordure uniquement sur la gauche (note : dans Bootstrap 5, `start` remplace `left` pour mieux supporter les langues RTL).
  
### 4. **Classes pour les bordures arrondies (bordures avec rayon)**
Bootstrap 5 offre plusieurs classes pour gérer les bordures avec des coins arrondis :
- **`.rounded`** : Arrondit tous les coins de l'élément (utilise un rayon par défaut).
- **`.rounded-sm`** : Applique un rayon plus petit aux coins.
- **`.rounded-lg`** : Applique un rayon plus grand aux coins.
- **`.rounded-circle`** : Applique un rayon suffisant pour transformer un élément en cercle (utile pour les images).
- **`.rounded-pill`** : Applique un rayon de bordure pour obtenir des bords arrondis sous forme de pilule (utile pour les boutons).
- **`.rounded-0`** : Supprime tout arrondi (les coins deviennent angulaires).

### 5. **Classes pour la bordure d'un élément spécifique dans une direction**
- **`.border-top-0`** : Supprime la bordure en haut.
- **`.border-end-0`** : Supprime la bordure à droite.
- **`.border-bottom-0`** : Supprime la bordure en bas.
- **`.border-start-0`** : Supprime la bordure à gauche.

### 6. **Autres classes utilitaires associées aux bordures**
- **`.border-transparent`** : Applique une bordure invisible (utile pour masquer temporairement une bordure).
- **`.border-opacity-*`** : Permet de gérer l'opacité des bordures (par exemple `.border-opacity-25`, `.border-opacity-50`, `.border-opacity-75`, `.border-opacity-100`).

### Exemple d'utilisation des bordures :

```html
<!-- Bordure simple -->
<div class="border p-3">Contenu avec bordure</div>

<!-- Bordure de couleur -->
<div class="border border-primary p-3">Contenu avec bordure bleue</div>

<!-- Bordure spécifique sur le haut -->
<div class="border-top p-3">Contenu avec bordure uniquement en haut</div>

<!-- Bordure arrondie -->
<div class="border rounded p-3">Contenu avec coins arrondis</div>

<!-- Bordure spécifique à un côté -->
<div class="border-start p-3">Contenu avec bordure à gauche</div>

<!-- Bordure transparente -->
<div class="border border-transparent p-3">Contenu avec bordure transparente</div>

<!-- Bordure avec rayon de pillule -->
<div class="border rounded-pill p-3">Contenu avec bordure de type pilule</div>
```

### Conclusion
Les classes utilitaires de **Bootstrap 5** pour les bordures sont très puissantes et permettent une gestion rapide et flexible des bordures. Que vous ayez besoin d'appliquer des bordures à des côtés spécifiques, d'ajuster l'épaisseur ou la couleur, ou d'ajouter des bordures arrondies, ces classes vous offrent une grande variété d'options sans nécessiter de CSS personnalisé.

// Largeur

En Bootstrap 5, pour gérer la largeur des éléments, tu peux utiliser plusieurs classes utilitaires qui te permettent de définir facilement la largeur d'un élément. Voici quelques-unes des classes les plus utilisées :

### 1. **Classes de largeur fixes :**
   - `.w-25` : définit la largeur à 25 %.
   - `.w-50` : définit la largeur à 50 %.
   - `.w-75` : définit la largeur à 75 %.
   - `.w-100` : définit la largeur à 100 %.

### 2. **Classes de largeur avec `vw` (viewport width) :**
   - `.w-25vw` : définit la largeur à 25% de la largeur de la fenêtre du navigateur.
   - `.w-50vw` : définit la largeur à 50% de la largeur de la fenêtre du navigateur.
   - `.w-75vw` : définit la largeur à 75% de la largeur de la fenêtre du navigateur.
   - `.w-100vw` : définit la largeur à 100% de la largeur de la fenêtre du navigateur.

### 3. **Classes de largeur responsive (avec breakpoints) :**
   Pour ajuster la largeur en fonction de la taille de l'écran, tu peux utiliser les classes de grille de Bootstrap et ajouter des préfixes comme `sm`, `md`, `lg`, `xl` ou `xxl`. Par exemple :
   - `.w-sm-50` : largeur de 50 % sur les écrans petits (`sm` et plus).
   - `.w-md-75` : largeur de 75 % sur les écrans moyens (`md` et plus).
   - `.w-lg-100` : largeur de 100 % sur les écrans larges (`lg` et plus).

### 4. **Classes de largeur auto :**
   - `.w-auto` : permet à l'élément de prendre la largeur de son contenu.

### 5. **Classes de largeur avec `max-width` :**
   - `.mw-100` : limite la largeur de l'élément à 100 % de son parent.
   - `.mw-75`, `.mw-50`, `.mw-25` : limite la largeur à 75%, 50% ou 25% respectivement.

### Exemples d'utilisation :
```html
<div class="w-50">50% width</div>
<div class="w-100">100% width</div>
<div class="w-auto">Auto width</div>
<div class="w-sm-50 w-md-25">50% width sur petits écrans, 25% sur écrans moyens et plus grands</div>
```

Ces classes te permettent de gérer facilement la largeur des éléments dans ton projet sans avoir à écrire de CSS personnalisé.


// HAUTEUR
Bootstrap 5 propose plusieurs classes utilitaires pour gérer la hauteur des éléments. Ces classes permettent de définir la hauteur d'un élément de manière responsive et flexible. Voici les principales classes utilitaires pour gérer la hauteur :

### Classes pour la hauteur fixe
- `.h-25` : Définit la hauteur à 25% de la hauteur du parent.
- `.h-50` : Définit la hauteur à 50% de la hauteur du parent.
- `.h-75` : Définit la hauteur à 75% de la hauteur du parent.
- `.h-100` : Définit la hauteur à 100% de la hauteur du parent.
- `.h-auto` : Définit la hauteur automatique en fonction du contenu.
- `.vh-100` : Définit la hauteur à 100% de la hauteur de la fenêtre (viewport height).

### Classes pour la hauteur maximale
- `.mh-100` : Définit la hauteur maximale à 100% de la hauteur du parent.

### Classes pour la hauteur minimale
- `.min-vh-100` : Définit la hauteur minimale à 100% de la hauteur de la fenêtre (viewport height).

### Classes responsives
Bootstrap 5 permet également d'appliquer ces classes de manière responsive en utilisant les breakpoints. Par exemple :
- `.h-sm-50` : Définit la hauteur à 50% sur les écrans small (≥576px) et plus grands.
- `.h-md-75` : Définit la hauteur à 75% sur les écrans medium (≥768px) et plus grands.
- `.h-lg-100` : Définit la hauteur à 100% sur les écrans large (≥992px) et plus grands.
- `.h-xl-auto` : Définit la hauteur automatique sur les écrans extra large (≥1200px) et plus grands.

### Exemples d'utilisation
```html
<div class="h-25 bg-primary">Hauteur 25%</div>
<div class="h-50 bg-success">Hauteur 50%</div>
<div class="h-75 bg-warning">Hauteur 75%</div>
<div class="h-100 bg-danger">Hauteur 100%</div>
<div class="vh-100 bg-info">Hauteur 100% de la fenêtre</div>
<div class="min-vh-100 bg-light">Hauteur minimale 100% de la fenêtre</div>
```

### Utilisation avec les breakpoints
```html
<div class="h-50 h-md-75 h-lg-100 bg-secondary">
  Hauteur 50% par défaut, 75% sur medium, 100% sur large
</div>
```

Ces classes utilitaires permettent de gérer facilement la hauteur des éléments dans vos projets Bootstrap 5, tout en offrant une grande flexibilité pour les différentes tailles d'écran.


// espacement
Bootstrap 5 propose un ensemble de classes utilitaires pour gérer l'espacement (marges et paddings) de manière simple et efficace. Ces classes permettent de contrôler les marges et les paddings sur les quatre côtés d'un élément (haut, droite, bas, gauche), ou de manière individuelle. Elles sont également responsives, ce qui signifie que vous pouvez appliquer des espacements différents en fonction de la taille de l'écran.

---

### Structure des classes utilitaires d'espacement
Les classes utilitaires d'espacement suivent cette structure :

```
{propriété}{côté}-{taille}
```

- **Propriété** :
  - `m` : pour les **marges** (margin).
  - `p` : pour les **paddings** (padding).

- **Côté** :
  - `t` : pour le **haut** (top).
  - `b` : pour le **bas** (bottom).
  - `s` : pour la **gauche** (start, left en LTR).
  - `e` : pour la **droite** (end, right en LTR).
  - `x` : pour les côtés **gauche et droite** (horizontal).
  - `y` : pour les côtés **haut et bas** (vertical).
  - (vide) : pour les **quatre côtés**.

- **Taille** :
  - `0` : pas d'espacement (0).
  - `1` : 0.25rem (4px par défaut).
  - `2` : 0.5rem (8px par défaut).
  - `3` : 1rem (16px par défaut).
  - `4` : 1.5rem (24px par défaut).
  - `5` : 3rem (48px par défaut).
  - `auto` : espacement automatique (souvent utilisé pour centrer des éléments).

---

### Exemples de classes utilitaires

#### Marges
- `.m-3` : marge de 1rem sur les quatre côtés.
- `.mt-2` : marge de 0.5rem en haut.
- `.mb-4` : marge de 1.5rem en bas.
- `.ms-1` : marge de 0.25rem à gauche.
- `.me-5` : marge de 3rem à droite.
- `.mx-auto` : marge automatique à gauche et à droite (centrage horizontal).
- `.my-3` : marge de 1rem en haut et en bas.

#### Paddings
- `.p-2` : padding de 0.5rem sur les quatre côtés.
- `.pt-3` : padding de 1rem en haut.
- `.pb-1` : padding de 0.25rem en bas.
- `.ps-4` : padding de 1.5rem à gauche.
- `.pe-0` : pas de padding à droite.
- `.px-2` : padding de 0.5rem à gauche et à droite.
- `.py-5` : padding de 3rem en haut et en bas.

---

### Classes responsives
Vous pouvez appliquer des espacements différents en fonction des breakpoints de Bootstrap en ajoutant un préfixe de breakpoint (`sm`, `md`, `lg`, `xl`, `xxl`). Par exemple :

- `.mt-md-3` : marge de 1rem en haut sur les écrans medium (≥768px) et plus grands.
- `.px-lg-4` : padding de 1.5rem à gauche et à droite sur les écrans large (≥992px) et plus grands.
- `.mx-sm-auto` : marge automatique à gauche et à droite sur les écrans small (≥576px) et plus grands.

---

### Exemples pratiques

#### Centrer un élément horizontalement
```html
<div class="mx-auto" style="width: 50%;">
  Cet élément est centré horizontalement.
</div>
```

#### Ajouter un espacement autour d'un élément
```html
<div class="m-3 p-2 bg-light">
  Cet élément a une marge de 1rem et un padding de 0.5rem.
</div>
```

#### Espacement responsive
```html
<div class="mt-2 mt-md-4 mt-lg-5">
  Cet élément a une marge en haut qui varie selon la taille de l'écran.
</div>
```

---

### Récapitulatif des tailles
| Classe | Taille (rem) | Taille (px) |
|--------|--------------|-------------|
| `.m-0` ou `.p-0` | 0 | 0 |
| `.m-1` ou `.p-1` | 0.25rem | 4px |
| `.m-2` ou `.p-2` | 0.5rem | 8px |
| `.m-3` ou `.p-3` | 1rem | 16px |
| `.m-4` ou `.p-4` | 1.5rem | 24px |
| `.m-5` ou `.p-5` | 3rem | 48px |

---

Ces classes utilitaires sont très pratiques pour gérer rapidement et efficacement l'espacement dans vos projets Bootstrap 5, tout en restant responsive.


// Shadows
Bootstrap 5 propose des classes utilitaires pour gérer les ombres des éléments de manière simple et efficace. Ces classes permettent d'appliquer des ombres prédéfinies ou de supprimer une ombre existante. Voici les principales classes utilitaires pour gérer les ombres :

---

### Classes utilitaires pour les ombres

1. **Ombre régulière** :
   - `.shadow-sm` : Applique une petite ombre légère.
   - `.shadow` : Applique une ombre standard.
   - `.shadow-lg` : Applique une grande ombre plus prononcée.

2. **Supprimer une ombre** :
   - `.shadow-none` : Supprime toute ombre sur l'élément.

---

### Exemples d'utilisation

#### Ombre légère (small)
```html
<div class="shadow-sm p-3 mb-5 bg-body rounded">
  Cet élément a une petite ombre.
</div>
```

#### Ombre standard
```html
<div class="shadow p-3 mb-5 bg-body rounded">
  Cet élément a une ombre standard.
</div>
```

#### Ombre grande (large)
```html
<div class="shadow-lg p-3 mb-5 bg-body rounded">
  Cet élément a une grande ombre.
</div>
```

#### Supprimer une ombre
```html
<div class="shadow-none p-3 mb-5 bg-body rounded">
  Cet élément n'a pas d'ombre.
</div>
```

---

### Utilisation avec d'autres classes
Vous pouvez combiner les classes d'ombres avec d'autres classes utilitaires de Bootstrap pour créer des effets visuels plus complexes. Par exemple :

```html
<div class="shadow-lg p-5 mb-5 bg-light rounded">
  <h3>Exemple avec ombre et padding</h3>
  <p>Ce contenu a une grande ombre et un padding important.</p>
</div>
```

---

### Récapitulatif des classes d'ombres
| Classe          | Effet                                                                 |
|-----------------|-----------------------------------------------------------------------|
| `.shadow-sm`    | Petite ombre légère.                                                  |
| `.shadow`       | Ombre standard.                                                      |
| `.shadow-lg`    | Grande ombre plus prononcée.                                         |
| `.shadow-none`  | Supprime toute ombre.                                                |

---

Ces classes utilitaires sont très pratiques pour ajouter rapidement des effets d'ombre à vos éléments, ce qui peut améliorer l'apparence et la hiérarchie visuelle de votre interface utilisateur.

// Dark mode
Bootstrap 5 prend en charge le **mode sombre (dark mode)** et propose des classes utilitaires pour gérer facilement les styles en fonction du thème (clair ou sombre). Voici comment vous pouvez utiliser ces classes pour gérer le mode sombre dans vos projets.

---

### Activation du mode sombre dans Bootstrap 5
Pour activer le mode sombre, vous devez ajouter l'attribut `data-bs-theme="dark"` à un élément parent (comme `<body>` ou un conteneur spécifique). Cela appliquera les styles sombres à tous les éléments enfants.

Exemple :
```html
<body data-bs-theme="dark">
  <div class="bg-body text-body">
    Ce contenu est en mode sombre.
  </div>
</body>
```

---

### Classes utilitaires pour le mode sombre
Bootstrap 5 propose des classes utilitaires pour appliquer des styles spécifiques en fonction du thème (clair ou sombre). Ces classes utilisent le préfixe `.text-` ou `.bg-` combiné avec `-body` ou `-body-tertiary`.

#### Classes pour le texte
- `.text-body` : Applique la couleur de texte par défaut (change en fonction du thème).
- `.text-body-emphasis` : Applique une couleur de texte plus accentuée (change en fonction du thème).
- `.text-body-secondary` : Applique une couleur de texte secondaire (change en fonction du thème).
- `.text-body-tertiary` : Applique une couleur de texte tertiaire (change en fonction du thème).

#### Classes pour le fond
- `.bg-body` : Applique la couleur de fond par défaut (change en fonction du thème).
- `.bg-body-tertiary` : Applique une couleur de fond tertiaire (change en fonction du thème).

---

### Exemples d'utilisation

#### Texte et fond adaptatifs
```html
<div class="bg-body text-body p-3">
  <p>Ce texte et ce fond s'adaptent au thème (clair ou sombre).</p>
</div>
```

#### Texte accentué
```html
<p class="text-body-emphasis">Ce texte est accentué et s'adapte au thème.</p>
```

#### Fond tertiaire
```html
<div class="bg-body-tertiary p-3">
  <p>Ce contenu a un fond tertiaire qui s'adapte au thème.</p>
</div>
```

---

### Utilisation avec des composants spécifiques
Vous pouvez appliquer le mode sombre à des composants spécifiques en utilisant `data-bs-theme="dark"` sur un conteneur parent.

Exemple avec une carte (card) :
```html
<div data-bs-theme="dark">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Titre de la carte</h5>
      <p class="card-text">Ceci est une carte en mode sombre.</p>
    </div>
  </div>
</div>
```

---

### Personnalisation du mode sombre
Si vous souhaitez personnaliser les couleurs du mode sombre, vous pouvez modifier les variables CSS de Bootstrap dans votre fichier de style personnalisé. Par exemple :

```css
[data-bs-theme="dark"] {
  --bs-body-bg: #1a1a1a;
  --bs-body-color: #ffffff;
  --bs-body-color-rgb: 255, 255, 255;
}
```

---

### Récapitulatif des classes utilitaires pour le mode sombre
| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.text-body`            | Couleur de texte par défaut (adaptative).                                   |
| `.text-body-emphasis`   | Couleur de texte accentuée (adaptative).                                    |
| `.text-body-secondary`  | Couleur de texte secondaire (adaptative).                                   |
| `.text-body-tertiary`   | Couleur de texte tertiaire (adaptative).                                    |
| `.bg-body`              | Couleur de fond par défaut (adaptative).                                    |
| `.bg-body-tertiary`     | Couleur de fond tertiaire (adaptative).                                     |

---

Ces classes utilitaires et attributs vous permettent de gérer facilement le mode sombre dans Bootstrap 5, tout en maintenant une cohérence visuelle entre les thèmes clair et sombre.

//Flexbox Tutorial

Bootstrap 5 propose un ensemble de classes utilitaires pour gérer facilement les **Flexbox**. Ces classes permettent de contrôler la disposition, l'alignement, la direction, l'ordre et l'espacement des éléments dans un conteneur flexible. Voici un guide complet des classes Flexbox disponibles dans Bootstrap 5.

---

### Classes pour le conteneur Flexbox
Pour activer Flexbox sur un conteneur, utilisez la classe `.d-flex` ou ses variantes responsives.

| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.d-flex`               | Active Flexbox sur le conteneur.                                            |
| `.d-inline-flex`        | Active Flexbox en mode inline.                                              |
| `.d-sm-flex`            | Active Flexbox à partir du breakpoint `sm` (≥576px).                        |
| `.d-md-flex`            | Active Flexbox à partir du breakpoint `md` (≥768px).                        |
| `.d-lg-flex`            | Active Flexbox à partir du breakpoint `lg` (≥992px).                        |
| `.d-xl-flex`            | Active Flexbox à partir du breakpoint `xl` (≥1200px).                       |
| `.d-xxl-flex`           | Active Flexbox à partir du breakpoint `xxl` (≥1400px).                      |

---

### Classes pour la direction des éléments
Ces classes définissent la direction des éléments dans le conteneur Flexbox.

| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.flex-row`             | Direction horizontale (par défaut).                                         |
| `.flex-row-reverse`     | Direction horizontale inversée.                                             |
| `.flex-column`          | Direction verticale.                                                        |
| `.flex-column-reverse`  | Direction verticale inversée.                                               |
| `.flex-sm-row`          | Direction horizontale à partir du breakpoint `sm`.                          |
| `.flex-md-column`       | Direction verticale à partir du breakpoint `md`.                            |
| (etc.)                  | Les mêmes classes existent pour tous les breakpoints.                       |

---

### Classes pour l'alignement des éléments
Ces classes permettent d'aligner les éléments sur l'axe principal et l'axe secondaire.

#### Alignement sur l'axe principal (justify-content)
| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.justify-content-start`  | Alignement au début (par défaut).                                          |
| `.justify-content-end`    | Alignement à la fin.                                                       |
| `.justify-content-center` | Alignement au centre.                                                      |
| `.justify-content-between`| Espacement égal entre les éléments.                                        |
| `.justify-content-around` | Espacement égal autour des éléments.                                       |
| `.justify-content-evenly` | Espacement égal autour et entre les éléments.                              |

#### Alignement sur l'axe secondaire (align-items)
| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.align-items-start`     | Alignement en haut.                                                        |
| `.align-items-end`       | Alignement en bas.                                                         |
| `.align-items-center`    | Alignement au centre.                                                      |
| `.align-items-baseline`  | Alignement sur la ligne de base.                                            |
| `.align-items-stretch`   | Étirement des éléments (par défaut).                                       |

#### Alignement individuel des éléments (align-self)
| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.align-self-start`      | Alignement en haut pour un élément spécifique.                             |
| `.align-self-end`        | Alignement en bas pour un élément spécifique.                              |
| `.align-self-center`     | Alignement au centre pour un élément spécifique.                           |
| `.align-self-baseline`   | Alignement sur la ligne de base pour un élément spécifique.                |
| `.align-self-stretch`    | Étirement d'un élément spécifique.                                         |

---

### Classes pour l'ordre des éléments
Ces classes permettent de modifier l'ordre des éléments dans un conteneur Flexbox.

| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.order-0`              | Ordre par défaut (0).                                                      |
| `.order-1`              | Premier ordre.                                                             |
| `.order-2`              | Deuxième ordre.                                                            |
| `.order-3`              | Troisième ordre.                                                           |
| `.order-4`              | Quatrième ordre.                                                           |
| `.order-5`              | Cinquième ordre.                                                           |
| `.order-sm-1`           | Premier ordre à partir du breakpoint `sm`.                                 |
| `.order-md-2`           | Deuxième ordre à partir du breakpoint `md`.                                |
| (etc.)                  | Les mêmes classes existent pour tous les breakpoints.                      |

---

### Classes pour le remplissage et l'espacement (gap)
Ces classes permettent de gérer l'espacement entre les éléments dans un conteneur Flexbox.

| Classe                  | Description                                                                 |
|-------------------------|-----------------------------------------------------------------------------|
| `.gap-0`                | Pas d'espacement entre les éléments.                                        |
| `.gap-1`                | Petit espacement (0.25rem).                                                |
| `.gap-2`                | Espacement moyen (0.5rem).                                                 |
| `.gap-3`                | Grand espacement (1rem).                                                   |
| `.gap-4`                | Très grand espacement (1.5rem).                                            |
| `.gap-5`                | Espacement maximum (3rem).                                                 |
| `.gap-sm-1`             | Petit espacement à partir du breakpoint `sm`.                              |
| `.gap-md-2`             | Espacement moyen à partir du breakpoint `md`.                              |
| (etc.)                  | Les mêmes classes existent pour tous les breakpoints.                      |

---

### Exemples d'utilisation

#### Conteneur Flexbox avec alignement central
```html
<div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div>Contenu centré</div>
</div>
```

#### Direction verticale avec espacement
```html
<div class="d-flex flex-column gap-3">
  <div>Élément 1</div>
  <div>Élément 2</div>
  <div>Élément 3</div>
</div>
```

#### Réorganisation des éléments
```html
<div class="d-flex">
  <div class="order-2">Élément 1 (ordre 2)</div>
  <div class="order-1">Élément 2 (ordre 1)</div>
</div>
```

---

### Récapitulatif
Bootstrap 5 offre une gamme complète de classes utilitaires pour gérer les Flexbox, ce qui facilite la création de mises en page flexibles et responsives. Ces classes couvrent :
- L'activation de Flexbox (`.d-flex`).
- La direction des éléments (`.flex-row`, `.flex-column`, etc.).
- L'alignement des éléments (`.justify-content-*`, `.align-items-*`, etc.).
- L'ordre des éléments (`.order-*`).
- L'espacement entre les éléments (`.gap-*`).

Ces classes sont également disponibles avec des variantes responsives pour adapter la mise en page à différents écrans.
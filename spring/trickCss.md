# 🎨 Tricks & Astuces Tailwind CSS

## 📚 Table des matières
1. [Tricks d'organisation](#1-tricks-dorganisation)
2. [Tricks de design avancés](#2-tricks-de-design-avancés)
3. [Tricks d'interactivité](#3-tricks-dinteractivité)
4. [Tricks de productivité](#4-tricks-de-productivité)
5. [Tricks d'optimisation](#5-tricks-doptimisation)

---

## 1. Tricks d'organisation

### 🔥 **Group et Peer pour les états relatifs**

```jsx
// Group hover - Style parent au hover d'un enfant
<div className="group border-2 border-transparent hover:border-blue-500">
  <p className="text-gray-500 group-hover:text-blue-500">Texte normal</p>
  <button className="opacity-0 group-hover:opacity-100">
    Bouton caché
  </button>
</div>

// Peer - Style basé sur l'état d'un élément frère
<div>
  <input className="peer hidden" type="checkbox" id="check" />
  <label 
    htmlFor="check" 
    className="block p-4 border peer-checked:bg-blue-500 peer-checked:text-white"
  >
    Case cochée ?
  </label>
</div>
```

### 🎯 **Utilisation avancée de @apply**

```css
/* Dans votre CSS global */
@layer components {
  .btn-primary {
    @apply px-4 py-2 bg-blue-500 text-white rounded-lg 
           hover:bg-blue-600 focus:ring-2 focus:ring-blue-300 
           transition-all duration-200;
  }
  
  .card {
    @apply bg-white rounded-xl shadow-lg p-6 border border-gray-100 
           hover:shadow-xl transition-shadow duration-300;
  }
  
  .gradient-text {
    @apply bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent;
  }
}
```

```jsx
// Utilisation dans les composants
<button className="btn-primary">Bouton stylisé</button>
<div className="card">Contenu de la carte</div>
<h1 className="gradient-text text-4xl font-bold">Titre gradient</h1>
```

---

## 2. Tricks de design avancés

### ✨ **Background clips et gradients textes**

```jsx
// Texte avec gradient
<h1 className="text-6xl font-bold bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent">
  Titre Magnifique
</h1>

// Background avec dégradé complexe
<div className="bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 h-64 rounded-2xl"></div>

// Border avec gradient
<div className="p-1 bg-gradient-to-r from-green-400 to-blue-500 rounded-lg">
  <div className="bg-white p-6 rounded-md">
    Contenu avec bordure gradient
  </div>
</div>
```

### 🎭 **Animations et transitions personnalisées**

```jsx
// Configuration dans tailwind.config.js
module.exports = {
  theme: {
    extend: {
      animation: {
        'bounce-slow': 'bounce 3s infinite',
        'pulse-fast': 'pulse 1s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'float': 'float 6s ease-in-out infinite',
      },
      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-10px)' },
        }
      }
    }
  }
}

// Utilisation
<div className="animate-float bg-blue-500 p-4 rounded-lg">
  Élément flottant
</div>
<button className="hover:animate-pulse-fast">Bouton pulsant</button>
```

### 🌈 **Shadows et effets de profondeur**

```jsx
// Shadows personnalisées
<div className="shadow-2xl shadow-purple-500/25 rounded-xl p-6">
  Ombre colorée
</div>

// Multiple shadows
<div className="shadow-[0_0_15px_rgba(0,0,0,0.1),0_0_5px_rgba(0,0,0,0.05)] rounded-lg">
  Double ombre
</div>

// Glass morphism
<div className="backdrop-blur-md bg-white/30 border border-white/20 rounded-2xl p-6 shadow-lg">
  Effet verre
</div>
```

---

## 3. Tricks d'interactivité

### 🎪 **States group avancés**

```jsx
// Multiple groups
<div className="group">
  <div className="group-hover:scale-105 transition-transform">
    <h3 className="group-hover:text-blue-500 transition-colors">Titre</h3>
    <p className="text-gray-600 group-hover:text-gray-800">Description</p>
  </div>
  <button className="opacity-0 group-hover:opacity-100 transition-opacity">
    Action
  </button>
</div>

// Group avec différents états
<div className="group focus-within:ring-2 focus-within:ring-blue-500 rounded-lg">
  <input className="w-full p-2 border rounded-lg focus:outline-none" />
  <div className="hidden group-focus-within:block">Aide contextuelle</div>
</div>
```

### 🎯 **Variantes personnalisées**

```jsx
// Dans tailwind.config.js
module.exports = {
  variants: {
    extend: {
      backgroundColor: ['active', 'disabled'],
      opacity: ['disabled'],
      textColor: ['active'],
    }
  }
}

// Utilisation
<button 
  className="bg-blue-500 active:bg-blue-700 disabled:bg-gray-300 disabled:opacity-50"
  disabled
>
  Bouton désactivé
</button>
```

### 🔄 **Transitions conditionnelles**

```jsx
// Transition seulement sur certaines propriétés
<button className="transition-colors hover:bg-blue-500 hover:text-white duration-300">
  Changement de couleur seulement
</button>

// Transition différente selon la propriété
<div className="transition-all duration-300 hover:duration-100 hover:scale-105 hover:bg-blue-50">
  Transition rapide au hover
</div>

// Stagger children animations
<div className="group">
  {[1, 2, 3].map((item, index) => (
    <div 
      key={item}
      className="opacity-0 transform -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300"
      style={{ transitionDelay: `${index * 100}ms` }}
    >
      Item {item}
    </div>
  ))}
</div>
```

---

## 4. Tricks de productivité

### ⚡ **Shortcuts personnalisés**

```jsx
// Classes réutilisables avec @layer (dans votre CSS)
@layer utilities {
  .flex-center {
    @apply flex items-center justify-center;
  }
  
  .absolute-center {
    @apply absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2;
  }
  
  .text-balance {
    text-wrap: balance;
  }
  
  .shadow-smooth {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
  }
}

// Utilisation
<div className="flex-center h-screen">
  <div className="absolute-center p-8 shadow-smooth rounded-2xl">
    <h1 className="text-balance">Titre parfaitement équilibré</h1>
  </div>
</div>
```

### 🎨 **Couleurs personnalisées sémantiques**

```jsx
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#f0f9ff',
          500: '#0ea5e9',
          900: '#0c4a6e',
        },
        success: '#10b981',
        warning: '#f59e0b',
        error: '#ef4444',
      }
    }
  }
}

// Utilisation
<button className="bg-primary-500 hover:bg-primary-600 text-white">
  Bouton primaire
</button>
<div className="text-success">Succès !</div>
<div className="text-warning">Attention</div>
<div className="text-error">Erreur</div>
```

### 📱 **Responsive design avancé**

```jsx
// Container queries simulation
<div className="group">
  <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    {items.map(item => (
      <div key={item.id} className="group/card">
        {/* Contenu qui change selon la taille du parent */}
        <div className="lg:group-hover/card:scale-105 transition-transform">
          {item.content}
        </div>
      </div>
    ))}
  </div>
</div>

// Dark mode avec variants
<div className="bg-white dark:bg-gray-900 text-gray-900 dark:text-white transition-colors">
  <button className="bg-blue-500 dark:bg-blue-600 hover:bg-blue-600 dark:hover:bg-blue-700">
    Bouton adaptatif
  </button>
</div>
```

---

## 5. Tricks d'optimisation

### 🚀 **Purge CSS intelligent**

```jsx
// tailwind.config.js
module.exports = {
  content: [
    './src/**/*.{js,jsx,ts,tsx}',
    // Patterns spéciaux pour les classes dynamiques
    './src/**/*.html',
    './public/**/*.html',
  ],
  safelist: [
    // Classes qui pourraient être générées dynamiquement
    'bg-red-500',
    'bg-blue-500',
    'bg-green-500',
    'text-2xl',
    'text-3xl',
    'text-4xl',
    // Patterns
    'bg-(red|blue|green)-(500|600)',
    'text-(xl|2xl|3xl)',
  ]
}
```

### 🔧 **Configuration avancée**

```jsx
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      spacing: {
        '128': '32rem',
        '144': '36rem',
      },
      maxWidth: {
        '8xl': '88rem',
        '9xl': '96rem',
      },
      fontFamily: {
        'mono': ['JetBrains Mono', 'monospace'],
      }
    }
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ]
}
```

### 🎪 **Arbitrary values et calculs**

```jsx
// Valeurs arbitraires
<div className="w-[calc(100%-2rem)] h-[500px] bg-[#1a1a1a]">
  <div className="top-[117px] left-[calc(50%+10px)]">
    Positionnement précis
  </div>
</div>

// CSS custom properties avec Tailwind
<div 
  className="bg-[color:var(--primary-color)]"
  style={{ '--primary-color': '#ff0000' }}
>
  Couleur CSS variable
</div>

// Grid templates complexes
<div className="grid grid-cols-[1fr_auto_1fr] gap-4">
  <div>Colonne 1</div>
  <div>Colonne auto</div>
  <div>Colonne 3</div>
</div>
```

### 🌟 **Tricks créatifs**

```jsx
// Text stroke
<h1 className="text-6xl font-bold text-transparent stroke-2 stroke-black">
  Texte contour
</h1>

// Background patterns
<div className="bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-gray-100 via-white to-gray-50">
  Pattern radial
</div>

// Custom transforms
<div className="transform-gpu scale-100 hover:scale-105 rotate-0 hover:rotate-1 transition-transform">
  Performance GPU
</div>

// Blend modes
<div className="mix-blend-multiply bg-blue-500 opacity-50">
  Blend mode
</div>
```

### 📐 **Aspect ratios et media**

```jsx
// Aspect ratios natifs
<div className="aspect-video bg-gray-200">
  Video 16:9
</div>

<div className="aspect-square bg-blue-200">
  Carré
</div>

// Images responsives
<img 
  src="image.jpg" 
  alt="Description"
  className="w-full h-auto object-cover aspect-[4/3] md:aspect-[16/9]"
/>

// Background images responsives
<div className="bg-[url('/image-mobile.jpg')] md:bg-[url('/image-desktop.jpg')] bg-cover bg-center h-64">
  Image responsiv
</div>
```

## 💡 **Tips Bonus**

### **Debugging avec outlines**
```jsx
<div className="debug border border-red-500 *:border *:border-blue-500">
  {/* Tous les enfants auront une bordure bleue */}
</div>
```

### **Performance avec transform-gpu**
```jsx
<div className="transform-gpu transition-transform hover:scale-105">
  Animation GPU accélérée
</div>
```

### **Print styles**
```jsx
<div className="print:hidden">
  Caché à l'impression
</div>

<div className="hidden print:block">
  Visible seulement à l'impression
</div>
```

Ces tricks vous permettront de créer des designs plus complexes et maintenables avec Tailwind CSS ! 🚀
# Grille

12 colonnes en CSS Grid : `grid` sur le parent, `col-1` à `col-12` sur les enfants ; sans classe, un enfant prend toute la largeur.

## Colonnes

```html
<div class="grid">
    <p class="bg-primary-subtle p-2">sans classe : toute la largeur</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-8">col-8</p>
</div>
```

## Selon l'écran

Empilées sur téléphone, deux par ligne à partir de md, quatre à partir de lg.

```html
<div class="grid">
    <p class="bg-primary-subtle p-2 md:col-6 lg:col-3">md:col-6 lg:col-3</p>
    <p class="bg-primary-subtle p-2 md:col-6 lg:col-3">md:col-6 lg:col-3</p>
    <p class="bg-primary-subtle p-2 md:col-6 lg:col-3">md:col-6 lg:col-3</p>
    <p class="bg-primary-subtle p-2 md:col-6 lg:col-3">md:col-6 lg:col-3</p>
</div>
```

## Espace entre les colonnes

1rem par défaut ; les utilitaires `gap-*` le changent.

```html
<div class="grid gap-2">
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
</div>
```

## Un mot long

La colonne garde sa largeur, le mot passe à la ligne.

```html
<div class="grid">
    <p class="bg-primary-subtle p-2 col-3">Anticonstitutionnellementanticonstitutionnellement</p>
    <p class="bg-primary-subtle p-2 col-9">col-9</p>
</div>
```

## Une grille dans une grille

```html
<div class="grid">
    <div class="bg-primary-subtle p-2 md:col-6">
        <div class="grid">
            <p class="border p-2 col-6">col-6</p>
            <p class="border p-2 col-6">col-6</p>
        </div>
    </div>
    <p class="bg-primary-subtle p-2 md:col-6">md:col-6</p>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --grid-gap | 1rem | espace entre les colonnes et entre les lignes |

```css
/* Toutes les grilles */
:root { --grid-gap: 1.5rem; }

/* Une grille du site */
.grid-produits { --grid-gap: 2rem; }
```

## Accessibilité

- L'ordre affiché suit celui du HTML : le lecteur d'écran et le clavier vont dans le même ordre (WCAG 1.3.2).
- Sans classe, les colonnes s'empilent : à 320px et en zoom 200 %, rien ne déborde.

## À éviter

```html
<!-- Non : 12 colonnes sur téléphone, chacune trop étroite pour son texte -->
<div class="grid"><p class="col-1">…</p> …</div>
<!-- Oui : empilées, côte à côte à partir de md -->
<div class="grid"><p class="md:col-1">…</p> …</div>
```

```html
<!-- Non : la colonne n'est pas un enfant direct de la grille -->
<div class="grid"><div><p class="col-6">…</p></div></div>
<!-- Oui -->
<div class="grid"><p class="col-6">…</p></div>
```

## Limites

- Les variantes suivent la largeur de l'écran, pas celle du parent : une grille dans une colonne étroite garde les classes de l'écran.
- Pas de décalage ni d'ordre de colonne : l'ordre affiché ne suivrait plus le HTML.
- 12 colonnes font 11 espaces : sur un petit écran, beaucoup de colonnes laissent peu de place au contenu.

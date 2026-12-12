# Rangée

12 colonnes en flexbox : `row` sur le parent, `col`, `col-auto` ou `col-1` à `col-12` sur les enfants ; sans classe, un enfant prend toute la largeur.

## Colonnes

`col` partage la place qui reste, `col-auto` prend la largeur de son contenu.

```html
<div class="row">
    <p class="bg-primary-subtle p-2 col">col</p>
    <p class="bg-primary-subtle p-2 col">col</p>
    <p class="bg-primary-subtle p-2 col">col</p>
</div>
<div class="row mt-4">
    <p class="bg-primary-subtle p-2 col-auto">col-auto</p>
    <p class="bg-primary-subtle p-2 col">col</p>
</div>
<div class="row mt-4">
    <p class="bg-primary-subtle p-2">sans classe : toute la largeur</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-8">col-8</p>
</div>
```

## Selon l'écran

Deux par ligne sur téléphone, trois à partir de md ; avec `md:col`, empilées puis côte à côte à partir de md.

```html
<div class="row">
    <p class="bg-primary-subtle p-2 col-6 md:col-4">col-6 md:col-4</p>
    <p class="bg-primary-subtle p-2 col-6 md:col-4">col-6 md:col-4</p>
    <p class="bg-primary-subtle p-2 col-6 md:col-4">col-6 md:col-4</p>
</div>
<div class="row mt-4">
    <p class="bg-primary-subtle p-2 md:col">md:col</p>
    <p class="bg-primary-subtle p-2 md:col">md:col</p>
</div>
```

## Placer les colonnes

Les utilitaires flex marchent sur la rangée : `justify-content-*`, `align-items-*`.

```html
<div class="row justify-content-center">
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
</div>
<div class="row justify-content-space-between mt-4">
    <p class="bg-primary-subtle p-2 col-3">col-3</p>
    <p class="bg-primary-subtle p-2 col-3">col-3</p>
</div>
```

## Écarts

1rem par défaut ; `g-*` change les deux, `gx-*` l'écart entre les colonnes, `gy-*` celui entre les lignes (0 à 12, aussi en `md:g-*`…).

```html
<div class="row g-2">
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
</div>
<div class="row gx-8 gy-2 mt-4">
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
    <p class="bg-primary-subtle p-2 col-6">col-6</p>
</div>
<div class="row g-0 mt-4">
    <p class="bg-primary-subtle border p-2 col-6">col-6</p>
    <p class="bg-primary-subtle border p-2 col-6">col-6</p>
</div>
```

## Un mot long

La colonne garde sa largeur, le mot passe à la ligne.

```html
<div class="row">
    <p class="bg-primary-subtle p-2 col">Anticonstitutionnellementanticonstitutionnellement</p>
    <p class="bg-primary-subtle p-2 col">col</p>
    <p class="bg-primary-subtle p-2 col">col</p>
</div>
```

## Une rangée dans une rangée

```html
<div class="row">
    <div class="bg-primary-subtle p-2 md:col-6">
        <div class="row">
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
| --row-column-gap | 1rem | espace entre les colonnes |
| --row-row-gap | 1rem | espace entre les lignes |

```css
/* Toutes les rangées */
:root { --row-column-gap: 1.5rem; --row-row-gap: 0px; }

/* Une rangée du site */
.row-produits { --row-column-gap: 2rem; }
```

## Accessibilité

- L'ordre affiché suit celui du HTML : le lecteur d'écran et le clavier vont dans le même ordre (WCAG 1.3.2).
- Sans classe, les colonnes s'empilent : à 320px et en zoom 200 %, rien ne déborde.

## À éviter

```html
<!-- Non : 12 colonnes sur téléphone, chacune trop étroite pour son texte -->
<div class="row"><p class="col-1">…</p> …</div>
<!-- Oui : empilées, côte à côte à partir de md -->
<div class="row"><p class="md:col-1">…</p> …</div>
```

```html
<!-- Non : gap-* change l'écart, pas la largeur des colonnes : la deuxième passe à la ligne -->
<div class="row gap-6"><p class="col-6">…</p><p class="col-6">…</p></div>
<!-- Oui : g-* change les deux -->
<div class="row g-6"><p class="col-6">…</p><p class="col-6">…</p></div>
```

```html
<!-- Non : la colonne n'est pas un enfant direct de la rangée -->
<div class="row"><div><p class="col-6">…</p></div></div>
<!-- Oui -->
<div class="row"><p class="col-6">…</p></div>
```

## Limites

- Les variantes suivent la largeur de l'écran, pas celle du parent : une rangée dans une colonne étroite garde les classes de l'écran.
- Une rangée dans une rangée garde les `g-*` de celle qui la contient : donnez-lui les siens.
- `col`, `col-auto` et les largeurs de `col-1` à `col-12` ne marchent que dans une rangée ; ailleurs, `w-25`, `w-50`…
- Pas de décalage ni d'ordre de colonne : l'ordre affiché ne suivrait plus le HTML.

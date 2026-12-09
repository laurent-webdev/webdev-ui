# Gap

L'espace entre les enfants d'une grille ou d'un flex : `gap-*`, `row-gap-*` et `column-gap-*`, de 0 à 12 (`--space-*`).

## Dans une grille

Sans classe, `grid` a déjà 1rem (`--grid-gap`).

```html
<div class="grid gap-2">
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
</div>
```

## Lignes et colonnes

Le plus précis gagne : `row-gap-8` passe devant `gap-2`.

```html
<div class="grid gap-2 row-gap-8">
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
</div>
```

## Sans espace

```html
<div class="grid gap-0">
    <p class="border p-2 col-4">col-4</p>
    <p class="border p-2 col-4">col-4</p>
    <p class="border p-2 col-4">col-4</p>
</div>
```

## Dans un flex

```html
<div class="d-flex flex-wrap-wrap gap-4">
    <p class="bg-primary-subtle p-2">Un</p>
    <p class="bg-primary-subtle p-2">Deux</p>
    <p class="bg-primary-subtle p-2">Trois</p>
</div>
```

## Selon l'écran

```html
<div class="grid gap-2 md:gap-8">
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
    <p class="bg-primary-subtle p-2 col-4">col-4</p>
</div>
```

## À éviter

```html
<!-- Non : gap ne fait rien sans flex ni grid -->
<div class="gap-4"><p>…</p><p>…</p></div>
<!-- Oui -->
<div class="d-grid gap-4"><p>…</p><p>…</p></div>
```

## Limites

- L'échelle est celle des espacements : changer `--space` change aussi les gaps.

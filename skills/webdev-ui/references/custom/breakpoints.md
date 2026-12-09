# Breakpoints

Six largeurs d'écran. Une classe sans préfixe vaut pour tous les écrans ; avec un préfixe (`md:`), à partir de cette largeur.

## Exemple

En colonne sur téléphone, en ligne à partir de md (768px).

```html
<div class="d-flex flex-direction-column md:flex-direction-row gap-4">
    <p class="bg-primary-subtle p-2">Un</p>
    <p class="bg-primary-subtle p-2">Deux</p>
    <p class="bg-primary-subtle p-2">Trois</p>
</div>
```

## Plusieurs préfixes

Le plus grand qui correspond à l'écran gagne.

```html
<p class="bg-primary-subtle p-2 md:p-6 lg:p-12">p-2 md:p-6 lg:p-12</p>
```

## Les largeurs

| Préfixe | À partir de | Appareils |
| --- | --- | --- |
| sans préfixe | 0 | tous, petits écrans compris (320px) |
| xs: | 22.5rem (360px) | téléphones debout |
| sm: | 36rem (576px) | petites tablettes, petits téléphones couchés |
| md: | 48rem (768px) | tablettes debout, la plupart des téléphones couchés |
| lg: | 64rem (1024px) | tablettes couchées, petits portables |
| xl: | 80rem (1280px) | portables |
| 2xl: | 96rem (1536px) | grands portables, écrans de bureau |

## Changer une largeur

Dans le SCSS du site, avec le projet entier : Sass recompile le framework avec ces largeurs.

```scss
// Le SCSS du site
@use '…/webdev-ui/src/scss/settings/breakpoints' with ($screen-md: 50rem);
@use '…/webdev-ui/src/scss/webdev-ui';
```

## Quelles classes ont un préfixe

La mise en page seulement : display, flex, grille (`col-*`), espacements, gap, largeur et hauteur, aspect-ratio, `position-*` et alignement du texte.

## À éviter

```html
<!-- Non : sm: ne veut pas dire « petit écran », mais « à partir de 576px » -->
<div class="sm:d-none">…</div>
<!-- Oui : caché sur petit écran, affiché à partir de md -->
<div class="d-none md:d-block">…</div>
```

```html
<!-- Non : pas de préfixe pour les couleurs, les bordures, les ombres ni les tailles des composants -->
<button class="btn-sm md:btn-lg" type="button">…</button>
<!-- Oui -->
<button class="btn-md" type="button">…</button>
```

## Limites

- En rem : quand l'utilisateur agrandit le texte de son navigateur, la page passe plus tôt en version mobile (Chrome et Firefox ; Safari reste en px).
- `var()` ne marche pas dans une media query : les largeurs sont des variables SCSS (`settings/_breakpoints.scss`), les changer demande de recompiler le SCSS.
- Les préfixes suivent la largeur de l'écran, pas celle du parent.

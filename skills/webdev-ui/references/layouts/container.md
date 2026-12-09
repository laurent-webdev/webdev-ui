# Container

Un bloc centré, avec une marge sur les côtés, qui s'arrête à une largeur maximum : `container`, ou `container-xs` à `-2xl` pour une largeur plus petite.

## Par défaut

96rem au plus, 1rem de marge sur les côtés (le cadre montre ses bords).

```html
<div class="container border">
    <p class="bg-primary-subtle p-2">Le contenu de la page</p>
</div>
```

## Tailles

La largeur du breakpoint du même nom : 22.5, 36, 48, 64, 80 et 96rem.

```html
<div class="container-xs border"><p class="bg-primary-subtle p-2">container-xs</p></div>
<div class="container-sm border"><p class="bg-primary-subtle p-2">container-sm</p></div>
<div class="container-md border"><p class="bg-primary-subtle p-2">container-md</p></div>
<div class="container-lg border"><p class="bg-primary-subtle p-2">container-lg</p></div>
<div class="container-xl border"><p class="bg-primary-subtle p-2">container-xl</p></div>
<div class="container-2xl border"><p class="bg-primary-subtle p-2">container-2xl</p></div>
```

## Avec une grille

```html
<div class="container">
    <div class="grid">
        <p class="bg-primary-subtle p-2 md:col-6">md:col-6</p>
        <p class="bg-primary-subtle p-2 md:col-6">md:col-6</p>
    </div>
</div>
```

## Une bande pleine largeur

Le fond sur la section, le container dedans.

```html
<section class="bg-primary-subtle py-6">
    <div class="container">
        <h3 class="fs-lg">Le fond va jusqu'aux bords, le texte reste aligné sur la page</h3>
    </div>
</section>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --container-max-width | 96rem (2xl) | largeur maximum, marges comprises |
| --container-padding-inline | 1rem | marge sur les côtés |

```css
/* Tous les containers sans taille (container-2xl garde 96rem) */
:root { --container-max-width: 80rem; }

/* Une taille */
.container-md { --container-padding-inline: 1.5rem; }

/* Un container du site */
.container-article { --container-max-width: 42rem; }
```

## À éviter

```html
<!-- Non : un container dans un container, les marges s'ajoutent -->
<div class="container"><div class="container-md">…</div></div>
<!-- Oui -->
<div class="container-md">…</div>
```

```html
<!-- Non : sur un grand écran, le fond s'arrête à 96rem -->
<section class="container bg-primary-subtle">…</section>
<!-- Oui -->
<section class="bg-primary-subtle"><div class="container">…</div></section>
```

## Limites

- Une seule largeur maximum, pas de paliers : le container est fluide jusqu'à sa largeur.
- Les tailles suivent les breakpoints : une autre largeur se règle par `--container-max-width` sur une classe du site.

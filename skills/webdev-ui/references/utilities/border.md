# Bordures

Les côtés (`border`, `border-x`, `border-top`…), l'épaisseur (`border-1` à `-5`), la couleur (`border-*`, `border-*-emphasis`) et les arrondis (`border-radius-*`).

## Côtés

```html
<p class="border p-4">border</p>
<p class="border-x p-4">border-x</p>
<p class="border-y p-4">border-y</p>
<p class="border-top p-4">border-top</p>
<p class="border-bottom p-4">border-bottom</p>
<p class="border-start p-4">border-start</p>
<p class="border-end p-4">border-end</p>
```

## Épaisseur et couleur

Avec `border` ou un côté ; l'épaisseur en px.

```html
<p class="border border-2 border-neutral-emphasis p-4">border-2</p>
<p class="border border-4 border-primary-emphasis p-4">border-4 border-primary-emphasis</p>
<p class="border border-primary p-4">border-primary</p>
```

## Arrondis

xs 2px, sm 4px, md 6px (celui des composants), lg 8px, xl 10px.

```html
<p class="bg-primary-subtle border-radius-0 p-4">border-radius-0</p>
<p class="bg-primary-subtle border-radius-xs p-4">border-radius-xs</p>
<p class="bg-primary-subtle border-radius-sm p-4">border-radius-sm</p>
<p class="bg-primary-subtle border-radius-md p-4">border-radius-md</p>
<p class="bg-primary-subtle border-radius-lg p-4">border-radius-lg</p>
<p class="bg-primary-subtle border-radius-xl p-4">border-radius-xl</p>
<p class="bg-primary-subtle border-radius-pill px-4 py-2">border-radius-pill</p>
```

## Un cercle

`border-radius-circle` sur un élément carré.

```html
<img class="aspect-ratio-1x1 object-fit-cover border-radius-circle" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="96" height="96">
```

## Un encadré

```html
<p class="border border-radius-lg p-4">Un bloc séparé du reste de la page.</p>
```

## Une citation

Le trait suit le sens d'écriture.

```html
<blockquote class="border-start border-4 border-primary-emphasis ps-4">
    <p>Un trait épais sur le côté de la citation.</p>
</blockquote>
```

## Sans le cadre natif

```html
<fieldset class="border-0">
    <legend>Préférences</legend>
    <label><input class="form-checkbox" type="checkbox" name="demo-border"> Recevoir les nouveautés</label>
</fieldset>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --border-width | 1px | `border` sans épaisseur, et toutes les bordures des composants |
| --border-color | gris | `border` sans couleur, bordures décoratives |
| --border-radius-xs à -xl | 2 à 10px | arrondis |

```css
/* Toutes les bordures, composants compris */
:root { --border-width: 2px; }

/* Un arrondi, et les composants qui le lisent */
:root { --border-radius-md: 0.5rem; }
```

## Accessibilité

- Le gris de `border` et les couleurs brutes `border-*` sont décoratifs : une bordure qui seule montre un élément prend `border-*-emphasis` (au moins 3:1, WCAG 1.4.11).
- Un champ de formulaire : `form-input`, pas `border`.

## À éviter

```html
<!-- Non : sans border, il n'y a pas de bordure à colorer ni à épaissir -->
<div class="border-primary border-2">…</div>
<!-- Oui -->
<div class="border border-primary border-2">…</div>
```

```html
<!-- Non : une couleur brute, souvent trop claire pour se voir (le jaune en clair) -->
<div class="border border-warning">Attention : …</div>
<!-- Oui -->
<div class="border border-warning-emphasis">Attention : …</div>
```

```html
<!-- Non : circle sur un élément qui n'est pas carré, une ellipse -->
<p class="border-radius-circle p-4">Texte</p>
<!-- Oui : des bouts ronds -->
<p class="border-radius-pill px-4 py-2">Texte</p>
```

## Limites

- `border-1` à `-5` sont en px fixes : changer `--border-width` ne les change pas.
- Pas d'arrondi par coin, de pointillés ni de préfixe d'écran : dans le site.

# Aspect-ratio

Les proportions d'une boîte, la hauteur suit la largeur : `aspect-ratio-1x1`, `-4x3`, `-16x9`, `-21x9` et `-auto`.

## Valeurs

```html
<div class="grid">
    <p class="bg-primary-subtle p-2 aspect-ratio-1x1 col-6 md:col-3">1x1</p>
    <p class="bg-primary-subtle p-2 aspect-ratio-4x3 col-6 md:col-3">4x3</p>
    <p class="bg-primary-subtle p-2 aspect-ratio-16x9 col-6 md:col-3">16x9</p>
    <p class="bg-primary-subtle p-2 aspect-ratio-21x9 col-6 md:col-3">21x9</p>
</div>
```

## Une vignette

Avec `object-fit-cover` : l'image n'est pas déformée.

```html
<img class="w-50 aspect-ratio-16x9 object-fit-cover" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
```

## Selon l'écran

Un bandeau plus haut sur téléphone : 4/3, puis 21/9 à partir de md.

```html
<img class="w-100 aspect-ratio-4x3 md:aspect-ratio-21x9 object-fit-cover" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
```

## Une vidéo intégrée

```html
<iframe class="w-100 aspect-ratio-16x9" src="https://www.youtube-nocookie.com/embed/…" title="Titre de la vidéo"></iframe>
```

## À éviter

```html
<!-- Non : l'image est déformée -->
<img class="w-100 aspect-ratio-16x9" src="…" alt="…" width="400" height="200">
<!-- Oui -->
<img class="w-100 aspect-ratio-16x9 object-fit-cover" src="…" alt="…" width="400" height="200">
```

```html
<!-- Non : largeur et hauteur déjà fixées, le ratio est ignoré -->
<div class="aspect-ratio-1x1 w-100 h-100">…</div>
<!-- Oui : une seule des deux -->
<div class="aspect-ratio-1x1 w-100">…</div>
```

## Limites

- Un bloc avec du texte grandit si le texte dépasse : le ratio est un minimum (zoom 200 %, texte long).
- Une autre proportion (3/2, 9/16) s'écrit dans le site : `aspect-ratio: 3 / 2`.

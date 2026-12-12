# Object fit

Comment une image ou une vidéo remplit sa boîte : `object-fit-contain`, `-cover`, `-fill`, `-none` et `-scale-down`.

## Valeurs

La même image, deux fois plus large que haute, dans une boîte carrée.

```html
<div class="grid">
    <figure class="col-6 md:col-4">
        <img class="w-100 aspect-ratio-1x1 object-fit-contain border" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
        <figcaption>object-fit-contain</figcaption>
    </figure>
    <figure class="col-6 md:col-4">
        <img class="w-100 aspect-ratio-1x1 object-fit-cover border" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
        <figcaption>object-fit-cover</figcaption>
    </figure>
    <figure class="col-6 md:col-4">
        <img class="w-100 aspect-ratio-1x1 object-fit-fill border" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
        <figcaption>object-fit-fill</figcaption>
    </figure>
    <figure class="col-6 md:col-4">
        <img class="w-100 aspect-ratio-1x1 object-fit-none border" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
        <figcaption>object-fit-none</figcaption>
    </figure>
    <figure class="col-6 md:col-4">
        <img class="w-100 aspect-ratio-1x1 object-fit-scale-down border" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
        <figcaption>object-fit-scale-down</figcaption>
    </figure>
</div>
```

## Un avatar rond

`width` donne la taille, `aspect-ratio-1x1` le carré, `object-fit-cover` recadre.

```html
<img class="aspect-ratio-1x1 object-fit-cover border-radius-circle" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="96" height="96">
```

## À éviter

```html
<!-- Non : l'image n'a pas de boîte à remplir, sa hauteur suit ses proportions -->
<img class="object-fit-cover" src="…" alt="…" width="400" height="200">
<!-- Oui : une largeur et des proportions -->
<img class="w-100 aspect-ratio-1x1 object-fit-cover" src="…" alt="…" width="400" height="200">
```

```html
<!-- Non : cover coupe les bords d'un logo ou d'un schéma -->
<img class="w-100 aspect-ratio-1x1 object-fit-cover" src="logo.svg" alt="…">
<!-- Oui -->
<img class="w-100 aspect-ratio-1x1 object-fit-contain" src="logo.svg" alt="…">
```

## Limites

- Sur `<img>` et `<video>` ; une image de fond se règle par `background-size`, dans le site.
- Le recadrage est centré : pas d'`object-position`. Pas de préfixe d'écran.

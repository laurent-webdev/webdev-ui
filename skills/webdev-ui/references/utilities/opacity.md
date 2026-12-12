# Opacity

L'opacité d'un élément et de ses enfants : `opacity-0`, `-25`, `-50`, `-75` et `-100`.

## Valeurs

```html
<div class="grid">
    <figure class="col-6 md:col-3">
        <div class="bg-primary aspect-ratio-1x1 opacity-25"></div>
        <figcaption>opacity-25</figcaption>
    </figure>
    <figure class="col-6 md:col-3">
        <div class="bg-primary aspect-ratio-1x1 opacity-50"></div>
        <figcaption>opacity-50</figcaption>
    </figure>
    <figure class="col-6 md:col-3">
        <div class="bg-primary aspect-ratio-1x1 opacity-75"></div>
        <figcaption>opacity-75</figcaption>
    </figure>
    <figure class="col-6 md:col-3">
        <div class="bg-primary aspect-ratio-1x1 opacity-100"></div>
        <figcaption>opacity-100</figcaption>
    </figure>
</div>
```

## Une image décorative atténuée

```html
<img class="w-100 aspect-ratio-21x9 object-fit-cover opacity-50" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
```

## Accessibilité

- Un texte transparent perd son contraste : pour un texte plus discret, une couleur lisible (`color-neutral-emphasis`).
- `opacity-0` reste cliquable, focusable et lu par les lecteurs d'écran : pour cacher, `hidden` ou `visually-hidden`.

## À éviter

```html
<!-- Non : noir à 50 % sur blanc, sous 4,5:1 (WCAG 1.4.3) -->
<p class="opacity-50">Texte secondaire</p>
<!-- Oui -->
<p class="color-neutral-emphasis">Texte secondaire</p>
```

```html
<!-- Non : invisible, mais toujours cliquable et lu -->
<button class="btn opacity-0" type="button">Valider</button>
<!-- Oui -->
<button class="btn" type="button" hidden>Valider</button>
```

```html
<!-- Non : un enfant ne redevient pas opaque -->
<div class="opacity-50"><img class="opacity-100" src="…" alt="…"></div>
```

## Limites

- Tout l'élément devient transparent, fond, texte et enfants : pour un fond seul, `color-mix()` dans le site.
- De 25 en 25, sans préfixe d'écran.

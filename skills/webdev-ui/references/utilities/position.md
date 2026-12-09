# Position

`position-*`, les décalages (`top-*`, `bottom-*`, `start-*`, `end-*`, `inset-0`), le centrage `translate-middle` et `z-index-*`.

## Dans les coins

`position-relative` sur le parent, `position-absolute` et les décalages sur les enfants.

```html
<div class="position-relative aspect-ratio-21x9 border">
    <span class="bg-primary color-primary-contrast p-1 position-absolute top-0 start-0">top-0 start-0</span>
    <span class="bg-primary color-primary-contrast p-1 position-absolute top-0 end-0">top-0 end-0</span>
    <span class="bg-primary color-primary-contrast p-1 position-absolute top-50 start-50 translate-middle">translate-middle</span>
    <span class="bg-primary color-primary-contrast p-1 position-absolute bottom-0 start-0">bottom-0 start-0</span>
    <span class="bg-primary color-primary-contrast p-1 position-absolute bottom-0 end-0">bottom-0 end-0</span>
</div>
```

## Un badge sur un bouton

```html
<button class="btn position-relative" type="button">
    Messages
    <span class="badge-solid theme-danger border-radius-pill position-absolute top-0 start-100 translate-middle">3<span class="visually-hidden"> non lus</span></span>
</button>
```

## Collé en haut

Faire défiler le bloc : l'en-tête reste en haut.

```html
<!-- Un parent qui a une hauteur, 8rem ici -->
<div class="overflow-y-auto border" role="region" aria-label="Exemple position-sticky" tabindex="0">
    <p class="bg-primary color-primary-contrast p-2 position-sticky top-0">position-sticky top-0</p>
    <p class="p-2">Un texte assez long pour que le bloc défile. L'en-tête reste collé en haut pendant que le reste passe dessous.</p>
    <p class="p-2">Un deuxième paragraphe, pour avoir assez de texte à faire défiler.</p>
</div>
```

## Selon l'écran

Une colonne collée à partir de md ; sur téléphone, elle défile avec la page.

```html
<aside class="md:position-sticky top-0">…</aside>
```

## Un calque sur une image

```html
<div class="position-relative">
    <img class="w-100 aspect-ratio-21x9 object-fit-cover" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
    <p class="position-absolute inset-0 d-flex align-items-center justify-content-center">
        <span class="bg-inverse color-inverse-contrast p-2">Le texte sur l'image</span>
    </p>
</div>
```

## Accessibilité

- Un en-tête fixé ou collé peut cacher l'élément qui a le focus (WCAG 2.4.11) : `scroll-padding-top` dans le site, et un en-tête bas.
- Une zone qui défile a `tabindex="0"`, un `role="region"` et un nom : elle se prend au clavier.

## À éviter

```html
<!-- Non : sans parent positionné, l'enfant part dans le coin de la page -->
<div><span class="position-absolute top-0 end-0">…</span></div>
<!-- Oui -->
<div class="position-relative"><span class="position-absolute top-0 end-0">…</span></div>
```

```html
<!-- Non : sans décalage, sticky ne colle pas -->
<header class="position-sticky">…</header>
<!-- Oui -->
<header class="position-sticky top-0">…</header>
```

```html
<!-- Non : z-index ne fait rien sur un élément static -->
<p class="z-index-3">…</p>
<!-- Oui -->
<p class="position-relative z-index-3">…</p>
```

## Limites

- Seul `position-*` a un préfixe d'écran ; les décalages et `z-index-*` valent pour tous.
- `z-index-0` à `-3`, entre voisins : `<dialog>` et `popover` passent au-dessus de tout sans z-index.
- `translate-middle` utilise `translate` : une animation `slide-in-*` ou `shake` sur le même élément le remplace. Mettre l'animation sur un enfant.
- En écriture de droite à gauche, `start-50 translate-middle` ne centre pas : `translate` recule toujours vers la gauche.

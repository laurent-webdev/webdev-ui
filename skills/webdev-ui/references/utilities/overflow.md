# Overflow

Ce qui dépasse d'une boîte : `overflow-*`, `overflow-x-*` et `overflow-y-*`, en `auto`, `hidden`, `clip` ou `visible`.

## Une zone qui défile

`overflow-y-auto` : une barre de défilement quand le texte dépasse.

```html
<!-- Un parent qui a une hauteur, 8rem ici -->
<div class="overflow-y-auto border p-2" role="region" aria-label="Conditions" tabindex="0">
    <p>Un texte plus long que la boîte. Il continue sur plusieurs lignes, pour dépasser la hauteur de la boîte et voir la barre de défilement apparaître quand le contenu ne tient plus dans son cadre.</p>
</div>
```

## Couper

`hidden` et `clip` coupent pareil ; `clip` ne crée pas de zone de défilement (`position-sticky` marche encore dedans).

```html
<div class="overflow-hidden border p-2">…</div>
<div class="overflow-clip border p-2">…</div>
```

## Un tableau large

Pour un tableau, `table-responsive` fait la même chose : le tableau défile seul sur un petit écran, la page ne déborde pas.

```html
<div class="table-responsive" role="region" aria-label="Tarifs" tabindex="0">
    <table class="table">
        <thead>
            <tr><th scope="col">Offre</th><th scope="col">Janvier</th><th scope="col">Février</th><th scope="col">Mars</th><th scope="col">Avril</th><th scope="col">Mai</th><th scope="col">Juin</th></tr>
        </thead>
        <tbody>
            <tr><th scope="row">Découverte</th><td>9 €</td><td>9 €</td><td>9 €</td><td>12 €</td><td>12 €</td><td>12 €</td></tr>
        </tbody>
    </table>
</div>
```

## Une animation qui entre par le côté

Pas de barre de défilement pendant le mouvement.

```html
<section class="overflow-x-clip">
    <div class="animation-slide-in-end">…</div>
</section>
```

## Accessibilité

- Une zone qui défile a `tabindex="0"` (elle se prend au clavier), un `role="region"` et un nom (`aria-label` ou `aria-labelledby`).
- Ce qui est coupé par `hidden` ou `clip` est perdu pour l'utilisateur : seulement pour du décor.

## À éviter

```html
<!-- Non : cache la barre, mais aussi le contenu qui dépasse (WCAG 1.4.10), et sticky ne marche plus -->
<body class="overflow-x-hidden">
<!-- Oui : corriger l'élément qui déborde (min-w-0, w-100 sans marge…) -->
<body>
```

```html
<!-- Non : sans tabindex, la zone ne défile pas au clavier dans Safari -->
<div class="overflow-y-auto">…</div>
<!-- Oui -->
<div class="overflow-y-auto" role="region" aria-label="Conditions" tabindex="0">…</div>
```

## Limites

- `overflow-x-auto` (ou `-hidden`) fait défiler aussi l'autre axe : un menu qui sort de la boîte est coupé. `clip` n'a pas ce défaut.
- Pas de `overflow-scroll` (barres toujours affichées) ni de préfixe d'écran.

# Flex

Les propriétés du flex au nom complet : `flex-direction-*`, `justify-content-*`, `align-items-*`, `align-self-*`, `flex-wrap-*`, `flex-grow-*` et `flex-shrink-*`.

## Direction

En colonne sur téléphone, en ligne à partir de md.

```html
<div class="d-flex flex-direction-column md:flex-direction-row gap-2">
    <p class="bg-primary-subtle p-2">Un</p>
    <p class="bg-primary-subtle p-2">Deux</p>
    <p class="bg-primary-subtle p-2">Trois</p>
</div>
```

## Sur la ligne

`justify-content-*` : le cadre montre le parent.

```html
<div class="d-flex justify-content-start gap-2 border"><p class="bg-primary-subtle p-2">start</p><p class="bg-primary-subtle p-2">start</p></div>
<div class="d-flex justify-content-center gap-2 border"><p class="bg-primary-subtle p-2">center</p><p class="bg-primary-subtle p-2">center</p></div>
<div class="d-flex justify-content-end gap-2 border"><p class="bg-primary-subtle p-2">end</p><p class="bg-primary-subtle p-2">end</p></div>
```

## L'espace qui reste

`space-between`, `-around` et `-evenly` : la différence se voit aux bords.

```html
<div class="d-flex justify-content-space-between border"><p class="bg-primary-subtle p-2">Un</p><p class="bg-primary-subtle p-2">Deux</p><p class="bg-primary-subtle p-2">Trois</p></div>
<div class="d-flex justify-content-space-around border"><p class="bg-primary-subtle p-2">Un</p><p class="bg-primary-subtle p-2">Deux</p><p class="bg-primary-subtle p-2">Trois</p></div>
<div class="d-flex justify-content-space-evenly border"><p class="bg-primary-subtle p-2">Un</p><p class="bg-primary-subtle p-2">Deux</p><p class="bg-primary-subtle p-2">Trois</p></div>
```

## En hauteur

`align-items-*` : le premier bloc est plus haut.

```html
<div class="d-flex align-items-start gap-2 border"><p class="bg-primary-subtle px-2 py-6">haut</p><p class="bg-primary-subtle p-2">start</p></div>
<div class="d-flex align-items-center gap-2 border"><p class="bg-primary-subtle px-2 py-6">haut</p><p class="bg-primary-subtle p-2">center</p></div>
<div class="d-flex align-items-end gap-2 border"><p class="bg-primary-subtle px-2 py-6">haut</p><p class="bg-primary-subtle p-2">end</p></div>
<div class="d-flex align-items-baseline gap-2 border"><p class="bg-primary-subtle px-2 py-6">haut</p><p class="bg-primary-subtle p-2">baseline</p></div>
<div class="d-flex align-items-stretch gap-2 border"><p class="bg-primary-subtle px-2 py-6">haut</p><p class="bg-primary-subtle p-2">stretch</p></div>
```

## Un enfant à part

`align-self-*` passe devant le `align-items-*` du parent.

```html
<div class="d-flex align-items-start gap-2 border">
    <p class="bg-primary-subtle px-2 py-6">haut</p>
    <p class="bg-primary-subtle p-2 align-self-center">center</p>
    <p class="bg-primary-subtle p-2 align-self-end">end</p>
</div>
```

## Un bouton dans une colonne

En colonne, un enfant s'étire ; `align-self-start` le garde à sa taille.

```html
<div class="d-flex flex-direction-column gap-2">
    <button class="btn" type="button">Étiré</button>
    <button class="btn align-self-start" type="button">align-self-start</button>
</div>
```

## Passer à la ligne

```html
<div class="d-flex flex-wrap-wrap gap-2">
    <p class="bg-primary-subtle p-2">Étiquette</p>
    <p class="bg-primary-subtle p-2">Une étiquette plus longue</p>
    <p class="bg-primary-subtle p-2">Étiquette</p>
    <p class="bg-primary-subtle p-2">Encore une étiquette</p>
    <p class="bg-primary-subtle p-2">Étiquette</p>
</div>
```

## Prendre la place qui reste

`flex-grow-1` : le texte s'étire ; `flex-shrink-0` : le bouton garde sa taille.

```html
<div class="d-flex align-items-center gap-2">
    <p class="bg-primary-subtle p-2 flex-grow-1">Un article dans le panier</p>
    <button class="btn flex-shrink-0" type="button">Supprimer</button>
</div>
```

## Accessibilité

- Pas de `order-*` ni de `*-reverse` : l'ordre affiché suit le HTML, celui du clavier et du lecteur d'écran (WCAG 1.3.2).

## À éviter

```html
<!-- Non : sans d-flex, les classes du flex ne font rien -->
<div class="justify-content-space-between">…</div>
<!-- Oui -->
<div class="d-flex justify-content-space-between">…</div>
```

```html
<!-- Non : un mot long fait déborder l'enfant flex -->
<div class="d-flex"><p>Anticonstitutionnellement…</p></div>
<!-- Oui : min-w-0 le laisse rétrécir -->
<div class="d-flex"><p class="min-w-0">Anticonstitutionnellement…</p></div>
```

## Limites

- `start` et `end` suivent le sens d'écriture (pas `flex-start` ni `left`).
- Pas de `align-content-*` : rarement utile ; dans le site.

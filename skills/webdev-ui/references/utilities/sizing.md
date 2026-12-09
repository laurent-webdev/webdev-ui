# Largeur et hauteur

Largeurs en pourcentage du parent (`w-25` à `w-100`, `w-auto`, `w-fit-content`), `min-w-0`, `h-100`, `h-100svh`, `min-h-0` et `min-h-100svh`.

## Largeur

```html
<p class="bg-primary-subtle p-2 w-25">w-25</p>
<p class="bg-primary-subtle p-2 w-33">w-33</p>
<p class="bg-primary-subtle p-2 w-50">w-50</p>
<p class="bg-primary-subtle p-2 w-66">w-66</p>
<p class="bg-primary-subtle p-2 w-75">w-75</p>
<p class="bg-primary-subtle p-2 w-100">w-100</p>
<p class="bg-primary-subtle p-2 w-fit-content">w-fit-content : la largeur du texte</p>
```

## Selon l'écran

Toute la largeur sur téléphone, la moitié à partir de md.

```html
<p class="bg-primary-subtle p-2 md:w-50">md:w-50</p>
```

## Un enfant flex qui rétrécit

`min-w-0` : le texte passe sous la largeur de son mot le plus long.

```html
<div class="d-flex gap-2">
    <p class="bg-primary-subtle p-2 flex-shrink-0">Icône</p>
    <p class="bg-primary-subtle p-2 min-w-0">Anticonstitutionnellementanticonstitutionnellement</p>
</div>
```

## Toute la hauteur du parent

`h-100` demande un parent qui a une hauteur, ici par `aspect-ratio-21x9`.

```html
<div class="d-flex align-items-start gap-2 aspect-ratio-21x9 border">
    <p class="bg-primary-subtle p-2">sans classe</p>
    <p class="bg-primary-subtle p-2 h-100">h-100</p>
</div>
```

## Le pied de page en bas de l'écran

Même quand la page est courte.

```html
<body class="d-flex flex-direction-column min-h-100svh">
    <main class="flex-grow-1">…</main>
    <footer>…</footer>
</body>
```

## L'en-tête et le pied toujours visibles

La mise en page de cette doc : sur grand écran, seul le contenu défile ; sur petit écran et en zoom, toute la page.

```html
<body class="d-flex flex-direction-column min-h-100svh lg:h-100svh">
    <header>…</header>
    <main class="card flex-grow-1 lg:min-h-0">
        <div class="card-body position-relative overflow-y-auto">…</div>
    </main>
    <footer>…</footer>
</body>
```

```css
/* La fenêtre ne défile plus : rendre la place gardée pour sa barre */
@media (width >= 64rem) {
    html { scrollbar-gutter: auto; }
}
```

- `lg:min-h-0` laisse le main plus petit que son contenu : sans lui, la page s'allonge.
- `position-relative` : un texte `visually-hidden` défile avec le contenu au lieu d'allonger la page.

## Accessibilité

- Une hauteur fixe sur un bloc de texte le coupe en zoom 200 % ou quand l'utilisateur agrandit l'interligne (WCAG 1.4.4 et 1.4.12).
- Au clavier, une zone qui défile se prend avec `tabindex="0"`, ou par un lien qu'elle contient.

## À éviter

```html
<!-- Non : 100 % du parent plus les marges, le bloc dépasse -->
<div class="w-100 mx-4">…</div>
<!-- Oui : un bloc prend déjà toute la place entre ses marges -->
<div class="mx-4">…</div>
```

```html
<!-- Non : en-tête et pied fixes sur tous les écrans, il ne reste presque rien au contenu sur un téléphone couché ou en zoom 400 % (WCAG 1.4.10) -->
<body class="d-flex flex-direction-column h-100svh">…</body>
<!-- Oui : seulement sur grand écran -->
<body class="d-flex flex-direction-column min-h-100svh lg:h-100svh">…</body>
```

## Limites

- `h-100` ne fait rien si le parent n'a pas de hauteur : la hauteur en % devient auto.
- Pas d'autres hauteurs (un bandeau à la moitié de l'écran) : dans le site, en svh.
- `min-h-100svh` prend la hauteur de l'écran avec les barres du navigateur : quand elles se cachent sur téléphone, il reste un peu de place en bas.

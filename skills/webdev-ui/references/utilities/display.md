# Display

`d-none`, `d-inline`, `d-inline-block`, `d-block`, `d-flex`, `d-inline-flex` et `d-grid`, avec un préfixe pour afficher ou cacher selon l'écran.

## Selon l'écran

Agrandir ou réduire la fenêtre autour de 768px (md).

```html
<p class="bg-primary-subtle p-2 d-none md:d-block">Visible à partir de md</p>
<p class="bg-primary-subtle p-2 md:d-none">Caché à partir de md</p>
```

## Dans le texte

`d-inline-block` prend un padding en hauteur, `d-inline-flex` range ses enfants.

```html
<p>Un <span class="bg-primary-subtle p-2 d-inline-block">bloc</span> dans le texte</p>
<p>Un <span class="bg-primary-subtle p-1 d-inline-flex gap-2"><span>un</span><span>deux</span></span> dans le texte</p>
```

## Boutons empilés

`d-grid` : toute la largeur, sur téléphone par exemple.

```html
<div class="d-grid gap-2">
    <button class="btn-solid theme-primary" type="button">Valider</button>
    <button class="btn" type="button">Annuler</button>
</div>
```

## Accessibilité

- `d-none` cache aussi le contenu aux lecteurs d'écran ; pour eux seuls, `visually-hidden`.
- Un contenu caché sur téléphone doit se trouver autrement (le même menu dans un drawer, par exemple).

## À éviter

```html
<!-- Non : à partir de lg, la grille s'affiche en bloc, sans ses colonnes -->
<div class="grid d-none lg:d-block">…</div>
<!-- Oui : la grille reprend son display à partir de lg -->
<div class="grid d-none lg:d-grid">…</div>
```

```html
<!-- Non : le JS ajoute ou retire une classe pour afficher -->
<div class="d-flex d-none" id="message">…</div>
<!-- Oui : l'attribut natif, que le JS change (message.hidden = false) ; il passe devant d-flex -->
<div class="d-flex" id="message" hidden>…</div>
```

## Limites

- Les préfixes suivent la largeur de l'écran, pas celle du parent.
- Pas de `d-table` ni de `d-contents` : une table s'écrit en `<table>`, et `display: contents` retire le rôle de certains éléments.

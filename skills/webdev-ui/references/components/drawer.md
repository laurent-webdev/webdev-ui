# Drawer

Un panneau qui glisse depuis un bord de l'écran : un `<dialog>` ouvert en modal, comme le dialogue. La classe dit le bord. Sur un `<aside>` ou un `<nav>`, le même panneau reste toujours là.

## Par défaut

```html
<button class="btn" type="button" commandfor="drawer-menu" command="show-modal">Menu</button>
<dialog class="drawer-start" id="drawer-menu" data-dialog closedby="any" aria-labelledby="drawer-menu-titre">
    <div class="drawer-header">
        <h2 class="fs-lg" id="drawer-menu-titre">Menu</h2>
        <button class="btn-close" type="button" commandfor="drawer-menu" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body">
        <nav aria-label="Menu principal">
            <ul class="navbar-list">
                <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
                <li><a class="navbar-item" href="#">Produits</a></li>
                <li><a class="navbar-item" href="#">Contact</a></li>
            </ul>
        </nav>
    </div>
</dialog>
```

## Les autres bords

`drawer-end` : toute la hauteur ; `drawer-top` et `drawer-bottom` : toute la largeur.

```html
<button class="btn" type="button" commandfor="drawer-droite" command="show-modal">drawer-end</button>
<button class="btn" type="button" commandfor="drawer-haut" command="show-modal">drawer-top</button>
<button class="btn" type="button" commandfor="drawer-bas" command="show-modal">drawer-bottom</button>

<dialog class="drawer-end" id="drawer-droite" data-dialog closedby="any" aria-labelledby="drawer-droite-titre">
    <div class="drawer-header">
        <h2 class="fs-lg" id="drawer-droite-titre">drawer-end</h2>
        <button class="btn-close" type="button" commandfor="drawer-droite" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body"><p>Le contenu du panneau.</p></div>
</dialog>
<dialog class="drawer-top" id="drawer-haut" data-dialog closedby="any" aria-labelledby="drawer-haut-titre">
    <div class="drawer-header">
        <h2 class="fs-lg" id="drawer-haut-titre">drawer-top</h2>
        <button class="btn-close" type="button" commandfor="drawer-haut" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body"><p>Le contenu du panneau.</p></div>
</dialog>
<dialog class="drawer-bottom" id="drawer-bas" data-dialog closedby="any" aria-labelledby="drawer-bas-titre">
    <div class="drawer-header">
        <h2 class="fs-lg" id="drawer-bas-titre">drawer-bottom</h2>
        <button class="btn-close" type="button" commandfor="drawer-bas" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body"><p>Le contenu du panneau.</p></div>
</dialog>
```

## Toujours là, à côté du contenu

Sur un `<aside>` : une colonne collée en haut de l'écran. Sous md, il se cache et le même contenu va dans un drawer, ouvert par un bouton.

```html
<button class="btn md:d-none" type="button" commandfor="drawer-filtres" command="show-modal">Filtres</button>
<dialog class="drawer-start" id="drawer-filtres" data-dialog closedby="any" aria-labelledby="drawer-filtres-titre">
    <div class="drawer-header">
        <h3 class="fs-lg" id="drawer-filtres-titre">Filtres</h3>
        <button class="btn-close" type="button" commandfor="drawer-filtres" command="close" aria-label="Fermer"></button>
    </div>
    <div class="drawer-body">…</div>
</dialog>

<div class="d-flex gap-4">
    <aside class="drawer-start d-none md:d-block" aria-label="Filtres">
        <div class="drawer-header">
            <h3 class="fs-lg">Filtres</h3>
        </div>
        <div class="drawer-body">…</div>
    </aside>
    <div class="flex-grow-1">…</div>
</div>
```

## Toujours là, contre le bord de l'écran

`position-fixed` en plus : un menu de côté. Il passe par-dessus la page, le site décale son contenu.

```html
<nav class="drawer-start position-fixed d-none md:d-block" aria-label="Menu">
    <div class="drawer-header"><p class="fs-lg fw-semibold">Mon site</p></div>
    <div class="drawer-body">
        <ul class="navbar-list">
            <li><a class="navbar-item" href="/" aria-current="page">Accueil</a></li>
            <li><a class="navbar-item" href="/produits">Produits</a></li>
        </ul>
    </div>
</nav>
```

```css
/* Dans le CSS du site : la place du panneau, à partir de md comme md:d-block */
@media (width >= 48rem) {
    body { padding-inline-start: calc(var(--drawer-width) + var(--drawer-inset) * 2); }
}
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --drawer-width | 20rem | largeur de `drawer-start` et `drawer-end` |
| --drawer-height | 20rem | hauteur de `drawer-top` et `drawer-bottom` |
| --drawer-padding-block | 1rem | haut et bas de l'en-tête et du corps |
| --drawer-padding-inline | 1rem | côtés de l'en-tête et du corps |
| --drawer-inset | 0.75rem | écart avec les bords de l'écran |
| --drawer-border-radius | --border-radius-md | coins |
| --drawer-border-width | --border-width | cadre |
| --drawer-transition-duration | 0.2s | glissement |

```css
/* Tous les drawers, collés au bord sans arrondi */
:root {
    --drawer-width: 24rem;
    --drawer-inset: 0px;
    --drawer-border-radius: 0px;
}

/* Un drawer du site */
.drawer-panier { --drawer-width: 30rem; }
```

## JavaScript

Le même que le dialogue : avec `data-dialog`, le panneau glisse vers son bord avant de se fermer. Événements du navigateur : `command`, `cancel`, `close`.

```js
document.getElementById('drawer-menu').addEventListener('close', () => { … });
```

## Accessibilité

- Un `<dialog>` modal : la page est inactive, Échap ferme, le focus entre dans le panneau puis revient.
- `aria-labelledby` vers le titre ; la croix visible, même avec `closedby="any"`.
- Toujours là : `<nav>` pour un menu, `<aside>` pour un contenu à côté, avec un `aria-label`.

## À éviter

```html
<!-- Non : un aside ouvert et fermé en JS, il faudrait refaire le focus, Échap et le fond -->
<aside class="drawer-start" hidden>…</aside>
<!-- Non : open affiche un panneau non modal -->
<dialog class="drawer-start" open>…</dialog>
<!-- Oui : un dialog ouvert par command="show-modal" -->
<dialog class="drawer-start" id="drawer-menu" data-dialog aria-labelledby="drawer-menu-titre">…</dialog>
```

```html
<!-- Non : fixé sans d-none md:d-block, il couvre presque tout un téléphone -->
<nav class="drawer-start position-fixed" aria-label="Menu">…</nav>
<!-- Oui, avec le décalage de la page dans le CSS du site -->
<nav class="drawer-start position-fixed d-none md:d-block" aria-label="Menu">…</nav>
```

```html
<!-- Non : drawer-top et drawer-bottom seulement sur un dialog -->
<aside class="drawer-top" aria-label="Annonce">…</aside>
```

## Limites

- Les limites du dialogue : fermeture animée seulement avec `data-dialog`, Échap deux fois, `preventDefault()` sur `cancel`, `closedby` fait par le JS dans Safari, navigateurs récents.
- Pas encore de couleurs ni de tailles.
- Collé : un ancêtre en `overflow: hidden` ou `auto` l'empêche de coller. Fixé : un ancêtre en `glass` devient sa référence.
- En écriture de droite à gauche, `drawer-start` glisse depuis la gauche.

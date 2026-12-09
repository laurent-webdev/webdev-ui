# Navbar

La barre de navigation du site : son nom, puis ses liens. Sur petit écran, un bouton ouvre les liens dans un drawer ; à partir du breakpoint choisi, ils passent dans la barre.

## Par défaut

Les liens sont écrits deux fois : dans la barre et dans le drawer. `md:navbar-expand` : dans la barre à partir de 768px (rétrécir la fenêtre pour voir le passage).

```html
<nav class="navbar md:navbar-expand" aria-label="Principal">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navbar-item" href="#">Produits</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
    <button class="btn navbar-toggle" type="button" commandfor="navbar-menu" command="show-modal" aria-label="Menu"></button>
    <dialog class="drawer-end" id="navbar-menu" data-dialog closedby="any" aria-labelledby="navbar-menu-titre">
        <div class="drawer-header">
            <h2 class="fs-lg" id="navbar-menu-titre">Menu</h2>
            <button class="btn-close" type="button" commandfor="navbar-menu" command="close" aria-label="Fermer"></button>
        </div>
        <div class="drawer-body">
            <ul class="navbar-list">
                <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
                <li><a class="navbar-item" href="#">Produits</a></li>
                <li><a class="navbar-item" href="#">Contact</a></li>
            </ul>
        </div>
    </dialog>
</nav>
```

## Quand passer les liens dans la barre

| Classe | Les liens dans la barre |
| --- | --- |
| aucune | jamais : le bouton et le drawer sur tous les écrans |
| navbar-expand | toujours : pas de bouton ni de drawer |
| xs:navbar-expand … 2xl:navbar-expand | à partir de ce breakpoint |

Toujours le drawer : une seule liste, celle du drawer.

```html
<nav class="navbar" aria-label="Compte">
    <a class="navbar-brand" href="#">Mon site</a>
    <button class="btn navbar-toggle" type="button" commandfor="navbar-compte" command="show-modal" aria-label="Menu"></button>
    <dialog class="drawer-end" id="navbar-compte" data-dialog closedby="any" aria-labelledby="navbar-compte-titre">
        <div class="drawer-header">
            <h2 class="fs-lg" id="navbar-compte-titre">Menu</h2>
            <button class="btn-close" type="button" commandfor="navbar-compte" command="close" aria-label="Fermer"></button>
        </div>
        <div class="drawer-body">
            <ul class="navbar-list">
                <li><a class="navbar-item" href="#">Profil</a></li>
                <li><button class="navbar-item" type="button">Se déconnecter</button></li>
            </ul>
        </div>
    </dialog>
</nav>
```

## Couleurs

La couleur n'apparaît qu'au survol, au clic et sur la page en cours.

```html
<nav class="navbar navbar-expand theme-primary" aria-label="Produits">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#">Accueil</a></li>
        <li><a class="navbar-item" href="#" aria-current="page">Produits</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
</nav>
```

## Variantes

Un fond de la couleur pour la barre ; le drawer garde le fond de la page.

```html
<nav class="navbar-subtle navbar-expand theme-primary" aria-label="Barre subtle">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
</nav>
<nav class="navbar-solid navbar-expand theme-primary" aria-label="Barre solid">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
</nav>
```

## Une barre colorée avec un drawer

Sur `navbar-solid`, le bouton du menu est un `btn-solid` d'un autre thème.

```html
<nav class="navbar-solid theme-primary md:navbar-expand" aria-label="Barre colorée">
    <a class="navbar-brand" href="#">Mon site</a>
    <ul class="navbar-list">
        <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navbar-item" href="#">Contact</a></li>
    </ul>
    <button class="btn-solid theme-inverse navbar-toggle" type="button" commandfor="navbar-couleur" command="show-modal" aria-label="Menu"></button>
    <dialog class="drawer-end" id="navbar-couleur" data-dialog closedby="any" aria-labelledby="navbar-couleur-titre">
        <div class="drawer-header">
            <h2 class="fs-lg" id="navbar-couleur-titre">Menu</h2>
            <button class="btn-close" type="button" commandfor="navbar-couleur" command="close" aria-label="Fermer"></button>
        </div>
        <div class="drawer-body">
            <ul class="navbar-list">
                <li><a class="navbar-item" href="#" aria-current="page">Accueil</a></li>
                <li><a class="navbar-item" href="#">Contact</a></li>
            </ul>
        </div>
    </dialog>
</nav>
```

## En haut de la page

`container` sur la navbar aligne son contenu sur celui de la page.

```html
<header class="border-bottom">
    <nav class="navbar md:navbar-expand container theme-primary" aria-label="Principal">
        <a class="navbar-brand" href="/">Mon site</a>
        <ul class="navbar-list">…</ul>
        <button class="btn-subtle navbar-toggle" type="button" commandfor="menu" command="show-modal" aria-label="Menu"></button>
        <dialog class="drawer-start" id="menu" data-dialog closedby="any" aria-labelledby="menu-titre">…</dialog>
    </nav>
</header>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --navbar-padding-block | 0.5rem | haut et bas de la barre |
| --navbar-padding-inline | 1rem | côtés de `navbar-subtle` et `navbar-solid` |
| --navbar-item-padding-block | 0.3125rem | haut et bas d'un lien |
| --navbar-item-padding-inline | 0.75rem | côtés d'un lien |
| --navbar-item-border-radius | --border-radius-md | coins du fond d'un lien |
| --navbar-item-border-width | --border-width | épaisseur du cadre transparent d'un lien |

```css
/* Toutes les barres : plus hautes, des liens en pilule */
:root {
    --navbar-padding-block: 1rem;
    --navbar-item-border-radius: var(--border-radius-pill);
}

/* Une barre du site */
.navbar-compacte { --navbar-item-padding-inline: 0.5rem; }
```

## Accessibilité

- Un `<nav>` avec un `aria-label` différent pour chaque navigation de la page.
- `aria-current="page"` dans les deux listes ; à l'écran, seulement le fond, sous 3:1 contre la page.
- Le bouton a un `aria-label` (« Menu ») ; il ouvre un dialogue modal, qui s'annonce lui-même : pas d'`aria-expanded`.
- Une seule liste se montre à la fois : l'autre n'est ni lue ni prise au clavier.

## À éviter

```html
<!-- Non : sans aria-label, le lecteur d'écran dit seulement « bouton » -->
<button class="btn navbar-toggle" type="button" commandfor="menu" command="show-modal"></button>
<!-- Non : une variante sans .theme-*, les traits sans fond ni cadre -->
<button class="btn-subtle navbar-toggle" type="button" commandfor="menu" command="show-modal" aria-label="Menu"></button>
<!-- Oui -->
<button class="btn navbar-toggle" type="button" commandfor="menu" command="show-modal" aria-label="Menu"></button>
```

```html
<!-- Non : la liste dans un <div>, elle s'empile sur tous les écrans -->
<nav class="navbar md:navbar-expand" aria-label="Principal">
    <div><ul class="navbar-list">…</ul></div>
</nav>
<!-- Non : md:navbar-expand sans la liste de la barre, aucun lien à partir de 768px -->
<nav class="navbar md:navbar-expand" aria-label="Principal">
    <button class="btn navbar-toggle" …></button>
    <dialog class="drawer-end" …>…</dialog>
</nav>
<!-- Oui : la liste enfant direct de la navbar, et la même dans le drawer -->
```

```html
<!-- Non : un div n'est pas une zone de navigation ; deux classes de barre -->
<div class="navbar" aria-label="Principal">…</div>
<nav class="navbar navbar-solid theme-primary" aria-label="Principal">…</nav>
<!-- Oui -->
<nav class="navbar-solid theme-primary" aria-label="Principal">…</nav>
```

```html
<!-- Non : colorée par les utilitaires, le voile gris des liens se voit mal -->
<header class="bg-primary color-primary-contrast">
    <nav class="navbar md:navbar-expand" aria-label="Principal">…</nav>
</header>
<!-- Oui -->
<nav class="navbar-solid theme-primary md:navbar-expand" aria-label="Principal">…</nav>
```

## Limites

- Élargir la fenêtre avec le drawer ouvert le laisse ouvert.
- Un lien vers une ancre de la même page (#contact) laisse le drawer ouvert.
- Dans la barre, un lien ne passe pas à la ligne : avec trop de liens, la barre dépasse de l'écran. Choisir un breakpoint plus grand.
- `navbar-expand` sans breakpoint garde les liens dans la barre même sur téléphone : à 320px, le nom du site et trois liens ne tiennent plus. Seulement pour une barre de deux liens courts ; sinon `md:navbar-expand` et le drawer.
- Pas de menu déroulant ni de barre fixée en haut au défilement ; pas de `container` à l'intérieur de la barre.

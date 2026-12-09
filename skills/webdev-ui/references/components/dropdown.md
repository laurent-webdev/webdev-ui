# Dropdown

Un menu qui s'ouvre sous un bouton : un `popover` natif, sans JavaScript. Échap ou un clic à côté le ferment.

## Par défaut

`popovertarget` sur le bouton, `popover` et le même `id` sur le menu.

```html
<button class="btn" type="button" popovertarget="menu-compte">Mon compte</button>
<div class="dropdown" id="menu-compte" popover>
    <a class="dropdown-item" href="#">Profil</a>
    <a class="dropdown-item" href="#">Réglages</a>
    <button class="dropdown-item" type="button" disabled>Factures (bientôt)</button>
    <hr>
    <button class="dropdown-item" type="button" popovertarget="menu-compte" popovertargetaction="hide">Se déconnecter</button>
</div>
```

## Couleurs

La couleur n'apparaît qu'au survol et au clic. Sur le menu, elle vaut pour tous ses éléments ; sur un élément, pour lui seul.

```html
<button class="btn" type="button" popovertarget="menu-couleur">Mon compte</button>
<div class="dropdown theme-primary" id="menu-couleur" popover>
    <a class="dropdown-item" href="#">Profil</a>
    <a class="dropdown-item" href="#">Réglages</a>
    <hr>
    <button class="dropdown-item theme-danger" type="button" popovertarget="menu-couleur" popovertargetaction="hide">Se déconnecter</button>
</div>
```

## Un panneau libre

```html
<button class="btn" type="button" popovertarget="menu-libre">Filtres</button>
<div class="dropdown p-4" id="menu-libre" popover>
    <p>Du texte, un formulaire de filtres…</p>
</div>
```

## Au bord de l'écran

Sans la place à droite, le menu s'aligne sur la fin du bouton ; en bas de la page, il s'ouvre au-dessus.

```html
<button class="btn" type="button" popovertarget="menu-bord">Mon compte</button>
<div class="dropdown" id="menu-bord" popover>
    <a class="dropdown-item" href="#">Profil</a>
    <a class="dropdown-item" href="#">Réglages</a>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --dropdown-padding-block | 0.25rem | haut et bas du panneau, autour des séparateurs |
| --dropdown-padding-inline | 0.25rem | côtés du panneau |
| --dropdown-item-padding-block | 0.375rem | haut et bas d'un élément |
| --dropdown-item-padding-inline | 0.75rem | côtés d'un élément |
| --dropdown-min-width | 10rem | largeur minimum |
| --dropdown-border-radius | --border-radius-md | coins |
| --dropdown-border-width | --border-width | cadre et séparateurs |

```css
/* Tous les menus, et des éléments plus hauts (40px) */
:root {
    --dropdown-min-width: 12rem;
    --dropdown-item-padding-block: 0.5rem;
}

/* Un menu du site */
.dropdown-langues { --dropdown-min-width: 6rem; }
```

## Accessibilité

- Le navigateur annonce que le bouton ouvre un panneau et s'il est ouvert : pas d'`aria-expanded` à écrire.
- Tab passe du bouton au menu, Échap le ferme et rend le focus au bouton.
- Pas de `role="menu"` : il est fait pour les menus d'application, parcourus avec les flèches.
- Un menu de navigation va dans un `<nav aria-label="…">`, avec son bouton ; un bouton à icône seule (⋮) a un `aria-label`.

## À éviter

```html
<!-- Non : redondant, et faux dès l'ouverture (l'attribut écrit ne change pas) -->
<button type="button" popovertarget="menu" aria-expanded="false">Menu</button>
<!-- Oui -->
<button type="button" popovertarget="menu">Menu</button>
```

```html
<!-- Non : annoncé comme un menu d'application, les flèches ne font rien -->
<div class="dropdown" id="menu" popover role="menu">
    <a class="dropdown-item" href="/profil" role="menuitem">Profil</a>
</div>
<!-- Oui -->
<div class="dropdown" id="menu" popover>
    <a class="dropdown-item" href="/profil">Profil</a>
</div>
```

```html
<!-- Non : popovertarget ne marche que sur un <button> -->
<a href="#" popovertarget="menu">Menu</a>
<!-- Oui -->
<button class="btn" type="button" popovertarget="menu">Menu</button>
```

```html
<!-- Non : le menu reste ouvert après le clic -->
<button class="dropdown-item" type="button">Supprimer</button>
<!-- Oui -->
<button class="dropdown-item" type="button" popovertarget="menu" popovertargetaction="hide">Supprimer</button>
```

```html
<!-- Non : le .theme-* du bouton ne colore pas le menu, qui n'est pas dans le bouton -->
<button class="btn-solid theme-primary" type="button" popovertarget="menu">Menu</button>
<div class="dropdown" id="menu" popover>…</div>
<!-- Oui : le .theme-* sur le menu -->
<button class="btn-solid theme-primary" type="button" popovertarget="menu">Menu</button>
<div class="dropdown theme-primary" id="menu" popover>…</div>
```

## Limites

- Placé par le positionnement CSS par ancre (Baseline 2026) ; dans un navigateur plus ancien, il s'ouvre en haut de la page, centré, hors de la vue si la page a défilé.
- Placé sur la page, il défile avec elle : près du bas de l'écran, il s'ouvre quand même dessous et se voit en faisant défiler.
- S'ouvre au clic, pas au survol ; pas d'animation.
- Un menu plus haut que la place disponible dépasse de l'écran.
- Pas encore de tailles, de titres de groupe ni de sous-menus.

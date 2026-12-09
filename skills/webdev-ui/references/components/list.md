# Liste

Une liste encadrée, un trait entre les éléments : du texte, ou des liens et des boutons cliquables sur toute la ligne.

## Du texte

```html
<ul class="list">
    <li>Un élément</li>
    <li>Un deuxième élément</li>
    <li>Un troisième, assez long pour passer à la ligne dans une colonne étroite</li>
</ul>
```

## Des liens et des boutons

`list-item` sur le lien ou le bouton : toute la ligne se clique.

```html
<ul class="list">
    <li><a class="list-item" href="#">Profil</a></li>
    <li><a class="list-item" href="#">Réglages</a></li>
    <li><button class="list-item" type="button" disabled>Factures (bientôt)</button></li>
    <li><button class="list-item" type="button">Se déconnecter</button></li>
</ul>
```

## Couleurs et élément en cours

La couleur n'apparaît qu'au survol, au clic et sur l'élément en cours (`aria-current`). Sur la liste, elle vaut pour tous ses éléments ; sur un élément, pour lui seul.

```html
<nav aria-label="Mon compte">
    <ul class="list theme-primary">
        <li><a class="list-item" href="#">Profil</a></li>
        <li><a class="list-item" href="#" aria-current="page">Réglages</a></li>
        <li><a class="list-item" href="#">Notifications</a></li>
        <li><button class="list-item theme-danger" type="button">Se déconnecter</button></li>
    </ul>
</nav>
```

## Sans bordure

Pour un menu de côté, ou une liste dans une carte qui a déjà son cadre.

```html
<nav aria-label="Paramètres">
    <ul class="list list-borderless theme-primary">
        <li><a class="list-item" href="#">Profil</a></li>
        <li><a class="list-item" href="#" aria-current="page">Réglages</a></li>
        <li><a class="list-item" href="#">Notifications</a></li>
    </ul>
</nav>
```

## Tailles

Le padding, le texte et l'interligne : des lignes de 26, 33, 40 et 47px. Sans classe : md.

```html
<ul class="list list-xs">
    <li>list-xs</li>
    <li>Un élément</li>
</ul>
<ul class="list list-sm">
    <li>list-sm</li>
    <li>Un élément</li>
</ul>
<ul class="list list-md">
    <li>list-md</li>
    <li>Un élément</li>
</ul>
<ul class="list list-lg">
    <li>list-lg</li>
    <li>Un élément</li>
</ul>
```

## Un texte et un badge

```html
<ul class="list">
    <li><a class="list-item d-flex justify-content-space-between align-items-center gap-2" href="#">Messages <span class="badge-subtle theme-primary">12<span class="visually-hidden"> non lus</span></span></a></li>
    <li><a class="list-item d-flex justify-content-space-between align-items-center gap-2" href="#">Factures <span class="badge-subtle theme-danger">1 en retard</span></a></li>
</ul>
```

## Sans style

`list-unstyled`, seule : ni puces, ni retrait, ni cadre ; le lecteur d'écran l'annonce toujours comme une liste. L'écart vient de la grille ou du flex.

```html
<ul class="list-unstyled d-grid gap-2">
    <li><a class="link" href="#">Livraison</a></li>
    <li><a class="link" href="#">Contact</a></li>
    <li><a class="link" href="#">Mentions légales</a></li>
</ul>
<ul class="list-unstyled d-flex flex-wrap-wrap gap-2">
    <li><span class="badge">Design</span></li>
    <li><span class="badge">Contenu</span></li>
    <li><span class="badge">Développement</span></li>
</ul>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --list-item-padding-block | 0.5rem | haut et bas d'un élément |
| --list-item-padding-inline | 1rem | côtés d'un élément |
| --list-border-radius | --border-radius-md | coins |
| --list-border-width | --border-width | cadre et traits (0px dans `list-borderless`) |

```css
/* Toutes les listes sans taille (list-md garde 0.5rem) : des éléments plus bas (36px), des coins carrés */
:root {
    --list-item-padding-block: 0.375rem;
    --list-border-radius: 0px;
}

/* Une taille */
.list-lg { --list-item-padding-inline: 1.5rem; }

/* Une liste du site */
.menu-compte { --list-item-padding-inline: 0.75rem; }
```

## Accessibilité

- Un `<ul>` et des `<li>` : le lecteur d'écran annonce « liste, 3 éléments ».
- Une liste de navigation va dans un `<nav aria-label="…">` ; `aria-current="page"` sur le lien de la page affichée.
- L'élément en cours n'est montré que par la couleur de son fond, sous 3:1 contre la page (WCAG 1.4.1 et 1.4.11) ; le lecteur d'écran l'annonce.

## À éviter

```html
<!-- Non : sans <ul> ni <li>, pas de liste annoncée, pas de traits -->
<div class="list">
    <a class="list-item" href="/profil">Profil</a>
</div>
<!-- Oui -->
<ul class="list">
    <li><a class="list-item" href="/profil">Profil</a></li>
</ul>
```

```html
<!-- Non : list-item sur un texte, il prend un fond au survol comme s'il se cliquait -->
<li class="list-item">Un élément de texte</li>
<!-- Oui : list-item seulement sur un lien ou un bouton -->
<li>Un élément de texte</li>
```

```html
<!-- Non : pas de classe d'état -->
<a class="list-item active" href="/reglages">Réglages</a>
<!-- Oui : le lecteur d'écran l'annonce -->
<a class="list-item" href="/reglages" aria-current="page">Réglages</a>
```

```html
<!-- Non : role="list" est inutile, le W3C le signale -->
<ul class="list" role="list">…</ul>
<!-- Non : sur un fond plein, le survol et l'élément en cours ne se voient plus -->
<div class="card-solid theme-primary">
    <ul class="list">…</ul>
</div>
```

## Limites

- Sans puces par `list-style-type: ""` : la liste reste annoncée dans Safari d'après un test de 2023, à vérifier avec VoiceOver.
- Un `<ol class="list">` ou `list-unstyled` perd ses numéros.
- Pas encore de liste horizontale ni de titres de groupe.

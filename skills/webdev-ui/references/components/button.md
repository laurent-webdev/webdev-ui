# Bouton

Une variante pour la forme, un `.theme-*` pour la couleur. `btn` seul : le bouton sans couleur.

## Par défaut

```html
<button class="btn" type="button">Annuler</button>
```

## Variantes

```html
<button class="btn-solid theme-primary" type="button">Solid</button>
<button class="btn-outline theme-primary" type="button">Outline</button>
<button class="btn-subtle theme-primary" type="button">Subtle</button>
<button class="btn-text theme-primary" type="button">Text</button>
<button class="btn-link theme-primary" type="button">Link</button>
```

## Couleurs

```html
<button class="btn-solid theme-primary" type="button">Primary</button>
<button class="btn-solid theme-secondary" type="button">Secondary</button>
<button class="btn-solid theme-accent" type="button">Accent</button>
<button class="btn-solid theme-success" type="button">Success</button>
<button class="btn-solid theme-danger" type="button">Danger</button>
<button class="btn-solid theme-warning" type="button">Warning</button>
<button class="btn-solid theme-info" type="button">Info</button>
<button class="btn-solid theme-neutral" type="button">Neutral</button>
<button class="btn-solid theme-inverse" type="button">Inverse</button>
```

## Couleur sur un parent

Tous les boutons prennent la couleur du parent ; celui qui a son `.theme-*` garde le sien.

```html
<div class="theme-danger d-flex flex-wrap-wrap gap-2">
    <button class="btn-solid" type="button">Supprimer</button>
    <button class="btn-outline" type="button">Archiver</button>
    <button class="btn-outline theme-neutral" type="button">Annuler</button>
</div>
```

## Tailles

24, 31, 36 et 41px de haut.

```html
<button class="btn-solid theme-primary btn-xs" type="button">btn-xs</button>
<button class="btn-solid theme-primary btn-sm" type="button">btn-sm</button>
<button class="btn-solid theme-primary btn-md" type="button">btn-md</button>
<button class="btn-solid theme-primary btn-lg" type="button">btn-lg</button>
```

## Lien ou bouton

`<a>` pour aller vers une page, `<button>` pour une action : le même rendu.

```html
<a class="btn-outline theme-primary" href="#">Voir le produit</a>
<button class="btn-solid theme-primary" type="button">Ajouter au panier</button>
```

## Désactivé

Un `<fieldset disabled>` désactive aussi tous ses boutons.

```html
<button class="btn" type="button" disabled>Annuler</button>
<button class="btn-solid theme-primary" type="button" disabled>Enregistrer</button>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --btn-padding-block | 0.3125rem | haut et bas |
| --btn-padding-inline | 0.75rem | côtés |
| --btn-border-radius | --border-radius-md | coins |
| --btn-border-width | --border-width | épaisseur du cadre |

```css
/* Tous les boutons sans taille (btn-md garde 1rem) */
:root { --btn-padding-inline: 1.25rem; }

/* Une taille */
.btn-lg { --btn-padding-inline: 1.5rem; }

/* Un bouton du site */
.btn-hero { --btn-padding-inline: 2rem; }
```

## Accessibilité

- `<button type="button">` pour une action, `<a href>` pour une page : le bon rôle, Entrée et Espace sans JavaScript.
- Le texte dit l'action (« Enregistrer », pas « OK ») ; une icône seule a un `aria-label`.
- `btn-xs` fait 24px de haut, la cible tactile minimale (WCAG 2.5.8).

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<button class="btn-solid" type="button">Valider</button>
<!-- Oui -->
<button class="btn-solid theme-primary" type="button">Valider</button>
```

```html
<!-- Non : btn et une variante ensemble -->
<button class="btn btn-solid theme-primary" type="button">Valider</button>
<!-- Oui : la variante seule -->
<button class="btn-solid theme-primary" type="button">Valider</button>
```

```html
<!-- Non : une <div> ne se prend pas au clavier et n'est pas annoncée comme un bouton -->
<div class="btn" onclick="valider()">Valider</div>
<!-- Oui -->
<button class="btn" type="button">Valider</button>
```

```html
<!-- Non : une action dans un lien -->
<a class="btn" href="#" onclick="supprimer()">Supprimer</a>
<!-- Oui : un lien change de page, un bouton fait une action -->
<button class="btn" type="button">Supprimer</button>
```

## Limites

- Sur un fond plein (`bg-*`), seul `btn-solid` d'un autre thème ; son contour de focus peut y manquer de contraste.
- Pas encore de lien désactivé, de bouton à icône seule ni de groupe de boutons.

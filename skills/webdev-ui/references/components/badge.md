# Badge

Une étiquette dans le texte, qui suit sa taille. Une variante pour la forme, un `.theme-*` pour la couleur.

## Par défaut

```html
<span class="badge">Brouillon</span>
```

## Variantes

```html
<span class="badge-solid theme-success">Payée</span>
<span class="badge-subtle theme-success">Payée</span>
<span class="badge-outline theme-success">Payée</span>
```

## Couleurs

```html
<span class="badge-solid theme-primary">Primary</span>
<span class="badge-solid theme-secondary">Secondary</span>
<span class="badge-solid theme-accent">Accent</span>
<span class="badge-solid theme-success">Success</span>
<span class="badge-solid theme-danger">Danger</span>
<span class="badge-solid theme-warning">Warning</span>
<span class="badge-solid theme-info">Info</span>
<span class="badge-solid theme-neutral">Neutral</span>
<span class="badge-solid theme-inverse">Inverse</span>
```

## La taille suit le texte

0.75em du texte autour, jamais moins de 12px.

```html
<p class="fs-3xl">Titre <span class="badge-solid theme-primary">Nouveau</span></p>
<p class="fs-lg">Texte fs-lg <span class="badge-solid theme-primary">Nouveau</span></p>
<p class="fs-sm">Texte fs-sm <span class="badge-solid theme-primary">Nouveau</span></p>
```

## Dans un bouton

Le texte `visually-hidden` dit ce que compte le nombre.

```html
<button class="btn-solid theme-primary" type="button">
    Messages <span class="badge-solid theme-inverse">4<span class="visually-hidden"> non lus</span></span>
</button>
<button class="btn" type="button">
    Notifications <span class="badge-solid theme-danger">12<span class="visually-hidden"> nouvelles</span></span>
</button>
```

## En pastille

```html
<span class="badge-solid theme-success border-radius-pill">En ligne</span>
<span class="badge-subtle theme-warning border-radius-pill">En attente</span>
<span class="badge-outline theme-danger border-radius-pill">Hors ligne</span>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --badge-padding-block | 0.25em | haut et bas |
| --badge-padding-inline | 0.5em | côtés |
| --badge-border-radius | --border-radius-md | coins |
| --badge-border-width | --border-width | cadre |

```css
/* Tous les badges en pastille */
:root { --badge-border-radius: 50rem; }

/* Un badge du site */
.badge-statut { --badge-padding-inline: 0.75em; }
```

## Accessibilité

- Le texte du badge dit ce qu'il veut dire : la couleur ne suffit pas (WCAG 1.4.1).
- Un nombre seul a besoin d'un texte `visually-hidden` (« non lus »).

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<span class="badge-subtle">Nouveau</span>
<!-- Oui -->
<span class="badge-subtle theme-primary">Nouveau</span>
```

```html
<!-- Non : un badge ne se clique pas (pas de survol ni de clic visibles) -->
<a class="badge-subtle theme-primary" href="/tag/css">CSS</a>
<!-- Oui : une étiquette cliquable est un bouton -->
<a class="btn-subtle btn-xs theme-primary" href="/tag/css">CSS</a>
```

```html
<!-- Non : une pastille vide, seule la couleur dit « en ligne » -->
<span class="badge-solid theme-success"></span> Camille
<!-- Oui -->
Camille <span class="badge-solid theme-success">En ligne</span>
```

```html
<!-- Non : sur un fond plein, badge-subtle et badge-outline ne se lisent pas -->
<button class="btn-solid theme-primary" type="button">Messages <span class="badge-outline">4</span></button>
<!-- Oui : badge-solid d'un autre thème -->
<button class="btn-solid theme-primary" type="button">Messages <span class="badge-solid theme-inverse">4</span></button>
```

```html
<!-- Non : le texte d'un badge ne passe pas à la ligne, il dépasse de l'écran sur téléphone -->
<span class="badge">Livraison offerte dès 50 € d'achat en France métropolitaine</span>
<!-- Oui : quelques mots -->
<span class="badge">Livraison offerte</span>
```

## Limites

- Pas de classes de taille : le badge suit le texte autour.
- En clair, le cadre de `badge-subtle` se voit à peine : le fond léger délimite le badge.
- Un badge vide reste affiché : le site le cache (`hidden`) quand le compteur est à 0.

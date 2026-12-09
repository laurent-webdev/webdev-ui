# Variables

Tout se règle par des variables CSS, sans rien recompiler, sauf les breakpoints. Les globales sont ici ; celles d'un composant sont sur sa page.

## Changer une valeur

Dans `:root`, partout ; sur une classe du site, seulement dans ce bloc et ses enfants.

```css
/* Tout le site */
:root {
    --color-primary: light-dark(oklch(0.55 0.15 150), oklch(0.7 0.15 150));
    --border-radius-md: 0.5rem;
}

/* Les boutons d'un bloc du site */
.encadre { --btn-border-radius: 0px; }
```

- Le CSS du framework est dans des `@layer` : celui du site gagne toujours, sans `!important`.
- Une couleur a une valeur claire et une sombre : `light-dark(clair, sombre)`.
- Une longueur à zéro s'écrit `0px` : un `0` sans unité casse les `calc()` qui la lisent.

## Couleurs

`settings/_colors.scss`, en oklch.

| Variable | Rôle |
| --- | --- |
| --color-primary | couleur principale de la marque |
| --color-secondary | deuxième couleur de la marque |
| --color-accent | couleur d'accent |
| --color-success | succès |
| --color-danger | erreur, danger |
| --color-warning | avertissement |
| --color-info | information |
| --color-neutral | gris |
| --color-inverse | presque noir en clair, presque blanc en sombre |
| --color-background | fond de la page |
| --border-color | bordures décoratives |
| --box-shadow-color | toutes les ombres |
| --backdrop-background-color | la page assombrie derrière un dialogue |
| --glass-background-color | fond du verre (`glass`) |

### Dérivées

Calculées dans le navigateur : changer `--color-primary` les change toutes.

| Dérivée | Rôle |
| --- | --- |
| --color-*-contrast | noir ou blanc, lisible sur la couleur pleine |
| --color-*-state | mélangée au fond au survol et au clic |
| --color-*-subtle | fond léger |
| --color-*-emphasis | texte coloré, lisible sur la page et sur le fond léger |
| --color-*-emphasis-strong | texte sur le fond léger renforcé |
| --color-*-border, --color-*-subtle-border | bordures décoratives |

## Espacements

`settings/_spacing.scss` : l'échelle des marges, des paddings et des gaps.

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --space | 0.25rem | un cran : la changer agrandit ou réduit toute l'échelle |
| --space-0 à --space-12 | 0px à 3rem | n crans (`--space-4` = 1rem) |

## Typographie

`settings/_typography.scss`.

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --font-family | polices du système | texte |
| --font-family-monospace | polices du système | code |
| --font-size-xs à -lg | 12, 14, 16, 18px | texte, tailles fixes |
| --font-size-xl à -6xl | de 20-24px à 48-80px | titres, grandissent avec l'écran |
| --font-weight-light à -bold | 300 à 700 | graisses |
| --line-height-xs à -6xl | 1.5 à 1.2 | interligne de chaque taille |
| --heading-font-weight | --font-weight-medium | graisse des titres |

## Formes et états

`settings/_variables.scss`.

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --border-width | 1px | toutes les bordures, composants compris |
| --border-radius-xs à -xl | 2 à 10px | arrondis ; md pour les composants |
| --box-shadow-xs à -xl | de plus en plus hautes | ombres |
| --backdrop-filter | blur(5px) | flou de la page derrière un dialogue |
| --glass-backdrop-filter | blur(16px) saturate(180%) | ce qui est derrière le verre |
| --state-mix-soft | 20% | survol |
| --state-mix-strong | 30% | clic |
| --focus-outline-width | 2px | épaisseur du contour de focus |
| --focus-outline-offset | 1px | écart du contour de focus |
| --text-decoration-thickness | max(1px, 0.0625rem, 0.04em) | soulignement des liens : deux fois au survol, trois fois au clic |
| --text-underline-offset | 0.15em | distance entre le texte et le soulignement |
| --disabled-opacity | 0.5 | élément désactivé |

## À éviter

```css
/* Non : --btn-border-radius est calculé dans :root, il ne relit pas la valeur du bloc */
.encadre { --border-radius-md: 0px; }

/* Oui : la variable du composant */
.encadre { --btn-border-radius: 0px; }
```

```css
/* Non : sans light-dark(), la même couleur dans les deux thèmes */
:root { --color-primary: oklch(0.55 0.15 150); }

/* Oui */
:root { --color-primary: light-dark(oklch(0.55 0.15 150), oklch(0.7 0.15 150)); }
```

## Limites

- Les breakpoints sont des variables SCSS : `var()` ne marche pas dans une media query.
- Une variable qui en lit une autre est calculée dans `:root` : sur un bloc, changer la variable du composant, pas la globale.

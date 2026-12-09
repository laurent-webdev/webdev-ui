# Bouton de fermeture

Un bouton carré avec une croix, pour fermer. Les mêmes variantes et couleurs que le bouton.

## Par défaut

```html
<button class="btn-close" type="button" aria-label="Fermer"></button>
```

## Variantes

```html
<button class="btn-close-solid theme-danger" type="button" aria-label="Fermer"></button>
<button class="btn-close-subtle theme-danger" type="button" aria-label="Fermer"></button>
<button class="btn-close-outline theme-danger" type="button" aria-label="Fermer"></button>
```

## Couleurs

```html
<button class="btn-close-solid theme-primary" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-secondary" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-accent" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-success" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-danger" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-warning" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-info" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-neutral" type="button" aria-label="Fermer"></button>
<button class="btn-close-solid theme-inverse" type="button" aria-label="Fermer"></button>
```

## Tailles

La hauteur du bouton de la même taille : 24, 31, 36 et 41px. Sans classe : xs.

```html
<button class="btn-close btn-close-xs" type="button" aria-label="Fermer"></button>
<button class="btn-close btn-close-sm" type="button" aria-label="Fermer"></button>
<button class="btn-close btn-close-md" type="button" aria-label="Fermer"></button>
<button class="btn-close btn-close-lg" type="button" aria-label="Fermer"></button>
```

## Fermer un dialogue

```html
<button class="btn-close" type="button" commandfor="dialog-compte" command="close" aria-label="Fermer"></button>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --btn-close-width | 1.5rem | côté du carré (la croix suit) |
| --btn-close-border-radius | --border-radius-md | coins |
| --btn-close-border-width | --border-width | épaisseur du cadre |

```css
/* Tous les boutons de fermeture sans taille (btn-close-xs garde 24px) */
:root { --btn-close-width: 2rem; }

/* Une taille */
.btn-close-lg { --btn-close-width: 3rem; }

/* Un bouton du site */
.btn-close-rond { --btn-close-border-radius: 50%; }
```

## Accessibilité

- La croix n'a pas de texte : `aria-label="Fermer"` donne son nom au bouton.
- 24px au plus petit, la cible tactile minimale (WCAG 2.5.8).
- En contraste élevé (Windows), la croix prend la couleur des boutons du système.

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<button class="btn-close-subtle" type="button" aria-label="Fermer"></button>
<!-- Oui -->
<button class="btn-close-subtle theme-neutral" type="button" aria-label="Fermer"></button>
```

```html
<!-- Non : sans aria-label, le lecteur d'écran dit seulement « bouton » -->
<button class="btn-close" type="button"></button>
<!-- Non : × est lu « multiplication » et s'affiche en plus de la croix -->
<button class="btn-close" type="button">×</button>
<!-- Oui -->
<button class="btn-close" type="button" aria-label="Fermer"></button>
```

```html
<!-- Non : sur un fond plein, btn-close-outline ne se lit pas -->
<dialog class="dialog-solid theme-primary">
    <button class="btn-close-outline" type="button" aria-label="Fermer"></button>
</dialog>
<!-- Oui : btn-close-solid du même thème, le carré se fond dans le fond -->
<dialog class="dialog-solid theme-primary">
    <button class="btn-close-solid" type="button" aria-label="Fermer"></button>
</dialog>
```

## Limites

- Sur un fond léger de la même couleur, `btn-close-subtle` a le même fond : seule la croix se voit.
- Sur un fond plein, le contour de focus peut manquer de contraste, comme pour les boutons.
- Pas d'état désactivé.

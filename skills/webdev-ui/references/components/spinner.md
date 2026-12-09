# Spinner

Un cercle qui tourne pendant un chargement, de la couleur et de la taille du texte. Toujours avec un texte, dans un `role="status"`.

## Par défaut

```html
<p role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
```

## Couleurs

Les utilitaires `color-*-emphasis`.

```html
<p role="status" aria-live="polite"><span class="spinner color-primary-emphasis"></span> Chargement…</p>
<p role="status" aria-live="polite"><span class="spinner color-success-emphasis"></span> Envoi…</p>
<p role="status" aria-live="polite"><span class="spinner color-danger-emphasis"></span> Suppression…</p>
```

## Tailles

Le spinner suit la taille du texte : les utilitaires `fs-*`.

```html
<p class="fs-sm" role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
<p class="fs-2xl" role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
<p class="fs-4xl" role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
```

## Dans un bouton

```html
<button class="btn-solid theme-primary" type="button"><span class="spinner"></span> Envoi…</button>
```

## Sans texte visible

`visually-hidden` : caché à l'écran, lu par les lecteurs d'écran.

```html
<p role="status" aria-live="polite">
    <span class="spinner color-primary-emphasis"></span>
    <span class="visually-hidden">Chargement…</span>
</p>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --spinner-width | 1em | taille |
| --spinner-border-width | 0.125em | épaisseur du cercle |

```css
/* Tous les spinners */
:root { --spinner-border-width: 0.2em; }

/* Un spinner du site */
.loader { --spinner-width: 3rem; }
```

## Accessibilité

- Un texte (visible ou `visually-hidden`) dans un `role="status" aria-live="polite"` : le lecteur d'écran l'annonce.
- La zone `role="status"` est dans la page avant que le JS du site y mette le spinner : elle n'est annoncée que quand son contenu change.
- Les animations réduites figent le cercle : c'est le texte qui dit que ça charge.

## À éviter

```html
<!-- Non : seul, il n'est pas annoncé, et il est figé si les animations sont réduites -->
<span class="spinner"></span>
<!-- Oui -->
<p role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
```

```html
<!-- Non : color-* est la couleur brute, à peine visible (1,87:1 sur blanc) -->
<span class="spinner color-success"></span>
<!-- Non : sans effet, le spinner ne lit pas les .theme-* -->
<span class="spinner theme-success"></span>
<!-- Oui -->
<span class="spinner color-success-emphasis"></span>
```

## Limites

- La vitesse est celle de `animation-spin` : `--animation-spin-duration` règle les deux.

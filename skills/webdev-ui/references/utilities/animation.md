# Animation

Huit animations d'apparition, d'erreur et de chargement, une classe chacune, sans JavaScript ; coupées quand l'utilisateur demande moins d'animations.

## Apparition

L'animation se joue quand l'élément s'affiche : au chargement, ou quand le JS retire `hidden`.

```html
<p class="bg-primary-subtle p-2 animation-fade-in">animation-fade-in</p>
<p class="bg-primary-subtle p-2 animation-slide-in-top">animation-slide-in-top</p>
<p class="bg-primary-subtle p-2 animation-slide-in-bottom">animation-slide-in-bottom</p>
<p class="bg-primary-subtle p-2 animation-slide-in-start">animation-slide-in-start</p>
<p class="bg-primary-subtle p-2 animation-slide-in-end">animation-slide-in-end</p>
<p class="bg-primary-subtle p-2 animation-scale-in">animation-scale-in</p>
<p class="bg-primary-subtle p-2 animation-shake">animation-shake</p>
```

## Chargement

Toujours un texte à côté de l'icône.

```html
<p class="d-flex align-items-center gap-2" role="status" aria-live="polite">
    <svg class="animation-spin" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1a7 7 0 1 0 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    Chargement…
</p>
```

## Un message qui apparaît

Le JS retire `hidden` (`message.hidden = false`) ; la zone `role="status"` est là dès le chargement.

```html
<div role="status" aria-live="polite">
    <p class="animation-slide-in-top" id="message" hidden>Enregistré</p>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --animation-fade-in-duration | 0.3s | `animation-fade-in` |
| --animation-slide-in-duration | 0.3s | les quatre `animation-slide-in-*` |
| --animation-scale-in-duration | 0.3s | `animation-scale-in` |
| --animation-shake-duration | 0.8s | `animation-shake` |
| --animation-spin-duration | 1s | un tour d'`animation-spin` |

```css
/* Tout le site */
:root { --animation-fade-in-duration: 0.6s; }

/* Un bloc du site */
.hero { --animation-slide-in-duration: 0.5s; }
```

## Accessibilité

- `prefers-reduced-motion: reduce` coupe tout (reset) : l'élément apparaît d'un coup, la secousse ne se voit pas, l'icône est figée.
- Une zone `role="status"` cachée puis affichée avec son message n'est en général pas lue : la zone reste, le message apparaît dedans.

## À éviter

```html
<!-- Non : la secousse seule ne dit pas l'erreur, et ne se voit pas si les animations sont réduites -->
<input class="form-input animation-shake" type="email" name="email" aria-label="E-mail">
<!-- Oui : un message écrit (WCAG 3.3.1) -->
<input class="form-input animation-shake" type="email" name="email" aria-label="E-mail" aria-invalid="true" aria-describedby="email-erreur">
<p class="fs-sm color-danger-emphasis" id="email-erreur">L'adresse doit contenir un @.</p>
```

```html
<!-- Non : une icône seule n'est pas annoncée -->
<svg class="animation-spin" aria-hidden="true">…</svg>
<!-- Oui -->
<p role="status" aria-live="polite"><svg class="animation-spin" aria-hidden="true">…</svg> Chargement…</p>
```

## Limites

- Une animation se joue une fois, à l'affichage : pour la rejouer, cacher puis réafficher l'élément.
- Pas d'animation de disparition : le JS attend la fin avant de cacher (le dialogue et le toast le font).
- `slide-in-start`, `-end` et `shake` bougent sur le côté : hors d'un container, une barre de défilement peut apparaître un instant ; `overflow-x-clip` sur la section.
- `slide-in-start` arrive toujours de la gauche : l'écriture de droite à gauche n'est pas encore prise en charge.

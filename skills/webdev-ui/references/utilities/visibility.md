# Visibility

`visibility-hidden` cache un élément en gardant sa place ; `visibility-visible` réaffiche un enfant d'un parent caché.

## Garder la place

```html
<p>Avant <span class="visibility-hidden">caché</span> après</p>
```

## Un enfant visible

```html
<p class="visibility-hidden">Parent caché, <span class="visibility-visible">enfant visible</span></p>
```

## Cacher : quelle classe ?

| Classe | Garde sa place | Lu par les lecteurs d'écran | Cliquable, focusable |
| --- | --- | --- | --- |
| hidden, d-none | non | non | non |
| visibility-hidden | oui | non | non |
| opacity-0 | oui | oui | oui |
| visually-hidden | non | oui | oui |

## À éviter

```html
<!-- Non : caché aussi aux lecteurs d'écran -->
<span class="visibility-hidden">Chargement…</span>
<!-- Oui : pour eux seuls -->
<span class="visually-hidden">Chargement…</span>
```

```html
<!-- Non : visibility-visible ne réaffiche que dans un parent visibility-hidden -->
<div class="opacity-0"><p class="visibility-visible">…</p></div>
```

## Limites

- Pas de préfixe d'écran : pour cacher selon l'écran, `d-none md:d-block` (la place n'est pas gardée).

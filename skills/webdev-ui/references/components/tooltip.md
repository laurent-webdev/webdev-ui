# Tooltip

Un court texte qui s'affiche au survol ou au focus clavier d'un bouton ou d'un lien : un `popover` natif, ouvert et fermé par le JavaScript du framework. Échap le ferme.

## Par défaut

Le tooltip suit son bouton dans le HTML ; `aria-describedby` sur le bouton, le même `id` sur le tooltip.

```html
<button class="btn" type="button" aria-describedby="tooltip-enregistrer">Enregistrer</button>
<span class="tooltip" id="tooltip-enregistrer" role="tooltip" popover="manual" data-tooltip>Ctrl + S</span>
```

## Bouton à icône seule

Le tooltip donne son nom au bouton : `aria-labelledby` à la place d'`aria-describedby`.

```html
<button class="btn" type="button" aria-labelledby="tooltip-supprimer"><span aria-hidden="true">🗑️</span></button>
<span class="tooltip" id="tooltip-supprimer" role="tooltip" popover="manual" data-tooltip>Supprimer</span>
```

## Dans un texte

Sur un lien : un `<span>` se place aussi dans un paragraphe.

```html
<p>
    Prix affichés
    <a class="link" href="#" aria-describedby="tooltip-ttc">TTC</a><span class="tooltip" id="tooltip-ttc" role="tooltip" popover="manual" data-tooltip>Toutes taxes comprises : TVA de 20 % incluse</span>,
    livraison offerte dès 50 €.
</p>
```

## Solid

`tooltip-solid` et un `.theme-*` : un fond plein. Avec `theme-inverse`, le tooltip sombre en thème clair, clair en thème sombre.

```html
<button class="btn" type="button" aria-describedby="tooltip-inverse">Copier le lien</button>
<span class="tooltip-solid theme-inverse" id="tooltip-inverse" role="tooltip" popover="manual" data-tooltip>Copie l'adresse de la page</span>
<button class="btn" type="button" aria-describedby="tooltip-primary">Publier</button>
<span class="tooltip-solid theme-primary" id="tooltip-primary" role="tooltip" popover="manual" data-tooltip>Visible par tout le monde</span>
```

## Subtle

`tooltip-subtle` et un `.theme-*` : un fond léger, le texte dans la couleur du thème.

```html
<button class="btn" type="button" aria-describedby="tooltip-info">Brouillon</button>
<span class="tooltip-subtle theme-info" id="tooltip-info" role="tooltip" popover="manual" data-tooltip>Enregistré il y a 2 minutes</span>
<button class="btn" type="button" aria-describedby="tooltip-danger">Vider la corbeille</button>
<span class="tooltip-subtle theme-danger" id="tooltip-danger" role="tooltip" popover="manual" data-tooltip>12 fichiers supprimés pour de bon</span>
```

## En verre

`glass` sur un `tooltip` sans couleur : ce qui est derrière se voit, flouté.

```html
<button class="btn" type="button" aria-describedby="tooltip-verre">Partager</button>
<span class="tooltip glass" id="tooltip-verre" role="tooltip" popover="manual" data-tooltip>Envoie le lien par e-mail</span>
```

## Au bord de l'écran

Au-dessus du bouton, centré ; sans la place, dessous ; trop près d'un bord, aligné sur un côté du bouton.

```html
<button class="btn" type="button" aria-describedby="tooltip-bord">Exporter</button>
<span class="tooltip" id="tooltip-bord" role="tooltip" popover="manual" data-tooltip>Un fichier CSV, à ouvrir dans un tableur</span>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --tooltip-padding-block | 0.25rem | haut et bas |
| --tooltip-padding-inline | 0.5rem | côtés |
| --tooltip-max-width | 15rem | largeur maximum, le texte passe à la ligne |
| --tooltip-border-radius | --border-radius-md | coins |
| --tooltip-border-width | --border-width | cadre |

```css
/* Tous les tooltips */
:root {
    --tooltip-padding-inline: 0.75rem;
    --tooltip-max-width: 20rem;
}

/* Un tooltip du site */
.tooltip-raccourci { --tooltip-padding-inline: 0.375rem; }
```

## JavaScript

Rien à écrire : `dist/js/webdev-ui.js` ouvre le tooltip au survol (souris, stylet) et au focus clavier, et le ferme quand le pointeur ou le focus part, ou par Échap. Un seul ouvert à la fois. Pas d'événement à nous : celui du popover natif, `toggle`, sur le tooltip.

| Attribut | Sur | Rôle |
| --- | --- | --- |
| aria-describedby | le bouton | l'`id` du tooltip, qui le décrit |
| aria-labelledby | le bouton à icône seule | l'`id` du tooltip, qui le nomme |
| data-tooltip | le tooltip | ouvert et fermé par le framework |
| popover="manual" | le tooltip | fermé au chargement ; ouvert, au-dessus de tout, jamais coupé par un parent |
| role="tooltip" | le tooltip | annoncé comme une bulle d'aide |

## Accessibilité

- Le lecteur d'écran lit le tooltip après le nom du bouton (`aria-describedby`), ou comme son nom (`aria-labelledby`), même quand il est fermé.
- Ouvert au focus clavier ; Échap le ferme sans bouger le pointeur ni le focus ; la souris peut passer dessus sans qu'il se ferme (WCAG 1.4.13).
- Échap ferme d'abord le tooltip : un dialogue ou un dropdown qui le contient reste ouvert.
- Du texte seulement : rien à cliquer ni à atteindre au clavier dedans.

## À éviter

```html
<!-- Non : solid ou subtle sans .theme-* n'a pas de couleur, le texte se perd sur la page -->
<span class="tooltip-solid" id="tooltip" role="tooltip" popover="manual" data-tooltip>…</span>
<!-- Oui -->
<span class="tooltip-solid theme-inverse" id="tooltip" role="tooltip" popover="manual" data-tooltip>…</span>
```

```html
<!-- Non : le verre remplace le fond plein, le texte noir ou blanc devient illisible -->
<span class="tooltip-solid theme-primary glass" id="tooltip" role="tooltip" popover="manual" data-tooltip>…</span>
<!-- Oui : glass sur un tooltip sans couleur -->
<span class="tooltip glass" id="tooltip" role="tooltip" popover="manual" data-tooltip>…</span>
```

```html
<!-- Non : title ouvre en plus la bulle du navigateur -->
<button class="btn" type="button" title="Ctrl + S" aria-describedby="tooltip">Enregistrer</button>
<!-- Oui -->
<button class="btn" type="button" aria-describedby="tooltip">Enregistrer</button>
```

```html
<!-- Non : un <span> ne se prend pas au clavier, le tooltip ne s'ouvre qu'à la souris -->
<span aria-describedby="tooltip">TTC</span>
<!-- Oui : un lien ou un bouton -->
<a class="link" href="/conditions-de-vente#prix" aria-describedby="tooltip">TTC</a>
```

```html
<!-- Non : un lien dans un tooltip ne se prend pas au clavier -->
<span class="tooltip" id="tooltip" role="tooltip" popover="manual" data-tooltip>Voir <a href="/aide">l'aide</a></span>
<!-- Oui : un dropdown, ouvert au clic -->
<button class="btn" type="button" popovertarget="aide">Aide</button>
<div class="dropdown p-4" id="aide" popover>Voir <a class="link" href="/aide">l'aide</a></div>
```

```html
<!-- Non : un bouton désactivé ne reçoit ni le survol ni le focus, le tooltip ne s'ouvre jamais -->
<button class="btn" type="button" disabled aria-describedby="tooltip">Payer</button>
<!-- Oui : la raison écrite à côté -->
<button class="btn" type="button" disabled>Payer</button>
<p class="fs-sm">Acceptez les conditions pour payer.</p>
```

## Limites

- Au doigt, pas de survol : le tooltip ne s'ouvre pas. Rien d'indispensable dans un tooltip : une consigne de champ va sous le champ.
- Sans JavaScript, il ne s'ouvre pas ; le lecteur d'écran le lit quand même.
- Placé par le positionnement CSS par ancre (Baseline 2026) ; dans un navigateur plus ancien, il s'ouvre loin de son bouton.
- Pas de flèche : elle ne suivrait pas le tooltip quand il passe sous le bouton. Pas d'animation ni de délai.

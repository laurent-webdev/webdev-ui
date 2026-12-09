# Toast

Des messages courts qui s'empilent dans un coin de l'écran, puis se ferment seuls. Le site ajoute le toast dans un conteneur ; le minuteur est en CSS.

## Le conteneur

Une fois dans la page, vide au chargement, à la fin du `<body>`.

```html
<div class="toast-container" role="status" aria-live="polite" aria-atomic="false" popover="manual" data-toast></div>
```

## Par défaut

Un texte dans un seul élément, puis la croix `data-toast-close`. Il se ferme après 5 secondes, en pause au survol et au focus.

```html
<div class="toast">
    <p>Brouillon enregistré.</p>
    <button class="btn-close" type="button" aria-label="Fermer" data-toast-close></button>
</div>
```

## Variantes

La croix : `btn-close-solid` sur `toast-solid`, `btn-close-subtle` sur les autres.

```html
<div class="toast-solid theme-danger">
    <p>Erreur : le profil n'a pas été enregistré.</p>
    <button class="btn-close-solid" type="button" aria-label="Fermer" data-toast-close></button>
</div>
<div class="toast-subtle theme-success">
    <p>Succès : profil enregistré.</p>
    <button class="btn-close-subtle" type="button" aria-label="Fermer" data-toast-close></button>
</div>
<div class="toast-outline theme-info">
    <p>Information : une mise à jour est disponible.</p>
    <button class="btn-close-subtle" type="button" aria-label="Fermer" data-toast-close></button>
</div>
```

## Avec une action

Un lien ou un autre bouton que la croix : pas de minuteur, il reste jusqu'à la croix (WCAG 2.2.1).

```html
<div class="toast">
    <p>Message supprimé.</p>
    <button class="btn-solid theme-primary btn-sm" type="button">Annuler</button>
    <button class="btn-close" type="button" aria-label="Fermer" data-toast-close></button>
</div>
<div class="toast-subtle theme-info">
    <p>Nouveau message de Camille. <a class="link" href="#">Voir le message</a></p>
    <button class="btn-close-subtle" type="button" aria-label="Fermer" data-toast-close></button>
</div>
```

## Ajouter un toast en JavaScript

Un `<template>` par message ; le site en ajoute une copie au conteneur. Un texte qui change : `textContent`, jamais `innerHTML`.

```html
<template id="toast-enregistre">
    <div class="toast-subtle theme-success">
        <p>Succès : profil enregistré.</p>
        <button class="btn-close-subtle" type="button" aria-label="Fermer" data-toast-close></button>
    </div>
</template>
```

```js
const modele = document.getElementById('toast-enregistre');
document.querySelector('[data-toast]').append(modele.content.cloneNode(true));
```

## Position

`toast-container-top` et `toast-container-start` se combinent. Sans elles, en bas à droite.

```html
<div class="toast-container toast-container-top" id="toasts-haut" role="status" aria-live="polite" aria-atomic="false" popover="manual" data-toast></div>
<div class="toast-container toast-container-start" id="toasts-gauche" role="status" aria-live="polite" aria-atomic="false" popover="manual" data-toast></div>
<div class="toast-container toast-container-top toast-container-start" id="toasts-haut-gauche" role="status" aria-live="polite" aria-atomic="false" popover="manual" data-toast></div>
```

## Depuis un dialogue

Le dialogue modal passe devant le conteneur de la page : il a le sien, sans `popover`.

```html
<dialog class="dialog dialog-sm" id="dialog-profil" data-dialog closedby="any" aria-labelledby="dialog-profil-titre">
    <div class="dialog-header">
        <h3 class="fs-lg" id="dialog-profil-titre">Modifier le profil</h3>
        <button class="btn-close" type="button" commandfor="dialog-profil" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <button class="btn-solid theme-primary" type="button">Enregistrer</button>
        <div class="toast-container" role="status" aria-live="polite" aria-atomic="false" data-toast></div>
    </div>
</dialog>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --toast-padding-block | 0.75rem | haut et bas d'un toast |
| --toast-padding-inline | 1rem | côtés d'un toast |
| --toast-border-radius | --border-radius-md | coins |
| --toast-border-width | --border-width | cadre |
| --toast-width | 22rem | largeur du conteneur |
| --toast-inset | 1rem | écart avec les bords de l'écran |
| --toast-duration | 5s | temps d'affichage |
| --toast-transition-duration | 0.2s | apparition et fondu |

```css
/* Tous les toasts : 8 secondes */
:root { --toast-duration: 8s; }

/* Le conteneur du haut, sous un en-tête de 4rem */
.toast-container-top { --toast-inset: 5rem; }

/* Un toast du site */
.toast-erreur { --toast-duration: 12s; }
```

## JavaScript

Rien à écrire : `dist/js/webdev-ui.js` ouvre les conteneurs au chargement et retire les toasts fermés. Pas d'événement. Un conteneur ajouté plus tard : `showPopover()`.

| Attribut | Sur | Rôle |
| --- | --- | --- |
| data-toast | le conteneur | ouvert au chargement, ses toasts retirés à la fin |
| data-toast-close | la croix | ferme le toast qui la contient |
| data-closing | le toast, posé par le JS | le fondu de fermeture |

## Accessibilité

- Le conteneur est une zone `role="status"` présente dès le chargement : chaque toast ajouté est lu, sans interrompre.
- `aria-atomic="false"` : seul le nouveau toast est lu, pas toute la pile.
- Le texte dit le type du message (« Erreur : ») ; une erreur qui demande d'agir va dans la page (une alerte).
- Le toast ne prend pas le focus ; animations réduites : ni glissement ni fondu, mais il reste 5 secondes.

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de fond -->
<div class="toast-subtle">…</div>
<!-- Non : role="alert" interrompt la lecture et double l'annonce du conteneur -->
<div class="toast-solid theme-danger" role="alert">…</div>
<!-- Oui -->
<div class="toast-solid theme-danger">…</div>
```

```html
<!-- Non : sans popover, il passe sous ce qui est positionné ; sans data-toast, il n'est jamais ouvert -->
<div class="toast-container" role="status" aria-live="polite" aria-atomic="false"></div>
<!-- Non : dans un dialogue, avec popover, il reste sous le dialogue -->
<dialog class="dialog">
    <div class="toast-container" role="status" aria-live="polite" aria-atomic="false" popover="manual" data-toast></div>
</dialog>
```

```html
<!-- Non : le texte et la croix sont sur une ligne, le titre et le paragraphe se mettent côte à côte -->
<div class="toast">
    <h3>Profil</h3>
    <p>Enregistré.</p>
    <button class="btn-close" type="button" aria-label="Fermer" data-toast-close></button>
</div>
<!-- Oui : le texte dans un seul élément -->
<div class="toast">
    <div><h3>Profil</h3><p>Enregistré.</p></div>
    <button class="btn-close" type="button" aria-label="Fermer" data-toast-close></button>
</div>
```

```js
// Non : un message d'utilisateur écrit en HTML peut contenir du code, et les toasts déjà là sont réécrits
conteneur.innerHTML += `<div class="toast"><p>${message}</p>…</div>`;
// Non : la zone role="status" ajoutée avec son message, rien n'est lu
document.body.append(conteneurAvecToast);
// Oui : la copie d'un template, le texte par textContent
const toast = modele.content.cloneNode(true);
toast.querySelector('p').textContent = message;
conteneur.append(toast);
```

## Limites

- Fermé à la croix au clavier, le focus repart au début de la page.
- Quand un toast part, ceux d'au-dessus descendent d'un coup. Pas de limite au nombre de toasts.
- Un toast déjà dans le HTML au chargement n'est pas lu : après un rechargement, une alerte.
- Sur `toast-solid`, le contour de focus de la croix est sous 3:1 en sombre.

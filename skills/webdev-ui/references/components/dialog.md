# Dialogue

Un `<dialog>` natif, ouvert et fermé sans JavaScript par `command` et `commandfor`. Avec `data-dialog`, le JS du framework l'efface aussi à la fermeture.

## Par défaut

Échap ou un bouton le ferment ; le focus revient sur le bouton d'ouverture.

```html
<button class="btn-solid theme-primary" type="button" commandfor="dialog-compte" command="show-modal">Mon compte</button>
<dialog class="dialog" id="dialog-compte" data-dialog aria-labelledby="dialog-compte-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-compte-titre">Mon compte</h2>
        <button class="btn-close" type="button" commandfor="dialog-compte" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <p>Le contenu du dialogue.</p>
    </div>
    <div class="dialog-footer">
        <button class="btn" type="button" commandfor="dialog-compte" command="close">Annuler</button>
        <button class="btn-solid theme-primary" type="button" commandfor="dialog-compte" command="close">Enregistrer</button>
    </div>
</dialog>
```

## Fermer en cliquant à côté

| closedby | Échap | Clic à côté | Bouton du dialogue |
| --- | --- | --- | --- |
| any | oui | oui | oui |
| closerequest (défaut) | oui | non | oui |
| none | non | non | oui |

```html
<button class="btn" type="button" commandfor="dialog-aide" command="show-modal">Aide</button>
<dialog class="dialog" id="dialog-aide" data-dialog closedby="any" aria-labelledby="dialog-aide-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-aide-titre">Aide</h2>
        <button class="btn-close" type="button" commandfor="dialog-aide" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <p>Un clic à côté le ferme aussi.</p>
    </div>
</dialog>
```

## Fermer seulement par un bouton

`closedby="none"` : pour un choix obligatoire, un bouton par réponse et pas de croix.

```html
<button class="btn" type="button" commandfor="dialog-modifications" command="show-modal">Quitter</button>
<dialog class="dialog" id="dialog-modifications" data-dialog closedby="none" aria-labelledby="dialog-modifications-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-modifications-titre">Modifications non enregistrées</h2>
    </div>
    <div class="dialog-body">
        <p>Ni Échap ni un clic à côté ne le ferment : il faut choisir.</p>
    </div>
    <div class="dialog-footer">
        <button class="btn" type="button" commandfor="dialog-modifications" command="close">Ne pas enregistrer</button>
        <button class="btn-solid theme-primary" type="button" commandfor="dialog-modifications" command="close">Enregistrer</button>
    </div>
</dialog>
```

## Variantes

Sur `dialog-solid` : un `btn-solid` d'un autre thème, la croix `btn-close-solid` du même thème.

```html
<button class="btn" type="button" commandfor="dialog-solid" command="show-modal">dialog-solid</button>
<dialog class="dialog-solid theme-primary" id="dialog-solid" data-dialog aria-labelledby="dialog-solid-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-solid-titre">dialog-solid</h2>
        <button class="btn-close-solid" type="button" commandfor="dialog-solid" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <p>Texte noir ou blanc. <a class="link color-inherit" href="#">Un lien</a></p>
    </div>
    <div class="dialog-footer">
        <button class="btn-solid theme-inverse" type="button" commandfor="dialog-solid" command="close">OK</button>
    </div>
</dialog>

<button class="btn" type="button" commandfor="dialog-subtle" command="show-modal">dialog-subtle</button>
<dialog class="dialog-subtle theme-success" id="dialog-subtle" data-dialog aria-labelledby="dialog-subtle-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-subtle-titre">dialog-subtle</h2>
        <button class="btn-close-subtle" type="button" commandfor="dialog-subtle" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <p>Le texte de la page. <a class="link" href="#">Un lien</a></p>
    </div>
    <div class="dialog-footer">
        <button class="btn-solid" type="button" commandfor="dialog-subtle" command="close">OK</button>
    </div>
</dialog>

<button class="btn" type="button" commandfor="dialog-outline" command="show-modal">dialog-outline</button>
<dialog class="dialog-outline theme-neutral" id="dialog-outline" data-dialog aria-labelledby="dialog-outline-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-outline-titre">dialog-outline</h2>
        <button class="btn-close-subtle" type="button" commandfor="dialog-outline" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <p>Le fond de la page, un cadre de la couleur.</p>
    </div>
</dialog>
```

## Tailles

La largeur du breakpoint du même nom : 360, 576, 768 (le défaut), 1024 et 1280px.

```html
<button class="btn" type="button" commandfor="dialog-xs" command="show-modal">dialog-xs</button>
<button class="btn" type="button" commandfor="dialog-sm" command="show-modal">dialog-sm</button>
<button class="btn" type="button" commandfor="dialog-md" command="show-modal">dialog-md</button>
<button class="btn" type="button" commandfor="dialog-lg" command="show-modal">dialog-lg</button>
<button class="btn" type="button" commandfor="dialog-xl" command="show-modal">dialog-xl</button>

<dialog class="dialog dialog-xs" id="dialog-xs" data-dialog aria-labelledby="dialog-xs-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-xs-titre">dialog-xs</h2>
        <button class="btn-close" type="button" commandfor="dialog-xs" command="close" aria-label="Fermer"></button>
    </div>
</dialog>
<dialog class="dialog dialog-sm" id="dialog-sm" data-dialog aria-labelledby="dialog-sm-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-sm-titre">dialog-sm</h2>
        <button class="btn-close" type="button" commandfor="dialog-sm" command="close" aria-label="Fermer"></button>
    </div>
</dialog>
<dialog class="dialog dialog-md" id="dialog-md" data-dialog aria-labelledby="dialog-md-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-md-titre">dialog-md</h2>
        <button class="btn-close" type="button" commandfor="dialog-md" command="close" aria-label="Fermer"></button>
    </div>
</dialog>
<dialog class="dialog dialog-lg" id="dialog-lg" data-dialog aria-labelledby="dialog-lg-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-lg-titre">dialog-lg</h2>
        <button class="btn-close" type="button" commandfor="dialog-lg" command="close" aria-label="Fermer"></button>
    </div>
</dialog>
<dialog class="dialog dialog-xl" id="dialog-xl" data-dialog aria-labelledby="dialog-xl-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-xl-titre">dialog-xl</h2>
        <button class="btn-close" type="button" commandfor="dialog-xl" command="close" aria-label="Fermer"></button>
    </div>
</dialog>
```

## La croix à gauche

La croix se place selon son ordre dans le HTML.

```html
<button class="btn" type="button" commandfor="dialog-croix" command="show-modal">Croix à gauche</button>
<dialog class="dialog" id="dialog-croix" data-dialog aria-labelledby="dialog-croix-titre">
    <div class="dialog-header">
        <button class="btn-close" type="button" commandfor="dialog-croix" command="close" aria-label="Fermer"></button>
        <h2 class="fs-lg" id="dialog-croix-titre">Croix à gauche</h2>
    </div>
    <div class="dialog-body">
        <p>Le titre suit la croix.</p>
    </div>
</dialog>
```

## Une confirmation

`role="alertdialog"` ; `autofocus` sur le choix sans risque ; le JS du site lit le `value` du bouton dans `returnValue`.

```html
<button class="btn-solid theme-danger" type="button" commandfor="dialog-supprimer" command="show-modal">Supprimer le fichier</button>
<dialog class="dialog dialog-xs" id="dialog-supprimer" data-dialog role="alertdialog" aria-labelledby="dialog-supprimer-titre" aria-describedby="dialog-supprimer-texte">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-supprimer-titre">Supprimer le fichier ?</h2>
    </div>
    <div class="dialog-body">
        <p id="dialog-supprimer-texte">Le fichier rapport.pdf sera supprimé définitivement.</p>
    </div>
    <div class="dialog-footer">
        <button class="btn" type="button" commandfor="dialog-supprimer" command="close" autofocus>Annuler</button>
        <button class="btn-solid theme-danger" type="button" commandfor="dialog-supprimer" command="close" value="supprimer">Supprimer</button>
    </div>
</dialog>
```

## Un contenu long

Le dialogue ne dépasse pas de l'écran : tout le dialogue défile, en-tête compris.

```html
<button class="btn" type="button" commandfor="dialog-conditions" command="show-modal">Conditions d'utilisation</button>
<dialog class="dialog" id="dialog-conditions" data-dialog aria-labelledby="dialog-conditions-titre">
    <div class="dialog-header">
        <h2 class="fs-lg" id="dialog-conditions-titre">Conditions d'utilisation</h2>
        <button class="btn-close" type="button" commandfor="dialog-conditions" command="close" aria-label="Fermer"></button>
    </div>
    <div class="dialog-body">
        <!-- Un long texte -->
    </div>
    <div class="dialog-footer">
        <button class="btn-solid theme-primary" type="button" commandfor="dialog-conditions" command="close">J'ai lu</button>
    </div>
</dialog>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --dialog-padding-block | 1rem | haut et bas de l'en-tête, du corps et du pied |
| --dialog-padding-inline | 1rem | côtés de l'en-tête, du corps et du pied |
| --dialog-border-radius | --border-radius-md | coins |
| --dialog-border-width | --border-width | cadre et traits |
| --dialog-width | 48rem | largeur |
| --dialog-transition-duration | 0.2s | apparition et disparition |
| --backdrop-background-color | noir à 50 % (65 % en sombre) | fond qui assombrit la page |
| --backdrop-filter | blur(5px) | flou de la page |

```css
/* Tous les dialogues sans taille ; un fond plus clair, sans flou */
:root {
    --dialog-width: 40rem;
    --backdrop-background-color: oklch(0 0 0 / 0.3);
    --backdrop-filter: none;
}

/* Un dialogue du site */
.dialog-panier { --dialog-width: 50rem; }
```

## JavaScript

Rien à écrire : `dist/js/webdev-ui.js` anime la fermeture de tous les `<dialog data-dialog>` et, dans Safari, ferme au clic à côté les dialogues modaux en `closedby="any"`. Les événements sont ceux du navigateur.

| Événement | Envoyé |
| --- | --- |
| command | un bouton `commandfor` l'ouvre ou le ferme (`event.source` = le bouton) |
| cancel | Échap, clic à côté, `command="request-close"` ou `requestClose()` |
| close | le dialogue est fermé, après l'animation |

```js
// Le choix de la confirmation
document.getElementById('dialog-supprimer').addEventListener('close', (event) => {
    if (event.target.returnValue === 'supprimer') { … }
});

// Fermer depuis le JS du site : animé ; close() ferme d'un coup
dialog.requestClose();
```

## Accessibilité

- Toujours `command="show-modal"` : la page est inactive, Échap ferme, le focus entre dans le dialogue puis revient.
- `aria-labelledby` vers le titre ; au moins un bouton visible pour fermer.
- `autofocus` sur l'élément à utiliser en premier ; sinon le focus va sur la croix.
- `<div class="dialog-header">` et non `<header>` : hors d'un `<main>`, il deviendrait l'en-tête de toute la page.

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de fond, la page se voit à travers -->
<dialog class="dialog-solid">…</dialog>
<!-- Oui -->
<dialog class="dialog-solid theme-neutral">…</dialog>
```

```html
<!-- Non : open affiche un dialogue non modal (pas de fond, Échap ne ferme pas) -->
<dialog class="dialog" open>…</dialog>
<!-- Non : pas de tabindex sur un dialog -->
<dialog class="dialog" tabindex="-1">…</dialog>
<!-- Oui : ouvert par un bouton command="show-modal" -->
<dialog class="dialog" id="dialog-compte" data-dialog aria-labelledby="dialog-compte-titre">…</dialog>
```

```html
<!-- Non : closedby="none" sans bouton, la personne est bloquée -->
<dialog class="dialog" closedby="none"><p>Chargement…</p></dialog>
<!-- Oui : un chargement s'affiche dans la page -->
<p role="status" aria-live="polite"><span class="spinner"></span> Chargement…</p>
```

## Limites

- `command` et `commandfor` sont récents (Baseline 2025) : ailleurs, le JS du site ouvre avec `showModal()`.
- `closedby` n'est pas encore dans Safari : `dist/js/webdev-ui.js` y fait le clic à côté d'un dialogue modal en `closedby="any"` ; `closedby="none"` y reste ignoré, Échap ferme.
- La fermeture ne s'anime qu'avec `data-dialog` ; `close()` et `<form method="dialog">` ferment d'un coup. Échap pressé deux fois ferme d'un coup.
- Avec `data-dialog`, `preventDefault()` sur `cancel` ne garde pas le dialogue ouvert : `closedby="none"`, ou pas de `data-dialog`.
- Le flou peut saccader sur un vieux téléphone : `--backdrop-filter: none`.

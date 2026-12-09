# Onglets

Une rangée d'onglets qui affichent un panneau à la fois. Le HTML porte l'état de départ, le JavaScript du framework le change au clic et au clavier.

## Par défaut

Onglet choisi : `aria-selected="true"` ; les autres : `tabindex="-1"` et leur panneau `hidden`.

```html
<div class="tab" role="tablist" aria-label="Mon compte" data-tab>
    <button class="tab-item" id="onglet-profil" type="button" role="tab" aria-selected="true" aria-controls="panneau-profil">Profil</button>
    <button class="tab-item" id="onglet-securite" type="button" role="tab" aria-selected="false" aria-controls="panneau-securite" tabindex="-1">Sécurité</button>
    <button class="tab-item" id="onglet-factures" type="button" role="tab" aria-selected="false" aria-controls="panneau-factures" tabindex="-1" disabled>Factures (bientôt)</button>
</div>
<div class="pt-4" id="panneau-profil" role="tabpanel" aria-labelledby="onglet-profil" tabindex="0">
    <p>Nom, photo, adresse e-mail.</p>
</div>
<div class="pt-4" id="panneau-securite" role="tabpanel" aria-labelledby="onglet-securite" tabindex="0" hidden>
    <p>Mot de passe, double authentification.</p>
</div>
<div class="pt-4" id="panneau-factures" role="tabpanel" aria-labelledby="onglet-factures" tabindex="0" hidden>
    <p>Les factures.</p>
</div>
```

## Couleurs

La couleur colore le trait de l'onglet choisi et le fond au survol.

```html
<div class="tab theme-primary" role="tablist" aria-label="Commandes" data-tab>
    <button class="tab-item" id="onglet-en-cours" type="button" role="tab" aria-selected="true" aria-controls="panneau-en-cours">En cours</button>
    <button class="tab-item" id="onglet-livrees" type="button" role="tab" aria-selected="false" aria-controls="panneau-livrees" tabindex="-1">Livrées</button>
</div>
<div class="pt-4" id="panneau-en-cours" role="tabpanel" aria-labelledby="onglet-en-cours" tabindex="0">
    <p>2 commandes en cours.</p>
</div>
<div class="pt-4" id="panneau-livrees" role="tabpanel" aria-labelledby="onglet-livrees" tabindex="0" hidden>
    <p>12 commandes livrées.</p>
</div>
```

## Vertical

`aria-orientation="vertical"` : les onglets s'empilent, ↑ et ↓ marchent aussi. La grille les met à gauche à partir de md.

```html
<div class="grid">
    <div class="tab theme-primary md:col-3" role="tablist" aria-label="Réglages" aria-orientation="vertical" data-tab>
        <button class="tab-item" id="onglet-general" type="button" role="tab" aria-selected="true" aria-controls="panneau-general">Général</button>
        <button class="tab-item" id="onglet-affichage" type="button" role="tab" aria-selected="false" aria-controls="panneau-affichage" tabindex="-1">Affichage</button>
        <button class="tab-item" id="onglet-confidentialite" type="button" role="tab" aria-selected="false" aria-controls="panneau-confidentialite" tabindex="-1">Confidentialité et données personnelles</button>
    </div>
    <div class="md:col-9" id="panneau-general" role="tabpanel" aria-labelledby="onglet-general" tabindex="0">
        <p>Langue, fuseau horaire.</p>
    </div>
    <div class="md:col-9" id="panneau-affichage" role="tabpanel" aria-labelledby="onglet-affichage" tabindex="0" hidden>
        <p>Thème, taille du texte.</p>
    </div>
    <div class="md:col-9" id="panneau-confidentialite" role="tabpanel" aria-labelledby="onglet-confidentialite" tabindex="0" hidden>
        <p>Cookies, export des données.</p>
    </div>
</div>
```

## Beaucoup d'onglets

La rangée défile sur le côté, sans passer à la ligne.

```html
<div class="tab" role="tablist" aria-label="Mois" data-tab>
    <button class="tab-item" id="onglet-janvier" type="button" role="tab" aria-selected="true" aria-controls="panneau-janvier">Janvier</button>
    <button class="tab-item" id="onglet-fevrier" type="button" role="tab" aria-selected="false" aria-controls="panneau-fevrier" tabindex="-1">Février</button>
    <button class="tab-item" id="onglet-mars" type="button" role="tab" aria-selected="false" aria-controls="panneau-mars" tabindex="-1">Mars</button>
    <button class="tab-item" id="onglet-avril" type="button" role="tab" aria-selected="false" aria-controls="panneau-avril" tabindex="-1">Avril</button>
    <button class="tab-item" id="onglet-mai" type="button" role="tab" aria-selected="false" aria-controls="panneau-mai" tabindex="-1">Mai</button>
    <button class="tab-item" id="onglet-juin" type="button" role="tab" aria-selected="false" aria-controls="panneau-juin" tabindex="-1">Juin</button>
    <button class="tab-item" id="onglet-juillet" type="button" role="tab" aria-selected="false" aria-controls="panneau-juillet" tabindex="-1">Juillet</button>
    <button class="tab-item" id="onglet-aout" type="button" role="tab" aria-selected="false" aria-controls="panneau-aout" tabindex="-1">Août</button>
    <button class="tab-item" id="onglet-septembre" type="button" role="tab" aria-selected="false" aria-controls="panneau-septembre" tabindex="-1">Septembre</button>
</div>
<div class="pt-4" id="panneau-janvier" role="tabpanel" aria-labelledby="onglet-janvier" tabindex="0"><p>Les chiffres de janvier.</p></div>
<div class="pt-4" id="panneau-fevrier" role="tabpanel" aria-labelledby="onglet-fevrier" tabindex="0" hidden><p>Les chiffres de février.</p></div>
<div class="pt-4" id="panneau-mars" role="tabpanel" aria-labelledby="onglet-mars" tabindex="0" hidden><p>Les chiffres de mars.</p></div>
<div class="pt-4" id="panneau-avril" role="tabpanel" aria-labelledby="onglet-avril" tabindex="0" hidden><p>Les chiffres d'avril.</p></div>
<div class="pt-4" id="panneau-mai" role="tabpanel" aria-labelledby="onglet-mai" tabindex="0" hidden><p>Les chiffres de mai.</p></div>
<div class="pt-4" id="panneau-juin" role="tabpanel" aria-labelledby="onglet-juin" tabindex="0" hidden><p>Les chiffres de juin.</p></div>
<div class="pt-4" id="panneau-juillet" role="tabpanel" aria-labelledby="onglet-juillet" tabindex="0" hidden><p>Les chiffres de juillet.</p></div>
<div class="pt-4" id="panneau-aout" role="tabpanel" aria-labelledby="onglet-aout" tabindex="0" hidden><p>Les chiffres d'août.</p></div>
<div class="pt-4" id="panneau-septembre" role="tabpanel" aria-labelledby="onglet-septembre" tabindex="0" hidden><p>Les chiffres de septembre.</p></div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --tab-item-padding-block | 0.5rem | haut et bas d'un onglet |
| --tab-item-padding-inline | 1rem | côtés d'un onglet |
| --tab-border-radius | --border-radius-md | coins du fond au survol |
| --tab-border-width | --border-width | trait sous la rangée |
| --tab-item-border-width | 0.125rem | trait sous l'onglet choisi |

```css
/* Tous les onglets : un trait plus épais, un fond carré au survol */
:root {
    --tab-item-border-width: 0.1875rem;
    --tab-border-radius: 0px;
}

/* Des onglets du site */
.onglets-compacts { --tab-item-padding-inline: 0.75rem; }
```

## JavaScript

Rien à écrire : `dist/js/webdev-ui.js` agit sur les rangées `data-tab`, aussi celles ajoutées plus tard.

| Événement | Envoyé | detail |
| --- | --- | --- |
| tab-beforechange | sur la rangée, avant le changement ; annulable | tab, previousTab |
| tab-change | sur la rangée, après le changement | tab, previousTab |

```js
// Garder l'onglet en cours
document.addEventListener('tab-beforechange', (event) => {
    if (formulaireModifie && !confirm('Quitter sans enregistrer ?')) event.preventDefault();
});

// Charger le contenu du panneau affiché
document.addEventListener('tab-change', (event) => {
    const panneau = document.getElementById(event.detail.tab.getAttribute('aria-controls'));
});
```

## Accessibilité

- Clavier : Tab va sur l'onglet choisi, ← → (↑ ↓ en vertical) passent d'un onglet à l'autre, Début et Fin ; Tab suivant va dans le panneau.
- La rangée a un nom (`aria-label`) : le lecteur d'écran annonce « Profil, onglet, sélectionné, 1 sur 3 ».
- L'onglet choisi se voit sans la couleur : un trait dessous.

## À éviter

```html
<!-- Non : des onglets qui changent de page sont des liens de navigation -->
<div class="tab" role="tablist" data-tab>
    <a class="tab-item" href="/profil" role="tab">Profil</a>
</div>
<!-- Oui -->
<nav aria-label="Mon compte">
    <a href="/profil" aria-current="page">Profil</a>
</nav>
```

```html
<!-- Non : sans tabindex="-1", Tab s'arrête sur chaque onglet ; sans hidden, tous les panneaux s'affichent -->
<button class="tab-item" type="button" role="tab" aria-selected="false" aria-controls="panneau-securite">Sécurité</button>
<div id="panneau-securite" role="tabpanel" aria-labelledby="onglet-securite">…</div>
<!-- Oui -->
<button class="tab-item" type="button" role="tab" aria-selected="false" aria-controls="panneau-securite" tabindex="-1">Sécurité</button>
<div id="panneau-securite" role="tabpanel" aria-labelledby="onglet-securite" tabindex="0" hidden>…</div>
```

```html
<!-- Non : sans data-tab, le JavaScript ne fait rien -->
<div class="tab" role="tablist" aria-label="Mon compte">
<!-- Non : empilés par un utilitaire, annoncés en rangée, sans ↑ ↓ -->
<div class="tab flex-direction-column" role="tablist" aria-label="Réglages" data-tab>
<!-- Oui -->
<div class="tab" role="tablist" aria-label="Réglages" aria-orientation="vertical" data-tab>
```

```html
<!-- Non : pas de classe d'état -->
<button class="tab-item active" type="button" role="tab">Profil</button>
<!-- Oui -->
<button class="tab-item" type="button" role="tab" aria-selected="true">Profil</button>
```

## Limites

- Sans JavaScript, seul le premier panneau se voit : pour un contenu à lire sans JavaScript, un accordéon.
- Sur un fond plein, le trait et le survol ne se voient plus.
- Pas de lien vers un onglet par l'adresse (#panneau), pas d'animation.
- En écriture de droite à gauche, ← et → ne sont pas inversés.

# Tableau

Un tableau de données natif : `table` sur le `<table>`, les autres balises sans classe. Des options qui se combinent, trois tailles, un `.theme-*` pour la couleur.

## Par défaut

`<caption>` pour le nom, `<th scope>` pour les en-têtes, `text-align-end` pour les nombres.

```html
<div class="table-responsive" role="region" aria-labelledby="commandes-legende" tabindex="0">
    <table class="table">
        <caption id="commandes-legende">Commandes de novembre</caption>
        <thead>
            <tr>
                <th scope="col">N°</th>
                <th scope="col">Client</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-align-end">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr><th scope="row">1042</th><td>Durand</td><td>Payée</td><td class="text-align-end">128,00 €</td></tr>
            <tr><th scope="row">1043</th><td>Martin</td><td>En attente du virement, relancée le 12 novembre</td><td class="text-align-end">1 111,10 €</td></tr>
            <tr><th scope="row">1044</th><td>Petit</td><td>Annulée</td><td class="text-align-end">9,90 €</td></tr>
        </tbody>
        <tfoot>
            <tr><th scope="row" colspan="3">Total</th><td class="text-align-end">1 249,00 €</td></tr>
        </tfoot>
    </table>
</div>
```

## Rayures et survol

`table-striped` et `table-hover` s'ajoutent à `table`.

```html
<div class="table-responsive" role="region" aria-labelledby="stock-legende" tabindex="0">
    <table class="table table-striped table-hover">
        <caption id="stock-legende">Stock</caption>
        <thead>
            <tr><th scope="col">Fruit</th><th scope="col" class="text-align-end">Quantité</th></tr>
        </thead>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
            <tr><td>Prunes</td><td class="text-align-end">140</td></tr>
            <tr><td>Kiwis</td><td class="text-align-end">3</td></tr>
        </tbody>
    </table>
</div>
```

## Traits

`table-bordered` : un trait autour de chaque cellule ; `table-borderless` : aucun trait.

```html
<div class="table-responsive" role="region" aria-labelledby="bordered-legende" tabindex="0">
    <table class="table table-bordered">
        <caption id="bordered-legende">table-bordered</caption>
        <thead>
            <tr><th scope="col">Fruit</th><th scope="col" class="text-align-end">Quantité</th></tr>
        </thead>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
        </tbody>
    </table>
</div>
<div class="table-responsive" role="region" aria-labelledby="borderless-legende" tabindex="0">
    <table class="table table-borderless">
        <caption id="borderless-legende">table-borderless</caption>
        <thead>
            <tr><th scope="col">Fruit</th><th scope="col" class="text-align-end">Quantité</th></tr>
        </thead>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
        </tbody>
    </table>
</div>
```

## Couleurs

Un fond léger et des traits de la couleur ; le texte reste celui de la page.

```html
<div class="table-responsive" role="region" aria-labelledby="stock-theme-legende" tabindex="0">
    <table class="table table-striped table-hover theme-primary">
        <caption id="stock-theme-legende">Stock</caption>
        <thead>
            <tr><th scope="col">Fruit</th><th scope="col" class="text-align-end">Quantité</th></tr>
        </thead>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
            <tr><td>Prunes</td><td class="text-align-end">140</td></tr>
        </tbody>
    </table>
</div>
```

## Tailles

Le padding des cellules : 32, 40 et 48px par ligne. Le texte garde sa taille (`fs-sm` pour le réduire).

```html
<div class="table-responsive" role="region" aria-labelledby="taille-sm-legende" tabindex="0">
    <table class="table table-striped table-sm">
        <caption id="taille-sm-legende">table-sm</caption>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
        </tbody>
    </table>
</div>
<div class="table-responsive" role="region" aria-labelledby="taille-md-legende" tabindex="0">
    <table class="table table-striped table-md">
        <caption id="taille-md-legende">table-md</caption>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
        </tbody>
    </table>
</div>
<div class="table-responsive" role="region" aria-labelledby="taille-lg-legende" tabindex="0">
    <table class="table table-striped table-lg">
        <caption id="taille-lg-legende">table-lg</caption>
        <tbody>
            <tr><td>Pommes</td><td class="text-align-end">12</td></tr>
            <tr><td>Poires</td><td class="text-align-end">7</td></tr>
        </tbody>
    </table>
</div>
```

## Cellules sur plusieurs lignes

Les cellules sont centrées en hauteur, comme en natif ; `vertical-align-top` sur le `<tbody>` les met en haut (sur un `<tr>` pour une ligne, sur une cellule pour elle seule).

```html
<div class="table-responsive" role="region" aria-labelledby="livraisons-legende" tabindex="0">
    <table class="table">
        <caption id="livraisons-legende">Centrées (par défaut)</caption>
        <thead>
            <tr><th scope="col">Client</th><th scope="col">Adresse</th><th scope="col" class="text-align-end">Colis</th></tr>
        </thead>
        <tbody>
            <tr><th scope="row">Durand</th><td>12 rue des Lilas<br>Bâtiment B, 3e étage<br>33000 Bordeaux</td><td class="text-align-end">2</td></tr>
            <tr><th scope="row">Martin</th><td>4 place du Marché<br>69002 Lyon</td><td class="text-align-end">1</td></tr>
        </tbody>
    </table>
</div>
<div class="table-responsive" role="region" aria-labelledby="livraisons-haut-legende" tabindex="0">
    <table class="table">
        <caption id="livraisons-haut-legende">En haut</caption>
        <thead>
            <tr><th scope="col">Client</th><th scope="col">Adresse</th><th scope="col" class="text-align-end">Colis</th></tr>
        </thead>
        <tbody class="vertical-align-top">
            <tr><th scope="row">Durand</th><td>12 rue des Lilas<br>Bâtiment B, 3e étage<br>33000 Bordeaux</td><td class="text-align-end">2</td></tr>
            <tr><th scope="row">Martin</th><td>4 place du Marché<br>69002 Lyon</td><td class="text-align-end">1</td></tr>
        </tbody>
    </table>
</div>
```

## Trop large pour l'écran

`table-responsive` sur le `<div>` autour : le tableau défile dedans, ses `visually-hidden` aussi, la page ne déborde pas. `tabindex="0"` : les flèches le font défiler.

```html
<div class="table-responsive" role="region" aria-labelledby="ventes-legende" tabindex="0">
    <table class="table table-striped">
        <caption id="ventes-legende">Ventes de l'année, en euros</caption>
        <thead>
            <tr>
                <th scope="col">Magasin</th>
                <th scope="col" class="text-align-end">Janvier</th>
                <th scope="col" class="text-align-end">Février</th>
                <th scope="col" class="text-align-end">Mars</th>
                <th scope="col" class="text-align-end">Avril</th>
                <th scope="col" class="text-align-end">Mai</th>
                <th scope="col" class="text-align-end">Juin</th>
                <th scope="col" class="text-align-end">Juillet</th>
                <th scope="col" class="text-align-end">Août</th>
            </tr>
        </thead>
        <tbody>
            <tr><th scope="row">Bordeaux</th><td class="text-align-end">1 801</td><td class="text-align-end">3 035</td><td class="text-align-end">4 269</td><td class="text-align-end">5 503</td><td class="text-align-end">6 737</td><td class="text-align-end">7 971</td><td class="text-align-end">9 205</td><td class="text-align-end">10 439</td></tr>
            <tr><th scope="row">Lyon</th><td class="text-align-end">2 368</td><td class="text-align-end">3 602</td><td class="text-align-end">4 836</td><td class="text-align-end">6 070</td><td class="text-align-end">7 304</td><td class="text-align-end">8 538</td><td class="text-align-end">9 772</td><td class="text-align-end">11 006</td></tr>
            <tr><th scope="row">Nantes</th><td class="text-align-end">2 935</td><td class="text-align-end">4 169</td><td class="text-align-end">5 403</td><td class="text-align-end">6 637</td><td class="text-align-end">7 871</td><td class="text-align-end">9 105</td><td class="text-align-end">10 339</td><td class="text-align-end">11 573</td></tr>
        </tbody>
    </table>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --table-cell-padding-block | 0.5rem | haut et bas des cellules |
| --table-cell-padding-inline | 0.75rem | côtés des cellules |
| --table-border-width | --border-width | traits (0px dans `table-borderless`) |

```css
/* Tous les tableaux sans taille (table-md garde 0.75rem) */
:root { --table-cell-padding-inline: 1rem; }

/* Une taille */
.table-sm { --table-cell-padding-block: 0.125rem; }

/* Un tableau du site */
.tableau-factures { --table-border-width: 2px; }
```

## Accessibilité

- Un `<table>` natif : le lecteur d'écran annonce lignes et colonnes, pas d'`aria-*` à écrire.
- `<caption>` nomme le tableau (sans légende visible : `aria-label`) ; `<th scope>` relie chaque cellule à ses en-têtes.
- La zone qui défile se prend au clavier (`tabindex="0"`) et a un nom (`role="region"`, `aria-labelledby`).

## À éviter

```html
<!-- Non : une option sans table, ni padding ni traits -->
<table class="table-striped">…</table>
<!-- Non : deux options contraires, table-borderless gagne -->
<table class="table table-bordered table-borderless">…</table>
<!-- Oui -->
<table class="table table-striped">…</table>
```

```html
<!-- Non : un en-tête en gras dans un <td> n'est pas relié aux cellules -->
<td class="fw-bold">Montant</td>
<!-- Oui -->
<th scope="col">Montant</th>
```

```html
<!-- Non : sans effet sur le <table>, le navigateur centre le <tbody> et ses cellules en héritent -->
<table class="table vertical-align-top">…</table>
<!-- Oui -->
<table class="table">
    <tbody class="vertical-align-top">…</tbody>
</table>
```

```html
<!-- Non : en display: block, le tableau perd sa structure -->
<table class="table d-block overflow-x-auto">…</table>
<!-- Non : sans tabindex, role ni nom, le clavier ne fait pas défiler la zone -->
<div class="table-responsive"><table class="table">…</table></div>
<!-- Oui -->
<div class="table-responsive" role="region" aria-labelledby="ventes-legende" tabindex="0">
    <table class="table">…</table>
</div>
```

```html
<!-- Non : .theme-* sur une ligne ne colore pas son fond, et la couleur seule ne suffit pas -->
<tr class="theme-danger"><th scope="row">1044</th><td>Petit</td></tr>
<!-- Oui : le texte le dit -->
<tr><th scope="row">1044</th><td>Petit</td><td>Annulée</td></tr>
```

```html
<!-- Non : un tableau pour mettre en page -->
<table class="table">
    <tr><td>menu</td><td>contenu de la page</td></tr>
</table>
<!-- Oui : la grille -->
<div class="grid">
    <nav class="md:col-3">menu</nav>
    <main class="md:col-9">contenu de la page</main>
</div>
```

## Limites

- Sur un fond plein, le texte de la carte passe sur le fond léger du tableau et peut devenir illisible.
- Les coins de `table-bordered` sont carrés.
- Pas de tri, d'en-tête qui reste en haut ni de mise en pile sur petit écran : le défilement sur le côté garde le tableau.
- Sur un écran tactile, la ligne touchée garde le fond du survol jusqu'au toucher suivant.

# Pagination

Les liens vers les pages d'une liste longue : une liste de liens dans un `<nav>`, sans JavaScript. Le site écrit les numéros, le framework ne calcule rien.

## Par défaut

`aria-current="page"` sur la page affichée, `aria-label="Page 2"` sur un numéro.

```html
<nav aria-label="Pagination">
    <ul class="pagination">
        <li><a class="pagination-item" href="#" rel="prev">Précédent</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 1">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2" aria-current="page">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
        <li>…</li>
        <li><a class="pagination-item" href="#" aria-label="Page 12">12</a></li>
        <li><a class="pagination-item" href="#" rel="next">Suivant</a></li>
    </ul>
</nav>
```

## Variantes

```html
<nav aria-label="Pagination subtle">
    <ul class="pagination-subtle theme-primary">
        <li><a class="pagination-item" href="#" rel="prev">Précédent</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 1">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2" aria-current="page">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
        <li><a class="pagination-item" href="#" rel="next">Suivant</a></li>
    </ul>
</nav>
<nav aria-label="Pagination solid">
    <ul class="pagination-solid theme-primary">
        <li><a class="pagination-item" href="#" rel="prev">Précédent</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 1">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2" aria-current="page">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
        <li><a class="pagination-item" href="#" rel="next">Suivant</a></li>
    </ul>
</nav>
```

## Éléments collés

`pagination-group` s'ajoute à `pagination`, `pagination-subtle` ou `pagination-solid`.

```html
<nav aria-label="Pagination groupée">
    <ul class="pagination-solid pagination-group theme-primary">
        <li><a class="pagination-item" href="#" rel="prev">Précédent</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 1">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2" aria-current="page">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
        <li>…</li>
        <li><a class="pagination-item" href="#" aria-label="Page 12">12</a></li>
        <li><a class="pagination-item" href="#" rel="next">Suivant</a></li>
    </ul>
</nav>
```

## Tailles

31, 36 et 41px de haut, comme les boutons.

```html
<nav aria-label="Pagination petite">
    <ul class="pagination-solid pagination-sm theme-primary">
        <li><a class="pagination-item" href="#" aria-label="Page 1" aria-current="page">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
    </ul>
</nav>
<nav aria-label="Pagination moyenne">
    <ul class="pagination-solid pagination-md theme-primary">
        <li><a class="pagination-item" href="#" aria-label="Page 1" aria-current="page">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
    </ul>
</nav>
<nav aria-label="Pagination grande">
    <ul class="pagination-solid pagination-lg theme-primary">
        <li><a class="pagination-item" href="#" aria-label="Page 1" aria-current="page">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2">2</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 3">3</a></li>
    </ul>
</nav>
```

## Première page

Précédent sans `href` ni `rel` : estompé, hors du clavier. Pareil pour Suivant sur la dernière page.

```html
<nav aria-label="Pagination, première page">
    <ul class="pagination-solid theme-primary">
        <li><a class="pagination-item">Précédent</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 1" aria-current="page">1</a></li>
        <li><a class="pagination-item" href="#" aria-label="Page 2">2</a></li>
        <li><a class="pagination-item" href="#" rel="next">Suivant</a></li>
    </ul>
</nav>
```

## Des boutons

Quand le JavaScript du site change les résultats sans changer de page : `disabled`, et `aria-current="true"` déplacé par le site.

```html
<nav aria-label="Résultats">
    <ul class="pagination-subtle theme-secondary">
        <li><button class="pagination-item" type="button" disabled>Précédent</button></li>
        <li><button class="pagination-item" type="button" aria-label="Page 1" aria-current="true">1</button></li>
        <li><button class="pagination-item" type="button" aria-label="Page 2">2</button></li>
        <li><button class="pagination-item" type="button">Suivant</button></li>
    </ul>
</nav>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --pagination-item-padding-block | 0.3125rem | haut et bas d'un élément |
| --pagination-item-padding-inline | 0.625rem | côtés d'un élément |
| --pagination-item-border-radius | --border-radius-md | coins |
| --pagination-item-border-width | --border-width | épaisseur du cadre |

```css
/* Toutes les paginations en pilule */
:root { --pagination-item-border-radius: var(--border-radius-pill); }

/* Une taille */
.pagination-sm { --pagination-item-padding-inline: 0.375rem; }

/* Une pagination du site */
.pagination-articles { --pagination-item-padding-block: 0.5rem; }
```

## Accessibilité

- Un `<nav>` avec un `aria-label` différent pour chaque pagination de la page.
- `aria-label="Page 2"` contient le texte visible : une commande vocale « cliquer 2 » marche (WCAG 2.5.3).
- La page en cours ne se voit que par son fond, sous 3:1 en subtle et sans couleur : `pagination-solid` ou `pagination-group` la montrent mieux.

## À éviter

```html
<!-- Non : une variante sans .theme-*, la page en cours ne se voit plus -->
<ul class="pagination-solid">…</ul>
<!-- Non : pagination-group seul, les éléments ne sont plus en ligne -->
<ul class="pagination-group theme-primary">…</ul>
<!-- Oui -->
<ul class="pagination-solid pagination-group theme-primary">…</ul>
```

```html
<!-- Non : aria-disabled, le lien reste cliquable ; rel sans href, refusé par le W3C -->
<a class="pagination-item" href="?page=0" aria-disabled="true">Précédent</a>
<a class="pagination-item" rel="prev">Précédent</a>
<!-- Oui : ni href ni rel -->
<a class="pagination-item">Précédent</a>
```

```html
<!-- Non : pas de classe d'état -->
<a class="pagination-item active" href="?page=2">2</a>
<!-- Oui -->
<a class="pagination-item" href="?page=2" aria-label="Page 2" aria-current="page">2</a>
```

```html
<!-- Non : sans <nav>, <ul> ni <li>, pas de zone de navigation ni de liste annoncées -->
<div class="pagination">
    <a class="pagination-item" href="?page=1">1</a>
    <span>…</span>
</div>
<!-- Oui -->
<nav aria-label="Pagination">
    <ul class="pagination">
        <li><a class="pagination-item" href="?page=1" aria-label="Page 1">1</a></li>
        <li>…</li>
    </ul>
</nav>
```

## Limites

- Dans `pagination-group`, sur un écran étroit, le groupe passe à la ligne sans coins arrondis aux bouts de chaque ligne : afficher moins de numéros.
- Dans `pagination-group`, un élément désactivé pâlit avec son morceau de cadre.

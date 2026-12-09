# Carte

Un bloc de contenu avec un en-tête, un corps et un pied, tous facultatifs sauf le corps. Une variante pour la forme, un `.theme-*` pour la couleur.

## Par défaut

```html
<article class="card">
    <header class="card-header">
        <h3 class="fs-md">Titre de la carte</h3>
    </header>
    <div class="card-body">
        <p>Le contenu de la carte.</p>
    </div>
    <footer class="card-footer">
        <button class="btn btn-sm" type="button">Action</button>
    </footer>
</article>
```

## Variantes

Dans une grille, les cartes ont la même hauteur et les pieds restent alignés.

```html
<div class="grid gap-4">
    <article class="card-solid theme-primary md:col-4">
        <div class="card-body">
            <h3 class="fs-md">Solid</h3>
            <p class="mt-2">Fond plein, texte noir ou blanc. <a class="link color-inherit" href="#">Un lien</a></p>
        </div>
        <footer class="card-footer">
            <button class="btn-solid btn-sm theme-inverse" type="button">Action</button>
        </footer>
    </article>
    <article class="card-subtle theme-primary md:col-4">
        <div class="card-body">
            <h3 class="fs-md">Subtle</h3>
            <p class="mt-2">Fond léger. <a class="link" href="#">Un lien</a></p>
        </div>
        <footer class="card-footer">
            <button class="btn-solid btn-sm" type="button">Action</button>
        </footer>
    </article>
    <article class="card-outline theme-primary md:col-4">
        <div class="card-body">
            <h3 class="fs-md">Outline</h3>
            <p class="mt-2">Un cadre de la couleur. <a class="link" href="#">Un lien</a></p>
        </div>
        <footer class="card-footer">
            <button class="btn-solid btn-sm" type="button">Action</button>
        </footer>
    </article>
</div>
```

## Une image

L'image prend toute la largeur, ses coins suivent le cadre.

```html
<article class="card w-50">
    <img class="aspect-ratio-16x9 object-fit-cover" src="/assets/images/demo-landscape-mPtq1HP.svg" alt="" width="400" height="200">
    <div class="card-body">
        <h3 class="fs-lg">Titre de l'article</h3>
        <p class="mt-2">Le résumé de l'article.</p>
    </div>
</article>
```

## En-tête et pied colorés

Les utilitaires `bg-*` ; les coins suivent le cadre.

```html
<article class="card-outline theme-primary">
    <header class="card-header bg-primary color-primary-contrast">
        <h3 class="fs-md">En-tête bg-primary</h3>
    </header>
    <div class="card-body">
        <p>Le contenu de la carte.</p>
    </div>
    <footer class="card-footer bg-primary-subtle">
        <p>Pied bg-primary-subtle</p>
    </footer>
</article>
```

## Avec une ombre

```html
<div class="card box-shadow-md">
    <div class="card-body">
        <p>L'utilitaire box-shadow-md soulève la carte.</p>
    </div>
</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --card-padding-block | 1rem | haut et bas de l'en-tête, du corps et du pied |
| --card-padding-inline | 1rem | côtés de l'en-tête, du corps et du pied |
| --card-border-radius | --border-radius-md | coins |
| --card-border-width | --border-width | cadre et traits |

```css
/* Toutes les cartes */
:root { --card-padding-inline: 1.5rem; }

/* Une carte du site */
.card-produit { --card-border-radius: var(--border-radius-xl); }
```

## Accessibilité

- `<article>` pour un contenu qui se comprend seul (un article, un produit), sinon `<div>` ; le titre suit la hiérarchie de la page.
- Une image qui ne dit rien de plus que le texte : `alt=""`.
- Plusieurs « Lire la suite » : chacun dit où il mène, avec un texte `visually-hidden` (WCAG 2.4.4).

## À éviter

```html
<!-- Non : une variante sans .theme-* n'a pas de couleur -->
<article class="card-solid">…</article>
<!-- Oui -->
<article class="card-solid theme-neutral">…</article>
```

```html
<!-- Non : un bouton dans un lien est interdit, et tout le contenu devient le nom du lien -->
<a href="/article">
    <article class="card">… <button type="button">Partager</button></article>
</a>
<!-- Oui : le lien sur le titre -->
<article class="card">
    <div class="card-body">
        <h3><a class="link" href="/article">Titre</a></h3>
    </div>
</article>
```

```html
<!-- Non : sans card-body, le texte est collé aux bords -->
<div class="card"><p>Texte</p></div>
<!-- Oui -->
<div class="card"><div class="card-body"><p>Texte</p></div></div>
```

```html
<!-- Non : sur un fond plein, btn-outline et un lien sans color-inherit ne se lisent pas -->
<div class="card-solid theme-primary">
    <div class="card-body"><a class="link" href="#">Voir</a> <a class="btn-outline" href="#">Voir</a></div>
</div>
<!-- Oui -->
<div class="card-solid theme-primary">
    <div class="card-body"><a class="link color-inherit" href="#">Voir</a> <a class="btn-solid theme-inverse" href="#">Voir</a></div>
</div>
```

## Limites

- Seul le premier ou le dernier élément suit les coins : une image dans un lien ou un `<picture>` garde ses coins carrés.
- Un `.theme-*` sur la carte colore aussi ses boutons, liens et badges : sur `card-solid`, donner un autre thème au bouton.
- Pas de carte entièrement cliquable ni horizontale ; pas de tailles.
